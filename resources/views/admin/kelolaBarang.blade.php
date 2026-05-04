{{-- resources/views/admin/kelolaBarang.blade.php --}}
@extends('layouts.app')

@section('title', 'Kelola Barang · Ini Jajans')

@section('content')
    <div class="flex flex-wrap justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">🍜 Kelola Barang</h2>
            <p class="text-gray-500">Tambah, edit, atau hapus produk dimsum premium</p>
        </div>
        <button id="btnTambahBarang"
            class="bg-[#E63946] hover:bg-red-700 text-white font-bold py-2.5 px-6 rounded-full shadow-md flex items-center gap-2 transition-all btn-hover mt-3 md:mt-0">
            <i class="fas fa-plus-circle"></i> Tambah Barang
        </button>
    </div>

    <!-- Statistik Barang & Kategori -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="glass-card p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-[#E63946]/10 flex items-center justify-center">
                <i class="fas fa-boxes text-2xl text-[#E63946]"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Total Barang</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalBarang }}</p>
            </div>
        </div>
        <div class="glass-card p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                <i class="fas fa-layer-group text-2xl text-blue-600"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Total Kategori</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalKategori }}</p>
            </div>
        </div>
    </div>

    <!-- Bagian Kelola Kategori (dipindahkan ke atas) -->
    <div class="glass-card p-5 mb-6">
        <div class="flex flex-wrap justify-between items-center mb-4">
            <h3 class="font-bold text-gray-700"><i class="fas fa-tags text-[#E63946] mr-2"></i> Kelola Kategori</h3>
        </div>

        <!-- Form Tambah Kategori -->
        <form method="POST" action="{{ url('/adminKelolaBarang/kategori/store') }}" class="flex flex-wrap gap-3 mb-4" id="formTambahKategori">
            @csrf
            <input type="text" name="nama" placeholder="Nama kategori baru..." 
                class="flex-1 min-w-[200px] border border-gray-300 rounded-full px-4 py-2 focus:ring-2 focus:ring-[#E63946]/20 focus:border-[#E63946] outline-none transition bg-white/80"
                required>
            <button type="submit" class="bg-[#E63946] hover:bg-red-700 text-white px-5 py-2 rounded-full transition shadow-md btn-hover">
                <i class="fas fa-plus-circle mr-1"></i> Tambah Kategori
            </button>
        </form>

        <!-- Daftar Kategori (sebagai badge) -->
        <div class="flex flex-wrap gap-2">
            @forelse ($kategoris as $k)
                <div class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 rounded-full px-3 py-1.5 text-sm transition">
                    <span class="font-medium text-gray-700">{{ $k->nama }}</span>
                    <form method="POST" action="{{ url('/adminKelolaBarang/kategori/delete/' . $k->id) }}" class="inline" onsubmit="return confirm('Hapus kategori {{ addslashes($k->nama) }}? Semua barang dengan kategori ini akan kehilangan kategori.')">
                        @csrf
                        <button type="submit" class="text-red-500 hover:text-red-700 transition">
                            <i class="fas fa-times-circle"></i>
                        </button>
                    </form>
                </div>
            @empty
                <p class="text-gray-400 text-sm">Belum ada kategori. Silakan tambah kategori terlebih dahulu.</p>
            @endforelse
        </div>
    </div>

    <!-- Filter & Pencarian -->
    <div class="glass-card p-4 mb-6">
        <form method="GET" action="{{ url('/adminKelolaBarang') }}" class="flex flex-wrap gap-3 justify-between items-end">
            <div class="relative flex-1 max-w-md">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama barang..."
                    class="pl-10 pr-4 py-2.5 rounded-full border border-gray-300 focus:ring-2 focus:ring-[#E63946]/20 focus:border-[#E63946] outline-none w-full bg-white/80 transition">
            </div>
            <div class="flex flex-wrap gap-2">
                <select name="kategori" class="border border-gray-300 rounded-full px-4 py-2.5 bg-white/80 focus:ring-2 focus:ring-[#E63946]/20 focus:border-[#E63946] outline-none">
                    <option value="all">Semua Kategori</option>
                    @foreach ($kategoris as $k)
                        <option value="{{ $k->id }}" {{ request('kategori') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                    @endforeach
                </select>
                @if (request('search') || request('kategori'))
                    <a href="{{ url('/adminKelolaBarang') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2.5 rounded-full text-sm transition flex items-center gap-2">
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
            <p class="text-gray-600 text-sm font-medium">Memuat data barang...</p>
        </div>
    </div>

    <!-- Tabel Daftar Barang -->
    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-[#E63946]/5 border-b border-gray-200">
                    <tr class="text-left text-gray-600">
                        <th class="py-3 px-4">ID</th>
                        <th class="py-3 px-4">Gambar</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Nama Barang</th>
                        <th class="py-3 px-4">Harga</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse($barangs as $barang)
                        <tr class="border-b border-gray-100 hover:bg-white/40 transition group">
                            <td class="py-3 px-4 text-xs font-mono">#{{ $barang->id }}</td>
                            <td class="py-3 px-4">
                                <div class="w-12 h-12 rounded-lg overflow-hidden bg-[#FFF3E6] flex items-center justify-center shadow-sm">
                                    @if ($barang->gambar_url)
                                        <img src="{{ $barang->gambar_url }}" class="w-full h-full object-cover">
                                    @else
                                        <i class="fas fa-utensils text-gray-400 text-xl"></i>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="bg-gray-100 px-2 py-1 rounded-full text-xs text-gray-700">
                                    {{ $barang->kategori->nama ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-gray-800">{{ $barang->nama }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="text-[#E63946] font-bold">Rp {{ number_format($barang->harga, 0, ',', '.') }}</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button onclick='openModalEdit({{ $barang->id }}, "{{ addslashes($barang->nama) }}", {{ $barang->harga }}, {{ $barang->kategori_id ?? 'null' }})'
                                        class="w-8 h-8 rounded-full bg-blue-50 text-blue-500 hover:bg-blue-500 hover:text-white transition flex items-center justify-center">
                                        <i class="fas fa-edit text-sm"></i>
                                    </button>
                                    <form action="{{ url('/adminKelolaBarang/delete/' . $barang->id) }}" method="POST" class="inline delete-form" onsubmit="return confirmDelete(event, '{{ addslashes($barang->nama) }}')">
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
                            <td colspan="6" class="text-center py-12">
                                <div class="flex flex-col items-center gap-3">
                                    <i class="fas fa-box-open text-5xl text-gray-300"></i>
                                    <p class="text-gray-400">Belum ada data barang</p>
                                    <button onclick="openModalAdd()" class="mt-2 bg-[#E63946] text-white px-4 py-2 rounded-full text-sm">
                                        <i class="fas fa-plus-circle"></i> Tambah Barang Sekarang
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($barangs->hasPages())
            <div class="px-4 py-3 border-t border-gray-100">
                {{ $barangs->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Form Tambah/Edit Barang (sama seperti sebelumnya, sudah termasuk kategori) -->
    <div id="modalBarang" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 modal-transition invisible opacity-0 p-4" style="transition: opacity 0.25s ease, visibility 0.25s;">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl transform transition-all scale-95">
            <div class="flex justify-between items-center mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#E63946]/10 flex items-center justify-center">
                        <i class="fas fa-box-open text-[#E63946]"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800" id="modalTitle">Tambah Barang</h3>
                </div>
                <button id="closeModalBtn" class="text-gray-400 hover:text-gray-600 transition w-8 h-8 rounded-full hover:bg-gray-100">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form method="POST" action="{{ url('/adminKelolaBarang/store') }}" enctype="multipart/form-data" id="barangForm">
                @csrf
                <input type="hidden" name="id" id="editId">

                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2"><i class="fas fa-tag mr-2 text-[#E63946]"></i> Nama Barang</label>
                        <input type="text" name="nama" id="namaBarang" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition" required placeholder="Contoh: Dimsum Ayam Premium">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2"><i class="fas fa-money-bill-wave mr-2 text-[#E63946]"></i> Harga (Rp)</label>
                        <input type="number" name="harga" id="hargaBarang" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition" required placeholder="0">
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
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2"><i class="fas fa-image mr-2 text-[#E63946]"></i> Gambar Produk</label>
                        <div class="relative">
                            <input type="file" name="gambar" id="gambarInput" accept="image/*" class="hidden">
                            <div id="gambarPreview" class="w-32 h-32 rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 flex flex-col items-center justify-center cursor-pointer hover:border-[#E63946] transition group">
                                <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 group-hover:text-[#E63946]"></i>
                                <span class="text-xs text-gray-400 mt-1 group-hover:text-[#E63946]">Upload Gambar</span>
                            </div>
                            <div id="gambarPreviewImage" class="hidden relative w-32 h-32 rounded-xl overflow-hidden border border-gray-200">
                                <img id="previewImg" class="w-full h-full object-cover">
                                <button type="button" id="removeImage" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 text-xs flex items-center justify-center hover:bg-red-600">×</button>
                            </div>
                            <div id="uploadLoading" class="hidden absolute inset-0 bg-white/80 rounded-xl flex items-center justify-center">
                                <div class="loading-dots"></div>
                            </div>
                        </div>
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
        /* (Semua style yang sudah ada tetap dipertahankan) */
        .modal-transition .bg-white { transition: transform 0.25s ease; }
        .modal-transition.visible .bg-white { transform: scale(1); }
        .modal-transition:not(.visible) .bg-white { transform: scale(0.95); }
        .loading-spinner { width: 40px; height: 40px; border: 3px solid #f3f3f3; border-top: 3px solid #E63946; border-radius: 50%; animation: spin 0.8s linear infinite; }
        .loading-dots { display: flex; gap: 6px; }
        .loading-dots::before, .loading-dots::after, .loading-dots { content: ''; width: 8px; height: 8px; border-radius: 50%; background-color: #E63946; animation: bounce 1.4s infinite ease-in-out both; }
        .loading-dots::before { content: ''; animation-delay: -0.32s; }
        .loading-dots::after { content: ''; animation-delay: -0.16s; }
        .loading-ripple { position: relative; width: 50px; height: 50px; }
        .loading-ripple::before, .loading-ripple::after { content: ''; position: absolute; border: 3px solid #E63946; border-radius: 50%; animation: ripple 1.8s ease-out infinite; }
        .loading-ripple::after { animation-delay: -0.9s; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        @keyframes bounce { 0%,80%,100% { transform: scale(0); opacity: 0.5; } 40% { transform: scale(1); opacity: 1; } }
        @keyframes ripple { 0% { width: 0; height: 0; opacity: 0.6; } 100% { width: 80px; height: 80px; opacity: 0; } }
        .btn-loading-state { opacity: 0.7; cursor: not-allowed !important; }
        .btn-loading-state .btn-text { display: none; }
        .btn-loading-state .btn-loading { display: inline-block; }
    </style>
@endsection

@section('scripts')
    <script>
        // (Semua fungsi JS tetap sama seperti sebelumnya, hanya menyesuaikan ID kategori)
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
        function showUploadLoading() { const loading = document.getElementById('uploadLoading'); if(loading) loading.classList.remove('hidden'); }
        function hideUploadLoading() { const loading = document.getElementById('uploadLoading'); if(loading) loading.classList.add('hidden'); }
        function setButtonLoading(btn, isLoading) {
            if (isLoading) { btn.classList.add('btn-loading-state'); btn.disabled = true; }
            else { btn.classList.remove('btn-loading-state'); btn.disabled = false; }
        }

        const modal = document.getElementById('modalBarang');
        const modalTitle = document.getElementById('modalTitle');
        const editIdInput = document.getElementById('editId');
        const namaInput = document.getElementById('namaBarang');
        const hargaInput = document.getElementById('hargaBarang');
        const kategoriSelect = document.getElementById('kategoriSelect');
        const form = document.getElementById('barangForm');
        const submitBtn = document.getElementById('submitBtn');

        const gambarInput = document.getElementById('gambarInput');
        const gambarPreview = document.getElementById('gambarPreview');
        const gambarPreviewImage = document.getElementById('gambarPreviewImage');
        const previewImg = document.getElementById('previewImg');
        const removeImageBtn = document.getElementById('removeImage');

        function openModalAdd() {
            modalTitle.innerText = 'Tambah Barang';
            editIdInput.value = '';
            namaInput.value = '';
            hargaInput.value = '';
            kategoriSelect.value = '';
            form.action = '{{ url('/adminKelolaBarang/store') }}';
            gambarPreview.classList.remove('hidden');
            gambarPreviewImage.classList.add('hidden');
            gambarInput.value = '';
            modal.classList.remove('invisible', 'opacity-0');
            modal.classList.add('visible', 'opacity-100');
            document.body.style.overflow = 'hidden';
        }

        function openModalEdit(id, nama, harga, kategori_id) {
            modalTitle.innerText = 'Edit Barang';
            editIdInput.value = id;
            namaInput.value = nama;
            hargaInput.value = harga;
            kategoriSelect.value = kategori_id;
            form.action = '{{ url('/adminKelolaBarang/update') }}';
            gambarPreview.classList.remove('hidden');
            gambarPreviewImage.classList.add('hidden');
            modal.classList.remove('invisible', 'opacity-0');
            modal.classList.add('visible', 'opacity-100');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            modal.classList.add('invisible', 'opacity-0');
            modal.classList.remove('visible', 'opacity-100');
            document.body.style.overflow = '';
        }

        if (gambarPreview) gambarPreview.addEventListener('click', () => gambarInput.click());
        if (gambarInput) {
            gambarInput.addEventListener('change', (e) => {
                if (e.target.files && e.target.files[0]) {
                    showUploadLoading();
                    const reader = new FileReader();
                    reader.onload = function(ev) {
                        setTimeout(() => {
                            previewImg.src = ev.target.result;
                            gambarPreview.classList.add('hidden');
                            gambarPreviewImage.classList.remove('hidden');
                            hideUploadLoading();
                        }, 500);
                    };
                    reader.readAsDataURL(e.target.files[0]);
                }
            });
        }
        if (removeImageBtn) removeImageBtn.addEventListener('click', () => {
            gambarInput.value = '';
            gambarPreview.classList.remove('hidden');
            gambarPreviewImage.classList.add('hidden');
        });

        form.addEventListener('submit', function(e) {
            if (!namaInput.value.trim()) { e.preventDefault(); showToast('Nama barang harus diisi', true); return; }
            if (!hargaInput.value || parseInt(hargaInput.value) <= 0) { e.preventDefault(); showToast('Harga harus diisi dengan angka yang valid', true); return; }
            if (!kategoriSelect.value) { e.preventDefault(); showToast('Kategori harus dipilih', true); return; }
            showGlobalLoading(modalTitle.innerText === 'Tambah Barang' ? 'Menambahkan barang...' : 'Menyimpan perubahan...');
            setButtonLoading(submitBtn, true);
        });

        function confirmDelete(event, barangName) {
            event.preventDefault();
            if (confirm(`Yakin ingin menghapus barang "${barangName}"?`)) {
                showGlobalLoading('Menghapus barang...');
                event.target.submit();
            }
            return false;
        }

        document.querySelectorAll('.pagination a').forEach(link => {
            link.addEventListener('click', () => showTableLoading());
        });

        document.getElementById('btnTambahBarang').addEventListener('click', openModalAdd);
        document.getElementById('closeModalBtn').addEventListener('click', closeModal);
        document.getElementById('cancelModalBtn').addEventListener('click', closeModal);
        window.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
        window.addEventListener('load', () => { hideGlobalLoading(); hideTableLoading(); });

        @if(session('success')) showToast('{{ session('success') }}'); @endif
        @if(session('error')) showToast('{{ session('error') }}', true); @endif
        @if($errors->any()) showToast('{{ $errors->first() }}', true); @endif

        // Loading untuk form filter (tambah jika ada form dengan id searchForm, namun karena tidak ada, kita handle manual)
        const searchForm = document.querySelector('.glass-card form');
        if (searchForm) searchForm.addEventListener('submit', () => showTableLoading());
    </script>
@endsection