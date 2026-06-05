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
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="glass-card p-5 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Penjualan</p>
                <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</p>
                @if ($persenPenjualan >= 0)
                    <span class="text-xs text-green-500"><i class="fas fa-arrow-up"></i> +{{ number_format($persenPenjualan, 1) }}% dari minggu lalu</span>
                @else
                    <span class="text-xs text-red-500"><i class="fas fa-arrow-down"></i> {{ number_format($persenPenjualan, 1) }}% dari minggu lalu</span>
                @endif
            </div>
            <i class="fas fa-chart-simple text-4xl text-[#E63946]/60"></i>
        </div>

        <div class="glass-card p-5 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Jumlah Transaksi</p>
                <p class="text-2xl font-bold text-gray-800">{{ $transaksiBulanIni }}</p>
                <span class="text-xs text-green-500">bulan ini</span>
            </div>
            <i class="fas fa-receipt text-4xl text-[#B5E2FA]/80"></i>
        </div>

        <div class="glass-card p-5 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Barang</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalBarang }}</p>
                <!-- <span class="text-xs text-gray-400">produk aktif</span> -->
            </div>
            <i class="fas fa-boxes text-4xl text-[#C7E9B0]"></i>
        </div>

        <a href="/adminKelolaStok" class="glass-card p-5 flex items-center justify-between hover:scale-[1.02] transition-transform duration-200">
            <div>
                <p class="text-gray-500 text-sm">Stok Hampir Habis</p>
                <p class="text-2xl font-bold {{ $stokHampirHabis > 0 ? 'text-red-500' : 'text-green-500' }}">{{ $stokHampirHabis }}</p>
                <!-- <span class="text-xs text-red-400">perlu restock</span> -->
            </div>
            <i class="fas fa-exclamation-triangle text-3xl {{ $stokHampirHabis > 0 ? 'text-red-500 animate-pulse' : 'text-gray-400' }}"></i>
        </a>
    </div>

    <!-- Grafik dan Tabel Transaksi Terbaru (2 kolom) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Grafik Penjualan (Chart.js) -->
        <div class="glass-card p-5">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-gray-700"><i class="fas fa-chart-line text-[#E63946] mr-2"></i> Tren Penjualan</h3>
                <select id="timeRangeSelect" class="text-sm border rounded-lg px-2 py-1 bg-white/60 focus:outline-none">
                    <option value="weekly">7 Hari Terakhir</option>
                    <option value="monthly">Bulan Ini</option>
                </select>
            </div>
            <canvas id="salesChart" height="200" class="w-full"></canvas>
        </div>

        <!-- Daftar Transaksi Terbaru -->
        <div class="glass-card p-5">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-gray-700"><i class="fas fa-clock text-[#E63946] mr-2"></i> Transaksi Terbaru</h3>
                <a href="/adminLaporanPenjualan" class="text-xs text-[#E63946] hover:underline">Lihat semua</a>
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
            <div class="mt-4 bg-yellow-50 p-2 rounded-lg text-xs text-gray-600">
                <i class="fas fa-info-circle mr-1"></i> Data real-time terintegrasi dari seluruh cabang aktif.
            </div>
        </div>
    </div>

    <!-- Ringkasan Stok Barang & Cabang -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
        <!-- Stok Barang Kritis -->
        <div class="glass-card p-5">
            <h3 class="font-bold text-gray-700 mb-3"><i class="fas fa-box-open text-[#E63946] mr-2"></i> Stok Barang Kritis</h3>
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
                        <div class="w-1/3 min-w-[100px] truncate">
                            <span class="text-sm font-medium text-gray-700" title="{{ $stok->barang->nama ?? '-' }} ({{ $stok->cabang->nama ?? '-' }})">
                                {{ $stok->barang->nama ?? '-' }}
                            </span>
                            <p class="text-[10px] text-gray-400">{{ $stok->cabang->nama ?? '-' }}</p>
                        </div>
                        <div class="flex-1 bg-gray-100 rounded-full h-2">
                            <div class="{{ $barColor }} h-2 rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                        </div>
                        <span class="text-sm font-semibold {{ $textColor }} w-16 text-right">{{ $stok->stok }} pcs</span>
                    </div>
                @empty
                    <div class="py-8 text-center text-gray-400 text-sm">
                        <i class="fas fa-check-circle text-green-500 text-3xl mb-2 block"></i>
                        Semua stok aman! Tidak ada stok kritis.
                    </div>
                @endforelse
            </div>
            <a href="/adminKelolaStok" class="inline-block mt-4 text-sm text-[#E63946] font-medium hover:underline">+ Kelola Stok</a>
        </div>

        <!-- Multi Cabang -->
        <div class="glass-card p-5">
            <h3 class="font-bold text-gray-700 mb-3"><i class="fas fa-map-marker-alt text-[#E63946] mr-2"></i> Cabang Aktif</h3>
            <div class="space-y-2">
                @forelse ($cabangs as $cabang)
                    <div class="flex justify-between items-center p-2.5 bg-white/50 rounded-lg hover:bg-white transition duration-150 shadow-sm border border-white/40">
                        <div>
                            <div class="font-medium text-gray-800 text-sm"><i class="fas fa-store text-[#E63946]/80 mr-1.5"></i>{{ $cabang->nama }}</div>
                            <p class="text-[10px] text-gray-400 ml-5">{{ $cabang->alamat ?? 'Tidak ada alamat' }}</p>
                        </div>
                        <span class="text-xs bg-[#E63946]/10 text-[#E63946] px-2.5 py-1 rounded-full font-medium">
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
            <a href="/adminKelolaCabang" class="block text-center text-xs text-[#E63946] hover:underline mt-4">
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
            salesChart.options.plugins.legend.display = true;
        } else {
            salesChart.data.labels = labelsMonthly;
            salesChart.data.datasets[0].data = dataMonthly;
        }
        salesChart.update();
    });
</script>
@endsection