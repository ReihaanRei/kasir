<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Barang;
use App\Models\Cabang;
use App\Models\User;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\DetailTransaksiKomposisi;
use App\Models\ProdukProduksi;
use App\Models\Stok;
use App\Models\StokHistory;

class KasirController extends Controller
{
    public function transaksi()
    {
        // ambil cabang dari session
        $cabangId = session('cabang_id');
        $today = \Carbon\Carbon::today();

        // ambil semua barang beserta kategori, resep, dan promo aktif hari ini
        $barangs = Barang::with([
            'kategori',
            'reseps.produkProduksi',
            'promos' => function ($q) use ($today) {
                $q->where('is_aktif', true)
                  ->where('tanggal_mulai', '<=', $today)
                  ->where('tanggal_selesai', '>=', $today);
            }
        ])->get();

        // ambil produk produksi beserta stoknya di cabang ini
        $produkProduksis = ProdukProduksi::with(['stoks' => function ($q) use ($cabangId) {
            $q->where('cabang_id', $cabangId);
        }])->get();

        // format stok agar mudah dikonsumsi frontend
        $stoks = [];
        foreach ($produkProduksis as $prod) {
            $stoks[$prod->id] = [
                'nama' => $prod->nama,
                'stok' => $prod->stoks->first()->stok ?? 0
            ];
        }

        return view('transaksiPenjualan', compact('barangs', 'stoks', 'produkProduksis'));
    }

