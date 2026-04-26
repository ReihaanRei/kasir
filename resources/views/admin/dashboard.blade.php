@extends('layouts.app')

@section('title', 'Dashboard Admin · Ini Jajans')

@section('content')
    <!-- Header dengan sapaan Gen Z -->
    <div class="flex flex-wrap justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Halo, Admin! 👋</h2>
            <p class="text-gray-500">Semangat jualan dimsum premium hari ini!</p>
        </div>
        <div class="flex gap-3 mt-3 md:mt-0">
            <div class="relative">
                <i class="fas fa-bell text-gray-500 text-xl hover:text-[#E63946] cursor-pointer"></i>
                <span class="absolute -top-1 -right-2 bg-[#E63946] text-white text-[10px] rounded-full px-1">3</span>
            </div>
            <div class="bg-white rounded-full px-3 py-1 flex items-center gap-2 shadow-sm">
                <i class="fas fa-store text-[#E63946]"></i>
                <span class="text-sm font-semibold">Cabang: <span class="text-gray-700">Utama (Ini Jajans Pusat)</span></span>
                <i class="fas fa-chevron-down text-xs text-gray-400"></i>
            </div>
        </div>
    </div>

    <!-- Kartu Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="glass-card p-5 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Penjualan</p>
                <p class="text-2xl font-bold text-gray-800">Rp 24.580.000</p>
                <span class="text-xs text-green-500"><i class="fas fa-arrow-up"></i> +12% dari minggu lalu</span>
            </div>
            <i class="fas fa-chart-simple text-4xl text-[#E63946]/60"></i>
        </div>

        <div class="glass-card p-5 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Jumlah Transaksi</p>
                <p class="text-2xl font-bold text-gray-800">342</p>
                <span class="text-xs text-green-500">bulan ini</span>
            </div>
            <i class="fas fa-receipt text-4xl text-[#B5E2FA]/80"></i>
        </div>

        <div class="glass-card p-5 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Barang</p>
                <p class="text-2xl font-bold text-gray-800">18</p>
                <span class="text-xs text-gray-400">produk aktif</span>
            </div>
            <i class="fas fa-boxes text-4xl text-[#C7E9B0]"></i>
        </div>

        <div class="glass-card p-5 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Stok Hampir Habis</p>
                <p class="text-2xl font-bold text-orange-500">3</p>
                <span class="text-xs text-red-400">perlu restock</span>
            </div>
            <i class="fas fa-exclamation-triangle text-3xl text-orange-400"></i>
        </div>
    </div>

    <!-- Grafik dan Tabel Transaksi Terbaru (2 kolom) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Grafik Penjualan (Chart.js) -->
        <div class="glass-card p-5">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-gray-700"><i class="fas fa-chart-line text-[#E63946] mr-2"></i> Tren Penjualan (Minggu ini)</h3>
                <select class="text-sm border rounded-lg px-2 py-1 bg-white/60">
                    <option>7 Hari Terakhir</option>
                    <option>Bulan Ini</option>
                </select>
            </div>
            <canvas id="salesChart" height="200" class="w-full"></canvas>
        </div>

        <!-- Daftar Transaksi Terbaru -->
        <div class="glass-card p-5">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-gray-700"><i class="fas fa-clock text-[#E63946] mr-2"></i> Transaksi Terbaru</h3>
                <a href="#" class="text-xs text-[#E63946] hover:underline">Lihat semua</a>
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
                        <tr class="border-b border-gray-100">
                            <td class="py-2 font-mono">#TRX001</td>
                            <td>Fedo</td>
                            <td>Rp 125.000</td>
                            <td>10 menit lalu</td>
                        </tr>
                        <tr class="border-b border-gray-100">
                            <td class="py-2 font-mono">#TRX002</td>
                            <td>Faqih</td>
                            <td>Rp 89.000</td>
                            <td>1 jam lalu</td>
                        </tr>
                        <tr class="border-b border-gray-100">
                            <td class="py-2 font-mono">#TRX003</td>
                            <td>Reihan</td>
                            <td>Rp 210.000</td>
                            <td>3 jam lalu</td>
                        </tr>
                        <tr class="border-b border-gray-100">
                            <td class="py-2 font-mono">#TRX004</td>
                            <td>Kevin</td>
                            <td>Rp 45.000</td>
                            <td>5 jam lalu</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="mt-4 bg-yellow-50 p-2 rounded-lg text-xs text-gray-600">
                <i class="fas fa-store"></i> Semua cabang: data real-time dari sistem terintegrasi.
            </div>
        </div>
    </div>

    <!-- Ringkasan Stok Barang & Cabang -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
        <!-- Stok Barang Kritis -->
        <div class="glass-card p-5">
            <h3 class="font-bold text-gray-700 mb-3"><i class="fas fa-box-open text-[#E63946] mr-2"></i> Stok Barang Kritis</h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span>Dimsum Ayam Premium</span>
                    <div class="w-2/3 bg-gray-200 rounded-full h-2">
                        <div class="bg-red-500 h-2 rounded-full" style="width: 15%"></div>
                    </div>
                    <span class="text-sm font-semibold text-red-500">3 pcs</span>
                </div>
                <div class="flex justify-between items-center">
                    <span>Mentai Sauce</span>
                    <div class="w-2/3 bg-gray-200 rounded-full h-2">
                        <div class="bg-orange-400 h-2 rounded-full" style="width: 30%"></div>
                    </div>
                    <span class="text-sm font-semibold text-orange-500">7 pcs</span>
                </div>
                <div class="flex justify-between items-center">
                    <span>Es Teh Tarik</span>
                    <div class="w-2/3 bg-gray-200 rounded-full h-2">
                        <div class="bg-yellow-400 h-2 rounded-full" style="width: 20%"></div>
                    </div>
                    <span class="text-sm font-semibold text-yellow-600">5 pcs</span>
                </div>
            </div>
            <button class="mt-4 text-sm text-[#E63946] font-medium hover:underline">+ Kelola Stok</button>
        </div>

        <!-- Multi Cabang -->
        <div class="glass-card p-5">
            <h3 class="font-bold text-gray-700 mb-3"><i class="fas fa-map-marker-alt text-[#E63946] mr-2"></i> Cabang Aktif</h3>
            <div class="space-y-2">
                <div class="flex justify-between items-center p-2 bg-white/50 rounded-lg">
                    <div><i class="fas fa-store text-green-600 mr-2"></i> Cabang Utama (Pusat)</div>
                    <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">Aktif</span>
                </div>
                <div class="flex justify-between items-center p-2 bg-white/50 rounded-lg">
                    <div><i class="fas fa-store text-blue-500 mr-2"></i> Cabang Gubeng</div>
                    <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full">Persiapan</span>
                </div>
                <div class="text-center text-xs text-gray-400 mt-2">
                    <i class="fas fa-plus-circle"></i> Tambah cabang baru
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="mt-8 text-center text-gray-400 text-xs border-t border-white/30 pt-4">
        <p>© 2026 Ini Jajans — Homemade Dimsum & Made with Love | Sistem Informasi Penjualan Real-time</p>
    </div>
@endsection

@section('scripts')
<script>
    // Inisialisasi grafik penjualan (Chart.js)
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: [3200000, 4100000, 3800000, 5200000, 6100000, 7800000, 6900000],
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
                tooltip: { callbacks: { label: (ctx) => `Rp ${ctx.raw.toLocaleString()}` } }
            },
            scales: {
                y: { ticks: { callback: (value) => 'Rp ' + value.toLocaleString() }, beginAtZero: true }
            }
        }
    });
</script>
@endsection