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
        <div>
            <label class="block text-sm font-semibold text-gray-600 mb-1">Periode</label>
            <select id="periodeSelect" class="border border-gray-300 rounded-full px-4 py-2 bg-white/60">
                <option value="hari">Hari Ini</option>
                <option value="minggu" selected>Minggu Ini</option>
                <option value="bulan">Bulan Ini</option>
                <option value="custom">Kustom</option>
            </select>
        </div>
        <div id="customRange" class="hidden flex gap-2">
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Dari</label>
                <input type="date" id="tglMulai" class="border border-gray-300 rounded-full px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Sampai</label>
                <input type="date" id="tglSelesai" class="border border-gray-300 rounded-full px-3 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-600 mb-1">Cabang</label>
            <select id="cabangLaporan" class="border border-gray-300 rounded-full px-4 py-2 bg-white/60">
                <option value="all">Semua Cabang</option>
                <option value="Cabang Utama">Cabang Utama</option>
                <option value="Cabang Gubeng">Cabang Gubeng</option>
                <option value="Cabang Wonokromo">Cabang Wonokromo</option>
            </select>
        </div>
        <button id="filterBtn" class="bg-[#E63946] hover:bg-red-700 text-white font-semibold py-2 px-6 rounded-full shadow-md btn-hover flex items-center gap-2">
            <i class="fas fa-filter"></i> Tampilkan
        </button>
        <button id="exportBtn" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-6 rounded-full shadow-md btn-hover flex items-center gap-2">
            <i class="fas fa-download"></i> Export CSV
        </button>
    </div>
</div>

<!-- Kartu Statistik -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <div class="glass-card p-5 flex items-center justify-between">
        <div>
            <p class="text-gray-500 text-sm">Total Penjualan</p>
            <p class="text-2xl font-bold text-gray-800" id="totalPenjualan">Rp 0</p>
        </div>
        <i class="fas fa-chart-simple text-4xl text-[#E63946]/60"></i>
    </div>
    <div class="glass-card p-5 flex items-center justify-between">
        <div>
            <p class="text-gray-500 text-sm">Jumlah Transaksi</p>
            <p class="text-2xl font-bold text-gray-800" id="totalTransaksi">0</p>
        </div>
        <i class="fas fa-receipt text-4xl text-[#B5E2FA]/80"></i>
    </div>
    <div class="glass-card p-5 flex items-center justify-between">
        <div>
            <p class="text-gray-500 text-sm">Rata-rata per Transaksi</p>
            <p class="text-2xl font-bold text-gray-800" id="rataTransaksi">Rp 0</p>
        </div>
        <i class="fas fa-calculator text-4xl text-[#C7E9B0]"></i>
    </div>
    <div class="glass-card p-5 flex items-center justify-between">
        <div>
            <p class="text-gray-500 text-sm">Produk Terlaris</p>
            <p class="text-xl font-bold text-gray-800" id="produkTerlaris">-</p>
        </div>
        <i class="fas fa-trophy text-4xl text-yellow-500"></i>
    </div>
</div>

<!-- Grafik Penjualan -->
<div class="glass-card p-5 mb-6">
    <h3 class="font-bold text-gray-700 mb-4"><i class="fas fa-chart-line text-[#E63946] mr-2"></i> Grafik Penjualan</h3>
    <canvas id="salesChart" height="200" class="w-full"></canvas>
</div>

