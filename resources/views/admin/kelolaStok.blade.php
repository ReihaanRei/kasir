{{-- resources/views/kelolaStok.blade.php --}}
@extends('layouts.app')

@section('title', 'Kelola Stok · Ini Jajans')

@section('content')
<div class="flex flex-wrap justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl md:text-3xl font-bold text-gray-800">📦 Kelola Stok</h2>
        <p class="text-gray-500">Pantau dan atur stok barang per cabang</p>
    </div>
    <div class="mt-3 md:mt-0 text-sm bg-yellow-100 px-3 py-1 rounded-full text-yellow-700">
        <i class="fas fa-bell"></i> Stok menipis: <span id="warningCount">0</span> barang
    </div>
</div>

<!-- Statistik singkat -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="glass-card p-4 flex items-center gap-3">
        <i class="fas fa-boxes text-3xl text-[#E63946]"></i>
        <div>
            <p class="text-gray-500 text-sm">Total Barang</p>
            <p class="text-2xl font-bold" id="totalBarang">0</p>
        </div>
    </div>
    <div class="glass-card p-4 flex items-center gap-3">
        <i class="fas fa-check-circle text-3xl text-green-500"></i>
        <div>
            <p class="text-gray-500 text-sm">Stok Aman</p>
            <p class="text-2xl font-bold" id="stokAman">0</p>
        </div>
    </div>
    <div class="glass-card p-4 flex items-center gap-3">
        <i class="fas fa-exclamation-triangle text-3xl text-orange-500"></i>
        <div>
            <p class="text-gray-500 text-sm">Stok Menipis</p>
            <p class="text-2xl font-bold" id="stokMenipis">0</p>
        </div>
    </div>
</div>

<!-- Filter & Pencarian -->
<div class="glass-card p-4 mb-6 flex flex-wrap gap-3 justify-between items-center">
    <div class="relative flex-1 max-w-md">
        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
        <input type="text" id="searchBarang" placeholder="Cari nama barang..." class="pl-10 pr-4 py-2 rounded-full border border-gray-300 focus:border-[#E63946] focus:ring-1 focus:ring-[#E63946] outline-none w-full bg-white/80">
    </div>
    <div class="flex gap-2">
        <select id="filterCabang" class="border border-gray-300 rounded-full px-4 py-2 bg-white/60 text-sm">
            <option value="all">Semua Cabang</option>
            <option value="Cabang Utama">Cabang Utama</option>
            <option value="Cabang Gubeng">Cabang Gubeng</option>
            <option value="Cabang Wonokromo">Cabang Wonokromo</option>
        </select>
        <select id="filterStatus" class="border border-gray-300 rounded-full px-4 py-2 bg-white/60 text-sm">
            <option value="all">Semua Status</option>
            <option value="aman">Stok Aman</option>
            <option value="menipis">Stok Menipis</option>
        </select>
    </div>
</div>

