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

        // ambil semua barang beserta kategori dan resep
        $barangs = Barang::with(['kategori', 'reseps.produkProduksi'])->get();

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
                $barang = Barang::with('reseps')->findOrFail($item['id']);

                if ($barang->is_mix) {
                    // Validasi breakdown untuk mix menu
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
                            $requiredStocks[$prodId] += $qty * $item['jumlah'];
                        }
                    }
                } else {
                    // Gunakan standard resep
                    if ($barang->reseps->isEmpty()) {
                        throw new \Exception("Resep untuk menu {$barang->nama} belum dikonfigurasi oleh admin");
                    }

                    foreach ($barang->reseps as $resep) {
                        $prodId = $resep->produk_produksi_id;
                        if (!isset($requiredStocks[$prodId])) {
                            $requiredStocks[$prodId] = 0;
                        }
                        $requiredStocks[$prodId] += $resep->jumlah * $item['jumlah'];
                    }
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
                    'keterangan' => 'Penjualan menu TRX-' . str_pad($transaksi->id, 5, '0', STR_PAD_LEFT)
                ]);
            }

            // ==========================================
            // TAHAP 3: SAVE DETAIL TRANSAKSI & KOMPOSISI
            // ==========================================
            foreach ($request->items as $item) {
                $barang = Barang::findOrFail($item['id']);
                
                $detail = DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'barang_id' => $item['id'],
                    'jumlah' => $item['jumlah'],
                    'subtotal' => $item['jumlah'] * $item['harga'],
                ]);

                // Simpan record konsumsi base product untuk menu ini
                if ($barang->is_mix) {
                    foreach ($item['breakdown'] as $prodId => $qty) {
                        if ($qty > 0) {
                            DetailTransaksiKomposisi::create([
                                'detail_transaksi_id' => $detail->id,
                                'produk_produksi_id' => $prodId,
                                'jumlah' => $qty * $item['jumlah']
                            ]);
                        }
                    }
                } else {
                    foreach ($barang->reseps as $resep) {
                        DetailTransaksiKomposisi::create([
                            'detail_transaksi_id' => $detail->id,
                            'produk_produksi_id' => $resep->produk_produksi_id,
                            'jumlah' => $resep->jumlah * $item['jumlah']
                        ]);
                    }
                }

                $total += $item['jumlah'] * $item['harga'];
            }

            // ======================
            // UPDATE TOTAL TRANSAKSI
            // ======================
            $transaksi->update([
                'total_harga' => $total,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil',
                'kode_transaksi' => 'TRX-' . str_pad($transaksi->id, 5, '0', STR_PAD_LEFT),
                'kasir' => User::find($userId)->name ?? 'Kasir',
                'cabang' => Cabang::find($cabangId)->nama ?? 'Cabang',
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
