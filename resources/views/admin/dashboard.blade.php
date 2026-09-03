@extends('layouts.app')

@section('title', 'Dashboard Admin · Ini Jajans')

@section('content')
    <!-- Header & Filter -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl md:text-3xl font-extrabold text-gray-800 flex items-center gap-2">
                Halo, {{ session('name') ?? 'Admin' }}! 👋
            </h2>
            <p class="text-sm text-gray-500 font-medium">Ringkasan performa penjualan, stok bahan baku, & operasional cabang real-time.</p>
        </div>
        
        <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <!-- Filter Cabang -->
            <div class="bg-white/80 backdrop-blur-md rounded-2xl px-4 py-2 flex items-center gap-2 shadow-xs border border-white/60 w-full sm:w-auto">
                <i class="fas fa-store text-[#E63946]"></i>
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Cabang:</span>
                <select onchange="window.location.href='/admin?cabang=' + this.value" class="bg-transparent text-sm font-bold text-gray-800 focus:outline-none cursor-pointer pr-1">
                    <option value="all" {{ request('cabang') == 'all' || !request('cabang') ? 'selected' : '' }}>Semua Cabang</option>
                    @foreach ($cabangs as $cab)
                        <option value="{{ $cab->id }}" {{ request('cabang') == $cab->id ? 'selected' : '' }}>{{ $cab->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- PENDING RESTOK REQUEST ALERT BANNER (High Priority Alert) -->
    @if ($pendingRestokCount > 0)
        <div class="mb-6 bg-gradient-to-r from-red-500 via-rose-500 to-[#E63946] text-white p-4 rounded-2xl shadow-md flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 animate-fade-in">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center text-white shrink-0 animate-bounce">
                    <i class="fas fa-bell text-xl"></i>
                </div>
                <div>
                    <h4 class="font-extrabold text-base leading-tight">Perhatian Admin Utama!</h4>
                    <p class="text-xs text-white/90 font-medium">Terdapat <b>{{ $pendingRestokCount }}</b> pengajuan Permintaan Restok dari Admin Cabang yang perlu ditindaklanjuti.</p>
                </div>
            </div>
            <a href="/admin/permintaan-restok" class="px-4 py-2 bg-white text-[#E63946] hover:bg-red-50 font-bold rounded-xl text-xs transition shadow-sm whitespace-nowrap active:scale-95 touch-target flex items-center gap-1.5 self-end sm:self-auto">
                <i class="fas fa-[#E63946] fa-truck-loading"></i> Tinjau Permintaan Restok
            </a>
        </div>
    @endif

    <!-- 5 Utama Kartu Ringkasan Finansial & Operasional -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4 mb-6">
        <!-- 1. Total Omzet -->
        <div class="glass-card p-4 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Total Penjualan</p>
                <p class="text-xl sm:text-2xl font-black text-gray-800">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</p>
                @if ($persenPenjualan >= 0)
                    <span class="text-[11px] text-emerald-600 font-bold"><i class="fas fa-arrow-up"></i> +{{ number_format($persenPenjualan, 1) }}% vs minggu lalu</span>
                @else
                    <span class="text-[11px] text-red-500 font-bold"><i class="fas fa-arrow-down"></i> {{ number_format($persenPenjualan, 1) }}% vs minggu lalu</span>
                @endif
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#E63946]/10 flex items-center justify-center shrink-0">
                <i class="fas fa-[#E63946] fa-chart-line text-xl"></i>
            </div>
        </div>

        <!-- 2. Omzet Hari Ini -->
        <div class="glass-card p-4 flex items-center justify-between hover:shadow-md transition border-l-4 border-l-amber-500">
            <div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Penjualan Hari Ini</p>
                <p class="text-xl sm:text-2xl font-black text-amber-700">Rp {{ number_format($penjualanHariIni, 0, ',', '.') }}</p>
                <span class="text-[11px] text-gray-500 font-semibold"><i class="fas fa-receipt mr-1"></i>{{ $transaksiHariIni }} Transaksi Hari Ini</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-amber-100 flex items-center justify-center shrink-0">
                <i class="fas fa-calendar-day text-xl text-amber-600"></i>
            </div>
        </div>

        <!-- 3. Tunai vs QRIS -->
        <div class="glass-card p-4 flex items-center justify-between hover:shadow-md transition border-l-4 border-l-emerald-500">
            <div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Tunai vs QRIS</p>
                <p class="text-base font-extrabold text-emerald-700">💵 Rp {{ number_format($penjualanTunaiTotal, 0, ',', '.') }}</p>
                <p class="text-xs font-bold text-blue-700">📱 Rp {{ number_format($penjualanQrisTotal, 0, ',', '.') }}</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-100 flex items-center justify-center shrink-0">
                <i class="fas fa-wallet text-xl text-emerald-600"></i>
            </div>
        </div>

        <!-- 4. Menu Terjual -->
        <div class="glass-card p-4 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Menu Terjual</p>
                <p class="text-xl sm:text-2xl font-black text-gray-800">{{ number_format($menuTerjual, 0, ',', '.') }}</p>
                <span class="text-[11px] text-gray-400 font-semibold">Total paket terjual</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-indigo-100 flex items-center justify-center shrink-0">
                <i class="fas fa-box text-xl text-indigo-600"></i>
            </div>
        </div>

        <!-- 5. Bahan Baku Terpakai -->
        <div class="glass-card p-4 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Bahan Terpakai</p>
                <p class="text-xl sm:text-2xl font-black text-gray-800">{{ number_format($produkTerpakai, 0, ',', '.') }}</p>
                <span class="text-[11px] text-gray-400 font-semibold">Total pcs terkonsumsi</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-purple-100 flex items-center justify-center shrink-0">
                <i class="fas fa-cookie text-xl text-purple-600"></i>
            </div>
        </div>
    </div>

    <!-- Highlight Metrics & Pending Restok List -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
        <!-- Best Selling Menu -->
        <div class="glass-card p-4 flex items-center gap-3.5 border-l-4 border-yellow-400 hover:shadow-md transition">
            <div class="w-11 h-11 rounded-2xl bg-yellow-100 flex items-center justify-center shadow-xs shrink-0">
                <i class="fas fa-crown text-xl text-yellow-600"></i>
            </div>
            <div class="overflow-hidden">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Menu Terlaris (Paket)</p>
                <p class="text-base font-bold text-gray-800 truncate" title="{{ $bestSellingMenu->barang->nama ?? 'Belum ada data' }}">{{ $bestSellingMenu->barang->nama ?? 'Belum ada data' }}</p>
                <span class="text-xs text-yellow-700 font-bold"><i class="fas fa-shopping-bag mr-1"></i>{{ $bestSellingMenu ? number_format($bestSellingMenu->total_sold) . ' paket' : '-' }}</span>
            </div>
        </div>

        <!-- Most Consumed Base Product -->
        <div class="glass-card p-4 flex items-center gap-3.5 border-l-4 border-[#E63946] hover:shadow-md transition">
            <div class="w-11 h-11 rounded-2xl bg-red-100 flex items-center justify-center shadow-xs shrink-0">
                <i class="fas fa-fire text-xl text-[#E63946]"></i>
            </div>
            <div class="overflow-hidden">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Bahan Terkonsumsi Terbanyak</p>
                <p class="text-base font-bold text-gray-800 truncate" title="{{ $mostConsumedProduct->produkProduksi->nama ?? 'Belum ada data' }}">{{ $mostConsumedProduct->produkProduksi->nama ?? 'Belum ada data' }}</p>
                <span class="text-xs text-[#E63946] font-bold"><i class="fas fa-chart-pie mr-1"></i>{{ $mostConsumedProduct ? number_format($mostConsumedProduct->total_consumed) . ' pcs' : '-' }}</span>
            </div>
        </div>

        <!-- Critical Stock Alert Card -->
        <a href="/adminKelolaStok" class="glass-card p-4 flex items-center justify-between border-l-4 {{ $stokHampirHabis > 0 ? 'border-l-red-500 bg-red-50/30' : 'border-l-emerald-500' }} hover:shadow-md transition cursor-pointer">
            <div class="overflow-hidden">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Bahan Baku Kritis</p>
                <p class="text-xl font-extrabold {{ $stokHampirHabis > 0 ? 'text-red-600' : 'text-emerald-600' }}">{{ $stokHampirHabis }} Item</p>
                <span class="text-xs text-gray-500 font-semibold">Stok ≤ 5 pcs di cabang</span>
            </div>
            <div class="w-11 h-11 rounded-2xl {{ $stokHampirHabis > 0 ? 'bg-red-100 text-red-600 animate-pulse' : 'bg-emerald-100 text-emerald-600' }} flex items-center justify-center shrink-0">
                <i class="fas fa-exclamation-triangle text-xl"></i>
            </div>
        </a>
    </div>

    <!-- PREVIEW PERMINTAAN RESTOK MENUNGGU (jika ada) -->
    @if ($pendingRestokList->count() > 0)
        <div class="glass-card p-5 mb-6 border-l-4 border-l-red-500">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-extrabold text-gray-800 text-base flex items-center gap-2">
                    <i class="fas fa-truck-loading text-[#E63946]"></i> Permintaan Restok Menunggu Persetujuan
                    <span class="bg-[#E63946] text-white text-xs px-2.5 py-0.5 rounded-full font-black animate-pulse">{{ $pendingRestokCount }}</span>
                </h3>
                <a href="/admin/permintaan-restok" class="text-xs text-[#E63946] hover:underline font-bold">Kelola Semua Restok &rarr;</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                @foreach ($pendingRestokList as $reqItem)
                    <div class="bg-white/80 p-3.5 rounded-xl border border-gray-200/80 shadow-xs flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-xs font-mono font-bold text-gray-600">#REQ-{{ str_pad($reqItem->id, 4, '0', STR_PAD_LEFT) }}</span>
                                <span class="text-[10px] bg-amber-100 text-amber-800 px-2 py-0.5 rounded-full font-bold">Menunggu</span>
                            </div>
                            <p class="font-bold text-sm text-gray-800"><i class="fas fa-store text-[#E63946] text-xs mr-1"></i>{{ $reqItem->cabang->nama ?? '-' }}</p>
                            <p class="text-xs text-gray-500 font-semibold mb-2">Diminta oleh: {{ $reqItem->user->name ?? '-' }}</p>
                            
                            <div class="text-xs space-y-1 bg-gray-50 p-2 rounded-lg border border-gray-100">
                                @foreach ($reqItem->details->take(2) as $det)
                                    <div class="flex justify-between text-gray-700">
                                        <span class="truncate">{{ $det->produkProduksi->nama ?? '-' }}</span>
                                        <span class="font-bold text-[#E63946]">{{ $det->jumlah_minta }} pcs</span>
                                    </div>
                                @endforeach
                                @if ($reqItem->details->count() > 2)
                                    <p class="text-[10px] text-gray-400 font-bold">+{{ $reqItem->details->count() - 2 }} item lainnya</p>
                                @endif
                            </div>
                        </div>
                        <a href="/admin/permintaan-restok" class="mt-3 w-full py-1.5 bg-[#E63946] hover:bg-red-700 text-white rounded-lg text-xs font-bold text-center block transition shadow-xs">
                            Tindak Lanjuti
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Grafik Baris 1 (2 kolom) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Grafik Penjualan (Chart.js) -->
        <div class="glass-card p-5">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-gray-700 flex items-center gap-2"><i class="fas fa-chart-line text-[#E63946]"></i> Tren Penjualan (Revenue)</h3>
                <select id="timeRangeSelect" class="text-xs font-bold border rounded-lg px-2.5 py-1 bg-white/80 focus:outline-none cursor-pointer">
                    <option value="weekly">7 Hari Terakhir</option>
                    <option value="monthly">Bulan Ini</option>
                </select>
            </div>
            <div class="relative w-full h-[240px]">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <!-- Grafik Penggunaan Bahan (Chart.js) -->
        <div class="glass-card p-5">
            <h3 class="font-bold text-gray-700 mb-4 flex items-center gap-2"><i class="fas fa-chart-area text-blue-500"></i> Tren Penggunaan Bahan (7 Hari Terakhir)</h3>
            <div class="relative w-full h-[240px]">
                <canvas id="usageChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Tabel dan Detail Baris 2 (2 kolom) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Daftar Transaksi Terbaru -->
        <div class="glass-card p-5 flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-gray-700 flex items-center gap-2"><i class="fas fa-clock text-[#E63946]"></i> Transaksi Terbaru</h3>
                    <a href="/adminLaporanPenjualan" class="text-xs text-[#E63946] hover:underline font-bold">Lihat semua &rarr;</a>
                </div>
                <div class="overflow-x-auto table-responsive-scroll">
                    <table class="min-w-full text-xs sm:text-sm">
                        <thead class="text-gray-500 border-b border-gray-200">
                            <tr>
                                <th class="text-left py-2">ID</th>
                                <th class="text-left">Kasir & Cabang</th>
                                <th class="text-left">Metode</th>
                                <th class="text-left">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transaksiTerbaru as $trx)
                                <tr class="border-b border-gray-100 hover:bg-white/50 transition">
                                    <td class="py-2.5 font-mono text-gray-600 font-bold">TRX-{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}</td>
                                    <td class="py-2.5">
                                        <span class="font-bold text-gray-800">{{ $trx->kasir->name ?? '-' }}</span>
                                        <p class="text-[10px] text-gray-500 font-semibold">{{ $trx->cabang->nama ?? '-' }}</p>
                                    </td>
                                    <td class="py-2.5">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $trx->metode_pembayaran === 'qris' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700' }}">
                                            {{ strtoupper($trx->metode_pembayaran ?? 'TUNAI') }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 font-black text-[#E63946]">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-gray-400">
                                        <i class="fas fa-receipt text-3xl mb-2 block"></i>
                                        Belum ada transaksi
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-4 bg-yellow-50/80 border border-yellow-200 p-2.5 rounded-xl text-xs text-gray-600 flex items-center gap-2">
                <i class="fas fa-info-circle text-[#E63946]"></i> Data real-time terintegrasi dari seluruh cabang aktif.
            </div>
        </div>

        <!-- Stok Bahan Kritis -->
        <div class="glass-card p-5">
            <h3 class="font-bold text-gray-700 mb-3 flex items-center gap-2"><i class="fas fa-exclamation-triangle text-[#E63946]"></i> Stok Bahan Kritis (≤ 5 pcs)</h3>
            <div class="space-y-3">
                @forelse ($stokKritis as $stok)
                    @php
                        $percentage = max(5, min(100, ($stok->stok / 10) * 100));
                        if ($stok->stok <= 2) {
                            $barColor = 'bg-red-500';
                            $textColor = 'text-red-500';
                        } elseif ($stok->stok <= 4) {
                            $barColor = 'bg-orange-400';
                            $textColor = 'text-orange-500';
                        } else {
                            $barColor = 'bg-yellow-400';
                            $textColor = 'text-yellow-600';
                        }
                    @endphp
                    <div class="flex justify-between items-center gap-4">
                        <div class="w-1/3 min-w-[120px] truncate">
                            <span class="text-xs sm:text-sm font-bold text-gray-800" title="{{ $stok->produkProduksi->nama ?? '-' }} ({{ $stok->cabang->nama ?? '-' }})">
                                {{ $stok->produkProduksi->nama ?? '-' }}
                            </span>
                            <p class="text-[10px] text-gray-400 font-semibold">{{ $stok->cabang->nama ?? '-' }}</p>
                        </div>
                        <div class="flex-1 bg-gray-100 rounded-full h-2">
                            <div class="{{ $barColor }} h-2 rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                        </div>
                        <span class="text-xs sm:text-sm font-extrabold {{ $textColor }} w-16 text-right">{{ $stok->stok }} pcs</span>
                    </div>
                @empty
                    <div class="py-8 text-center text-gray-400 text-sm">
                        <i class="fas fa-check-circle text-emerald-500 text-3xl mb-2 block"></i>
                        Semua stok bahan aman! Tidak ada stok kritis.
                    </div>
                @endforelse
            </div>
            <a href="/adminKelolaStok" class="inline-block mt-4 text-xs text-[#E63946] font-bold hover:underline">+ Kelola & Tambah Stok Produksi</a>
        </div>
    </div>

    <!-- Baris 3: Stok Tersisa per Bahan & Cabang Aktif -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Stok Tersisa per Bahan (Agregat/Cabang) -->
        <div class="glass-card p-5">
            <h3 class="font-bold text-gray-700 mb-3 flex items-center gap-2"><i class="fas fa-cubes text-[#E63946]"></i> Saldo Stok per Bahan Baku</h3>
            <div class="space-y-3">
                @forelse ($produkStockLevels as $level)
                    @php
                        $stokVal = $level->stok ?? 0;
                        $percentage = max(5, min(100, ($stokVal / 300) * 100));
                        if ($stokVal <= 10) {
                            $barColor = 'bg-red-500';
                            $textColor = 'text-red-500';
                        } elseif ($stokVal <= 50) {
                            $barColor = 'bg-yellow-400';
                            $textColor = 'text-yellow-600';
                        } else {
                            $barColor = 'bg-emerald-500';
                            $textColor = 'text-emerald-600';
                        }
                    @endphp
                    <div class="flex justify-between items-center gap-4">
                        <div class="w-1/3 min-w-[120px] truncate">
                            <span class="text-xs sm:text-sm font-bold text-gray-800">
                                {{ $level->produkProduksi->nama ?? '-' }}
                            </span>
                            <p class="text-[10px] text-gray-400 font-semibold">{{ $level->produkProduksi->kategori->nama ?? '-' }}</p>
                        </div>
                        <div class="flex-1 bg-gray-100 rounded-full h-2">
                            <div class="{{ $barColor }} h-2 rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                        </div>
                        <span class="text-xs sm:text-sm font-extrabold {{ $textColor }} w-16 text-right">{{ $stokVal }} pcs</span>
                    </div>
                @empty
                    <div class="py-8 text-center text-gray-400 text-sm">
                        Belum ada data stok bahan.
                    </div>
                @endforelse
            </div>
            <a href="/adminKelolaStok" class="inline-block mt-4 text-xs text-[#E63946] font-bold hover:underline">+ Atur Stok Bahan</a>
        </div>

        <!-- Cabang Aktif -->
        <div class="glass-card p-5">
            <h3 class="font-bold text-gray-700 mb-3 flex items-center gap-2"><i class="fas fa-store text-[#E63946]"></i> Ringkasan Cabang Aktif</h3>
            <div class="space-y-2">
                @forelse ($cabangs as $cabang)
                    <div class="flex justify-between items-center p-3 bg-white/70 rounded-xl hover:bg-white transition shadow-xs border border-white/60">
                        <div>
                            <div class="font-bold text-gray-800 text-xs sm:text-sm flex items-center gap-1.5"><i class="fas fa-store text-[#E63946]"></i> {{ $cabang->nama }}</div>
                            <p class="text-[10px] text-gray-500 font-semibold ml-5">{{ $cabang->alamat ?? 'Tidak ada alamat' }}</p>
                        </div>
                        <span class="text-xs bg-[#E63946]/10 text-[#E63946] px-3 py-1 rounded-full font-bold">
                            {{ $cabang->users_count }} Pegawai · {{ $cabang->transaksis_count }} Trx
                        </span>
                    </div>
                @empty
                    <div class="py-8 text-center text-gray-400 text-sm">
                        <i class="fas fa-map-marked-alt text-3xl mb-2 block"></i>
                        Belum ada cabang terdaftar.
                    </div>
                @endforelse
            </div>
            <a href="/adminKelolaCabang" class="block text-center text-xs text-[#E63946] hover:underline font-bold mt-4">
                <i class="fas fa-plus-circle mr-1"></i> Kelola Cabang
            </a>
        </div>
    </div>

    <!-- Footer -->
    <div class="mt-8 text-center text-gray-400 text-xs border-t border-white/30 pt-4">
        <p>© 2026 Ini Jajans — Sistem Informasi POS & Manajemen Stok Produksi</p>
    </div>
@endsection

@section('scripts')
<script>
    // Data Grafik dari Backend
    const labelsWeekly = {!! json_encode($chartLabels7) !!};
    const dataWeekly = {!! json_encode($chartData7) !!};
    const labelsMonthly = {!! json_encode($chartLabelsMonth) !!};
    const dataMonthly = {!! json_encode($chartDataMonth) !!};

    // Inisialisasi grafik penjualan (Chart.js)
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labelsWeekly,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: dataWeekly,
                borderColor: '#E63946',
                backgroundColor: 'rgba(230, 57, 70, 0.08)',
                borderWidth: 2.5,
                fill: true,
                tension: 0.3,
                pointBackgroundColor: '#FFD700',
                pointBorderColor: '#E63946',
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' },
                tooltip: { callbacks: { label: (ctx) => `Rp ${ctx.raw.toLocaleString('id-ID')}` } }
            },
            scales: {
                y: { ticks: { callback: (value) => 'Rp ' + value.toLocaleString('id-ID') }, beginAtZero: true }
            }
        }
    });

    // Event Listener Toggle Filter Waktu
    document.getElementById('timeRangeSelect').addEventListener('change', function() {
        const val = this.value;
        if (val === 'weekly') {
            salesChart.data.labels = labelsWeekly;
            salesChart.data.datasets[0].data = dataWeekly;
        } else {
            salesChart.data.labels = labelsMonthly;
            salesChart.data.datasets[0].data = dataMonthly;
        }
        salesChart.update();
    });

    // Data Grafik Konsumsi Bahan
    const labelsUsage = {!! json_encode($chartLabelsUsage) !!};
    const datasetsUsage = {!! json_encode($produkUsageData) !!};

    const colors = ['#E63946', '#4EA8DE', '#C7E9B0', '#F72585', '#7209B7', '#3F37C9'];
    const formattedDatasets = datasetsUsage.map((dataset, index) => {
        const color = colors[index % colors.length];
        return {
            label: dataset.label,
            data: dataset.data,
            borderColor: color,
            backgroundColor: color + '08',
            borderWidth: 2,
            fill: true,
            tension: 0.3,
            pointBackgroundColor: color,
            pointBorderColor: '#fff',
            pointRadius: 3.5,
            pointHoverRadius: 5.5
        };
    });

    const ctxUsage = document.getElementById('usageChart').getContext('2d');
    const usageChart = new Chart(ctxUsage, {
        type: 'line',
        data: {
            labels: labelsUsage,
            datasets: formattedDatasets
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' },
                tooltip: { callbacks: { label: (ctx) => `${ctx.dataset.label}: ${ctx.raw} pcs` } }
            },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } }
            }
        }
    });
</script>
@endsection