<!-- Tabel Daftar Stok -->
<div class="glass-card overflow-hidden mb-6">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-[#E63946]/5 border-b border-gray-200">
                <tr class="text-left text-gray-600">
                    <th class="py-3 px-4">ID</th>
                    <th class="py-3 px-4">Nama Barang</th>
                    <th class="py-3 px-4">Harga</th>
                    <th class="py-3 px-4">Cabang</th>
                    <th class="py-3 px-4">Stok</th>
                    <th class="py-3 px-4">Stok Minimum</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="stokTableBody"></tbody>
        </table>
    </div>
    <div id="emptyStok" class="text-center py-8 text-gray-400 hidden">Tidak ada data barang sesuai filter.</div>
</div>

<!-- Riwayat Mutasi Stok -->
<div class="glass-card p-5">
    <div class="flex justify-between items-center mb-4 flex-wrap gap-2">
        <h3 class="text-lg font-bold text-gray-800"><i class="fas fa-history text-[#E63946] mr-2"></i> Riwayat Perubahan Stok</h3>
        <button id="clearHistoryBtn" class="text-xs bg-gray-200 hover:bg-gray-300 px-3 py-1 rounded-full transition">Hapus Riwayat</button>
    </div>
    <div class="overflow-x-auto max-h-80 overflow-y-auto">
        <table class="min-w-full text-xs">
            <thead class="bg-gray-100 sticky top-0">
                <tr class="text-left text-gray-600">
                    <th class="py-2 px-3">Waktu</th>
                    <th class="py-2 px-3">Barang</th>
                    <th class="py-2 px-3">Cabang</th>
                    <th class="py-2 px-3">Aksi</th>
                    <th class="py-2 px-3">Jumlah</th>
                    <th class="py-2 px-3">Stok Akhir</th>
                    <th class="py-2 px-3">User</th>
                </tr>
            </thead>
            <tbody id="historyBody"></tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah/Kurang Stok -->
<div id="stockModal" class="fixed inset-0 bg-black/40 flex items-center justify-center z-50 modal-transition invisible opacity-0 p-4" style="transition: opacity 0.2s ease, visibility 0.2s;">
    <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-gray-800" id="modalTitle">Atur Stok</h3>
            <button id="closeModalBtn" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-xl"></i></button>
        </div>
        <div id="modalContent"></div>
    </div>
</div>

<!-- Toast Notifikasi -->
<div id="toastMessage" class="fixed bottom-5 left-1/2 transform -translate-x-1/2 z-50 hidden"></div>
@endsection

@section('scripts')
<script>
    // Data barang dengan cabang dan stok minimum
    let daftarBarang = [
        { id: 1, nama: "Dimsum Ayam Premium", harga: 25000, stok: 45, stok_min: 10, cabang: "Cabang Utama" },
        { id: 2, nama: "Dimsum Udang Mentai", harga: 32000, stok: 28, stok_min: 8, cabang: "Cabang Utama" },
        { id: 3, nama: "Mentai Sauce (100ml)", harga: 15000, stok: 7, stok_min: 5, cabang: "Cabang Utama" },
        { id: 4, nama: "Es Teh Tarik", harga: 8000, stok: 20, stok_min: 10, cabang: "Cabang Utama" },
        { id: 5, nama: "Dimsum Sayuran", harga: 18000, stok: 12, stok_min: 8, cabang: "Cabang Gubeng" },
        { id: 6, nama: "Kulit Pangsit", harga: 10000, stok: 30, stok_min: 15, cabang: "Cabang Gubeng" },
        { id: 7, nama: "Dimsum Salmon", harga: 38000, stok: 10, stok_min: 5, cabang: "Cabang Wonokromo" },
        { id: 8, nama: "Mochi Ice Cream", harga: 12000, stok: 25, stok_min: 10, cabang: "Cabang Wonokromo" },
        { id: 9, nama: "Matcha Latte", harga: 15000, stok: 3, stok_min: 5, cabang: "Cabang Utama" },
        { id: 10, nama: "Boba Milk Tea", harga: 18000, stok: 2, stok_min: 5, cabang: "Cabang Gubeng" }
    ];

    // Riwayat mutasi (ambil dari localStorage)
    let riwayatMutasi = [];

    function loadHistory() {
        const saved = localStorage.getItem('inijajans_stok_history');
        if (saved) riwayatMutasi = JSON.parse(saved);
        else riwayatMutasi = [];
        renderHistory();
    }
    function saveHistory() {
        localStorage.setItem('inijajans_stok_history', JSON.stringify(riwayatMutasi));
    }
    function tambahRiwayat(barang, cabang, aksi, jumlah, stokAkhir) {
        const now = new Date();
        const waktuStr = now.toLocaleDateString('id-ID') + ' ' + now.toLocaleTimeString('id-ID');
        riwayatMutasi.unshift({
            waktu: waktuStr,
            barang: barang.nama,
            cabang: cabang,
            aksi: aksi,
            jumlah: jumlah,
            stokAkhir: stokAkhir,
            user: "Admin"
        });
        if (riwayatMutasi.length > 100) riwayatMutasi.pop();
        saveHistory();
        renderHistory();
    }
    function renderHistory() {
        const tbody = document.getElementById('historyBody');
        if (riwayatMutasi.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center text-gray-400 py-4">Belum ada riwayat</td></tr>';
            return;
        }
        tbody.innerHTML = riwayatMutasi.map(r => `
            <tr class="border-b border-gray-100 hover:bg-gray-50">
                <td class="py-2 px-3 text-gray-500 whitespace-nowrap">${r.waktu}</td>
                <td class="py-2 px-3 font-medium">${r.barang}</td>
                <td class="py-2 px-3">${r.cabang}</td>
                <td class="py-2 px-3">
                    <span class="px-2 py-0.5 rounded-full text-xs ${r.aksi === 'Tambah Stok' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'}">
                        ${r.aksi === 'Tambah Stok' ? '+' : '-'}${r.jumlah}
                    </span>
                </td>
                <td class="py-2 px-3">${r.jumlah}</td>
                <td class="py-2 px-3">${r.stokAkhir}</td>
                <td class="py-2 px-3 text-gray-500 text-xs">${r.user}</td>
            </tr>
        `).join('');
    }
    function clearHistory() {
        if (confirm('Hapus semua riwayat perubahan stok?')) {
            riwayatMutasi = [];
            saveHistory();
            renderHistory();
            showToast('Riwayat berhasil dihapus');
        }
    }

    // Format Rupiah
    function formatRupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    // Render tabel stok
    function renderStok() {
        const searchTerm = document.getElementById('searchBarang').value.toLowerCase();
        const cabangFilter = document.getElementById('filterCabang').value;
        const statusFilter = document.getElementById('filterStatus').value;

        let filtered = daftarBarang.filter(item => {
            const matchNama = item.nama.toLowerCase().includes(searchTerm);
            const matchCabang = cabangFilter === 'all' || item.cabang === cabangFilter;
            const isLow = item.stok <= item.stok_min;
            const matchStatus = statusFilter === 'all' ||
                (statusFilter === 'aman' && !isLow) ||
                (statusFilter === 'menipis' && isLow);
            return matchNama && matchCabang && matchStatus;
        });

        // Statistik
        const total = daftarBarang.length;
        const aman = daftarBarang.filter(i => i.stok > i.stok_min).length;
        const menipis = daftarBarang.filter(i => i.stok <= i.stok_min).length;
        document.getElementById('totalBarang').innerText = total;
        document.getElementById('stokAman').innerText = aman;
        document.getElementById('stokMenipis').innerText = menipis;
        document.getElementById('warningCount').innerText = menipis;

        const tbody = document.getElementById('stokTableBody');
        const emptyMsg = document.getElementById('emptyStok');
        if (filtered.length === 0) {
            tbody.innerHTML = '';
            emptyMsg.classList.remove('hidden');
            return;
        }
        emptyMsg.classList.add('hidden');
        tbody.innerHTML = filtered.map(item => {
            const isLow = item.stok <= item.stok_min;
            const statusColor = isLow ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700';
            const statusText = isLow ? '⚠️ Menipis' : '✅ Aman';
            return `
                <tr class="border-b border-gray-100 hover:bg-white/40 transition">
                    <td class="py-3 px-4 font-mono text-xs">#${item.id}</td>
                    <td class="py-3 px-4 font-semibold">${item.nama}</td>
                    <td class="py-3 px-4">${formatRupiah(item.harga)}</td>
                    <td class="py-3 px-4">${item.cabang}</td>
                    <td class="py-3 px-4">
                        <span class="font-bold ${isLow ? 'text-red-600' : 'text-gray-800'}">${item.stok}</span>
                    </td>
                    <td class="py-3 px-4">${item.stok_min}</td>
                    <td class="py-3 px-4">
                        <span class="px-2 py-1 rounded-full text-xs font-medium ${statusColor}">${statusText}</span>
                    </td>
                    <td class="py-3 px-4 text-center whitespace-nowrap">
                        <button class="adjustStockBtn bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded-lg text-xs mr-1" data-id="${item.id}">
                            <i class="fas fa-plus-circle"></i> Tambah
                        </button>
                        <button class="reduceStockBtn bg-orange-500 hover:bg-orange-600 text-white px-2 py-1 rounded-lg text-xs" data-id="${item.id}">
                            <i class="fas fa-minus-circle"></i> Kurang
                        </button>
                    </td>
                </tr>
            `;
        }).join('');

        // Attach event listeners
        document.querySelectorAll('.adjustStockBtn').forEach(btn => {
            btn.addEventListener('click', () => openStockModal(parseInt(btn.dataset.id), 'tambah'));
        });
        document.querySelectorAll('.reduceStockBtn').forEach(btn => {
            btn.addEventListener('click', () => openStockModal(parseInt(btn.dataset.id), 'kurang'));
        });
    }

    // Modal Tambah/Kurang
    let currentEditId = null;
    const modal = document.getElementById('stockModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalContent = document.getElementById('modalContent');

    function openStockModal(id, action) {
        const barang = daftarBarang.find(b => b.id === id);
        if (!barang) return;
        currentEditId = id;
        const actionText = action === 'tambah' ? 'Tambah Stok' : 'Kurang Stok';
        modalTitle.innerText = `${actionText} - ${barang.nama} (${barang.cabang})`;
        modalContent.innerHTML = `
            <form id="stockForm">
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-1">Stok Saat Ini</label>
                    <input type="text" value="${barang.stok}" disabled class="w-full border border-gray-200 rounded-xl px-4 py-2 bg-gray-100">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-1">Jumlah yang akan ${action === 'tambah' ? 'ditambahkan' : 'dikurangkan'}</label>
                    <input type="number" id="qtyInput" min="1" value="1" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:border-[#E63946] focus:ring-1 focus:ring-[#E63946] outline-none">
                </div>
                <div class="flex gap-3 justify-end">
                    <button type="button" id="cancelModalBtn" class="px-4 py-2 border border-gray-300 rounded-full text-gray-600 hover:bg-gray-100">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-[#E63946] hover:bg-red-700 text-white rounded-full font-semibold">Simpan</button>
                </div>
            </form>
        `;
        modal.classList.remove('invisible', 'opacity-0');
        modal.classList.add('visible', 'opacity-100');

        const form = document.getElementById('stockForm');
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const qty = parseInt(document.getElementById('qtyInput').value);
            if (isNaN(qty) || qty <= 0) {
                showToast('Masukkan jumlah yang valid', true);
                return;
            }
            const index = daftarBarang.findIndex(b => b.id === currentEditId);
            if (index === -1) return;
            const barangSebelum = daftarBarang[index];
            let stokLama = barangSebelum.stok;
            let stokBaru;
            let aksiText;
            if (action === 'tambah') {
                stokBaru = stokLama + qty;
                aksiText = 'Tambah Stok';
            } else {
                if (stokLama - qty < 0) {
                    showToast('Stok tidak boleh negatif!', true);
                    return;
                }
                stokBaru = stokLama - qty;
                aksiText = 'Kurang Stok';
            }
            daftarBarang[index].stok = stokBaru;
            tambahRiwayat(barangSebelum, barangSebelum.cabang, aksiText, qty, stokBaru);
            renderStok();
            closeModal();
            showToast(`${aksiText} ${qty} untuk ${barangSebelum.nama} berhasil`);
        });
    }

    function closeModal() {
        modal.classList.add('invisible', 'opacity-0');
        modal.classList.remove('visible', 'opacity-100');
    }

    document.getElementById('closeModalBtn').addEventListener('click', closeModal);
    document.addEventListener('click', (e) => {
        if (e.target.id === 'cancelModalBtn') closeModal();
    });
    window.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });

    // Toast
    function showToast(msg, isError = false) {
        const toast = document.getElementById('toastMessage');
        toast.innerHTML = `<div class="bg-gray-800 text-white px-5 py-3 rounded-full shadow-lg text-sm flex items-center gap-2"><i class="fas ${isError ? 'fa-exclamation-triangle' : 'fa-check-circle'}"></i> ${msg}</div>`;
        toast.classList.remove('hidden');
        setTimeout(() => toast.classList.add('hidden'), 2500);
    }

    // Event listeners filter
    document.getElementById('searchBarang').addEventListener('input', renderStok);
    document.getElementById('filterCabang').addEventListener('change', renderStok);
    document.getElementById('filterStatus').addEventListener('change', renderStok);
    document.getElementById('clearHistoryBtn').addEventListener('click', clearHistory);

    // Initial load
    loadHistory();
    renderStok();
</script>
@endsection