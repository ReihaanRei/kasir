{{-- resources/views/admin/kelolaCabang.blade.php --}}
@extends('layouts.app')

@section('title', 'Kelola Cabang · Ini Jajans')

@section('content')
    <div class="flex flex-wrap justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">🏢 Kelola Cabang</h2>
            <p class="text-gray-500">Tambah, edit, atau hapus cabang usaha Ini Jajans</p>
        </div>
        <button id="btnTambahCabang"
            class="bg-[#E63946] hover:bg-red-700 text-white font-bold py-2.5 px-6 rounded-full shadow-md flex items-center gap-2 transition-all btn-hover mt-3 md:mt-0">
            <i class="fas fa-plus-circle"></i> Tambah Cabang
        </button>
    </div>

    <!-- Statistik singkat -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="glass-card p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-[#E63946]/10 flex items-center justify-center">
                <i class="fas fa-store text-2xl text-[#E63946]"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Total Cabang</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalCabang }}</p>
            </div>
        </div>
    </div>

    <!-- Loading Overlay untuk Pencarian & Pagination -->
    <div id="tableLoadingOverlay" class="hidden fixed inset-0 bg-black/20 backdrop-blur-sm z-40 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-6 shadow-2xl flex flex-col items-center gap-3">
            <div class="loading-spinner"></div>
            <p class="text-gray-600 text-sm font-medium">Memuat data cabang...</p>
        </div>
    </div>

    <!-- Filter & Pencarian -->
    <div class="glass-card p-4 mb-6">
        <form method="GET" action="{{ url('/adminKelolaCabang') }}" class="flex flex-wrap gap-3 justify-between items-end" id="searchForm">
            <div class="relative flex-1 max-w-md">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama cabang..."
                    class="pl-10 pr-4 py-2.5 rounded-full border border-gray-300 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none w-full bg-white/80 transition-all">
            </div>
            <div class="flex gap-2">
                @if(request('search'))
                    <a href="{{ url('/adminKelolaCabang') }}" 
                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2.5 rounded-full text-sm transition flex items-center gap-2">
                        <i class="fas fa-times"></i> Reset
                    </a>
                @endif
                <button type="submit" 
                    class="bg-[#E63946] hover:bg-red-700 text-white px-5 py-2.5 rounded-full text-sm transition flex items-center gap-2">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>
        </form>
    </div>

    <!-- Daftar Cabang (Card Grid) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" id="cabangGrid">
        @forelse($cabangs as $cab)
            <div class="bg-white/80 rounded-xl p-4 shadow-sm border border-white/40 hover:shadow-lg transition-all duration-300 hover:transform hover:-translate-y-1 group">
                <div class="flex items-start gap-3 mb-3">
                    <div class="w-12 h-12 rounded-full bg-[#E63946]/10 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-store text-[#E63946] text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-bold text-gray-800 text-lg">{{ $cab->nama }}</h4>
                        <p class="text-sm text-gray-500 mt-1 flex items-start gap-1">
                            <i class="fas fa-map-marker-alt text-[#E63946] text-xs mt-0.5"></i>
                            <span class="line-clamp-2">{{ $cab->alamat }}</span>
                        </p>
                    </div>
                </div>
                
                <div class="flex justify-end gap-3 pt-3 border-t border-gray-100">
                    <button onclick='openModalEdit({{ $cab->id }}, "{{ addslashes($cab->nama) }}", "{{ addslashes($cab->alamat) }}")'
                        class="flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-500 hover:text-white transition text-sm">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <form action="{{ url('/adminKelolaCabang/delete/' . $cab->id) }}" method="POST" class="inline delete-form" 
                          onsubmit="return confirmDelete(event, '{{ addslashes($cab->nama) }}')">
                        @csrf
                        <button type="submit" 
                            class="flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-500 hover:text-white transition text-sm">
                            <i class="fas fa-trash-alt"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12" id="emptyState">
                <div class="flex flex-col items-center gap-3">
                    <i class="fas fa-store-slash text-5xl text-gray-300"></i>
                    <p class="text-gray-400">Belum ada cabang</p>
                    <button onclick="openModalAdd()" 
                        class="mt-2 bg-[#E63946] text-white px-4 py-2 rounded-full text-sm hover:bg-red-700 transition">
                        <i class="fas fa-plus-circle"></i> Tambah Cabang Sekarang
                    </button>
                </div>
            </div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    @if($cabangs->hasPages())
        <div class="mt-6" id="paginationLinks">
            {{ $cabangs->links() }}
        </div>
    @endif

    <!-- Modal Form Tambah/Edit Cabang -->
    <div id="modalCabang" 
        class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 modal-transition invisible opacity-0 p-4"
        style="transition: opacity 0.25s ease, visibility 0.25s;">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl transform transition-all scale-95">
            <div class="flex justify-between items-center mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#E63946]/10 flex items-center justify-center">
                        <i class="fas fa-store text-[#E63946]"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800" id="modalTitle">Tambah Cabang</h3>
                </div>
                <button id="closeModalBtn" class="text-gray-400 hover:text-gray-600 transition w-8 h-8 rounded-full hover:bg-gray-100">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form method="POST" action="" id="cabangForm">
                @csrf
                <input type="hidden" name="id" id="editId">
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-tag mr-2 text-[#E63946]"></i> Nama Cabang
                        </label>
                        <input type="text" name="nama" id="namaCabang" 
                            class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition"
                            required placeholder="Contoh: Cabang Gubeng">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-map-marker-alt mr-2 text-[#E63946]"></i> Alamat
                        </label>
                        <textarea name="alamat" id="alamatCabang" rows="3" 
                            class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition"
                            placeholder="Jl. Contoh No. 123, Surabaya" required></textarea>
                    </div>
                </div>
                
                <div class="flex gap-3 justify-end mt-6 pt-4 border-t border-gray-100">
                    <button type="button" id="cancelModalBtn" 
                        class="px-5 py-2 border border-gray-300 rounded-full text-gray-600 hover:bg-gray-100 transition font-medium">
                        Batal
                    </button>
                    <button type="submit" id="submitBtn"
                        class="px-5 py-2 bg-[#E63946] hover:bg-red-700 text-white rounded-full font-semibold transition flex items-center gap-2">
                        <i class="fas fa-save"></i> 
                        <span class="btn-text">Simpan</span>
                        <span class="btn-loading hidden">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Loading Overlay Global untuk Submit & Delete -->
    <div id="globalLoading" class="hidden fixed inset-0 bg-black/30 backdrop-blur-sm z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-6 shadow-2xl flex flex-col items-center gap-3">
            <div class="loading-ripple"></div>
            <p class="text-gray-600 text-sm font-medium" id="loadingMessage">Menyimpan data...</p>
        </div>
    </div>

    <!-- Toast Notifikasi -->
    <div id="toastMessage" class="fixed bottom-5 left-1/2 transform -translate-x-1/2 z-50 hidden"></div>

    <style>
        .modal-transition .bg-white {
            transition: transform 0.25s ease;
        }
        .modal-transition.visible .bg-white {
            transform: scale(1);
        }
        .modal-transition:not(.visible) .bg-white {
            transform: scale(0.95);
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* ========== ANIMASI LOADING UNIK ========== */
        
        /* Spinner untuk loading tabel */
        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #E63946;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        
        /* Ripple effect untuk loading global */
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
        
        /* Keyframes */
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @keyframes ripple {
            0% { width: 0; height: 0; opacity: 0.6; }
            100% { width: 80px; height: 80px; opacity: 0; }
        }
        
        /* Button loading state */
        .btn-loading-state {
            opacity: 0.7;
            cursor: not-allowed !important;
        }
        .btn-loading-state .btn-text {
            display: none;
        }
        .btn-loading-state .btn-loading {
            display: inline-block;
        }
    </style>
@endsection

@section('scripts')
<script>
    // =========================
    // TOAST
    // =========================
    function showToast(msg, isError = false) {
        const toast = document.getElementById('toastMessage');
        toast.innerHTML = `
            <div class="bg-gray-800 text-white px-5 py-3 rounded-full shadow-lg text-sm flex items-center gap-2">
                <i class="fas ${isError ? 'fa-exclamation-triangle' : 'fa-check-circle'}"></i> 
                ${msg}
            </div>
        `;
        toast.classList.remove('hidden');
        setTimeout(() => toast.classList.add('hidden'), 3000);
    }

    // =========================
    // LOADING UTILS
    // =========================
    function showGlobalLoading(message = 'Menyimpan data...') {
        const overlay = document.getElementById('globalLoading');
        const msgSpan = document.getElementById('loadingMessage');
        msgSpan.innerText = message;
        overlay.classList.remove('hidden');
    }
    
    function hideGlobalLoading() {
        const overlay = document.getElementById('globalLoading');
        overlay.classList.add('hidden');
    }
    
    function showTableLoading() {
        const overlay = document.getElementById('tableLoadingOverlay');
        overlay.classList.remove('hidden');
    }
    
    function hideTableLoading() {
        const overlay = document.getElementById('tableLoadingOverlay');
        overlay.classList.add('hidden');
    }
    
    function setButtonLoading(btn, isLoading) {
        if (isLoading) {
            btn.classList.add('btn-loading-state');
            btn.disabled = true;
        } else {
            btn.classList.remove('btn-loading-state');
            btn.disabled = false;
        }
    }

    // =========================
    // MODAL HANDLER
    // =========================
    const modal = document.getElementById('modalCabang');
    const modalTitle = document.getElementById('modalTitle');
    const editIdInput = document.getElementById('editId');
    const namaInput = document.getElementById('namaCabang');
    const alamatInput = document.getElementById('alamatCabang');
    const form = document.getElementById('cabangForm');
    const submitBtn = document.getElementById('submitBtn');
    
    function openModalAdd() {
        modalTitle.innerText = 'Tambah Cabang';
        editIdInput.value = '';
        namaInput.value = '';
        alamatInput.value = '';
        form.action = '{{ url("/adminKelolaCabang/store") }}';
        
        modal.classList.remove('invisible', 'opacity-0');
        modal.classList.add('visible', 'opacity-100');
        document.body.style.overflow = 'hidden';
    }
    
    function openModalEdit(id, nama, alamat) {
        modalTitle.innerText = 'Edit Cabang';
        editIdInput.value = id;
        namaInput.value = nama;
        alamatInput.value = alamat;
        form.action = '{{ url("/adminKelolaCabang/update") }}';
        
        modal.classList.remove('invisible', 'opacity-0');
        modal.classList.add('visible', 'opacity-100');
        document.body.style.overflow = 'hidden';
    }
    
    function closeModal() {
        modal.classList.add('invisible', 'opacity-0');
        modal.classList.remove('visible', 'opacity-100');
        document.body.style.overflow = '';
    }
    
    // Form submit dengan loading
    form.addEventListener('submit', function(e) {
        // Validasi sebelum submit
        if (!namaInput.value.trim()) {
            e.preventDefault();
            showToast('Nama cabang harus diisi', true);
            return;
        }
        if (!alamatInput.value.trim()) {
            e.preventDefault();
            showToast('Alamat harus diisi', true);
            return;
        }
        
        // Tampilkan loading
        showGlobalLoading(modalTitle.innerText === 'Tambah Cabang' ? 'Menambahkan cabang...' : 'Menyimpan perubahan...');
        setButtonLoading(submitBtn, true);
    });
    
    // Konfirmasi delete dengan loading
    function confirmDelete(event, cabangName) {
        event.preventDefault();
        if (confirm(`Yakin ingin menghapus cabang "${cabangName}"? Data terkait (barang, transaksi) akan tetap ada namun tidak terkelompok.`)) {
            showGlobalLoading('Menghapus cabang...');
            event.target.submit();
        }
        return false;
    }
    
    // Loading untuk pencarian
    const searchForm = document.getElementById('searchForm');
    if (searchForm) {
        searchForm.addEventListener('submit', function() {
            showTableLoading();
        });
    }
    
    // Loading untuk pagination links
    document.querySelectorAll('.pagination a').forEach(link => {
        link.addEventListener('click', function() {
            showTableLoading();
        });
    });
    
    // =========================
    // EVENT LISTENERS
    // =========================
    document.getElementById('btnTambahCabang').addEventListener('click', openModalAdd);
    document.getElementById('closeModalBtn').addEventListener('click', closeModal);
    document.getElementById('cancelModalBtn').addEventListener('click', closeModal);
    
    window.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });
    
    // Sembunyikan loading setelah halaman selesai load
    window.addEventListener('load', function() {
        hideGlobalLoading();
        hideTableLoading();
    });
    
    // Tampilkan toast jika ada session flash message
    @if(session('success'))
        showToast('{{ session('success') }}');
    @endif
    
    @if(session('error'))
        showToast('{{ session('error') }}', true);
    @endif
    
    @if($errors->any())
        showToast('{{ $errors->first() }}', true);
    @endif
</script>
@endsection