<!-- Tabel Detail Transaksi -->
<div class="glass-card p-5">
    <div class="flex justify-between items-center mb-4 flex-wrap gap-2">
        <h3 class="font-bold text-gray-700"><i class="fas fa-table-list text-[#E63946] mr-2"></i> Detail Transaksi</h3>
        <div class="relative">
            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            <input type="text" id="searchTransaksi" placeholder="Cari ID atau kasir..." class="pl-10 pr-4 py-1 rounded-full border border-gray-300 text-sm">
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-[#E63946]/5 border-b border-gray-200">
                <tr class="text-left text-gray-600">
                    <th class="py-3 px-4">ID Transaksi</th>
                    <th class="py-3 px-4">Tanggal</th>
                    <th class="py-3 px-4">Kasir</th>
                    <th class="py-3 px-4">Cabang</th>
                    <th class="py-3 px-4">Total</th>
                    <th class="py-3 px-4">Detail</th>
                </tr>
            </thead>
            <tbody id="tableTransaksi"></tbody>
        </table>
    </div>
    <div id="emptyTransaksi" class="text-center py-8 text-gray-400 hidden">Tidak ada transaksi dalam periode ini.</div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Data dummy transaksi (sama seperti sebelumnya)
    const transaksiData = [
        { id: "TRX001", tanggal: "2026-04-20", kasir: "Kevin Stevanus", cabang: "Cabang Utama", total: 125000, items: "Dimsum Ayam Premium x2, Es Teh Tarik x1" },
        { id: "TRX002", tanggal: "2026-04-20", kasir: "Kevin Stevanus", cabang: "Cabang Utama", total: 89000, items: "Dimsum Udang Mentai x1, Mentai Sauce x1" },
        { id: "TRX003", tanggal: "2026-04-21", kasir: "Fedora Asyiqi", cabang: "Cabang Gubeng", total: 210000, items: "Dimsum Ayam Premium x4, Es Teh Tarik x3" },
        { id: "TRX004", tanggal: "2026-04-21", kasir: "Fedora Asyiqi", cabang: "Cabang Gubeng", total: 45000, items: "Dimsum Sayuran x2, Kulit Pangsit x1" },
        { id: "TRX005", tanggal: "2026-04-22", kasir: "Kevin Stevanus", cabang: "Cabang Utama", total: 67000, items: "Dimsum Udang Mentai x1, Es Teh Tarik x2" },
        { id: "TRX006", tanggal: "2026-04-23", kasir: "Faqih Rozaq", cabang: "Cabang Wonokromo", total: 150000, items: "Dimsum Ayam Premium x3, Dimsum Sayuran x2" },
        { id: "TRX007", tanggal: "2026-04-23", kasir: "Kevin Stevanus", cabang: "Cabang Utama", total: 99000, items: "Mentai Sauce x2, Dimsum Udang Mentai x2" },
        { id: "TRX008", tanggal: "2026-04-24", kasir: "Fedora Asyiqi", cabang: "Cabang Gubeng", total: 320000, items: "Dimsum Ayam Premium x5, Es Teh Tarik x4, Mentai Sauce x3" },
        { id: "TRX009", tanggal: "2026-04-24", kasir: "Kevin Stevanus", cabang: "Cabang Utama", total: 78000, items: "Dimsum Sayuran x3, Kulit Pangsit x2" },
        { id: "TRX010", tanggal: "2026-04-25", kasir: "Faqih Rozaq", cabang: "Cabang Wonokromo", total: 195000, items: "Dimsum Udang Mentai x3, Dimsum Ayam Premium x2" },
        { id: "TRX011", tanggal: "2026-04-25", kasir: "Kevin Stevanus", cabang: "Cabang Utama", total: 54000, items: "Es Teh Tarik x6" },
        { id: "TRX012", tanggal: "2026-04-26", kasir: "Fedora Asyiqi", cabang: "Cabang Gubeng", total: 112000, items: "Dimsum Ayam Premium x2, Dimsum Sayuran x2" },
        { id: "TRX013", tanggal: "2026-04-26", kasir: "Kevin Stevanus", cabang: "Cabang Utama", total: 43000, items: "Kulit Pangsit x3, Mentai Sauce x1" },
        { id: "TRX014", tanggal: "2026-04-27", kasir: "Faqih Rozaq", cabang: "Cabang Wonokromo", total: 285000, items: "Dimsum Udang Mentai x4, Dimsum Ayam Premium x3, Es Teh Tarik x2" }
    ];

    let filteredTransaksi = [...transaksiData];
    let salesChart = null;

    function formatRupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    // Filter berdasarkan periode & cabang
    function filterData() {
        const periode = document.getElementById('periodeSelect').value;
        const cabang = document.getElementById('cabangLaporan').value;
        let startDate, endDate;
        const today = new Date();
        today.setHours(0,0,0,0);

        if (periode === 'hari') {
            startDate = new Date(today);
            endDate = new Date(today);
        } else if (periode === 'minggu') {
            const day = today.getDay();
            const start = new Date(today);
            start.setDate(today.getDate() - day + (day === 0 ? -6 : 1));
            startDate = new Date(start);
            endDate = new Date(today);
        } else if (periode === 'bulan') {
            startDate = new Date(today.getFullYear(), today.getMonth(), 1);
            endDate = new Date(today);
        } else if (periode === 'custom') {
            startDate = new Date(document.getElementById('tglMulai').value);
            endDate = new Date(document.getElementById('tglSelesai').value);
            if (isNaN(startDate) || isNaN(endDate)) {
                alert('Pilih tanggal mulai dan selesai yang valid');
                return false;
            }
        }
        filteredTransaksi = transaksiData.filter(trx => {
            const trxDate = new Date(trx.tanggal);
            const inDate = trxDate >= startDate && trxDate <= endDate;
            const matchCabang = cabang === 'all' || trx.cabang === cabang;
            return inDate && matchCabang;
        });
        return true;
    }

    function updateUI() {
        const totalPenjualan = filteredTransaksi.reduce((sum, trx) => sum + trx.total, 0);
        const jumlahTransaksi = filteredTransaksi.length;
        const rataRata = jumlahTransaksi > 0 ? totalPenjualan / jumlahTransaksi : 0;
        document.getElementById('totalPenjualan').innerText = formatRupiah(totalPenjualan);
        document.getElementById('totalTransaksi').innerText = jumlahTransaksi;
        document.getElementById('rataTransaksi').innerText = formatRupiah(rataRata);

        // Produk terlaris (dari items string)
        const produkCount = {};
        filteredTransaksi.forEach(trx => {
            const items = trx.items.split(', ');
            items.forEach(item => {
                const match = item.match(/(.+?) x(\d+)/);
                if (match) {
                    const nama = match[1].trim();
                    const qty = parseInt(match[2]);
                    produkCount[nama] = (produkCount[nama] || 0) + qty;
                }
            });
        });
        let topProduct = '-', topQty = 0;
        for (const [nama, qty] of Object.entries(produkCount)) {
            if (qty > topQty) { topProduct = nama; topQty = qty; }
        }
        document.getElementById('produkTerlaris').innerHTML = topProduct !== '-' ? `${topProduct} (${topQty})` : '-';

        // Tabel transaksi
        const searchTerm = document.getElementById('searchTransaksi').value.toLowerCase();
        let displayData = filteredTransaksi;
        if (searchTerm) {
            displayData = filteredTransaksi.filter(trx => trx.id.toLowerCase().includes(searchTerm) || trx.kasir.toLowerCase().includes(searchTerm));
        }
        const tbody = document.getElementById('tableTransaksi');
        const emptyMsg = document.getElementById('emptyTransaksi');
        if (displayData.length === 0) {
            tbody.innerHTML = '';
            emptyMsg.classList.remove('hidden');
        } else {
            emptyMsg.classList.add('hidden');
            tbody.innerHTML = displayData.map(trx => `
                <tr class="border-b border-gray-100 hover:bg-white/40">
                    <td class="py-3 px-4 font-mono text-xs">${trx.id}</td>
                    <td class="py-3 px-4">${trx.tanggal}</td>
                    <td class="py-3 px-4">${trx.kasir}</td>
                    <td class="py-3 px-4">${trx.cabang}</td>
                    <td class="py-3 px-4 font-semibold">${formatRupiah(trx.total)}</td>
                    <td class="py-3 px-4 text-xs text-gray-500">${trx.items}</td>
                </tr>
            `).join('');
        }
        updateChart(displayData);
    }

    function updateChart(data) {
        const groupByDate = {};
        data.forEach(trx => {
            const tgl = trx.tanggal;
            if (!groupByDate[tgl]) groupByDate[tgl] = 0;
            groupByDate[tgl] += trx.total;
        });
        const sortedDates = Object.keys(groupByDate).sort();
        const labels = sortedDates;
        const values = sortedDates.map(d => groupByDate[d]);

        if (salesChart) salesChart.destroy();
        const ctx = document.getElementById('salesChart').getContext('2d');
        salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Penjualan (Rp)',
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
                    tooltip: { callbacks: { label: (ctx) => `Rp ${ctx.raw.toLocaleString()}` } }
                },
                scales: {
                    y: { ticks: { callback: (value) => 'Rp ' + value.toLocaleString() }, beginAtZero: true }
                }
            }
        });
    }

    function exportCSV() {
        let dataToExport = filteredTransaksi;
        const searchTerm = document.getElementById('searchTransaksi').value.toLowerCase();
        if (searchTerm) {
            dataToExport = dataToExport.filter(trx => trx.id.toLowerCase().includes(searchTerm) || trx.kasir.toLowerCase().includes(searchTerm));
        }
        if (dataToExport.length === 0) {
            alert('Tidak ada data untuk diekspor');
            return;
        }
        const headers = ['ID Transaksi', 'Tanggal', 'Kasir', 'Cabang', 'Total', 'Detail Item'];
        const rows = dataToExport.map(trx => [trx.id, trx.tanggal, trx.kasir, trx.cabang, trx.total, trx.items]);
        const csvContent = [headers, ...rows].map(row => row.join(',')).join('\n');
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.href = url;
        link.setAttribute('download', 'laporan_penjualan.csv');
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    }

    // Event listeners
    document.getElementById('periodeSelect').addEventListener('change', function() {
        const customDiv = document.getElementById('customRange');
        if (this.value === 'custom') {
            customDiv.classList.remove('hidden');
            const today = new Date().toISOString().slice(0,10);
            const weekAgo = new Date();
            weekAgo.setDate(weekAgo.getDate() - 7);
            document.getElementById('tglMulai').value = weekAgo.toISOString().slice(0,10);
            document.getElementById('tglSelesai').value = today;
        } else {
            customDiv.classList.add('hidden');
        }
    });
    document.getElementById('filterBtn').addEventListener('click', () => {
        if (filterData()) updateUI();
    });
    document.getElementById('exportBtn').addEventListener('click', exportCSV);
    document.getElementById('searchTransaksi').addEventListener('input', updateUI);

    // Inisialisasi default (minggu ini)
    document.getElementById('periodeSelect').value = 'minggu';
    document.getElementById('customRange').classList.add('hidden');
    filterData();
    updateUI();
</script>
@endsection