    public function checkout(Request $request)
    {
        // ======================
        // VALIDASI
        // ======================
        $request->validate([
            'items' => 'required|array',
        ]);

        DB::beginTransaction();

        try {
            $userId = session('user_id');
            $cabangId = session('cabang_id');

            // ======================
            // VALIDASI SESSION
            // ======================
            if (!$userId || !$cabangId) {
                throw new \Exception('Session tidak ditemukan, silakan login ulang');
            }

            // ======================
            // BUAT TRANSAKSI
            // ======================
            $transaksi = Transaksi::create([
                'tanggal_transaksi' => now(),
                'id_kasir' => $userId,
                'id_cabang' => $cabangId,
                'total_harga' => 0,
            ]);

            $total = 0;
            $requiredStocks = []; // map produk_produksi_id => total_qty

            // ==========================================
            // TAHAP 1: HITUNG KONSUMSI STOK KESELURUHAN
            // ==========================================
            foreach ($request->items as $item) {
                $barang = Barang::with(['reseps', 'saus', 'freeItem'])->findOrFail($item['id']);
                $itemQty = (int) $item['jumlah'];

                // 1. Base Product Stock (Dimsum/Gyoza/Lumpia)
                if ($barang->is_mix) {
                    if (empty($item['breakdown'])) {
                        throw new \Exception("Detail kombinasi menu mix {$barang->nama} belum ditentukan");
                    }

                    $breakdown = $item['breakdown'];
                    $sumPcs = array_sum($breakdown);

                    if ($sumPcs != $barang->total_pcs) {
                        throw new \Exception("Jumlah kombinasi menu {$barang->nama} harus tepat {$barang->total_pcs} pcs (pilihan saat ini: {$sumPcs} pcs)");
                    }

                    foreach ($breakdown as $prodId => $qty) {
                        if ($qty > 0) {
                            if (!isset($requiredStocks[$prodId])) {
                                $requiredStocks[$prodId] = 0;
                            }
                            $requiredStocks[$prodId] += $qty * $itemQty;
                        }
                    }
                } else {
                    if ($barang->reseps->isEmpty()) {
                        throw new \Exception("Resep untuk menu {$barang->nama} belum dikonfigurasi oleh admin");
                    }

                    foreach ($barang->reseps as $resep) {
                        $prodId = $resep->produk_produksi_id;
                        if (!isset($requiredStocks[$prodId])) {
                            $requiredStocks[$prodId] = 0;
                        }
                        $requiredStocks[$prodId] += $resep->jumlah * $itemQty;
                    }
                }

                // 2. Sauce Stock Calculation
                if ($barang->is_mix) {
                    if ($barang->total_gramasi_saus > 0) {
                        $sauces = $item['sauces'] ?? [];
                        $sumGrams = array_sum($sauces);

                        if (abs($sumGrams - $barang->total_gramasi_saus) > 0.01) {
                            throw new \Exception("Total gramasi saus untuk menu {$barang->nama} harus tepat {$barang->total_gramasi_saus} gram (saat ini: {$sumGrams} gram)");
                        }

                        foreach ($sauces as $sausId => $grams) {
                            if ($grams > 0) {
                                if (!isset($requiredStocks[$sausId])) {
                                    $requiredStocks[$sausId] = 0;
                                }
                                $requiredStocks[$sausId] += $grams * $itemQty;
                            }
                        }
                    }
                } else {
                    if ($barang->saus_id && $barang->gramasi_saus > 0) {
                        $sausId = $barang->saus_id;
                        if (!isset($requiredStocks[$sausId])) {
                            $requiredStocks[$sausId] = 0;
                        }
                        $requiredStocks[$sausId] += $barang->gramasi_saus * $itemQty;
                    }
                }

                // 3. Free Item Stock Calculation
                if ($barang->free_item_id && $barang->free_item_qty > 0) {
                    $freeId = $barang->free_item_id;
                    if (!isset($requiredStocks[$freeId])) {
                        $requiredStocks[$freeId] = 0;
                    }
                    $requiredStocks[$freeId] += $barang->free_item_qty * $itemQty;
                }
            }

            // ==========================================
            // TAHAP 2: VALIDASI & DECREMENT STOK + LOG
            // ==========================================
            foreach ($requiredStocks as $prodId => $reqQty) {
                $stok = Stok::where('produk_produksi_id', $prodId)
                    ->where('cabang_id', $cabangId)
                    ->lockForUpdate()
                    ->first();

                if (!$stok) {
                    $prodName = ProdukProduksi::find($prodId)->nama ?? 'Produk';
                    throw new \Exception("Stok untuk produk {$prodName} belum di-set pada cabang ini");
                }

                if ($stok->stok < $reqQty) {
                    $prodName = $stok->produkProduksi->nama ?? 'Produk';
                    throw new \Exception("Stok {$prodName} tidak mencukupi (Butuh: {$reqQty}, Tersedia: {$stok->stok})");
                }

                $stokSebelum = $stok->stok;
                $stok->stok -= $reqQty;
                $stok->save();

                // Catat di riwayat stok
                StokHistory::create([
                    'produk_produksi_id' => $prodId,
                    'cabang_id' => $cabangId,
                    'user_id' => $userId,
                    'aksi' => 'keluar',
                    'jumlah' => $reqQty,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stok->stok,
                    'keterangan' => 'Penjualan Kasir (TRX #' . $transaksi->id . ')'
                ]);
            }

            // ==========================================
            // TAHAP 3: ALOKASI DISKON PROMO PER ITEM
            // ==========================================
            $today = \Carbon\Carbon::today();

            // Hitung total kuantitas per barang_id di seluruh keranjang untuk promo
            $barangTotals = [];
            foreach ($request->items as $item) {
                $bId = $item['id'];
                if (!isset($barangTotals[$bId])) {
                    $barangTotals[$bId] = 0;
                }
                $barangTotals[$bId] += (int) $item['jumlah'];
            }

            // Pre-calculate pool diskon promo per barang_id jika memenuhi min_qty
            $promoDiscountPool = [];
            foreach ($barangTotals as $bId => $totalQty) {
                $barang = Barang::with(['promos' => function ($q) use ($today) {
                    $q->where('is_aktif', true)
                      ->where('tanggal_mulai', '<=', $today)
                      ->where('tanggal_selesai', '>=', $today);
                }])->find($bId);

                if (!$barang) continue;

                $activePromo = $barang->promos->first();
                if ($activePromo && $totalQty >= $activePromo->min_qty) {
                    $basePrice = (float) $barang->harga;
                    $discountableQty = $activePromo->max_qty_diskon ? min($totalQty, $activePromo->max_qty_diskon) : $totalQty;

                    if ($activePromo->tipe_diskon === 'persen') {
                        $unitDiscount = ($basePrice * $activePromo->nilai_diskon) / 100;
                    } else {
                        $unitDiscount = min($basePrice, (float) $activePromo->nilai_diskon);
                    }

                    $promoDiscountPool[$bId] = [
                        'unit_discount' => $unitDiscount,
                        'remaining_discountable_qty' => $discountableQty,
                    ];
                }
            }

            // Simpan detail transaksi dengan alokasi diskon promo per line item
            foreach ($request->items as $item) {
                $bId = $item['id'];
                $barang = Barang::with(['reseps', 'saus', 'freeItem'])->findOrFail($bId);
                
                $itemQty = (int) $item['jumlah'];
                $basePrice = (float) $barang->harga;
                $originalSubtotal = $basePrice * $itemQty;
                $itemDiscount = 0;

                if (isset($promoDiscountPool[$bId]) && $promoDiscountPool[$bId]['remaining_discountable_qty'] > 0) {
                    $qtyToDiscount = min($itemQty, $promoDiscountPool[$bId]['remaining_discountable_qty']);
                    $itemDiscount = $promoDiscountPool[$bId]['unit_discount'] * $qtyToDiscount;
                    $promoDiscountPool[$bId]['remaining_discountable_qty'] -= $qtyToDiscount;
                }

                $itemSubtotal = max(0, $originalSubtotal - $itemDiscount);

                $detail = DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'barang_id' => $bId,
                    'jumlah' => $itemQty,
                    'subtotal' => $itemSubtotal,
                ]);

                // Simpan record konsumsi base product untuk menu ini
                if ($barang->is_mix) {
                    foreach ($item['breakdown'] as $prodId => $qty) {
                        if ($qty > 0) {
                            DetailTransaksiKomposisi::create([
                                'detail_transaksi_id' => $detail->id,
                                'produk_produksi_id' => $prodId,
                                'jumlah' => $qty * $itemQty
                            ]);
                        }
                    }
                } else {
                    foreach ($barang->reseps as $resep) {
                        DetailTransaksiKomposisi::create([
                            'detail_transaksi_id' => $detail->id,
                            'produk_produksi_id' => $resep->produk_produksi_id,
                            'jumlah' => $resep->jumlah * $itemQty
                        ]);
                    }
                }

                // Simpan record konsumsi saus
                if ($barang->is_mix) {
                    if ($barang->total_gramasi_saus > 0 && !empty($item['sauces'])) {
                        foreach ($item['sauces'] as $sausId => $grams) {
                            if ($grams > 0) {
                                DetailTransaksiKomposisi::create([
                                    'detail_transaksi_id' => $detail->id,
                                    'produk_produksi_id' => $sausId,
                                    'jumlah' => $grams * $itemQty
                                ]);
                            }
                        }
                    }
                } else {
                    if ($barang->saus_id && $barang->gramasi_saus > 0) {
                        DetailTransaksiKomposisi::create([
                            'detail_transaksi_id' => $detail->id,
                            'produk_produksi_id' => $barang->saus_id,
                            'jumlah' => $barang->gramasi_saus * $itemQty
                        ]);
                    }
                }

                // Simpan record konsumsi free item
                if ($barang->free_item_id && $barang->free_item_qty > 0) {
                    DetailTransaksiKomposisi::create([
                        'detail_transaksi_id' => $detail->id,
                        'produk_produksi_id' => $barang->free_item_id,
                        'jumlah' => $barang->free_item_qty * $itemQty
                    ]);
                }

                $total += $itemSubtotal;
            }

