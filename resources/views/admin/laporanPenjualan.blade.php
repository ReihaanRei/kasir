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

            <!-- Metode Pembayaran -->
            <div class="flex-1 min-w-[140px]">
                <label class="block text-sm font-semibold text-gray-600 mb-1">Metode Pembayaran</label>
                <select id="metodeLaporan"
                    class="w-full border border-gray-300 rounded-full px-4 py-2 bg-white/60 focus:ring-2 focus:ring-[#E63946]/20 focus:border-[#E63946] outline-none transition">
                    <option value="all" {{ request('metode_pembayaran', 'all') == 'all' ? 'selected' : '' }}>Semua Metode</option>
                    <option value="tunai" {{ request('metode_pembayaran') == 'tunai' ? 'selected' : '' }}>💵 Tunai</option>
                    <option value="qris" {{ request('metode_pembayaran') == 'qris' ? 'selected' : '' }}>📱 QRIS</option>
                </select>
            </div>

            <!-- Tombol Filter & Export -->
            <div class="flex flex-wrap gap-3 items-center">
                <div>
                    <button id="filterBtn"
                        class="bg-[#E63946] hover:bg-red-700 text-white font-bold py-2.5 px-6 rounded-full shadow-md btn-hover flex items-center gap-2 transition whitespace-nowrap">
                        <i class="fas fa-filter text-sm"></i> Tampilkan Data
                    </button>
                </div>
                
                <!-- Pembatas Visual -->
                <div class="hidden sm:block h-8 w-px bg-gray-200 mx-1"></div>

                <div class="flex gap-2">
                    <button id="exportBtn"
                        class="bg-white border-2 border-emerald-600 text-emerald-700 hover:bg-emerald-50/50 font-bold py-2 px-5 rounded-full shadow-sm btn-hover flex items-center gap-2 transition text-sm whitespace-nowrap">
                        <i class="fas fa-file-excel text-base text-emerald-600"></i> Unduh CSV
                    </button>
                    <button id="exportPdfBtn"
                        class="bg-white border-2 border-red-500 text-red-650 hover:bg-red-50/50 font-bold py-2 px-5 rounded-full shadow-sm btn-hover flex items-center gap-2 transition text-sm whitespace-nowrap">
                        <i class="fas fa-file-pdf text-base text-red-500"></i> Unduh PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Kartu Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-4 mb-6">
        <div class="glass-card p-5 flex items-center justify-between hover:shadow-lg transition">
            <div>
                <p class="text-gray-500 text-sm">Total Penjualan</p>
                <p class="text-2xl font-bold text-gray-800" id="totalPenjualan">Rp 0</p>
                <p class="text-xs text-gray-400 mt-1"><span id="totalTransaksi">0</span> Transaksi Total</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-[#E63946]/10 flex items-center justify-center">
                <i class="fas fa-dollar-sign text-2xl text-[#E63946]"></i>
            </div>
        </div>

        <div class="glass-card p-5 flex items-center justify-between hover:shadow-lg transition border-l-4 border-l-emerald-500">
            <div>
                <p class="text-gray-500 text-sm font-semibold">💵 Pendapatan Tunai</p>
                <p class="text-2xl font-bold text-emerald-700" id="totalTunaiPenjualan">Rp {{ number_format($totalTunaiPenjualan ?? 0, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-500 mt-1"><span id="totalTunaiTransaksi" class="font-bold text-gray-700">{{ $totalTunaiTransaksi ?? 0 }}</span> Transaksi Tunai</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-emerald-100 flex items-center justify-center">
                <i class="fas fa-money-bill-wave text-2xl text-emerald-600"></i>
            </div>
        </div>

        <div class="glass-card p-5 flex items-center justify-between hover:shadow-lg transition border-l-4 border-l-blue-500">
            <div>
                <p class="text-gray-500 text-sm font-semibold">📱 Pendapatan QRIS</p>
                <p class="text-2xl font-bold text-blue-700" id="totalQrisPenjualan">Rp {{ number_format($totalQrisPenjualan ?? 0, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-500 mt-1"><span id="totalQrisTransaksi" class="font-bold text-gray-700">{{ $totalQrisTransaksi ?? 0 }}</span> Transaksi QRIS</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                <i class="fas fa-qrcode text-2xl text-blue-600"></i>
            </div>
        </div>

        <div class="glass-card p-5 flex items-center justify-between hover:shadow-lg transition">
            <div>
                <p class="text-gray-500 text-sm">Produk Terlaris</p>
                <p class="text-lg font-bold text-gray-800" id="produkTerlaris">-</p>
                <p class="text-xs text-gray-400 mt-1">Total <span id="totalItemTerjual" class="font-bold text-gray-700">0</span> Item Terjual</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-yellow-100 flex items-center justify-center">
                <i class="fas fa-trophy text-2xl text-yellow-600"></i>
            </div>
        </div>

        <div class="glass-card p-5 flex items-center justify-between hover:shadow-lg transition border-l-4 border-l-purple-500">
            <div>
                <p class="text-gray-500 text-sm font-semibold">Bahan Terkonsumsi</p>
                <p class="text-base font-bold text-purple-700" id="bahanTerbanyak">{{ $bahanTerkonsumsiTerbanyak ?? '-' }}</p>
                <p class="text-xs text-gray-400 mt-1">Penggunaan Baku Terbanyak</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center">
                <i class="fas fa-cookie-bite text-2xl text-purple-600"></i>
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

    <!-- Tabs Laporan -->
    <div class="flex border-b border-gray-200 mb-6">
        <button onclick="switchTab('menu')" id="tabMenu" class="px-5 py-2.5 font-bold text-sm text-[#E63946] border-b-2 border-[#E63946] focus:outline-none transition cursor-pointer">
            📦 Laporan Penjualan (Menu)
        </button>
        <button onclick="switchTab('bahan')" id="tabBahan" class="px-5 py-2.5 font-bold text-sm text-gray-500 hover:text-gray-700 focus:outline-none transition cursor-pointer">
            🌽 Laporan Penggunaan Bahan (Produk Produksi)
        </button>
    </div>

    <!-- Section Laporan Penjualan Menu -->
    <div id="sectionMenu">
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
            <div class="overflow-x-auto border border-gray-100 rounded-lg">
                <table class="min-w-full text-sm">
                    <thead class="bg-[#E63946]/5 border-b border-gray-200">
                        <tr class="text-left text-gray-600">
                            <th class="py-3 px-4">ID</th>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4">Kasir</th>
                            <th class="py-3 px-4">Cabang</th>
                            <th class="py-3 px-4">Metode</th>
                            <th class="py-3 px-4">Total</th>
                            <th class="py-3 px-4">Item</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableTransaksi"></tbody>
                </table>
            </div>
            <div id="paginationControls" class="px-4 py-3 bg-white border-t border-gray-100 flex flex-wrap justify-between items-center gap-2 mt-3"></div>
            <div id="emptyTransaksi" class="text-center py-8 text-gray-400 hidden">
                <i class="fas fa-box-open text-3xl mb-2"></i>
                <p>Tidak ada transaksi dalam periode ini</p>
            </div>
        </div>
    </div>

    <!-- Section Laporan Penggunaan Bahan -->
    <div id="sectionBahan" class="hidden">
        <div class="glass-card p-5">
            <div class="flex justify-between items-center mb-4 flex-wrap gap-2">
                <h3 class="font-bold text-gray-700"><i class="fas fa-cookie-bite text-blue-500 mr-2"></i> Penggunaan Bahan (Produk Produksi)</h3>
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" id="searchBahan" placeholder="Cari nama bahan..."
                        class="pl-10 pr-4 py-1.5 rounded-full border border-gray-300 text-sm focus:ring-2 focus:ring-blue-550/20 focus:border-blue-500 outline-none">
                </div>
            </div>
            <div class="overflow-x-auto border border-gray-100 rounded-lg">
                <table class="min-w-full text-sm">
                    <thead class="bg-blue-50 border-b border-gray-200">
                        <tr class="text-left text-gray-600">
                            <th class="py-3 px-4">No</th>
                            <th class="py-3 px-4">Kategori</th>
                            <th class="py-3 px-4">Nama Bahan</th>
                            <th class="py-3 px-4 text-right">Total Terpakai (pcs)</th>
                        </tr>
                    </thead>
                    <tbody id="tableBahan"></tbody>
                </table>
            </div>
            <div id="emptyBahan" class="text-center py-8 text-gray-400 hidden">
                <i class="fas fa-box-open text-3xl mb-2"></i>
                <p>Tidak ada data penggunaan bahan</p>
            </div>
        </div>
    </div>

    <!-- Modal Detail Transaksi -->
    <div id="modalDetail" class="fixed inset-0 bg-black/50 backdrop-blur-sm items-center justify-center z-50 hidden p-4">
        <div class="bg-white rounded-2xl w-full max-w-md max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-gray-800"><i class="fas fa-receipt text-[#E63946] mr-2"></i> Detail Transaksi</h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition"><i class="fas fa-times text-xl"></i></button>
                </div>
                <div class="text-sm text-gray-500 mb-2" id="modalTanggal"></div>
                <div class="space-y-1 text-sm mb-3">
                    <div><b>ID:</b> <span id="modalId"></span></div>
                    <div><b>Kasir:</b> <span id="modalKasir"></span></div>
                    <div><b>Cabang:</b> <span id="modalCabang"></span></div>
                    <div><b>Metode Pembayaran:</b> <span id="modalMetode" class="font-bold"></span></div>
                    <div id="modalRowBayar" class="hidden"><b>Tunai Diterima:</b> <span id="modalBayar"></span></div>
                    <div id="modalRowKembali" class="hidden"><b>Uang Kembalian:</b> <span id="modalKembali" class="text-emerald-700 font-bold"></span></div>
                </div>
                <div class="border-t my-3"></div>
                <div id="modalItems" class="space-y-2 text-sm max-h-60 overflow-y-auto"></div>
                <div class="border-t my-3"></div>
                <div id="modalTotalContainer">
                    <div class="flex justify-between font-bold text-lg">
                        <span>Total</span>
                        <span id="modalTotal" class="text-[#E63946]"></span>
                    </div>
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
        const bahanData = @json($laporanKomposisi);
        let salesChart = null;
        let currentPage = 1;
        const itemsPerPage = 10;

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

            const totalTunai = data.filter(t => (t.metode_pembayaran || '').toUpperCase() === 'TUNAI');
            const totalQris = data.filter(t => (t.metode_pembayaran || '').toUpperCase() === 'QRIS');

            const tunaiPenjualan = totalTunai.reduce((sum, t) => sum + t.total, 0);
            const qrisPenjualan = totalQris.reduce((sum, t) => sum + t.total, 0);

            const elTotalPenjualan = document.getElementById('totalPenjualan');
            if (elTotalPenjualan) elTotalPenjualan.innerText = formatRupiah(total);

            const elTotalTransaksi = document.getElementById('totalTransaksi');
            if (elTotalTransaksi) elTotalTransaksi.innerText = count;

            const elRataTransaksi = document.getElementById('rataTransaksi');
            if (elRataTransaksi) elRataTransaksi.innerText = formatRupiah(count ? total / count : 0);

            const elTotalTunaiPenjualan = document.getElementById('totalTunaiPenjualan');
            if (elTotalTunaiPenjualan) elTotalTunaiPenjualan.innerText = formatRupiah(tunaiPenjualan);

            const elTotalTunaiTransaksi = document.getElementById('totalTunaiTransaksi');
            if (elTotalTunaiTransaksi) elTotalTunaiTransaksi.innerText = totalTunai.length;

            const elTotalQrisPenjualan = document.getElementById('totalQrisPenjualan');
            if (elTotalQrisPenjualan) elTotalQrisPenjualan.innerText = formatRupiah(qrisPenjualan);

            const elTotalQrisTransaksi = document.getElementById('totalQrisTransaksi');
            if (elTotalQrisTransaksi) elTotalQrisTransaksi.innerText = totalQris.length;

            const elProdukTerlaris = document.getElementById('produkTerlaris');
            if (elProdukTerlaris) elProdukTerlaris.innerText = hitungProdukTerlaris(data);

            const elTotalItemTerjual = document.getElementById('totalItemTerjual');
            if (elTotalItemTerjual) elTotalItemTerjual.innerText = totalItem.toLocaleString('id-ID');

            let bahanTerbanyakText = '-';
            if (bahanData && bahanData.length > 0) {
                const sortedBahan = [...bahanData].sort((a, b) => (b.total_pcs || 0) - (a.total_pcs || 0));
                if (sortedBahan[0] && sortedBahan[0].total_pcs > 0) {
                    bahanTerbanyakText = `${sortedBahan[0].nama} (${sortedBahan[0].total_pcs.toLocaleString('id-ID')} pcs)`;
                }
            }
            const elBahanTerbanyak = document.getElementById('bahanTerbanyak');
            if (elBahanTerbanyak) elBahanTerbanyak.innerText = bahanTerbanyakText;

            const searchTerm = document.getElementById('searchTransaksi').value.toLowerCase();
            let displayData = data;
            if (searchTerm) {
                displayData = data.filter(trx => trx.id.toLowerCase().includes(searchTerm) || trx.kasir.toLowerCase()
                    .includes(searchTerm));
            }

            // PAGINATION LOGIC
            const totalItems = displayData.length;
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            
            // Adjust current page if out of bounds
            if (currentPage > totalPages) currentPage = Math.max(1, totalPages);

            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const paginatedData = displayData.slice(startIndex, endIndex);

            const tbody = document.getElementById('tableTransaksi');
            const emptyMsg = document.getElementById('emptyTransaksi');
            const paginationControls = document.getElementById('paginationControls');

            if (displayData.length === 0) {
                tbody.innerHTML = '';
                emptyMsg.classList.remove('hidden');
                paginationControls.innerHTML = '';
            } else {
                emptyMsg.classList.add('hidden');
                tbody.innerHTML = paginatedData.map(trx => `
                    <tr class="border-b border-gray-100 hover:bg-white/40 transition group">
                        <td class="py-3 px-4 font-mono text-xs">${trx.id}</td>
                        <td class="py-3 px-4">${trx.tanggal}</td>
                        <td class="py-3 px-4">${trx.kasir}</td>
                        <td class="py-3 px-4">${trx.cabang}</td>
                        <td class="py-3 px-4">
                            ${trx.metode_pembayaran === 'QRIS' ? `
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-100 text-blue-700 border border-blue-200">
                                    📱 QRIS
                                </span>
                            ` : `
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">
                                    💵 TUNAI
                                </span>
                            `}
                        </td>
                        <td class="py-3 px-4 font-semibold text-[#E63946]">${formatRupiah(trx.total)}</td>
                        <td class="py-3 px-4 text-xs text-gray-500 max-w-xs truncate">${trx.items || '-'}</td>
                        <td class="py-3 px-4 text-center">
                            <button onclick="lihatDetail('${trx.id}')" class="px-2 py-1 rounded-lg bg-blue-500 hover:bg-blue-600 text-white text-xs transition flex items-center gap-1 mx-auto cursor-pointer">
                                <i class="fas fa-eye"></i> Detail
                            </button>
                        </td>
                    </tr>
                `).join('');

                // Render Pagination Controls
                const startItem = totalItems > 0 ? startIndex + 1 : 0;
                const endItem = Math.min(totalItems, endIndex);
                
                let pagesHtml = '';
                
                // Add Previous Button
                const prevDisabled = currentPage === 1 ? 'disabled opacity-50 cursor-not-allowed' : '';
                pagesHtml += `
                    <button onclick="setPage(${currentPage - 1})" ${prevDisabled} class="px-3 py-1.5 rounded-full border border-gray-300 hover:bg-gray-100 text-xs font-semibold transition">
                        Sebelumnya
                    </button>
                `;

                // Add Page number buttons (show up to 5 page numbers)
                let startPage = Math.max(1, currentPage - 2);
                let endPage = Math.min(totalPages, startPage + 4);
                if (endPage - startPage < 4) {
                    startPage = Math.max(1, endPage - 4);
                }

                for (let p = startPage; p <= endPage; p++) {
                    const activeClass = p === currentPage 
                        ? 'bg-[#E63946] text-white border-[#E63946]' 
                        : 'border-gray-300 hover:bg-gray-100 text-gray-700';
                    pagesHtml += `
                        <button onclick="setPage(${p})" class="w-8 h-8 rounded-full border ${activeClass} text-xs font-semibold transition">
                            ${p}
                        </button>
                    `;
                }

                // Add Next Button
                const nextDisabled = currentPage === totalPages ? 'disabled opacity-50 cursor-not-allowed' : '';
                pagesHtml += `
                    <button onclick="setPage(${currentPage + 1})" ${nextDisabled} class="px-3 py-1.5 rounded-full border border-gray-300 hover:bg-gray-100 text-xs font-semibold transition">
                        Selanjutnya
                    </button>
                `;

                paginationControls.innerHTML = `
                    <span class="text-xs text-gray-500">
                        Menampilkan ${startItem} - ${endItem} dari ${totalItems} transaksi
                    </span>
                    <div class="flex gap-1 items-center">
                        ${pagesHtml}
                    </div>
                `;
            }
            updateChart(displayData);
        }

        // Helper to change page
        window.setPage = function(page) {
            currentPage = page;
            updateUI();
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

            const periode = document.getElementById('periodeSelect').value;
            const dari = document.getElementById('tglMulai').value;
            const sampai = document.getElementById('tglSelesai').value;

            // Sort data ascending by date (parsing date safely in cross-browser environment)
            const sortedData = [...data].sort((a, b) => {
                const dateA = new Date(a.tanggal.replace(' ', 'T'));
                const dateB = new Date(b.tanggal.replace(' ', 'T'));
                return dateA - dateB;
            });

            let labels = [];
            let values = [];
            const group = {};

            if (periode === 'hari') {
                // Group by hour
                sortedData.forEach(trx => {
                    const date = new Date(trx.tanggal.replace(' ', 'T'));
                    const hr = date.getHours().toString().padStart(2, '0') + ':00';
                    group[hr] = (group[hr] || 0) + trx.total;
                });
                labels = Object.keys(group).sort();
                values = labels.map(lbl => group[lbl]);
            } 
            else if (periode === 'minggu') {
                // Pre-initialize all 7 weekdays in Indonesian
                const daysName = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
                daysName.forEach(d => {
                    group[d] = 0;
                });

                sortedData.forEach(trx => {
                    const date = new Date(trx.tanggal.replace(' ', 'T'));
                    let dayIdx = date.getDay() - 1; // getDay() yields 0 for Sunday
                    if (dayIdx < 0) dayIdx = 6;     // Sunday mapped to 6
                    const dName = daysName[dayIdx];
                    group[dName] += trx.total;
                });

                labels = daysName;
                values = labels.map(lbl => group[lbl]);
            } 
            else if (periode === 'bulan') {
                // Group by week (Minggu 1 - Minggu 5)
                const weeks = ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4', 'Minggu 5'];
                weeks.forEach(w => {
                    group[w] = 0;
                });

                sortedData.forEach(trx => {
                    const date = new Date(trx.tanggal.replace(' ', 'T'));
                    const week = Math.ceil(date.getDate() / 7);
                    const wName = 'Minggu ' + Math.min(5, week);
                    group[wName] += trx.total;
                });

                labels = weeks;
                values = labels.map(lbl => group[lbl]);
            } 
            else if (periode === 'custom') {
                if (dari && sampai) {
                    const start = new Date(dari);
                    const end = new Date(sampai);
                    const diffTime = Math.abs(end - start);
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

                    if (diffDays <= 1) {
                        // Group by hour
                        sortedData.forEach(trx => {
                            const date = new Date(trx.tanggal.replace(' ', 'T'));
                            const hr = date.getHours().toString().padStart(2, '0') + ':00';
                            group[hr] = (group[hr] || 0) + trx.total;
                        });
                        labels = Object.keys(group).sort();
                        values = labels.map(lbl => group[lbl]);
                    } 
                    else if (diffDays <= 31) {
                        // Group by date (DD/MM) in range
                        const tempDate = new Date(start);
                        const dateList = [];
                        while (tempDate <= end) {
                            const dateStr = tempDate.getDate().toString().padStart(2, '0') + '/' + (tempDate.getMonth() + 1).toString().padStart(2, '0');
                            group[dateStr] = 0;
                            dateList.push(dateStr);
                            tempDate.setDate(tempDate.getDate() + 1);
                        }

                        sortedData.forEach(trx => {
                            const date = new Date(trx.tanggal.replace(' ', 'T'));
                            const dateStr = date.getDate().toString().padStart(2, '0') + '/' + (date.getMonth() + 1).toString().padStart(2, '0');
                            if (group[dateStr] !== undefined) {
                                group[dateStr] += trx.total;
                            }
                        });

                        labels = dateList;
                        values = labels.map(lbl => group[lbl]);
                    } 
                    else {
                        // Group by month/year
                        sortedData.forEach(trx => {
                            const date = new Date(trx.tanggal.replace(' ', 'T'));
                            const monthYear = date.toLocaleDateString('id-ID', { month: 'short', year: 'numeric' });
                            group[monthYear] = (group[monthYear] || 0) + trx.total;
                        });
                        labels = Object.keys(group);
                        values = labels.map(lbl => group[lbl]);
                    }
                } else {
                    // Fallback
                    sortedData.forEach(trx => {
                        const date = new Date(trx.tanggal.replace(' ', 'T'));
                        const dateStr = date.toLocaleDateString('id-ID');
                        group[dateStr] = (group[dateStr] || 0) + trx.total;
                    });
                    labels = Object.keys(group);
                    values = labels.map(lbl => group[lbl]);
                }
            }

            // =========================
            // DESTROY OLD CHART
            // =========================
            if (salesChart) salesChart.destroy();

            // =========================
            // CREATE CHART
            // =========================
            salesChart = new Chart(document.getElementById('salesChart'), {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: 'Pendapatan Penjualan',
                        data: values,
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
                        legend: { display: true },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => 'Rp ' + ctx.raw.toLocaleString('id-ID')
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: (value) => 'Rp ' + value.toLocaleString('id-ID')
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
            
            const metodeText = (trx.metode_pembayaran || 'TUNAI').toUpperCase();
            document.getElementById('modalMetode').innerText = metodeText === 'QRIS' ? '📱 QRIS' : '💵 TUNAI';
            
            const rowBayar = document.getElementById('modalRowBayar');
            const rowKembali = document.getElementById('modalRowKembali');
            if (metodeText === 'QRIS') {
                rowBayar?.classList.add('hidden');
                rowKembali?.classList.add('hidden');
            } else {
                rowBayar?.classList.remove('hidden');
                rowKembali?.classList.remove('hidden');
                document.getElementById('modalBayar').innerText = formatRupiah(trx.bayar || trx.total);
                document.getElementById('modalKembali').innerText = formatRupiah(trx.kembali || 0);
            }

            const itemsEl = document.getElementById('modalItems');
            if (trx.items_detail && trx.items_detail.length) {
                itemsEl.innerHTML = trx.items_detail.map(item => {
                    let discountHtml = '';
                    if (item.diskon > 0) {
                        discountHtml = `
                            <div class="text-[11px] text-emerald-600 font-semibold mt-0.5">
                                Potongan Diskon Promo: -${formatRupiah(item.diskon)}
                            </div>
                        `;
                    }

                    let priceDisplay = formatRupiah(item.subtotal);
                    if (item.diskon > 0) {
                        priceDisplay = `<span class="line-through text-gray-400 text-xs mr-1">${formatRupiah(item.subtotal_kotor)}</span> <span class="text-[#E63946] font-bold">${formatRupiah(item.subtotal)}</span>`;
                    }

                    return `
                        <div class="py-2 border-b border-dashed border-gray-100 last:border-0">
                            <div class="flex justify-between items-start">
                                <div>
                                    <div class="font-semibold text-gray-800 text-sm">${item.nama}</div>
                                    <div class="text-xs text-gray-500">${item.jumlah} × ${formatRupiah(item.harga_dasar)}</div>
                                    ${discountHtml}
                                </div>
                                <div class="text-right">${priceDisplay}</div>
                            </div>
                        </div>
                    `;
                }).join('');
            } else {
                itemsEl.innerHTML = '<div class="text-gray-400 text-sm text-center py-4">Tidak ada detail item</div>';
            }

            const totalContainer = document.getElementById('modalTotalContainer');
            if (totalContainer) {
                if (trx.total_diskon > 0) {
                    totalContainer.innerHTML = `
                        <div class="space-y-1 mb-2 text-xs border-b pb-2 border-dashed border-gray-200">
                            <div class="flex justify-between text-gray-500">
                                <span>Subtotal Sebelum Diskon</span>
                                <span>${formatRupiah(trx.total_kotor)}</span>
                            </div>
                            <div class="flex justify-between text-emerald-600 font-semibold">
                                <span>Total Diskon Promo</span>
                                <span>-${formatRupiah(trx.total_diskon)}</span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center font-bold text-lg">
                            <span>TOTAL AKHIR</span>
                            <span class="text-[#E63946]">${formatRupiah(trx.total)}</span>
                        </div>
                        <div class="text-right text-xs text-emerald-600 font-bold mt-1">🎉 Hemat ${formatRupiah(trx.total_diskon)}</div>
                    `;
                } else {
                    totalContainer.innerHTML = `
                        <div class="flex justify-between items-center font-bold text-lg">
                            <span>TOTAL AKHIR</span>
                            <span class="text-[#E63946]">${formatRupiah(trx.total)}</span>
                        </div>
                    `;
                }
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
            const metode = document.getElementById('metodeLaporan').value;
            const dari = document.getElementById('tglMulai').value;
            const sampai = document.getElementById('tglSelesai').value;
            let url = `?periode=${periode}&cabang=${cabang}&metode_pembayaran=${metode}`;
            if (periode === 'custom') url += `&dari=${dari}&sampai=${sampai}`;
            window.location.href = url;
        };

        // Export tanpa loading
        document.getElementById('exportBtn').onclick = () => {
            const params = window.location.search;
            window.location.href = '/admin/laporan/export' + params;
        };

        document.getElementById('exportPdfBtn').onclick = () => {
            const params = window.location.search;
            window.location.href = '/admin/laporan/export-pdf' + params;
        };

        document.getElementById('searchTransaksi').oninput = () => {
            currentPage = 1;
            updateUI();
        };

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
        updateBahanUI();
        window.addEventListener('pageshow', () => hideLoading());

        // =========================
        // BAHAN / KONSUMSI LOGIC
        // =========================
        function updateBahanUI() {
            const searchTerm = document.getElementById('searchBahan').value.toLowerCase();
            let displayData = bahanData;
            if (searchTerm) {
                displayData = bahanData.filter(b => b.nama.toLowerCase().includes(searchTerm) || b.kategori.toLowerCase().includes(searchTerm));
            }

            const tbody = document.getElementById('tableBahan');
            const emptyMsg = document.getElementById('emptyBahan');

            if (displayData.length === 0) {
                tbody.innerHTML = '';
                emptyMsg.classList.remove('hidden');
            } else {
                emptyMsg.classList.add('hidden');
                tbody.innerHTML = displayData.map((b, index) => `
                    <tr class="border-b border-gray-100 hover:bg-white/40 transition duration-150">
                        <td class="py-3 px-4 text-gray-500 text-xs">${index + 1}</td>
                        <td class="py-3 px-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                ${b.kategori}
                            </span>
                        </td>
                        <td class="py-3 px-4 font-semibold text-gray-700">${b.nama}</td>
                        <td class="py-3 px-4 font-bold text-gray-800 text-right">${b.total_pcs.toLocaleString('id-ID')} pcs</td>
                    </tr>
                `).join('');
            }
        }

        document.getElementById('searchBahan').oninput = () => {
            updateBahanUI();
        };

        window.switchTab = function(type) {
            const tabMenu = document.getElementById('tabMenu');
            const tabBahan = document.getElementById('tabBahan');
            const sectionMenu = document.getElementById('sectionMenu');
            const sectionBahan = document.getElementById('sectionBahan');

            if (type === 'menu') {
                tabMenu.className = "px-5 py-2.5 font-bold text-sm text-[#E63946] border-b-2 border-[#E63946] focus:outline-none transition cursor-pointer";
                tabBahan.className = "px-5 py-2.5 font-bold text-sm text-gray-500 hover:text-gray-750 focus:outline-none transition cursor-pointer";
                sectionMenu.classList.remove('hidden');
                sectionBahan.classList.add('hidden');
            } else {
                tabBahan.className = "px-5 py-2.5 font-bold text-sm text-[#E63946] border-b-2 border-[#E63946] focus:outline-none transition cursor-pointer";
                tabMenu.className = "px-5 py-2.5 font-bold text-sm text-gray-500 hover:text-gray-750 focus:outline-none transition cursor-pointer";
                sectionMenu.classList.add('hidden');
                sectionBahan.classList.remove('hidden');
                updateBahanUI();
            }
        }
    </script>
@endsection
