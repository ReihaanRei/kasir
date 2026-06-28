@extends('layouts.app')

@section('title', 'Dashboard Admin · Ini Jajans')

@section('content')
    <!-- Header dengan sapaan Gen Z -->
    <div class="flex flex-wrap justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Halo, {{ session('name') ?? 'Admin' }}! 👋</h2>
            <p class="text-gray-500">Semangat jualan dimsum premium hari ini!</p>
        </div>
        <div class="flex gap-3 mt-3 md:mt-0">
            <div class="relative flex items-center mr-2">
                <a href="/adminKelolaStok" title="Kelola Stok">
                    <i class="fas fa-bell text-gray-500 text-xl hover:text-[#E63946] cursor-pointer"></i>
                    @if ($stokHampirHabis > 0)
                        <span class="absolute -top-1 -right-2 bg-[#E63946] text-white text-[10px] rounded-full px-1.5 py-0.5 font-bold leading-none">{{ $stokHampirHabis }}</span>
                    @endif
                </a>
            </div>
            <div class="bg-white rounded-full px-3 py-1 flex items-center gap-2 shadow-sm border border-gray-100">
                <i class="fas fa-store text-[#E63946]"></i>
                <span class="text-sm font-semibold text-gray-500">Cabang:</span>
                <select onchange="window.location.href='/admin?cabang=' + this.value" class="bg-transparent text-sm font-bold text-gray-700 focus:outline-none cursor-pointer pr-1">
                    <option value="all" {{ request('cabang') == 'all' || !request('cabang') ? 'selected' : '' }}>Semua Cabang</option>
                    @foreach ($cabangs as $cab)
                        <option value="{{ $cab->id }}" {{ request('cabang') == $cab->id ? 'selected' : '' }}>{{ $cab->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Kartu Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
        <div class="glass-card p-5 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Penjualan</p>
                <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</p>
                @if ($persenPenjualan >= 0)
                    <span class="text-xs text-green-500 font-semibold"><i class="fas fa-arrow-up"></i> +{{ number_format($persenPenjualan, 1) }}% dari minggu lalu</span>
                @else
                    <span class="text-xs text-red-500 font-semibold"><i class="fas fa-arrow-down"></i> {{ number_format($persenPenjualan, 1) }}% dari minggu lalu</span>
                @endif
            </div>
            <div class="w-12 h-12 rounded-full bg-[#E63946]/10 flex items-center justify-center">
                <i class="fas fa-chart-line text-2xl text-[#E63946]"></i>
            </div>
        </div>

        <div class="glass-card p-5 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Menu Terjual</p>
                <p class="text-2xl font-bold text-gray-800">{{ number_format($menuTerjual, 0, ',', '.') }}</p>
                <span class="text-xs text-gray-400 font-semibold">total paket terjual</span>
            </div>
            <div class="w-12 h-12 rounded-full bg-[#C7E9B0]/20 flex items-center justify-center bg-green-50">
                <i class="fas fa-box text-2xl text-green-600"></i>
            </div>
        </div>

        <div class="glass-card p-5 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Bahan Terpakai</p>
                <p class="text-2xl font-bold text-gray-800">{{ number_format($produkTerpakai, 0, ',', '.') }}</p>
                <span class="text-xs text-gray-400 font-semibold">total pcs dasar</span>
            </div>
            <div class="w-12 h-12 rounded-full bg-[#B5E2FA]/20 flex items-center justify-center bg-blue-50">
                <i class="fas fa-cookie text-2xl text-blue-500"></i>
            </div>
        </div>

        <a href="/adminKelolaStok" class="glass-card p-5 flex items-center justify-between hover:scale-[1.02] transition-all duration-200">
            <div>
                <p class="text-gray-500 text-sm font-medium">Bahan Kritis</p>
                <p class="text-2xl font-bold {{ $stokHampirHabis > 0 ? 'text-red-500' : 'text-green-500' }}">{{ $stokHampirHabis }}</p>
                <span class="text-xs text-gray-400 font-semibold">stok ≤ 5 pcs</span>
            </div>
            <div class="w-12 h-12 rounded-full {{ $stokHampirHabis > 0 ? 'bg-red-100 text-red-500 animate-pulse' : 'bg-gray-100 text-gray-400' }} flex items-center justify-center">
                <i class="fas fa-exclamation-triangle text-2xl"></i>
            </div>
        </a>
    </div>

    <!-- Highlight & Best Sellers -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-8">
        <!-- Best Selling Menu -->
        <div class="glass-card p-5 flex items-center gap-4 border-l-4 border-yellow-400 hover:shadow-md transition">
            <div class="w-12 h-12 rounded-full bg-yellow-100 flex items-center justify-center shadow-inner">
                <i class="fas fa-crown text-2xl text-yellow-600"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm font-semibold">Menu Terlaris (Paket)</p>
                <p class="text-lg font-bold text-gray-850">{{ $bestSellingMenu->barang->nama ?? 'Belum ada data' }}</p>
                <span class="text-xs text-yellow-600 font-bold"><i class="fas fa-shopping-bag mr-1"></i>{{ $bestSellingMenu ? number_format($bestSellingMenu->total_sold) . ' paket terjual' : '-' }}</span>
            </div>
        </div>

        <!-- Most Consumed Base Product -->
        <div class="glass-card p-5 flex items-center gap-4 border-l-4 border-[#E63946] hover:shadow-md transition">
            <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center shadow-inner">
                <i class="fas fa-fire text-2xl text-[#E63946]"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm font-semibold">Bahan Terkonsumsi Terbanyak</p>
                <p class="text-lg font-bold text-gray-850">{{ $mostConsumedProduct->produkProduksi->nama ?? 'Belum ada data' }}</p>
                <span class="text-xs text-[#E63946] font-bold"><i class="fas fa-chart-pie mr-1"></i>{{ $mostConsumedProduct ? number_format($mostConsumedProduct->total_consumed) . ' pcs digunakan' : '-' }}</span>
            </div>
        </div>
    </div>

    <!-- Grafik Baris 1 (2 kolom) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Grafik Penjualan (Chart.js) -->
        <div class="glass-card p-5">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-gray-700"><i class="fas fa-chart-line text-[#E63946] mr-2"></i> Tren Penjualan (Revenue)</h3>
                <select id="timeRangeSelect" class="text-sm border rounded-lg px-2 py-1 bg-white/60 focus:outline-none cursor-pointer">
                    <option value="weekly">7 Hari Terakhir</option>
                    <option value="monthly">Bulan Ini</option>
                </select>
            </div>
            <canvas id="salesChart" height="200" class="w-full"></canvas>
        </div>

        <!-- Grafik Penggunaan Bahan (Chart.js) -->
        <div class="glass-card p-5">
            <h3 class="font-bold text-gray-700 mb-4"><i class="fas fa-chart-area text-blue-500 mr-2"></i> Tren Penggunaan Bahan (7 Hari Terakhir)</h3>
            <canvas id="usageChart" height="200" class="w-full"></canvas>
        </div>
    </div>

    <!-- Tabel dan Detail Baris 2 (2 kolom) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Daftar Transaksi Terbaru -->
        <div class="glass-card p-5 flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-gray-700"><i class="fas fa-clock text-[#E63946] mr-2"></i> Transaksi Terbaru</h3>
                    <a href="/adminLaporanPenjualan" class="text-xs text-[#E63946] hover:underline font-semibold">Lihat semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-gray-500 border-b">
                            <tr>
                                <th class="text-left py-2">ID</th>
                                <th class="text-left">Kasir</th>
                                <th class="text-left">Total</th>
                                <th class="text-left">Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transaksiTerbaru as $trx)
                                <tr class="border-b border-gray-100 hover:bg-gray-50/50 transition duration-150">
                                    <td class="py-2.5 font-mono text-gray-600">TRX-{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}</td>
                                    <td class="py-2.5">
                                        <span class="font-medium text-gray-700">{{ $trx->kasir->name ?? '-' }}</span>
                                        <p class="text-[10px] text-gray-400">{{ $trx->cabang->nama ?? '-' }}</p>
                                    </td>
                                    <td class="py-2.5 font-semibold text-gray-800">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                    <td class="py-2.5 text-xs text-gray-500" title="{{ $trx->tanggal_transaksi }}">
                                        {{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->diffForHumans() }}
                                    </td>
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
            <div class="mt-4 bg-yellow-50 p-2.5 rounded-xl text-xs text-gray-600 flex items-center gap-2">
                <i class="fas fa-info-circle text-[#E63946]"></i> Data real-time terintegrasi dari seluruh cabang aktif.
            </div>
        </div>

        <!-- Stok Bahan Kritis -->
        <div class="glass-card p-5">
            <h3 class="font-bold text-gray-700 mb-3"><i class="fas fa-exclamation-triangle text-[#E63946] mr-2"></i> Stok Bahan Kritis (≤ 5)</h3>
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
                            <span class="text-sm font-semibold text-gray-700" title="{{ $stok->produkProduksi->nama ?? '-' }} ({{ $stok->cabang->nama ?? '-' }})">
                                {{ $stok->produkProduksi->nama ?? '-' }}
                            </span>
                            <p class="text-[10px] text-gray-400">{{ $stok->cabang->nama ?? '-' }}</p>
                        </div>
                        <div class="flex-1 bg-gray-100 rounded-full h-2">
                            <div class="{{ $barColor }} h-2 rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                        </div>
                        <span class="text-sm font-bold {{ $textColor }} w-16 text-right">{{ $stok->stok }} pcs</span>
                    </div>
                @empty
                    <div class="py-8 text-center text-gray-400 text-sm">
                        <i class="fas fa-check-circle text-green-500 text-3xl mb-2 block"></i>
                        Semua stok bahan aman! Tidak ada stok kritis.
                    </div>
                @endforelse
            </div>
            <a href="/adminKelolaStok" class="inline-block mt-4 text-sm text-[#E63946] font-medium hover:underline font-semibold">+ Atur Ulang Stok</a>
        </div>
    </div>

    <!-- Baris 3: Stok Tersisa per Bahan & Cabang Aktif -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Stok Tersisa per Bahan (Agregat/Cabang) -->
        <div class="glass-card p-5">
            <h3 class="font-bold text-gray-700 mb-3"><i class="fas fa-cubes text-[#E63946] mr-2"></i> Stok Tersisa per Bahan</h3>
            <div class="space-y-3">
                @forelse ($produkStockLevels as $level)
                    @php
                        $stokVal = $level->stok ?? 0;
                        $percentage = max(5, min(100, ($stokVal / 300) * 100)); // normalized to max 300
                        if ($stokVal <= 10) {
                            $barColor = 'bg-red-500';
                            $textColor = 'text-red-500';
                        } elseif ($stokVal <= 50) {
                            $barColor = 'bg-yellow-400';
                            $textColor = 'text-yellow-600';
                        } else {
                            $barColor = 'bg-green-500';
                            $textColor = 'text-green-600';
                        }
                    @endphp
                    <div class="flex justify-between items-center gap-4">
                        <div class="w-1/3 min-w-[120px] truncate">
                            <span class="text-sm font-semibold text-gray-750">
                                {{ $level->produkProduksi->nama ?? '-' }}
                            </span>
                            <p class="text-[10px] text-gray-400">{{ $level->produkProduksi->kategori->nama ?? '-' }}</p>
                        </div>
                        <div class="flex-1 bg-gray-100 rounded-full h-2">
                            <div class="{{ $barColor }} h-2 rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                        </div>
                        <span class="text-sm font-bold {{ $textColor }} w-16 text-right">{{ $stokVal }} pcs</span>
                    </div>
                @empty
                    <div class="py-8 text-center text-gray-400 text-sm">
                        Belum ada data stok bahan.
                    </div>
                @endforelse
            </div>
            <a href="/adminKelolaStok" class="inline-block mt-4 text-sm text-[#E63946] font-semibold hover:underline">+ Kelola Stok</a>
        </div>

        <!-- Cabang Aktif -->
        <div class="glass-card p-5">
            <h3 class="font-bold text-gray-700 mb-3"><i class="fas fa-map-marker-alt text-[#E63946] mr-2"></i> Cabang Aktif</h3>
            <div class="space-y-2">
                @forelse ($cabangs as $cabang)
                    <div class="flex justify-between items-center p-2.5 bg-white/50 rounded-lg hover:bg-white transition duration-150 shadow-sm border border-white/40">
                        <div>
                            <div class="font-medium text-gray-800 text-sm"><i class="fas fa-store text-[#E63946]/85 mr-1.5"></i>{{ $cabang->nama }}</div>
                            <p class="text-[10px] text-gray-400 ml-5">{{ $cabang->alamat ?? 'Tidak ada alamat' }}</p>
                        </div>
                        <span class="text-xs bg-[#E63946]/10 text-[#E63946] px-2.5 py-1 rounded-full font-bold">
                            {{ $cabang->users_count }} Kasir · {{ $cabang->transaksis_count }} Trx
                        </span>
                    </div>
                @empty
                    <div class="py-8 text-center text-gray-400 text-sm">
                        <i class="fas fa-map-marked-alt text-3xl mb-2 block"></i>
                        Belum ada cabang terdaftar.
                    </div>
                @endforelse
            </div>
            <a href="/adminKelolaCabang" class="block text-center text-xs text-[#E63946] hover:underline font-semibold mt-4">
                <i class="fas fa-plus-circle mr-1"></i> Kelola Cabang
            </a>
        </div>
    </div>

    <!-- Footer -->
    <div class="mt-8 text-center text-gray-400 text-xs border-t border-white/30 pt-4">
        <p>© 2026 Ini Jajans — Homemade Dimsum & Made with Love | Sistem Informasi Penjualan Real-time</p>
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
                backgroundColor: 'rgba(230, 57, 70, 0.05)',
                borderWidth: 2,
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
            maintainAspectRatio: true,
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

    // Format datasets for Chart.js
    const colors = ['#E63946', '#4EA8DE', '#C7E9B0', '#F72585', '#7209B7', '#3F37C9'];
    const formattedDatasets = datasetsUsage.map((dataset, index) => {
        const color = colors[index % colors.length];
        return {
            label: dataset.label,
            data: dataset.data,
            borderColor: color,
            backgroundColor: color + '08', // 8% opacity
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
            maintainAspectRatio: true,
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