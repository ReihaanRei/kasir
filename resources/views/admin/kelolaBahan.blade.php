{{-- resources/views/admin/kelolaBahan.blade.php --}}
@extends('layouts.app')

@section('title', 'Kelola Bahan Baku · Ini Jajans')

@section('content')
    <div class="flex flex-wrap justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">📦 Kelola Bahan Baku</h2>
            <p class="text-gray-500">Tambah, edit, atau hapus jenis bahan dasar & adonan produksi</p>
        </div>
        <button id="btnTambahBahan"
            class="bg-[#E63946] hover:bg-red-700 text-white font-bold py-2.5 px-6 rounded-full shadow-md flex items-center gap-2 transition-all btn-hover mt-3 md:mt-0">
            <i class="fas fa-plus-circle"></i> Tambah Bahan Baku
        </button>
    </div>

    <!-- Filter & Pencarian -->
    <div class="glass-card p-4 mb-6">
        <form method="GET" action="{{ url('/adminKelolaBahan') }}" class="flex flex-wrap gap-3 justify-between items-end" id="searchForm">
            <div class="relative flex-1 max-w-md">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama bahan baku..."
                    class="pl-10 pr-4 py-2.5 rounded-full border border-gray-300 focus:ring-2 focus:ring-[#E63946]/20 focus:border-[#E63946] outline-none w-full bg-white/80 transition">
            </div>
            <div class="flex flex-wrap gap-2">
                <select name="kategori" class="border border-gray-300 rounded-full px-4 py-2.5 bg-white/80 focus:ring-2 focus:ring-[#E63946]/20 focus:border-[#E63946] outline-none">
                    <option value="all">📁 Semua Kategori</option>
                    @foreach ($kategoris as $k)
                        <option value="{{ $k->id }}" {{ request('kategori') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                    @endforeach
                </select>
                @if (request('search') || request('kategori'))
                    <a href="{{ url('/adminKelolaBahan') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2.5 rounded-full text-sm transition flex items-center gap-2">
                        <i class="fas fa-times"></i> Reset
                    </a>
                @endif
                <button type="submit" class="bg-[#E63946] hover:bg-red-700 text-white px-5 py-2.5 rounded-full text-sm transition flex items-center gap-2">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Loading Overlay untuk Tabel -->
    <div id="tableLoadingOverlay" class="hidden fixed inset-0 bg-black/20 backdrop-blur-sm z-40 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-6 shadow-2xl flex flex-col items-center gap-3">
            <div class="loading-spinner"></div>
            <p class="text-gray-600 text-sm font-medium">Memuat data bahan...</p>
        </div>
    </div>

    <!-- Tabel Daftar Bahan Baku -->
    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-[#E63946]/5 border-b border-gray-200">
                    <tr class="text-left text-gray-600">
                        <th class="py-3 px-4">ID</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Nama Bahan Baku</th>
                        <th class="py-3 px-4">Stok Total (Semua Cabang)</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse($bahan as $item)
                        <tr class="border-b border-gray-100 hover:bg-white/40 transition group bg-white/10">
                            <td class="py-4 px-4 text-xs font-mono">#{{ $item->id }}</td>
                            <td class="py-4 px-4">
                                <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-xs font-medium border border-blue-100">
                                    {{ $item->kategori->nama ?? '-' }}
                                </span>
                            </td>
                            <td class="py-4 px-4 font-semibold text-gray-800">
                                {{ $item->nama }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="text-lg font-bold {{ $item->stoks->sum('stok') <= 15 ? 'text-red-600' : 'text-gray-800' }}">
                                    {{ $item->stoks->sum('stok') }}
                                </span> <span class="text-xs text-gray-500">pcs</span>
                                
                                <!-- Rincian Stok Cabang -->
                                <div class="flex flex-wrap gap-1.5 mt-1.5">
                                    @foreach($item->stoks as $stok)
                                        <span class="inline-flex items-center gap-1 text-[9px] font-medium text-gray-500 bg-gray-50 border border-gray-200 px-2 py-0.5 rounded-full">
                                            <i class="fas fa-store text-[#E63946]"></i>
                                            {{ $stok->cabang->nama ?? 'Cabang' }}: <b class="text-gray-700">{{ $stok->stok }}</b>
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="py-4 px-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                     <button class="btn-edit-bahan w-8 h-8 rounded-full bg-blue-50 text-blue-500 hover:bg-blue-500 hover:text-white transition flex items-center justify-center"
                                         data-id="{{ $item->id }}"
                                         data-nama="{{ $item->nama }}"
                                         data-kategori_id="{{ $item->kategori_id ?? 'null' }}">
                                         <i class="fas fa-edit text-sm"></i>
                                     </button>
                                     <form action="{{ url('/adminKelolaBahan/delete/' . $item->id) }}" method="POST" class="inline delete-form" onsubmit="return confirmDelete(event, '{{ addslashes($item->nama) }}')">
                                         @csrf
                                         <button type="submit" class="w-8 h-8 rounded-full bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition flex items-center justify-center">
                                             <i class="fas fa-trash-alt text-sm"></i>
                                         </button>
                                     </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr id="emptyRow">
                            <td colspan="5" class="text-center py-12">
                                <div class="flex flex-col items-center gap-3">
                                    <i class="fas fa-mortar-pestle text-5xl text-gray-300"></i>
                                    <p class="text-gray-400">Belum ada data bahan baku</p>
                                    <button onclick="openModalAdd()" class="mt-2 bg-[#E63946] text-white px-4 py-2 rounded-full text-sm">
                                        <i class="fas fa-plus-circle"></i> Tambah Bahan Sekarang
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($bahan->hasPages())
            <div class="px-4 py-3 border-t border-gray-100 flex justify-between items-center bg-white/30">
                <span class="text-xs text-gray-500">
                    Menampilkan {{ $bahan->firstItem() ?? 0 }} - {{ $bahan->lastItem() ?? 0 }} dari {{ $bahan->total() }} bahan
                </span>
                <div>
                    {{ $bahan->links() }}
                </div>
            </div>
        @endif
    </div>

    <!-- Modal Form Tambah/Edit Bahan Baku -->
    <div id="modalBahan" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 modal-transition invisible opacity-0 p-4" style="transition: opacity 0.25s ease, visibility 0.25s;">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl transform transition-all scale-95">
            <div class="flex justify-between items-center mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#E63946]/10 flex items-center justify-center">
                        <i class="fas fa-mortar-pestle text-[#E63946]"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800" id="modalTitle">Tambah Bahan Baku</h3>
                </div>
                <button id="closeModalBtn" class="text-gray-400 hover:text-gray-600 transition w-8 h-8 rounded-full hover:bg-gray-100">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form method="POST" action="{{ url('/adminKelolaBahan/store') }}" id="bahanForm">
                @csrf
                <input type="hidden" name="id" id="editId">

                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2"><i class="fas fa-tag mr-2 text-[#E63946]"></i> Nama Bahan Baku</label>
                        <input type="text" name="nama" id="namaBahan" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition" required placeholder="Contoh: Dimsum Mozzarella (pcs)">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2"><i class="fas fa-layer-group mr-2 text-[#E63946]"></i> Kategori</label>
                        <select name="kategori_id" id="kategoriSelect" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategoris as $k)
                                <option value="{{ $k->id }}">{{ $k->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex gap-3 justify-end mt-6 pt-4 border-t border-gray-100">
                    <button type="button" id="cancelModalBtn" class="px-5 py-2 border border-gray-300 rounded-full text-gray-600 hover:bg-gray-100 transition font-medium">Batal</button>
                    <button type="submit" id="submitBtn" class="px-5 py-2 bg-[#E63946] hover:bg-red-700 text-white rounded-full font-semibold transition flex items-center gap-2">
                        <i class="fas fa-save"></i> <span class="btn-text">Simpan</span> <span class="btn-loading hidden">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Loading Overlay Global untuk Submit -->
    <div id="globalLoading" class="hidden fixed inset-0 bg-black/30 backdrop-blur-sm z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-6 shadow-2xl flex flex-col items-center gap-3">
            <div class="loading-ripple"></div>
            <p class="text-gray-600 text-sm font-medium" id="loadingMessage">Menyimpan data...</p>
        </div>
    </div>

    <!-- Toast Notifikasi -->
    <div id="toastMessage" class="fixed bottom-5 left-1/2 transform -translate-x-1/2 z-50 hidden"></div>

    <style>
        .modal-transition .bg-white { transition: transform 0.25s ease; }
        .modal-transition.visible .bg-white { transform: scale(1); }
        .modal-transition:not(.visible) .bg-white { transform: scale(0.95); }
        .loading-spinner { width: 40px; height: 40px; border: 3px solid #f3f3f3; border-top: 3px solid #E63946; border-radius: 50%; animation: spin 0.8s linear infinite; }
        .loading-ripple { position: relative; width: 50px; height: 50px; }
        .loading-ripple::before, .loading-ripple::after { content: ''; position: absolute; border: 3px solid #E63946; border-radius: 50%; animation: ripple 1.8s ease-out infinite; }
        .loading-ripple::after { animation-delay: -0.9s; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        @keyframes ripple { 0% { width: 0; height: 0; opacity: 0.6; } 100% { width: 80px; height: 80px; opacity: 0; } }
        .btn-loading-state { opacity: 0.7; cursor: not-allowed !important; }
        .btn-loading-state .btn-text { display: none; }
        .btn-loading-state .btn-loading { display: inline-block; }
    </style>
@endsection

@section('scripts')
    <script>
        function showToast(msg, isError = false) {
            const toast = document.getElementById('toastMessage');
            toast.innerHTML = `<div class="bg-gray-800 text-white px-5 py-3 rounded-full shadow-lg text-sm flex items-center gap-2"><i class="fas ${isError ? 'fa-exclamation-triangle' : 'fa-check-circle'}"></i> ${msg}</div>`;
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 3000);
        }

        function showGlobalLoading(message = 'Menyimpan data...') {
            const overlay = document.getElementById('globalLoading');
            const msgSpan = document.getElementById('loadingMessage');
            msgSpan.innerText = message;
            overlay.classList.remove('hidden');
        }
        function hideGlobalLoading() { document.getElementById('globalLoading').classList.add('hidden'); }
        function showTableLoading() { document.getElementById('tableLoadingOverlay').classList.remove('hidden'); }
        function hideTableLoading() { document.getElementById('tableLoadingOverlay').classList.add('hidden'); }

        function setButtonLoading(btn, isLoading) {
            if (isLoading) { btn.classList.add('btn-loading-state'); btn.disabled = true; }
            else { btn.classList.remove('btn-loading-state'); btn.disabled = false; }
        }

        const modal = document.getElementById('modalBahan');
        const modalTitle = document.getElementById('modalTitle');
        const editIdInput = document.getElementById('editId');
        const namaInput = document.getElementById('namaBahan');
        const kategoriSelect = document.getElementById('kategoriSelect');
        const form = document.getElementById('bahanForm');
        const submitBtn = document.getElementById('submitBtn');

        function openModalAdd() {
            modalTitle.innerText = 'Tambah Bahan Baku';
            editIdInput.value = '';
            namaInput.value = '';
            kategoriSelect.value = '';

            form.action = '{{ url('/adminKelolaBahan/store') }}';
            modal.classList.remove('invisible', 'opacity-0');
            modal.classList.add('visible', 'opacity-100');
            document.body.style.overflow = 'hidden';
        }

        function openModalEdit(id, nama, kategori_id) {
            modalTitle.innerText = 'Edit Bahan Baku';
            editIdInput.value = id;
            namaInput.value = nama;
            kategoriSelect.value = kategori_id;

            form.action = '{{ url('/adminKelolaBahan/update') }}';
            modal.classList.remove('invisible', 'opacity-0');
            modal.classList.add('visible', 'opacity-100');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            modal.classList.add('invisible', 'opacity-0');
            modal.classList.remove('visible', 'opacity-100');
            document.body.style.overflow = '';
        }

        // Bind Edit buttons
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-edit-bahan');
            if (btn) {
                const id = btn.dataset.id;
                const nama = btn.dataset.nama;
                const kategori_id = btn.dataset.kategori_id;
                openModalEdit(id, nama, kategori_id);
            }
        });

        form.addEventListener('submit', function(e) {
            if (!namaInput.value.trim()) { e.preventDefault(); showToast('Nama bahan baku harus diisi', true); return; }
            if (!kategoriSelect.value) { e.preventDefault(); showToast('Kategori harus dipilih', true); return; }

            showGlobalLoading(modalTitle.innerText === 'Tambah Bahan Baku' ? 'Menambahkan bahan baku...' : 'Menyimpan perubahan...');
            setButtonLoading(submitBtn, true);
        });

        function confirmDelete(event, bahanName) {
            event.preventDefault();
            if (confirm(`Yakin ingin menghapus bahan baku "${bahanName}"? Semua data stok terkait di seluruh cabang akan ikut terhapus.`)) {
                showGlobalLoading('Menghapus bahan baku...');
                event.target.submit();
            }
            return false;
        }

        document.querySelectorAll('.pagination a').forEach(link => {
            link.addEventListener('click', () => showTableLoading());
        });

        document.getElementById('btnTambahBahan').addEventListener('click', openModalAdd);
        document.getElementById('closeModalBtn').addEventListener('click', closeModal);
        document.getElementById('cancelModalBtn').addEventListener('click', closeModal);
        window.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
        window.addEventListener('load', () => { hideGlobalLoading(); hideTableLoading(); });

        const searchForm = document.getElementById('searchForm');
        if (searchForm) searchForm.addEventListener('submit', () => showTableLoading());

        @if(session('success')) showToast('{{ session('success') }}'); @endif
        @if(session('error')) showToast('{{ session('error') }}', true); @endif
        @if($errors->any()) showToast('{{ $errors->first() }}', true); @endif
    </script>
@endsection
