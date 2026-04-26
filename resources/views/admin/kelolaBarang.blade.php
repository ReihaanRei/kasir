{{-- resources/views/kelolaBarang.blade.php --}}
@extends('layouts.app')

@section('title', 'Kelola Barang · Ini Jajans')

@section('content')
<div class="flex flex-wrap justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl md:text-3xl font-bold text-gray-800">🍜 Kelola Barang</h2>
        <p class="text-gray-500">Tambah, edit, atau hapus produk dimsum premium</p>
    </div>
    <button id="btnTambahBarang" class="bg-[#E63946] hover:bg-red-700 text-white font-bold py-2 px-5 rounded-full shadow-md flex items-center gap-2 transition-all btn-hover mt-3 md:mt-0">
        <i class="fas fa-plus-circle"></i> Tambah Barang
    </button>
</div>

<!-- Filter & Pencarian -->
<div class="glass-card p-4 mb-6 flex flex-wrap gap-3 justify-between items-center">
    <div class="relative flex-1 max-w-md">
        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
        <input type="text" id="searchInput" placeholder="Cari nama barang..." class="pl-10 pr-4 py-2 rounded-full border border-gray-300 focus:border-[#E63946] focus:ring-1 focus:ring-[#E63946] outline-none w-full bg-white/80">
    </div>
    <select id="cabangFilter" class="border border-gray-300 rounded-full px-4 py-2 bg-white/60 text-sm">
        <option value="all">Semua Cabang</option>
        <option value="Cabang Utama">Cabang Utama</option>
        <option value="Cabang Gubeng">Cabang Gubeng</option>
        <option value="Cabang Wonokromo">Cabang Wonokromo</option>
    </select>
</div>

<!-- Tabel Daftar Barang -->
<div class="glass-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-[#E63946]/5 border-b border-gray-200">
                <tr class="text-left text-gray-600">
                    <th class="py-3 px-4">ID</th>
                    <th class="py-3 px-4">Nama Barang</th>
                    <th class="py-3 px-4">Harga</th>
                    <th class="py-3 px-4">Stok</th>
                    <th class="py-3 px-4">Cabang</th>
                    <th class="py-3 px-4 text-center">Aksi</th>
                <tr>
            </thead>
            <tbody id="tableBody">
                <!-- Data dari JS -->
            </tbody>
        </table>
    </div>
    <div id="emptyMessage" class="text-center py-8 text-gray-400 hidden">Belum ada data barang. Klik "Tambah Barang" untuk menambahkan.</div>
</div>

