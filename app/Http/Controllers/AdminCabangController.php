<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProdukProduksi;
use App\Models\Stok;
use App\Models\RequestStok;
use App\Models\RequestStokDetail;
use App\Models\RequestStokHistory;
use App\Models\StokHistory;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\DetailTransaksiKomposisi;
use App\Models\Cabang;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Fpdf\Fpdf;

class AdminCabangController extends Controller
{
    private function checkAccess()
    {
        if (session('role') !== 'admin_cabang') {
            abort(403, 'Akses tidak diizinkan. Halaman ini khusus Admin Cabang.');
        }
    }

    // Tampilan Stok Bahan Baku Cabang
    public function stok()
    {
        $this->checkAccess();
        $cabangId = session('cabang_id');
        $cabangNama = session('cabang_nama');

        $bahanBakus = ProdukProduksi::with(['stoks' => function ($q) use ($cabangId) {
            $q->where('cabang_id', $cabangId);
        }])->orderBy('nama', 'asc')->get();

        return view('adminCabang.stok', compact('bahanBakus', 'cabangNama'));
    }

    // Tampilan Permintaan Restok Cabang
    public function requestStok()
    {
        $this->checkAccess();
        $cabangId = session('cabang_id');

        $requests = RequestStok::with(['user', 'details.produkProduksi', 'histories.user'])
            ->where('cabang_id', $cabangId)
            ->orderBy('id', 'desc')
            ->get();

        $bahanBakus = ProdukProduksi::orderBy('nama', 'asc')->get();

        return view('adminCabang.requestStok', compact('requests', 'bahanBakus'));
    }

