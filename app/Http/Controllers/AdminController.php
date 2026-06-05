<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Cabang;
use App\Models\Barang;
use App\Models\Stok;
use App\Models\StokHistory;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Kategori;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $selectedCabang = $request->get('cabang');

        // 1. Total Penjualan (all-time)
        $totalPenjualanQuery = Transaksi::query();
        if ($selectedCabang && $selectedCabang !== 'all') {
            $totalPenjualanQuery->where('id_cabang', $selectedCabang);
        }
        $totalPenjualan = $totalPenjualanQuery->sum('total_harga');

        // 2. Persen Penjualan (Minggu ini vs Minggu lalu)
        $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $endOfWeek = Carbon::now()->endOfWeek(Carbon::SUNDAY);
        
        $salesThisWeekQuery = Transaksi::whereBetween('tanggal_transaksi', [$startOfWeek, $endOfWeek]);
        if ($selectedCabang && $selectedCabang !== 'all') {
            $salesThisWeekQuery->where('id_cabang', $selectedCabang);
        }
        $salesThisWeek = $salesThisWeekQuery->sum('total_harga');

        $startOfLastWeek = Carbon::now()->subWeek()->startOfWeek(Carbon::MONDAY);
        $endOfLastWeek = Carbon::now()->subWeek()->endOfWeek(Carbon::SUNDAY);
        
        $salesLastWeekQuery = Transaksi::whereBetween('tanggal_transaksi', [$startOfLastWeek, $endOfLastWeek]);
        if ($selectedCabang && $selectedCabang !== 'all') {
            $salesLastWeekQuery->where('id_cabang', $selectedCabang);
        }
        $salesLastWeek = $salesLastWeekQuery->sum('total_harga');

        if ($salesLastWeek > 0) {
            $persenPenjualan = (($salesThisWeek - $salesLastWeek) / $salesLastWeek) * 100;
        } else {
            $persenPenjualan = $salesThisWeek > 0 ? 100 : 0;
        }

        // 3. Jumlah Transaksi Bulan Ini
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();
        
        $transaksiBulanIniQuery = Transaksi::whereBetween('tanggal_transaksi', [$startOfMonth, $endOfMonth]);
        if ($selectedCabang && $selectedCabang !== 'all') {
            $transaksiBulanIniQuery->where('id_cabang', $selectedCabang);
        }
        $transaksiBulanIni = $transaksiBulanIniQuery->count();

        // 4. Total Barang Aktif (Tetap global)
        $totalBarang = Barang::count();

        // 5. Stok Hampir Habis (stok <= 5)
        $stokHampirHabisQuery = Stok::where('stok', '<=', 5);
        if ($selectedCabang && $selectedCabang !== 'all') {
            $stokHampirHabisQuery->where('cabang_id', $selectedCabang);
        }
        $stokHampirHabis = $stokHampirHabisQuery->count();

        // 6. Grafik 7 Hari Terakhir (rolling 7 hari)
        $chartLabels7 = [];
        $chartData7 = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels7[] = $date->format('d/m');
            
            $salesQuery = Transaksi::whereDate('tanggal_transaksi', $date);
            if ($selectedCabang && $selectedCabang !== 'all') {
                $salesQuery->where('id_cabang', $selectedCabang);
            }
            $sales = $salesQuery->sum('total_harga');
            $chartData7[] = (int) $sales;
        }

        // 7. Grafik Bulan Ini (day-by-day)
        $chartLabelsMonth = [];
        $chartDataMonth = [];
        $daysInMonth = Carbon::today()->daysInMonth;
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $date = Carbon::today()->startOfMonth()->addDays($i - 1);
            $chartLabelsMonth[] = $date->format('j');
            
            $salesQuery = Transaksi::whereDate('tanggal_transaksi', $date);
            if ($selectedCabang && $selectedCabang !== 'all') {
                $salesQuery->where('id_cabang', $selectedCabang);
            }
            $sales = $salesQuery->sum('total_harga');
            $chartDataMonth[] = (int) $sales;
        }

        // 8. Transaksi Terbaru (limit 5)
        $transaksiTerbaruQuery = Transaksi::with(['kasir', 'cabang']);
        if ($selectedCabang && $selectedCabang !== 'all') {
            $transaksiTerbaruQuery->where('id_cabang', $selectedCabang);
        }
        $transaksiTerbaru = $transaksiTerbaruQuery->latest('tanggal_transaksi')
            ->limit(5)
            ->get();

        // 9. Stok Barang Kritis (stok <= 5, limit 5)
        $stokKritisQuery = Stok::with(['barang.kategori', 'cabang'])->where('stok', '<=', 5);
        if ($selectedCabang && $selectedCabang !== 'all') {
            $stokKritisQuery->where('cabang_id', $selectedCabang);
        }
        $stokKritis = $stokKritisQuery->orderBy('stok', 'asc')
            ->limit(5)
            ->get();

        // 10. Cabang Aktif
        $cabangs = Cabang::withCount(['users', 'transaksis'])->get();

        return view('admin.dashboard', compact(
            'totalPenjualan',
            'persenPenjualan',
            'transaksiBulanIni',
            'totalBarang',
            'stokHampirHabis',
            'chartLabels7',
            'chartData7',
            'chartLabelsMonth',
            'chartDataMonth',
            'transaksiTerbaru',
            'stokKritis',
            'cabangs'
        ));
    }

    public function barang(Request $request)
    {
        $query = Barang::with('kategori');

        // 🔍 SEARCH
        if ($request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        // 🔥 FILTER KATEGORI
        if ($request->kategori && $request->kategori != 'all') {
            $query->where('kategori_id', $request->kategori);
        }

        // 📊 Statistik
        $totalBarang = Barang::count();
        $totalKategori = Kategori::count();
        $minHarga = Barang::min('harga') ?? 0;
        $maxHarga = Barang::max('harga') ?? 0;

        // 📄 Data
        $barangs = $query->latest()->paginate(10);

        // 🔥 PERTAHANKAN QUERY
        $barangs->appends($request->all());

        $kategoris = Kategori::all();

        return view('admin.kelolaBarang', compact('barangs', 'totalBarang', 'totalKategori', 'minHarga', 'maxHarga', 'kategoris'));
    }

    public function cabang(Request $request)
    {
        $query = Cabang::query();

        // 🔍 SEARCH
        if ($request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        // 📊 Data untuk statistik
        $totalCabang = Cabang::count();

        // 📄 Data dengan pagination (6 per halaman untuk card grid)
        $cabangs = $query->latest()->paginate(6);

        // Pertahankan search query di pagination
        if ($request->search) {
            $cabangs->appends(['search' => $request->search]);
        }

        return view('admin.kelolaCabang', compact('cabangs', 'totalCabang'));
    }

    public function pengguna(Request $request)
    {
        $query = User::with('cabang');

        // 🔍 SEARCH
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')->orWhere('username', 'like', '%' . $request->search . '%');
            });
        }

        // 🎯 FILTER ROLE
        if ($request->role && $request->role != 'all') {
            $query->where('role', $request->role);
        }

        // 🏢 FILTER CABANG
        if ($request->cabang && $request->cabang != 'all') {
            $query->where('cabang_id', $request->cabang);
        }

        // 📊 Data untuk statistik
        $totalUsers = User::count();
        $totalAdmin = User::where('role', 'admin')->count();
        $totalKasir = User::where('role', 'kasir')->count();

        // 📄 Data dengan pagination (10 per halaman)
        $users = $query->latest()->paginate(10);

        // Pertahankan filter di pagination
        if ($request->search) {
            $users->appends(['search' => $request->search]);
        }
        if ($request->role && $request->role != 'all') {
            $users->appends(['role' => $request->role]);
        }
        if ($request->cabang && $request->cabang != 'all') {
            $users->appends(['cabang' => $request->cabang]);
        }

        $cabangs = Cabang::all();

        return view('admin.kelolaPengguna', compact('users', 'cabangs', 'totalUsers', 'totalAdmin', 'totalKasir'));
    }

    public function stok(Request $request)
    {
        // =========================
        // 🔍 BARANG (SEARCH)
        // =========================
        $barangQuery = Barang::with('kategori');

        if ($request->search) {
            $barangQuery->where('nama', 'like', '%' . $request->search . '%');
        }

        if ($request->kategori && $request->kategori != 'all') {
            $barangQuery->where('kategori_id', $request->kategori);
        }

        $barangs = $barangQuery->get();
        $cabangs = Cabang::all();
        $kategoris = Kategori::all();

        // =========================
        // 📦 GENERATE STOK (BARANG × CABANG)
        // =========================
        $data = [];

        foreach ($barangs as $barang) {
            foreach ($cabangs as $cabang) {
                // 🏪 FILTER CABANG
                if ($request->cabang && $request->cabang != 'all' && $request->cabang != $cabang->id) {
                    continue;
                }

                $stok = Stok::where('barang_id', $barang->id)->where('cabang_id', $cabang->id)->first();

                $jumlah = $stok->stok ?? 0;
                $isNew = $stok ? false : true;

                // ⚠️ FILTER STATUS
                if ($request->status == 'aman' && $jumlah <= 5) {
                    continue;
                }
                if ($request->status == 'menipis' && $jumlah > 5) {
                    continue;
                }

                $data[] = (object) [
                    'id' => $stok->id ?? null,
                    'barang_id' => $barang->id,
                    'cabang_id' => $cabang->id,
                    'barang' => $barang,
                    'cabang' => $cabang,
                    'stok' => $jumlah,
                    'is_new' => $isNew,
                ];
            }
        }

        // =========================
        // 📦 PAGINATE STOK
        // =========================
        $currentPage = LengthAwarePaginator::resolveCurrentPage('page');
        $perPage = 10;
        $currentItems = array_slice($data, ($currentPage - 1) * $perPage, $perPage);
        $paginatedStoks = new LengthAwarePaginator($currentItems, count($data), $perPage, $currentPage, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
            'pageName' => 'page',
        ]);

        // Pertahankan query parameter lain di pagination
        $paginatedStoks->appends($request->except('page'));

        // =========================
        // 📜 RIWAYAT (FILTER BARU 🔥 & PAGINATED)
        // =========================
        $historyQuery = StokHistory::with(['barang.kategori', 'cabang', 'user']);

        // 🔍 SEARCH BARANG
        if ($request->h_search) {
            $historyQuery->whereHas('barang', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->h_search . '%');
            });
        }

        // 🏪 FILTER CABANG
        if ($request->h_cabang && $request->h_cabang != 'all') {
            $historyQuery->where('cabang_id', $request->h_cabang);
        }

        // 🔄 FILTER AKSI
        if ($request->h_aksi && $request->h_aksi != 'all') {
            $historyQuery->where('aksi', $request->h_aksi);
        }

        if ($request->h_kategori && $request->h_kategori != 'all') {
            $historyQuery->whereHas('barang', function ($q) use ($request) {
                $q->where('kategori_id', $request->h_kategori);
            });
        }

        // Paginate histories with distinct pageName parameter so it doesn't collide with stock list page number
        $histories = $historyQuery->latest()->paginate(15, ['*'], 'page_history');
        $histories->appends($request->except('page_history'));

        // =========================
        // 📊 STATISTIK
        // =========================
        $totalBarang = Barang::count();
        $stokAman = Stok::where('stok', '>', 5)->count();
        $stokMenipis = Stok::where('stok', '<=', 5)->count();

        return view('admin.kelolaStok', [
            'stoks' => $paginatedStoks,
            'barangs' => $barangs,
            'cabangs' => $cabangs,
            'histories' => $histories,
            'kategoris' => $kategoris,
            'totalBarang' => $totalBarang,
            'stokAman' => $stokAman,
            'stokMenipis' => $stokMenipis,
        ]);
    }
    public function laporan(Request $request)
    {
        $query = Transaksi::with(['kasir', 'cabang', 'details.barang.kategori']);

        // ======================
        // PARAMETER
        // ======================
        $periode = $request->get('periode', 'minggu');
        $cabang = $request->get('cabang');

        $now = Carbon::now();

        // ======================
        // FILTER CABANG
        // ======================
        if (!empty($cabang) && $cabang !== 'all') {
            $query->where('id_cabang', $cabang);
        }

        // ======================
        // FILTER PERIODE
        // ======================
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

                    // 🔥 fix jika kebalik
                    if ($start > $end) {
                        [$start, $end] = [$end, $start];
                    }
                } else {
                    // fallback aman
                    $start = $now->copy()->startOfWeek(Carbon::MONDAY);
                    $end = $now->copy()->endOfWeek(Carbon::SUNDAY);
                }
                break;

            default:
                $start = $now->copy()->startOfWeek(Carbon::MONDAY);
                $end = $now->copy()->endOfWeek(Carbon::SUNDAY);
                break;
        }

        // ======================
        // APPLY FILTER
        // ======================
        $query->whereBetween('tanggal_transaksi', [$start, $end]);

        // ======================
        // AMBIL DATA
        // ======================
        $transaksisRaw = $query->latest()->get();

        // ======================
        // STATISTIK
        // ======================
        $totalPenjualan = $transaksisRaw->sum('total_harga');
        $totalTransaksi = $transaksisRaw->count();
        $rataTransaksi = $totalTransaksi ? $totalPenjualan / $totalTransaksi : 0;

        // ======================
        // PRODUK TERLARIS (SINKRON)
        // ======================
        $produkTerlaris = DetailTransaksi::whereHas('transaksi', function ($q) use ($cabang, $start, $end) {
            if (!empty($cabang) && $cabang !== 'all') {
                $q->where('id_cabang', $cabang);
            }

            $q->whereBetween('tanggal_transaksi', [$start, $end]);
        })
            ->selectRaw('barang_id, SUM(jumlah) as total')
            ->groupBy('barang_id')
            ->orderByDesc('total')
            ->with('barang.kategori')
            ->first();

        $namaProdukTerlaris = $produkTerlaris ? ($produkTerlaris->barang->kategori->nama ?? '-') . ' - ' . ($produkTerlaris->barang->nama ?? '-') : '-';

        // ======================
        // 🔥 TRANSFORM DATA (UNTUK FRONTEND)
        // ======================
        $transaksis = $transaksisRaw->map(function ($t) {
            return [
                'id' => 'TRX-' . str_pad($t->id, 5, '0', STR_PAD_LEFT),
                'tanggal' => Carbon::parse($t->tanggal_transaksi)->format('Y-m-d H:i'),
                'kasir' => $t->kasir->name ?? '-',
                'cabang' => $t->cabang->nama ?? '-',
                'cabang_id' => $t->id_cabang,
                'total' => $t->total_harga,

                // 🔥 DETAIL UNTUK MODAL
                'items_detail' => $t->details->map(function ($d) {
                    $harga = $d->jumlah > 0 ? $d->subtotal / $d->jumlah : 0;

                    return [
                        'nama' => ($d->barang->kategori->nama ?? '-') . ' - ' . ($d->barang->nama ?? '-'),
                        'jumlah' => $d->jumlah,
                        'harga' => $harga,
                        'subtotal' => $d->subtotal,
                    ];
                }),

                // 🔥 UNTUK TABLE
                'items' => $t->details
                    ->map(function ($d) {
                        return ($d->barang->kategori->nama ?? '-') . ' - ' . ($d->barang->nama ?? '-') . ' x' . $d->jumlah;
                    })
                    ->implode(', '),
            ];
        });

        $totalItemTerjual = $transaksisRaw->sum(function ($t) {
            return $t->details->sum('jumlah');
        });

        // ======================
        // CABANG
        // ======================
        $cabangs = Cabang::all();

        return view('admin.laporanPenjualan', [
            'transaksis' => $transaksis, // 🔥 sudah siap pakai JS
            'cabangs' => $cabangs,
            'totalPenjualan' => $totalPenjualan,
            'totalTransaksi' => $totalTransaksi,
            'rataTransaksi' => $rataTransaksi,
            'produkTerlaris' => $namaProdukTerlaris,
            'totalItemTerjual' => $totalItemTerjual,
        ]);
    }

    public function exportCsv(Request $request)
    {
        $query = Transaksi::with(['kasir', 'cabang', 'details.barang']);

        $periode = $request->get('periode', 'minggu');
        $cabang = $request->get('cabang');

        $now = Carbon::now();

        // ======================
        // FILTER CABANG
        // ======================
        if ($cabang && $cabang !== 'all') {
            $query->where('id_cabang', $cabang);
        }

        // ======================
        // FILTER PERIODE
        // ======================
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

        // ======================
        // STREAM CSV
        // ======================
        $response = new StreamedResponse(function () use ($transaksis) {
            $handle = fopen('php://output', 'w');

            // HEADER CSV
            fputcsv($handle, ['ID Transaksi', 'Tanggal', 'Kasir', 'Cabang', 'Total', 'Item']);

            // DATA
            foreach ($transaksis as $t) {
                $items = $t->details
                    ->map(function ($d) {
                        return ($d->barang->nama ?? '-') . ' x' . $d->jumlah;
                    })
                    ->implode(', ');

                fputcsv($handle, ['TRX-' . str_pad($t->id, 5, '0', STR_PAD_LEFT), Carbon::parse($t->tanggal_transaksi)->format('Y-m-d H:i'), $t->kasir->name ?? '-', $t->cabang->nama ?? '-', $t->total_harga, $items]);
            }

            fclose($handle);
        });

        $filename = 'laporan_penjualan_' . now()->format('Ymd_His') . '.csv';

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', "attachment; filename={$filename}");

        return $response;
    }

    public function storeUser(Request $request)
    {
        // validasi
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username,',
            'role' => 'required',
            'password' => 'nullable|min:3',
            'cabang_id' => 'nullable|exists:cabangs,id',
        ]);
        // simpan ke database
        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => strtolower($request->role),
            'cabang_id' => $request->cabang_id,
        ]);

        return redirect()->back()->with('success', 'Pengguna berhasil ditambahkan');
    }

    public function updateUser(Request $request)
    {
        $user = User::findOrFail($request->id);

        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username,' . $user->id,
            'role' => 'required',
            'password' => 'nullable|min:3',
            'cabang_id' => 'nullable|exists:cabangs,id',
        ]);

        $user->update([
            'name' => $request->name,
            'username' => $request->username,
            'role' => strtolower($request->role),
            'cabang_id' => $request->cabang_id, // 🔥 WAJIB
            'password' => $request->password ? Hash::make($request->password) : $user->password,
        ]);

        return back()->with('success', 'Pengguna berhasil diupdate');
    }

    public function storeCabang(Request $request)
    {
        $request->validate([
            'nama' => 'required',
        ]);

        Cabang::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
        ]);

        return back()->with('success', 'Cabang berhasil ditambahkan');
    }

    public function updateCabang(Request $request)
    {
        $cabang = Cabang::findOrFail($request->id);

        $request->validate([
            'nama' => 'required',
        ]);

        $cabang->update([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
        ]);

        return back()->with('success', 'Cabang berhasil diupdate');
    }

    public function storeBarang(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
            'kategori_id' => 'required|exists:kategoris,id',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('barang', 'public');
        }

        Barang::create([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'gambar' => $gambar,
            'kategori_id' => $request->kategori_id,
        ]);

        return back()->with('success', 'Barang berhasil ditambahkan');
    }
    public function updateBarang(Request $request)
    {
        $barang = Barang::findOrFail($request->id);

        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
            'kategori_id' => 'required|exists:kategoris,id',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // =========================
        // CEK ADA GAMBAR BARU
        // =========================
        if ($request->hasFile('gambar')) {
            // 🔥 HAPUS GAMBAR LAMA
            if ($barang->gambar && Storage::disk('public')->exists($barang->gambar)) {
                Storage::disk('public')->delete($barang->gambar);
            }

            // 🔥 SIMPAN GAMBAR BARU
            $gambar = $request->file('gambar')->store('barang', 'public');
            $barang->gambar = $gambar;
        }

        // =========================
        // UPDATE DATA
        // =========================
        $barang->update([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'kategori_id' => $request->kategori_id,
        ]);

        return back()->with('success', 'Barang berhasil diupdate');
    }

    public function storeStok(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'cabang_id' => 'required|exists:cabangs,id',
            'stok' => 'required|integer|min:0',
        ]);

        // ambil data stok lama atau buat baru
        $stok = Stok::firstOrNew([
            'barang_id' => $request->barang_id,
            'cabang_id' => $request->cabang_id,
        ]);

        $stokSebelum = $stok->stok ?? 0;
        $stokSesudah = $request->stok;

        // =========================
        // DETEKSI AKSI
        // =========================
        if ($stokSesudah > $stokSebelum) {
            $aksi = 'masuk';
            $jumlah = $stokSesudah - $stokSebelum;
        } elseif ($stokSesudah < $stokSebelum) {
            $aksi = 'keluar';
            $jumlah = $stokSebelum - $stokSesudah;
        } else {
            $aksi = 'set';
            $jumlah = 0;
        }

        // =========================
        // SIMPAN STOK
        // =========================
        $stok->stok = $stokSesudah;
        $stok->save();

        // =========================
        // SIMPAN RIWAYAT
        // =========================
        StokHistory::create([
            'barang_id' => $request->barang_id,
            'cabang_id' => $request->cabang_id,
            'user_id' => session('user_id'), // dari login kamu
            'aksi' => $aksi,
            'jumlah' => $jumlah,
            'stok_sebelum' => $stokSebelum,
            'stok_sesudah' => $stokSesudah,
        ]);

        return back()->with('success', 'Stok berhasil diupdate');
    }

    public function storeKategori(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100|unique:kategoris,nama',
        ]);

        Kategori::create([
            'nama' => $request->nama,
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus');
    }

    public function deleteCabang($id)
    {
        $cabang = Cabang::findOrFail($id);

        if ($cabang->users()->count() > 0) {
            return back()->with('error', 'Cabang masih digunakan oleh user');
        }

        $cabang->delete();

        return back()->with('success', 'Cabang berhasil dihapus');
    }

    public function deleteBarang($id)
    {
        $barang = Barang::findOrFail($id);

        // 🔥 HAPUS GAMBAR DARI STORAGE
        if ($barang->gambar && Storage::disk('public')->exists($barang->gambar)) {
            Storage::disk('public')->delete($barang->gambar);
        }

        // 🔥 HAPUS DATA
        $barang->delete();

        return back()->with('success', 'Barang berhasil dihapus');
    }

    public function deleteKategori($id)
    {
        $kategori = Kategori::findOrFail($id);

        // 🔥 CEK APAKAH MASIH DIPAKAI BARANG
        if (Barang::where('kategori_id', $id)->exists()) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh barang');
        }

        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus');
    }

    public function clearHistory()
    {
        StokHistory::truncate();
        return back()->with('success', 'Riwayat berhasil dihapus');
    }
}