<!-- Modal Form Tambah/Edit Barang -->
<div id="modalBarang" class="fixed inset-0 bg-black/40 flex items-center justify-center z-50 modal-transition invisible opacity-0 p-4" style="transition: opacity 0.2s ease, visibility 0.2s;">
    <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-gray-800" id="modalTitle">Tambah Barang</h3>
            <button id="closeModalBtn" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-xl"></i></button>
        </div>
        <form id="barangForm">
            <input type="hidden" id="editId" value="">
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-1">Nama Barang</label>
                <input type="text" id="namaBarang" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:border-[#E63946] focus:ring-1 focus:ring-[#E63946] outline-none">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-1">Harga (Rp)</label>
                <input type="number" id="hargaBarang" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:border-[#E63946] focus:ring-1 focus:ring-[#E63946] outline-none">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-1">Stok</label>
                <input type="number" id="stokBarang" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:border-[#E63946] focus:ring-1 focus:ring-[#E63946] outline-none">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-1">Cabang</label>
                <select id="cabangBarang" class="w-full border border-gray-300 rounded-xl px-4 py-2">
                    <option value="Cabang Utama">Cabang Utama</option>
                    <option value="Cabang Gubeng">Cabang Gubeng</option>
                    <option value="Cabang Wonokromo">Cabang Wonokromo</option>
                </select>
            </div>
            <div class="flex gap-3 justify-end">
                <button type="button" id="cancelModalBtn" class="px-4 py-2 border border-gray-300 rounded-full text-gray-600 hover:bg-gray-100">Batal</button>
                <button type="submit" class="px-5 py-2 bg-[#E63946] hover:bg-red-700 text-white rounded-full font-semibold">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Toast Notifikasi -->
<div id="toastMessage" class="fixed bottom-5 left-1/2 transform -translate-x-1/2 z-50 hidden"></div>

@endsection

@section('scripts')
<script>
    // Data dummy awal
    let daftarBarang = [
        { id: 1, nama: "Dimsum Ayam Premium", harga: 25000, stok: 45, cabang: "Cabang Utama" },
        { id: 2, nama: "Dimsum Udang Mentai", harga: 32000, stok: 28, cabang: "Cabang Utama" },
        { id: 3, nama: "Mentai Sauce (100ml)", harga: 15000, stok: 7, cabang: "Cabang Utama" },
        { id: 4, nama: "Es Teh Tarik", harga: 8000, stok: 20, cabang: "Cabang Utama" },
        { id: 5, nama: "Dimsum Sayuran", harga: 18000, stok: 12, cabang: "Cabang Gubeng" },
        { id: 6, nama: "Kulit Pangsit", harga: 10000, stok: 30, cabang: "Cabang Gubeng" },
        { id: 7, nama: "Dimsum Salmon", harga: 38000, stok: 10, cabang: "Cabang Wonokromo" },
        { id: 8, nama: "Mochi Ice Cream", harga: 12000, stok: 25, cabang: "Cabang Wonokromo" }
    ];
    let nextId = 9;

    // Format Rupiah
    function formatRupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    // Toast notification
    function showToast(msg, isError = false) {
        const toast = document.getElementById('toastMessage');
        toast.innerHTML = `<div class="bg-gray-800 text-white px-5 py-3 rounded-full shadow-lg text-sm flex items-center gap-2"><i class="fas ${isError ? 'fa-exclamation-triangle' : 'fa-check-circle'}"></i> ${msg}</div>`;
        toast.classList.remove('hidden');
        setTimeout(() => toast.classList.add('hidden'), 2500);
    }

    // Render tabel
    function renderTable() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const cabangFilter = document.getElementById('cabangFilter').value;
        let filtered = daftarBarang.filter(item => {
            const matchNama = item.nama.toLowerCase().includes(searchTerm);
            const matchCabang = cabangFilter === 'all' || item.cabang === cabangFilter;
            return matchNama && matchCabang;
        });
        const tbody = document.getElementById('tableBody');
        const emptyMsg = document.getElementById('emptyMessage');
        if (filtered.length === 0) {
            tbody.innerHTML = '';
            emptyMsg.classList.remove('hidden');
            return;
        }
        emptyMsg.classList.add('hidden');
        tbody.innerHTML = filtered.map(item => `
            <tr class="border-b border-gray-100 hover:bg-white/40 transition">
                <td class="py-3 px-4 font-mono text-xs">#${item.id}</td>
                <td class="py-3 px-4 font-semibold">${item.nama}</td>
                <td class="py-3 px-4">${formatRupiah(item.harga)}</td>
                <td class="py-3 px-4">
                    <span class="px-2 py-1 rounded-full text-xs font-medium ${item.stok <= 5 ? 'bg-red-100 text-red-700' : item.stok <= 10 ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700'}">
                        ${item.stok} pcs
                    </span>
                </td>
                <td class="py-3 px-4">${item.cabang}</td>
                <td class="py-3 px-4 text-center">
                    <button class="editBtn text-blue-500 hover:text-blue-700 mx-1" data-id="${item.id}"><i class="fas fa-edit"></i></button>
                    <button class="deleteBtn text-red-500 hover:text-red-700 mx-1" data-id="${item.id}"><i class="fas fa-trash-alt"></i></button>
                </td>
             </tr>
        `).join('');

        // Event listeners edit & hapus
        document.querySelectorAll('.editBtn').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = parseInt(btn.dataset.id);
                const barang = daftarBarang.find(b => b.id === id);
                if (barang) openModal('edit', barang);
            });
        });
        document.querySelectorAll('.deleteBtn').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = parseInt(btn.dataset.id);
                if (confirm('Yakin ingin menghapus barang ini?')) {
                    daftarBarang = daftarBarang.filter(b => b.id !== id);
                    renderTable();
                    showToast('Barang berhasil dihapus');
                }
            });
        });
    }

    // Modal handling
    const modal = document.getElementById('modalBarang');
    const modalTitle = document.getElementById('modalTitle');
    const editIdInput = document.getElementById('editId');
    const namaInput = document.getElementById('namaBarang');
    const hargaInput = document.getElementById('hargaBarang');
    const stokInput = document.getElementById('stokBarang');
    const cabangSelect = document.getElementById('cabangBarang');
    const form = document.getElementById('barangForm');

    function openModal(mode, data = null) {
        if (mode === 'add') {
            modalTitle.innerText = 'Tambah Barang';
            editIdInput.value = '';
            namaInput.value = '';
            hargaInput.value = '';
            stokInput.value = '';
            cabangSelect.value = 'Cabang Utama';
        } else if (mode === 'edit' && data) {
            modalTitle.innerText = 'Edit Barang';
            editIdInput.value = data.id;
            namaInput.value = data.nama;
            hargaInput.value = data.harga;
            stokInput.value = data.stok;
            cabangSelect.value = data.cabang;
        }
        modal.classList.remove('invisible', 'opacity-0');
        modal.classList.add('visible', 'opacity-100');
    }

    function closeModal() {
        modal.classList.add('invisible', 'opacity-0');
        modal.classList.remove('visible', 'opacity-100');
    }

    document.getElementById('btnTambahBarang').addEventListener('click', () => openModal('add'));
    document.getElementById('closeModalBtn').addEventListener('click', closeModal);
    document.getElementById('cancelModalBtn').addEventListener('click', closeModal);
    window.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });

    // Submit form
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const id = editIdInput.value ? parseInt(editIdInput.value) : null;
        const nama = namaInput.value.trim();
        const harga = parseInt(hargaInput.value);
        const stok = parseInt(stokInput.value);
        const cabang = cabangSelect.value;
        if (!nama || isNaN(harga) || isNaN(stok)) {
            showToast('Harap isi semua data dengan benar', true);
            return;
        }
        if (id) {
            const index = daftarBarang.findIndex(b => b.id === id);
            if (index !== -1) {
                daftarBarang[index] = { ...daftarBarang[index], nama, harga, stok, cabang };
                showToast('Barang berhasil diperbarui');
            }
        } else {
            const newBarang = { id: nextId++, nama, harga, stok, cabang };
            daftarBarang.push(newBarang);
            showToast('Barang berhasil ditambahkan');
        }
        renderTable();
        closeModal();
    });

    // Filter event
    document.getElementById('searchInput').addEventListener('input', renderTable);
    document.getElementById('cabangFilter').addEventListener('change', renderTable);

    renderTable();
</script>
@endsection