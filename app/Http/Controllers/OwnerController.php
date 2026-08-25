<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\DetailTransaksiKomposisi;
use App\Models\Cabang;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class OwnerController extends Controller
{
    public function laporan(Request $request)
    {
        $query = Transaksi::with(['kasir', 'cabang', 'details.barang.kategori']);

        // PARAMETER
        $periode = $request->get('periode', 'minggu');
        $cabang = $request->get('cabang');
        $metodePembayaran = $request->get('metode_pembayaran', 'all');

        $now = Carbon::now();

        // FILTER CABANG & METODE PEMBAYARAN
        if (!empty($cabang) && $cabang !== 'all') {
            $query->where('id_cabang', $cabang);
        }

        if (!empty($metodePembayaran) && $metodePembayaran !== 'all') {
            $query->where('metode_pembayaran', $metodePembayaran);
        }

        // FILTER PERIODE
        switch ($periode) {
            case 'hari':
                $start = $now->copy()->startOfDay();
                $end = $now->copy()->endOfDay();
                break;

            case 'minggu':
                $start = $now->copy()->startOfWeek(Carbon::MONDAY);
                $end = $now->copy()->endOfWeek(Carbon::SUNDAY);
                break;

            case 'bulan':
                $start = $now->copy()->startOfMonth();
                $end = $now->copy()->endOfMonth();
                break;

            case 'custom':
                if ($request->filled('dari') && $request->filled('sampai')) {
                    $start = Carbon::parse($request->dari)->startOfDay();
                    $end = Carbon::parse($request->sampai)->endOfDay();

                    if ($start > $end) {
                        [$start, $end] = [$end, $start];
                    }
                } else {
                    $start = $now->copy()->startOfWeek(Carbon::MONDAY);
                    $end = $now->copy()->endOfWeek(Carbon::SUNDAY);
                }
                break;

            default:
                $start = $now->copy()->startOfWeek(Carbon::MONDAY);
                $end = $now->copy()->endOfWeek(Carbon::SUNDAY);
                break;
        }

        $query->whereBetween('tanggal_transaksi', [$start, $end]);
        $transaksisRaw = $query->latest()->get();

        // STATISTIK
        $totalPenjualan = $transaksisRaw->sum('total_harga');
        $totalTransaksi = $transaksisRaw->count();
        $rataTransaksi = $totalTransaksi ? $totalPenjualan / $totalTransaksi : 0;

        $totalTunaiPenjualan = $transaksisRaw->where('metode_pembayaran', 'tunai')->sum('total_harga');
        $totalTunaiTransaksi = $transaksisRaw->where('metode_pembayaran', 'tunai')->count();
        $totalQrisPenjualan = $transaksisRaw->where('metode_pembayaran', 'qris')->sum('total_harga');
        $totalQrisTransaksi = $transaksisRaw->where('metode_pembayaran', 'qris')->count();

        // PRODUK TERLARIS
        $produkTerlaris = DetailTransaksi::whereHas('transaksi', function ($q) use ($cabang, $metodePembayaran, $start, $end) {
            if (!empty($cabang) && $cabang !== 'all') {
                $q->where('id_cabang', $cabang);
            }
            if (!empty($metodePembayaran) && $metodePembayaran !== 'all') {
                $q->where('metode_pembayaran', $metodePembayaran);
            }
            $q->whereBetween('tanggal_transaksi', [$start, $end]);
        })
            ->selectRaw('barang_id, SUM(jumlah) as total')
            ->groupBy('barang_id')
            ->orderByDesc('total')
            ->with('barang.kategori')
            ->first();

        $namaProdukTerlaris = $produkTerlaris ? ($produkTerlaris->barang->kategori->nama ?? '-') . ' - ' . ($produkTerlaris->barang->nama ?? '-') : '-';

        // TRANSFORM DATA (UNTUK FRONTEND & MODAL DETAIL)
        $transaksis = $transaksisRaw->map(function ($t) {
            $totalKotor = $t->details->sum(function ($d) {
                return ($d->barang->harga ?? 0) * $d->jumlah;
            });
            $totalDiskon = max(0, $totalKotor - $t->total_harga);

            return [
                'id' => 'TRX-' . str_pad($t->id, 5, '0', STR_PAD_LEFT),
                'tanggal' => Carbon::parse($t->tanggal_transaksi)->format('Y-m-d H:i'),
                'kasir' => $t->kasir->name ?? '-',
                'cabang' => $t->cabang->nama ?? '-',
                'cabang_id' => $t->id_cabang,
                'metode_pembayaran' => strtoupper($t->metode_pembayaran ?? 'TUNAI'),
                'bayar' => (float) ($t->bayar ?? $t->total_harga),
                'kembali' => (float) ($t->kembali ?? 0),
                'total_kotor' => $totalKotor,
                'total_diskon' => $totalDiskon,
                'total' => $t->total_harga,

                // DETAIL UNTUK MODAL
                'items_detail' => $t->details->map(function ($d) {
                    $hargaDasar = (float) ($d->barang->harga ?? 0);
                    $subtotalKotor = $hargaDasar * $d->jumlah;
                    $subtotalBersih = (float) $d->subtotal;
                    $diskon = max(0, $subtotalKotor - $subtotalBersih);

                    return [
                        'nama' => ($d->barang->kategori->nama ?? '-') . ' - ' . ($d->barang->nama ?? '-'),
                        'jumlah' => $d->jumlah,
                        'harga_dasar' => $hargaDasar,
                        'subtotal_kotor' => $subtotalKotor,
                        'diskon' => $diskon,
                        'subtotal' => $subtotalBersih,
                    ];
                }),

                // UNTUK TABLE & SUMMARY
                'items' => $t->details
                    ->map(function ($d) {
                        $hargaDasar = (float) ($d->barang->harga ?? 0);
                        $subtotalKotor = $hargaDasar * $d->jumlah;
                        $diskon = max(0, $subtotalKotor - $d->subtotal);
                        $diskonText = $diskon > 0 ? ' (Diskon -Rp ' . number_format($diskon, 0, ',', '.') . ')' : '';
                        return ($d->barang->kategori->nama ?? '-') . ' - ' . ($d->barang->nama ?? '-') . ' x' . $d->jumlah . $diskonText;
                    })
                    ->implode(', '),
            ];
        });

        $totalItemTerjual = $transaksisRaw->sum(function ($t) {
            return $t->details->sum('jumlah');
        });

        // BAHAN TERKONSUMSI TERBANYAK
        $komposisiQuery = DetailTransaksiKomposisi::whereHas('detailTransaksi.transaksi', function ($q) use ($cabang, $metodePembayaran, $start, $end) {
            if (!empty($cabang) && $cabang !== 'all') {
                $q->where('id_cabang', $cabang);
            }
            if (!empty($metodePembayaran) && $metodePembayaran !== 'all') {
                $q->where('metode_pembayaran', $metodePembayaran);
            }
            $q->whereBetween('tanggal_transaksi', [$start, $end]);
        })
        ->selectRaw('produk_produksi_id, SUM(jumlah) as total_pcs')
        ->groupBy('produk_produksi_id')
        ->with('produkProduksi.kategori');

        $laporanKomposisi = $komposisiQuery->get()->map(function ($k) {
            return [
                'nama' => $k->produkProduksi->nama ?? '-',
                'kategori' => $k->produkProduksi->kategori->nama ?? '-',
                'total_pcs' => (int) $k->total_pcs,
            ];
        });

        $bahanTerbanyakObj = $laporanKomposisi->sortByDesc('total_pcs')->first();
        $bahanTerkonsumsiTerbanyak = ($bahanTerbanyakObj && ($bahanTerbanyakObj['total_pcs'] ?? 0) > 0) 
            ? $bahanTerbanyakObj['nama'] . ' (' . number_format($bahanTerbanyakObj['total_pcs'], 0, ',', '.') . ' pcs)' 
            : '-';

        $cabangs = Cabang::all();

        return view('owner.laporanPenjualan', [
            'transaksis' => $transaksis,
            'cabangs' => $cabangs,
            'totalPenjualan' => $totalPenjualan,
            'totalTransaksi' => $totalTransaksi,
            'rataTransaksi' => $rataTransaksi,
            'totalTunaiPenjualan' => $totalTunaiPenjualan,
            'totalTunaiTransaksi' => $totalTunaiTransaksi,
            'totalQrisPenjualan' => $totalQrisPenjualan,
            'totalQrisTransaksi' => $totalQrisTransaksi,
            'produkTerlaris' => $namaProdukTerlaris,
            'bahanTerkonsumsiTerbanyak' => $bahanTerkonsumsiTerbanyak,
            'totalItemTerjual' => $totalItemTerjual,
            'laporanKomposisi' => $laporanKomposisi,
        ]);
    }

    public function exportCsv(Request $request)
    {
        $query = Transaksi::with(['kasir', 'cabang', 'details.barang']);

        $periode = $request->get('periode', 'minggu');
        $cabang = $request->get('cabang');
        $metodePembayaran = $request->get('metode_pembayaran', 'all');

        $now = Carbon::now();

        if ($cabang && $cabang !== 'all') {
            $query->where('id_cabang', $cabang);
        }

        if ($metodePembayaran && $metodePembayaran !== 'all') {
            $query->where('metode_pembayaran', $metodePembayaran);
        }

        switch ($periode) {
            case 'hari':
                $start = $now->copy()->startOfDay();
                $end = $now->copy()->endOfDay();
                break;

            case 'minggu':
                $start = $now->copy()->startOfWeek(Carbon::MONDAY);
                $end = $now->copy()->endOfWeek(Carbon::SUNDAY);
                break;

            case 'bulan':
                $start = $now->copy()->startOfMonth();
                $end = $now->copy()->endOfMonth();
                break;

            case 'custom':
                if ($request->filled('dari') && $request->filled('sampai')) {
                    $start = Carbon::parse($request->dari)->startOfDay();
                    $end = Carbon::parse($request->sampai)->endOfDay();
                } else {
                    $start = $now->copy()->startOfWeek();
                    $end = $now->copy()->endOfWeek();
                }
                break;

            default:
                $start = $now->copy()->startOfWeek();
                $end = $now->copy()->endOfWeek();
                break;
        }

        $query->whereBetween('tanggal_transaksi', [$start, $end]);
        $transaksis = $query->latest()->get();

        $filename = "laporan_penjualan_owner_" . date('Ymd_His') . ".csv";

        $response = new \Symfony\Component\HttpFoundation\StreamedResponse(function () use ($transaksis) {
            $handle = fopen('php://output', 'w');

            // BOM untuk UTF-8
            fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header CSV
            fputcsv($handle, [
                'ID Transaksi',
                'Tanggal',
                'Metode Pembayaran',
                'Bayar',
                'Kembalian',
                'Kasir',
                'Cabang',
                'Item Terjual',
                'Total Harga (Rp)'
            ]);

            foreach ($transaksis as $t) {
                $itemDetails = [];
                foreach ($t->details as $d) {
                    $itemDetails[] = ($d->barang->nama ?? 'Produk') . " ({$d->jumlah}x)";
                }
                $itemList = implode(', ', $itemDetails);

                fputcsv($handle, [
                    'TRX-' . str_pad($t->id, 5, '0', STR_PAD_LEFT),
                    Carbon::parse($t->tanggal_transaksi)->format('Y-m-d H:i:s'),
                    strtoupper($t->metode_pembayaran ?? 'TUNAI'),
                    (float) ($t->bayar ?? $t->total_harga),
                    (float) ($t->kembali ?? 0),
                    $t->kasir->name ?? '-',
                    $t->cabang->nama ?? '-',
                    $itemList,
                    $t->total_harga
                ]);
            }

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', "attachment; filename={$filename}");

        return $response;
    }

    public function exportPdf(Request $request)
    {
        $query = Transaksi::with(['kasir', 'cabang', 'details.barang.kategori']);

        $periode = $request->get('periode', 'minggu');
        $cabang = $request->get('cabang');
        $metodePembayaran = $request->get('metode_pembayaran', 'all');

        $now = Carbon::now();

        if (!empty($cabang) && $cabang !== 'all') {
            $query->where('id_cabang', $cabang);
        }

        if (!empty($metodePembayaran) && $metodePembayaran !== 'all') {
            $query->where('metode_pembayaran', $metodePembayaran);
        }

        switch ($periode) {
            case 'hari':
                $start = $now->copy()->startOfDay();
                $end = $now->copy()->endOfDay();
                break;

            case 'minggu':
                $start = $now->copy()->startOfWeek(Carbon::MONDAY);
                $end = $now->copy()->endOfWeek(Carbon::SUNDAY);
                break;

            case 'bulan':
                $start = $now->copy()->startOfMonth();
                $end = $now->copy()->endOfMonth();
                break;

            case 'custom':
                if ($request->filled('dari') && $request->filled('sampai')) {
                    $start = Carbon::parse($request->dari)->startOfDay();
                    $end = Carbon::parse($request->sampai)->endOfDay();
                } else {
                    $start = $now->copy()->startOfWeek(Carbon::MONDAY);
                    $end = $now->copy()->endOfWeek(Carbon::SUNDAY);
                }
                break;

            default:
                $start = $now->copy()->startOfWeek(Carbon::MONDAY);
                $end = $now->copy()->endOfWeek(Carbon::SUNDAY);
                break;
        }

        $query->whereBetween('tanggal_transaksi', [$start, $end]);
        $transaksisRaw = $query->latest()->get();

        $totalPenjualan = $transaksisRaw->sum('total_harga');
        $totalTransaksi = $transaksisRaw->count();
        $rataTransaksi = $totalTransaksi ? $totalPenjualan / $totalTransaksi : 0;

        $totalTunaiPenjualan = $transaksisRaw->where('metode_pembayaran', 'tunai')->sum('total_harga');
        $totalTunaiTransaksi = $transaksisRaw->where('metode_pembayaran', 'tunai')->count();
        $totalQrisPenjualan = $transaksisRaw->where('metode_pembayaran', 'qris')->sum('total_harga');
        $totalQrisTransaksi = $transaksisRaw->where('metode_pembayaran', 'qris')->count();

        $totalPotonganDiskon = $transaksisRaw->sum(function ($t) {
            $totalKotor = $t->details->sum(function ($d) {
                return ($d->barang->harga ?? 0) * $d->jumlah;
            });
            return max(0, $totalKotor - $t->total_harga);
        });

        $produkTerlaris = DetailTransaksi::whereHas('transaksi', function ($q) use ($cabang, $metodePembayaran, $start, $end) {
            if (!empty($cabang) && $cabang !== 'all') {
                $q->where('id_cabang', $cabang);
            }
            if (!empty($metodePembayaran) && $metodePembayaran !== 'all') {
                $q->where('metode_pembayaran', $metodePembayaran);
            }
            $q->whereBetween('tanggal_transaksi', [$start, $end]);
        })
            ->selectRaw('barang_id, SUM(jumlah) as total')
            ->groupBy('barang_id')
            ->orderByDesc('total')
            ->with('barang')
            ->first();

        $namaProdukTerlaris = $produkTerlaris
            ? ($produkTerlaris->barang->nama ?? 'Produk Dihapus') . ' (' . $produkTerlaris->total . ' terjual)'
            : '-';

        $transaksis = $transaksisRaw->map(function ($t) {
            $totalKotor = $t->details->sum(function ($d) {
                return ($d->barang->harga ?? 0) * $d->jumlah;
            });
            $totalDiskon = max(0, $totalKotor - $t->total_harga);

            return [
                'id' => 'TRX-' . str_pad($t->id, 5, '0', STR_PAD_LEFT),
                'tanggal' => Carbon::parse($t->tanggal_transaksi)->format('Y-m-d H:i'),
                'kasir' => $t->kasir->name ?? '-',
                'cabang' => $t->cabang->nama ?? '-',
                'metode_pembayaran' => strtoupper($t->metode_pembayaran ?? 'TUNAI'),
                'bayar' => (float) ($t->bayar ?? $t->total_harga),
                'kembali' => (float) ($t->kembali ?? 0),
                'total_kotor' => $totalKotor,
                'total_diskon' => $totalDiskon,
                'total' => $t->total_harga,
                'items' => $t->details
                    ->map(function ($d) {
                        $hargaDasar = (float) ($d->barang->harga ?? 0);
                        $subtotalKotor = $hargaDasar * $d->jumlah;
                        $diskon = max(0, $subtotalKotor - $d->subtotal);
                        $diskonText = $diskon > 0 ? ' (Diskon -Rp ' . number_format($diskon, 0, ',', '.') . ')' : '';
                        return ($d->barang->kategori->nama ?? '-') . ' - ' . ($d->barang->nama ?? '-') . ' x' . $d->jumlah . $diskonText;
                    })
                    ->implode(', '),
            ];
        });

        $komposisiQuery = DetailTransaksiKomposisi::whereHas('detailTransaksi.transaksi', function ($q) use ($cabang, $metodePembayaran, $start, $end) {
            if (!empty($cabang) && $cabang !== 'all') {
                $q->where('id_cabang', $cabang);
            }
            if (!empty($metodePembayaran) && $metodePembayaran !== 'all') {
                $q->where('metode_pembayaran', $metodePembayaran);
            }
            $q->whereBetween('tanggal_transaksi', [$start, $end]);
        })
        ->selectRaw('produk_produksi_id, SUM(jumlah) as total_pcs')
        ->groupBy('produk_produksi_id')
        ->with('produkProduksi.kategori');

        $laporanKomposisi = $komposisiQuery->get()->map(function ($item) {
            return [
                'nama' => $item->produkProduksi->nama ?? 'Produk Dihapus',
                'kategori' => $item->produkProduksi->kategori->nama ?? '-',
                'total_pcs' => $item->total_pcs,
            ];
        });

        $bahanTerbanyakObj = $laporanKomposisi->sortByDesc('total_pcs')->first();
        $bahanTerkonsumsiTerbanyak = ($bahanTerbanyakObj && ($bahanTerbanyakObj['total_pcs'] ?? 0) > 0) 
            ? $bahanTerbanyakObj['nama'] . ' (' . number_format($bahanTerbanyakObj['total_pcs'], 0, ',', '.') . ' pcs)' 
            : '-';

        $totalItemTerjual = DetailTransaksi::whereHas('transaksi', function ($q) use ($cabang, $metodePembayaran, $start, $end) {
            if (!empty($cabang) && $cabang !== 'all') {
                $q->where('id_cabang', $cabang);
            }
            if (!empty($metodePembayaran) && $metodePembayaran !== 'all') {
                $q->where('metode_pembayaran', $metodePembayaran);
            }
            $q->whereBetween('tanggal_transaksi', [$start, $end]);
        })->sum('jumlah');

        $namaCabang = 'Semua Cabang';
        if (!empty($cabang) && $cabang !== 'all') {
            $c = Cabang::find($cabang);
            if ($c) {
                $namaCabang = $c->nama;
            }
        }

        $pdf = Pdf::loadView('admin.laporanPdf', compact(
            'transaksis',
            'periode',
            'start',
            'end',
            'namaCabang',
            'metodePembayaran',
            'totalPenjualan',
            'totalTransaksi',
            'rataTransaksi',
            'totalTunaiPenjualan',
            'totalTunaiTransaksi',
            'totalQrisPenjualan',
            'totalQrisTransaksi',
            'namaProdukTerlaris',
            'bahanTerkonsumsiTerbanyak',
            'totalItemTerjual',
            'totalPotonganDiskon',
            'laporanKomposisi'
        ))->setPaper('a4', 'portrait');

        return $pdf->download('laporan_penjualan_owner_' . date('Ymd_His') . '.pdf');
    }
}