    // Simpan Request Stok Baru
    public function storeRequestStok(Request $request)
    {
        $this->checkAccess();
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.produk_produksi_id' => 'required|exists:produk_produksis,id',
            'items.*.jumlah' => 'required|numeric|min:0.01',
        ]);

        $cabangId = session('cabang_id');
        $userId = session('user_id');

        DB::transaction(function () use ($request, $cabangId, $userId) {
            $kode = 'REQ-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

            $reqStok = RequestStok::create([
                'kode_request' => $kode,
                'cabang_id' => $cabangId,
                'user_id' => $userId,
                'status' => 'menunggu',
                'catatan' => $request->catatan,
            ]);

            foreach ($request->items as $item) {
                $jumlah = (float) $item['jumlah'];
                RequestStokDetail::create([
                    'request_stok_id' => $reqStok->id,
                    'produk_produksi_id' => $item['produk_produksi_id'],
                    'jumlah_diminta' => $jumlah,
                    'jumlah_disetujui' => $jumlah,
                ]);
            }

            RequestStokHistory::create([
                'request_stok_id' => $reqStok->id,
                'user_id' => $userId,
                'aksi' => 'Dibuat',
                'keterangan' => 'Permintaan stok dibuat oleh Admin Cabang (' . session('name') . ')',
            ]);
        });

        return back()->with('success', 'Permintaan restok berhasil dikirim ke Admin Utama! 🚀');
    }

    // Konfirmasi Barang Sudah Sampai di Cabang
    public function konfirmasiDiterima($id)
    {
        $this->checkAccess();
        $cabangId = session('cabang_id');
        $userId = session('user_id');

        $reqStok = RequestStok::with('details')->findOrFail($id);

        if ($reqStok->cabang_id != $cabangId) {
            return back()->withErrors(['error' => 'Anda tidak memiliki akses ke request cabang lain.']);
        }

        if ($reqStok->status !== 'dikirim') {
            return back()->withErrors(['error' => 'Hanya request dengan status "Dikirim" yang dapat dikonfirmasi penerimaannya.']);
        }

        DB::transaction(function () use ($reqStok, $cabangId, $userId) {
            $reqStok->update(['status' => 'selesai']);

            foreach ($reqStok->details as $detail) {
                $stok = Stok::firstOrCreate(
                    ['produk_produksi_id' => $detail->produk_produksi_id, 'cabang_id' => $cabangId],
                    ['stok' => 0]
                );

                $stokSebelum = $stok->stok;
                $stok->stok += $detail->jumlah_disetujui;
                $stok->save();

                StokHistory::create([
                    'produk_produksi_id' => $detail->produk_produksi_id,
                    'cabang_id' => $cabangId,
                    'user_id' => $userId,
                    'aksi' => 'masuk',
                    'jumlah' => $detail->jumlah_disetujui,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stok->stok,
                    'keterangan' => 'Permintaan Restok Selesai (REQ #' . $reqStok->kode_request . ')',
                ]);
            }

            RequestStokHistory::create([
                'request_stok_id' => $reqStok->id,
                'user_id' => $userId,
                'aksi' => 'Diterima',
                'keterangan' => 'Barang telah diterima & dikonfirmasi oleh Admin Cabang (' . session('name') . ')',
            ]);
        });

        return back()->with('success', 'Barang berhasil dikonfirmasi diterima! Stok cabang Anda telah otomatis bertambah. 🎉');
    }

    // ==========================================
    // 📊 LAPORAN PENJUALAN CABANG (SAMA DENGAN ADMIN UTAMA)
    // ==========================================
    public function laporan(Request $request)
    {
        $this->checkAccess();
        $cabangId = session('cabang_id');

        $query = Transaksi::with(['kasir', 'cabang', 'details.barang.kategori'])
            ->where('id_cabang', $cabangId);

        // PARAMETER
        $periode = $request->get('periode', 'minggu');
        $metodePembayaran = $request->get('metode_pembayaran', 'all');

        $now = Carbon::now();

        // FILTER METODE PEMBAYARAN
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
        $produkTerlaris = DetailTransaksi::whereHas('transaksi', function ($q) use ($cabangId, $metodePembayaran, $start, $end) {
            $q->where('id_cabang', $cabangId);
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

        // TRANSFORM DATA FOR FRONTEND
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

        // LAPORAN PENGGUNAAN BAHAN
        $komposisiQuery = DetailTransaksiKomposisi::whereHas('detailTransaksi.transaksi', function ($q) use ($cabangId, $metodePembayaran, $start, $end) {
            $q->where('id_cabang', $cabangId);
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

        $cabangs = Cabang::where('id', $cabangId)->get();

        return view('adminCabang.laporan', [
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
            'cabangId' => $cabangId,
        ]);
    }

    // Export CSV untuk Admin Cabang
    public function exportCsv(Request $request)
    {
        $this->checkAccess();
        $cabangId = session('cabang_id');

        $query = Transaksi::with(['kasir', 'cabang', 'details.barang'])
            ->where('id_cabang', $cabangId);

        $periode = $request->get('periode', 'minggu');
        $metodePembayaran = $request->get('metode_pembayaran', 'all');

        $now = Carbon::now();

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

        $laporanKomposisi = DetailTransaksiKomposisi::whereHas('detailTransaksi.transaksi', function ($q) use ($cabangId, $metodePembayaran, $start, $end) {
            $q->where('id_cabang', $cabangId);
            if ($metodePembayaran && $metodePembayaran !== 'all') {
                $q->where('metode_pembayaran', $metodePembayaran);
            }
            $q->whereBetween('tanggal_transaksi', [$start, $end]);
        })
        ->selectRaw('produk_produksi_id, SUM(jumlah) as total_pcs')
        ->groupBy('produk_produksi_id')
        ->with('produkProduksi.kategori')
        ->get();

        $cabangModel = Cabang::find($cabangId);
        $namaCabangStr = $cabangModel->nama ?? 'Cabang';

        $response = new StreamedResponse(function () use ($transaksis, $laporanKomposisi, $periode, $start, $end, $namaCabangStr) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['LAPORAN REKAP PENJUALAN & BAHAN - ' . strtoupper($namaCabangStr)]);
            fputcsv($handle, ['Periode', ucfirst($periode) . ' (' . $start->format('d/m/Y') . ' - ' . $end->format('d/m/Y') . ')']);
            fputcsv($handle, ['Tanggal Cetak', now()->format('d/m/Y H:i')]);
            fputcsv($handle, []);

            fputcsv($handle, ['REKAP TRANSAKSI PENJUALAN']);
            fputcsv($handle, [
                'ID Transaksi',
                'Tanggal',
                'Kasir',
                'Cabang',
                'Metode Pembayaran',
                'Subtotal Kotor',
                'Total Diskon',
                'Total Akhir',
                'Bayar',
                'Kembalian',
                'Detail Produk Terjual'
            ]);

            foreach ($transaksis as $t) {
                $items = $t->details->map(function ($d) {
                    return ($d->barang->nama ?? '-') . ' x' . $d->jumlah . ' (@Rp ' . number_format($d->barang->harga ?? 0, 0, ',', '.') . ')';
                })->implode(' | ');

                $totalKotor = $t->details->sum(function ($d) {
                    return ($d->barang->harga ?? 0) * $d->jumlah;
                });
                $totalDiskon = max(0, $totalKotor - $t->total_harga);

                fputcsv($handle, [
                    'TRX-' . str_pad($t->id, 5, '0', STR_PAD_LEFT),
                    Carbon::parse($t->tanggal_transaksi)->format('d/m/Y H:i'),
                    $t->kasir->name ?? '-',
                    $t->cabang->nama ?? '-',
                    strtoupper($t->metode_pembayaran ?? 'TUNAI'),
                    $totalKotor,
                    $totalDiskon,
                    $t->total_harga,
                    (float) ($t->bayar ?? $t->total_harga),
                    (float) ($t->kembali ?? 0),
                    $items
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, []);

            fputcsv($handle, ['LAPORAN PENGGUNAAN BAHAN (PRODUK PRODUKSI)']);
            fputcsv($handle, ['Nama Bahan', 'Kategori', 'Total Terpakai (pcs)']);

            foreach ($laporanKomposisi as $k) {
                fputcsv($handle, [
                    $k->produkProduksi->nama ?? '-',
                    $k->produkProduksi->kategori->nama ?? '-',
                    $k->total_pcs . ' pcs'
                ]);
            }

            fclose($handle);
        });

        $filename = 'laporan_cabang_' . $cabangId . '_' . now()->format('Ymd_His') . '.csv';

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', "attachment; filename={$filename}");

        return $response;
    }

    // Export PDF untuk Admin Cabang
    public function exportPdf(Request $request)
    {
        $this->checkAccess();
        $cabangId = session('cabang_id');

        $query = Transaksi::with(['kasir', 'cabang', 'details.barang.kategori'])
            ->where('id_cabang', $cabangId);

        $periode = $request->get('periode', 'minggu');
        $metodePembayaran = $request->get('metode_pembayaran', 'all');

        $now = Carbon::now();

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

        $totalPenjualan = $transaksisRaw->sum('total_harga');
        $totalTransaksi = $transaksisRaw->count();
        $rataTransaksi = $totalTransaksi ? $totalPenjualan / $totalTransaksi : 0;

        $totalTunaiPenjualan = $transaksisRaw->where('metode_pembayaran', 'tunai')->sum('total_harga');
        $totalTunaiTransaksi = $transaksisRaw->where('metode_pembayaran', 'tunai')->count();
        $totalQrisPenjualan = $transaksisRaw->where('metode_pembayaran', 'qris')->sum('total_harga');
        $totalQrisTransaksi = $transaksisRaw->where('metode_pembayaran', 'qris')->count();

        $produkTerlaris = DetailTransaksi::whereHas('transaksi', function ($q) use ($cabangId, $metodePembayaran, $start, $end) {
            $q->where('id_cabang', $cabangId);
            if ($metodePembayaran && $metodePembayaran !== 'all') {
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

        $totalPotonganDiskon = 0;
        $transaksis = $transaksisRaw->map(function ($t) use (&$totalPotonganDiskon) {
            $totalKotor = $t->details->sum(function ($d) {
                return ($d->barang->harga ?? 0) * $d->jumlah;
            });
            $diskon = max(0, $totalKotor - $t->total_harga);
            $totalPotonganDiskon += $diskon;

            return [
                'id' => 'TRX-' . str_pad($t->id, 5, '0', STR_PAD_LEFT),
                'tanggal' => Carbon::parse($t->tanggal_transaksi)->format('Y-m-d H:i'),
                'kasir' => $t->kasir->name ?? '-',
                'cabang' => $t->cabang->nama ?? '-',
                'metode_pembayaran' => strtoupper($t->metode_pembayaran ?? 'TUNAI'),
                'bayar' => (float) ($t->bayar ?? $t->total_harga),
                'kembali' => (float) ($t->kembali ?? 0),
                'total_kotor' => $totalKotor,
                'total_diskon' => $diskon,
                'total' => $t->total_harga,
                'items' => $t->details
                    ->map(function ($d) {
                        return ($d->barang->nama ?? '-') . ' x' . $d->jumlah;
                    })
                    ->implode(', '),
            ];
        });

        $komposisiQuery = DetailTransaksiKomposisi::whereHas('detailTransaksi.transaksi', function ($q) use ($cabangId, $metodePembayaran, $start, $end) {
            $q->where('id_cabang', $cabangId);
            if ($metodePembayaran && $metodePembayaran !== 'all') {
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

        $totalItemTerjual = DetailTransaksi::whereHas('transaksi', function ($q) use ($cabangId, $metodePembayaran, $start, $end) {
            $q->where('id_cabang', $cabangId);
            if ($metodePembayaran && $metodePembayaran !== 'all') {
                $q->where('metode_pembayaran', $metodePembayaran);
            }
            $q->whereBetween('tanggal_transaksi', [$start, $end]);
        })->sum('jumlah');

        $cabangModel = Cabang::find($cabangId);
        $namaCabang = $cabangModel->nama ?? 'Cabang';

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.laporanPdf', compact(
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

        return $pdf->download('laporan_penjualan_cabang_' . $cabangId . '_' . date('Ymd_His') . '.pdf');
    }
}