            // ======================
            // UPDATE TOTAL TRANSAKSI & PEMBAYARAN
            // ======================
            $metode = strtolower($request->input('metode_pembayaran', 'tunai'));
            if (!in_array($metode, ['tunai', 'qris'])) {
                $metode = 'tunai';
            }

            $bayar = (float) $request->input('bayar', 0);
            $kembali = 0;

            if ($metode === 'tunai') {
                if ($bayar < $total) {
                    throw new \Exception('Nominal pembayaran tunai (Rp ' . number_format($bayar, 0, ',', '.') . ') kurang dari total belanja (Rp ' . number_format($total, 0, ',', '.') . ')');
                }
                $kembali = $bayar - $total;
            } else {
                // QRIS: nominal disamakan dengan total belanja
                $bayar = $total;
                $kembali = 0;
            }

            $transaksi->update([
                'total_harga' => $total,
                'metode_pembayaran' => $metode,
                'bayar' => $bayar,
                'kembali' => $kembali,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil',
                'kode_transaksi' => 'TRX-' . str_pad($transaksi->id, 5, '0', STR_PAD_LEFT),
                'kasir' => User::find($userId)->name ?? 'Kasir',
                'cabang' => Cabang::find($cabangId)->nama ?? 'Cabang',
                'total_harga' => $total,
                'metode_pembayaran' => strtoupper($metode),
                'bayar' => $bayar,
                'kembali' => $kembali,
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json(
                [
                    'success' => false,
                    'message' => $e->getMessage(),
                ],
                500,
            );
        }
    }
}
