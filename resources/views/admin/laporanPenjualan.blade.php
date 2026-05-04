{{-- resources/views/laporanPenjualan.blade.php --}}
@extends('layouts.app')

@section('title', 'Laporan Penjualan · Ini Jajans')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-800">📊 Laporan Penjualan</h2>
        <p class="text-gray-500">Pantau tren penjualan, rekap transaksi, dan performa cabang</p>
    </div>

    <!-- Filter Laporan -->
    <div class="glass-card p-5 mb-6">
        <div class="flex flex-wrap gap-4 items-end">
            <!-- Periode -->
            <div class="flex-1 min-w-[140px]">
                <label class="block text-sm font-semibold text-gray-600 mb-1">Periode</label>
                <select id="periodeSelect"
                    class="w-full border border-gray-300 rounded-full px-4 py-2 bg-white/60 focus:ring-2 focus:ring-[#E63946]/20 focus:border-[#E63946] outline-none transition">
                    <option value="hari" {{ request('periode') == 'hari' ? 'selected' : '' }}>Hari Ini</option>
                    <option value="minggu" {{ request('periode', 'minggu') == 'minggu' ? 'selected' : '' }}>Minggu Ini
                    </option>
                    <option value="bulan" {{ request('periode') == 'bulan' ? 'selected' : '' }}>Bulan Ini</option>
                    <option value="custom" {{ request('periode') == 'custom' ? 'selected' : '' }}>Kustom</option>
                </select>
            </div>

            <!-- Custom Range (hidden by default) -->
            <div id="customRange" class="hidden flex flex-wrap gap-2 items-end">
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Dari</label>
                    <input type="date" id="tglMulai" value="{{ request('dari') }}"
                        class="border border-gray-300 rounded-full px-3 py-2 text-sm bg-white/60 focus:ring-2 focus:ring-[#E63946]/20 focus:border-[#E63946] outline-none transition">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Sampai</label>
                    <input type="date" id="tglSelesai" value="{{ request('sampai') }}"
                        class="border border-gray-300 rounded-full px-3 py-2 text-sm bg-white/60 focus:ring-2 focus:ring-[#E63946]/20 focus:border-[#E63946] outline-none transition">
                </div>
            </div>

            <!-- Cabang -->
            <div class="flex-1 min-w-[140px]">
                <label class="block text-sm font-semibold text-gray-600 mb-1">Cabang</label>
                <select id="cabangLaporan"
                    class="w-full border border-gray-300 rounded-full px-4 py-2 bg-white/60 focus:ring-2 focus:ring-[#E63946]/20 focus:border-[#E63946] outline-none transition">
                    <option value="all">Semua Cabang</option>
                    @foreach ($cabangs as $c)
                        <option value="{{ $c->id }}" {{ request('cabang') == $c->id ? 'selected' : '' }}>
                            {{ $c->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Tombol Filter & Export -->
            <div class="flex gap-2">
                <button id="filterBtn"
                    class="bg-[#E63946] hover:bg-red-700 text-white font-semibold py-2 px-6 rounded-full shadow-md btn-hover flex items-center gap-2 transition">
                    <i class="fas fa-filter"></i> Tampilkan
                </button>
                <button id="exportBtn"
                    class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-6 rounded-full shadow-md btn-hover flex items-center gap-2 transition">
                    <i class="fas fa-download"></i> Export CSV
                </button>
            </div>
        </div>
    </div>

    <!-- Kartu Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5 mb-6">
        <div class="glass-card p-5 flex items-center justify-between hover:shadow-lg transition">
            <div>
                <p class="text-gray-500 text-sm">Total Penjualan</p>
                <p class="text-2xl font-bold text-gray-800" id="totalPenjualan">Rp 0</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-[#E63946]/10 flex items-center justify-center">
                <i class="fas fa-chart-simple text-2xl text-[#E63946]"></i>
            </div>
        </div>
        <div class="glass-card p-5 flex items-center justify-between hover:shadow-lg transition">
            <div>
                <p class="text-gray-500 text-sm">Jumlah Transaksi</p>
                <p class="text-2xl font-bold text-gray-800" id="totalTransaksi">0</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                <i class="fas fa-receipt text-2xl text-blue-600"></i>
            </div>
        </div>
        <div class="glass-card p-5 flex items-center justify-between hover:shadow-lg transition">
            <div>
                <p class="text-gray-500 text-sm">Rata-rata per Transaksi</p>
                <p class="text-2xl font-bold text-gray-800" id="rataTransaksi">Rp 0</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
                <i class="fas fa-calculator text-2xl text-green-600"></i>
            </div>
        </div>
        <div class="glass-card p-5 flex items-center justify-between hover:shadow-lg transition">
            <div>
                <p class="text-gray-500 text-sm">Produk Terlaris</p>
                <p class="text-xl font-bold text-gray-800" id="produkTerlaris">-</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-yellow-100 flex items-center justify-center">
                <i class="fas fa-trophy text-2xl text-yellow-600"></i>
            </div>
        </div>
        <div class="glass-card p-5 flex items-center justify-between hover:shadow-lg transition">
            <div>
                <p class="text-gray-500 text-sm">Total Item Terjual</p>
                <p class="text-2xl font-bold text-gray-800" id="totalItemTerjual">0</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center">
                <i class="fas fa-box text-2xl text-purple-600"></i>
            </div>
        </div>
    </div>

    <!-- Grafik Penjualan -->
    <div class="glass-card p-5 mb-6">
        <h3 class="font-bold text-gray-700 mb-4"><i class="fas fa-chart-line text-[#E63946] mr-2"></i> Grafik Penjualan</h3>
        <div class="relative">
            <canvas id="salesChart" height="200" class="w-full"></canvas>
            <div id="emptyChart" class="absolute inset-0 flex items-center justify-center text-gray-400 hidden">Tidak ada
                data untuk ditampilkan</div>
        </div>
    </div>

    <!-- Tabel Detail Transaksi dengan Scroll -->
    <div class="glass-card p-5">
        <div class="flex justify-between items-center mb-4 flex-wrap gap-2">
            <h3 class="font-bold text-gray-700"><i class="fas fa-table-list text-[#E63946] mr-2"></i> Detail Transaksi</h3>
            <div class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                <input type="text" id="searchTransaksi" placeholder="Cari ID atau kasir..."
                    class="pl-10 pr-4 py-1.5 rounded-full border border-gray-300 text-sm focus:ring-2 focus:ring-[#E63946]/20 focus:border-[#E63946] outline-none">
            </div>
        </div>
        <div class="overflow-x-auto max-h-[500px] overflow-y-auto border border-gray-100 rounded-lg">
            <table class="min-w-full text-sm">
                <thead class="bg-[#E63946]/5 border-b border-gray-200 sticky top-0 z-10">
                    <tr class="text-left text-gray-600">
                        <th class="py-3 px-4">ID</th>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Kasir</th>
                        <th class="py-3 px-4">Cabang</th>
                        <th class="py-3 px-4">Total</th>
                        <th class="py-3 px-4">Item</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableTransaksi"></tbody>
            </table>
        </div>
        <div id="emptyTransaksi" class="text-center py-8 text-gray-400 hidden">
            <i class="fas fa-box-open text-3xl mb-2"></i>
            <p>Tidak ada transaksi dalam periode ini</p>
        </div>
    </div>

    <!-- Modal Detail Transaksi -->
    <div id="modalDetail" class="fixed inset-0 bg-black/50 backdrop-blur-sm items-center justify-center z-50 hidden p-4">
        <div class="bg-white rounded-2xl w-full max-w-md max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-gray-800"><i class="fas fa-receipt text-[#E63946] mr-2"></i> Detail
                        Transaksi</h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition"><i
                            class="fas fa-times text-xl"></i></button>
                </div>
                <div class="text-sm text-gray-500 mb-2" id="modalTanggal"></div>
                <div class="space-y-1 text-sm mb-3">
                    <div><b>ID:</b> <span id="modalId"></span></div>
                    <div><b>Kasir:</b> <span id="modalKasir"></span></div>
                    <div><b>Cabang:</b> <span id="modalCabang"></span></div>
                </div>
                <div class="border-t my-3"></div>
                <div id="modalItems" class="space-y-2 text-sm max-h-60 overflow-y-auto"></div>
                <div class="border-t my-3"></div>
                <div class="flex justify-between font-bold text-lg">
                    <span>Total</span>
                    <span id="modalTotal" class="text-[#E63946]"></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Global Loading Overlay (hanya untuk filter) -->
    <div id="globalLoading"
        class="fixed inset-0 bg-black/30 backdrop-blur-sm z-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-2xl p-6 shadow-2xl flex flex-col items-center gap-3">
            <div class="loading-ripple"></div>
            <p class="text-gray-600 text-sm font-medium">Memuat data...</p>
        </div>
    </div>

    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(4px);
            border-radius: 1.5rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .btn-hover {
            transition: all 0.2s ease;
        }

        .btn-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(230, 57, 70, 0.2);
        }

        .loading-ripple {
            position: relative;
            width: 50px;
            height: 50px;
        }

        .loading-ripple::before,
        .loading-ripple::after {
            content: '';
            position: absolute;
            border: 3px solid #E63946;
            border-radius: 50%;
            animation: ripple 1.8s ease-out infinite;
        }

        .loading-ripple::after {
            animation-delay: -0.9s;
        }

        @keyframes ripple {
            0% {
                width: 0;
                height: 0;
                opacity: 0.6;
            }

            100% {
                width: 80px;
                height: 80px;
                opacity: 0;
            }
        }

        .sticky {
            position: sticky;
            background: rgba(255, 255, 255, 0.95);
        }
    </style>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        // Data dari controller
        const transaksiData = @json($transaksis);
        let salesChart = null;

        function formatRupiah(angka) {
            return 'Rp ' + Number(angka).toLocaleString('id-ID');
        }

        function showLoading() {
            document.getElementById('globalLoading').classList.remove('hidden');
        }

        function hideLoading() {
            document.getElementById('globalLoading').classList.add('hidden');
        }

        // Hitung produk terlaris dari data transaksi
        function hitungProdukTerlaris(data) {
            const produkMap = new Map();
            data.forEach(trx => {
                if (trx.items_detail) {
                    trx.items_detail.forEach(item => {
                        const nama = item.nama;
                        const qty = item.jumlah;
                        produkMap.set(nama, (produkMap.get(nama) || 0) + qty);
                    });
                }
            });
            let terlaris = '-';
            let maxQty = 0;
            for (let [nama, qty] of produkMap.entries()) {
                if (qty > maxQty) {
                    maxQty = qty;
                    terlaris = nama;
                }
            }
            return terlaris;
        }

        // Render UI
        function updateUI(data = transaksiData) {
            const total = data.reduce((sum, t) => sum + t.total, 0);
            const count = data.length;
            const totalItem = data.reduce((sum, t) => {
                return sum + (t.items_detail ? t.items_detail.reduce((s, i) => s + i.jumlah, 0) : 0);
            }, 0);

            document.getElementById('totalPenjualan').innerText = formatRupiah(total);
            document.getElementById('totalTransaksi').innerText = count;
            document.getElementById('rataTransaksi').innerText = formatRupiah(count ? total / count : 0);
            document.getElementById('produkTerlaris').innerText = hitungProdukTerlaris(data);
            document.getElementById('totalItemTerjual').innerText = totalItem.toLocaleString('id-ID');

            const searchTerm = document.getElementById('searchTransaksi').value.toLowerCase();
            let displayData = data;
            if (searchTerm) {
                displayData = data.filter(trx => trx.id.toLowerCase().includes(searchTerm) || trx.kasir.toLowerCase()
                    .includes(searchTerm));
            }

            const tbody = document.getElementById('tableTransaksi');
            const emptyMsg = document.getElementById('emptyTransaksi');
            if (displayData.length === 0) {
                tbody.innerHTML = '';
                emptyMsg.classList.remove('hidden');
            } else {
                emptyMsg.classList.add('hidden');
                tbody.innerHTML = displayData.map(trx => `
                    <tr class="border-b border-gray-100 hover:bg-white/40 transition group">
                        <td class="py-3 px-4 font-mono text-xs">${trx.id}</td>
                        <td class="py-3 px-4">${trx.tanggal}</td>
                        <td class="py-3 px-4">${trx.kasir}</td>
                        <td class="py-3 px-4">${trx.cabang}</td>
                        <td class="py-3 px-4 font-semibold text-[#E63946]">${formatRupiah(trx.total)}</td>
                        <td class="py-3 px-4 text-xs text-gray-500 max-w-xs truncate">${trx.items || '-'}</td>
                        <td class="py-3 px-4 text-center">
                            <button onclick="lihatDetail('${trx.id}')" class="px-2 py-1 rounded-lg bg-blue-500 hover:bg-blue-600 text-white text-xs transition flex items-center gap-1 mx-auto">
                                <i class="fas fa-eye"></i> Detail
                            </button>
                        </td>
                    </tr>
                `).join('');
            }
            updateChart(displayData);
        }

        // Chart
        function updateChart(data) {
            const emptyEl = document.getElementById('emptyChart');
            if (!data.length) {
                if (salesChart) salesChart.destroy();
                emptyEl.classList.remove('hidden');
                return;
            }
            emptyEl.classList.add('hidden');
            const group = {};
            data.forEach(trx => {
                group[trx.tanggal] = (group[trx.tanggal] || 0) + trx.total;
            });
            const labels = Object.keys(group).sort();
            const values = labels.map(l => group[l]);
            if (salesChart) salesChart.destroy();
            salesChart = new Chart(document.getElementById('salesChart'), {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        data: values,
                        borderColor: '#E63946',
                        backgroundColor: 'rgba(230,57,70,0.1)',
                        fill: true,
                        tension: 0.3,
                        pointBackgroundColor: '#FFD700',
                        pointBorderColor: '#E63946'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: (ctx) => `Rp ${ctx.raw.toLocaleString()}`
                            }
                        }
                    },
                    scales: {
                        y: {
                            ticks: {
                                callback: (value) => 'Rp ' + value.toLocaleString()
                            }
                        }
                    }
                }
            });
        }

        // Detail modal
        function lihatDetail(id) {
            const trx = transaksiData.find(t => t.id === id);
            if (!trx) return;
            document.getElementById('modalId').innerText = trx.id;
            document.getElementById('modalKasir').innerText = trx.kasir;
            document.getElementById('modalCabang').innerText = trx.cabang;
            document.getElementById('modalTanggal').innerText = trx.tanggal;
            document.getElementById('modalTotal').innerText = formatRupiah(trx.total);
            const itemsEl = document.getElementById('modalItems');
            if (trx.items_detail && trx.items_detail.length) {
                itemsEl.innerHTML = trx.items_detail.map(item => `
                    <div class="flex justify-between items-center py-1 border-b border-dashed border-gray-100 last:border-0">
                        <div><div class="font-medium">${item.nama}</div><div class="text-xs text-gray-400">${item.jumlah} x ${formatRupiah(item.harga)}</div></div>
                        <div class="font-semibold">${formatRupiah(item.subtotal)}</div>
                    </div>
                `).join('');
            } else {
                itemsEl.innerHTML = '<div class="text-gray-400 text-sm">Tidak ada detail item</div>';
            }
            document.getElementById('modalDetail').classList.remove('hidden');
            document.getElementById('modalDetail').classList.add('flex');
        }

        function closeModal() {
            document.getElementById('modalDetail').classList.add('hidden');
            document.getElementById('modalDetail').classList.remove('flex');
        }

        // Filter dengan loading
        document.getElementById('filterBtn').onclick = () => {
            showLoading();
            const periode = document.getElementById('periodeSelect').value;
            const cabang = document.getElementById('cabangLaporan').value;
            const dari = document.getElementById('tglMulai').value;
            const sampai = document.getElementById('tglSelesai').value;
            let url = `?periode=${periode}&cabang=${cabang}`;
            if (periode === 'custom') url += `&dari=${dari}&sampai=${sampai}`;
            window.location.href = url;
        };

        // Export tanpa loading
        document.getElementById('exportBtn').onclick = () => {
            const params = window.location.search;
            window.location.href = '/admin/laporan/export' + params;
        };

        document.getElementById('searchTransaksi').oninput = () => updateUI();

        // Toggle custom date range (tetap menggunakan fungsi yang sama seperti sebelumnya)
        document.getElementById('periodeSelect').addEventListener('change', function() {
            const customDiv = document.getElementById('customRange');
            if (this.value === 'custom') {
                customDiv.classList.remove('hidden');
            } else {
                customDiv.classList.add('hidden');
            }
        });
        // Jika sudah custom dari URL, tampilkan custom range
        if (document.getElementById('periodeSelect').value === 'custom') {
            document.getElementById('customRange').classList.remove('hidden');
        }

        // Inisialisasi: sesuaikan tampilan custom jika dari URL
        function initFilter() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('periode') === 'custom') {
                document.getElementById('customRange').classList.remove('hidden');
                if (urlParams.get('dari')) document.getElementById('tglMulai').value = urlParams.get('dari');
                if (urlParams.get('sampai')) document.getElementById('tglSelesai').value = urlParams.get('sampai');
            }
        }

        initFilter();
        updateUI();
        window.addEventListener('pageshow', () => hideLoading());
    </script>
@endsection
