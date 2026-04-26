{{-- resources/views/kelolaCabang.blade.php --}}
@extends('layouts.app')

@section('title', 'Kelola Cabang · Ini Jajans')

@section('content')
    <div class="flex flex-wrap justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">🏢 Kelola Cabang</h2>
            <p class="text-gray-500">Tambah, edit, atau hapus cabang usaha Ini Jajans</p>
        </div>
        <button id="btnTambahCabang"
            class="bg-[#E63946] hover:bg-red-700 text-white font-bold py-2 px-5 rounded-full shadow-md flex items-center gap-2 transition-all btn-hover mt-3 md:mt-0">
            <i class="fas fa-plus-circle"></i> Tambah Cabang
        </button>
    </div>

    <!-- Statistik singkat -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="glass-card p-4 flex items-center gap-3">
            <i class="fas fa-store text-3xl text-[#E63946]"></i>
            <div>
                <p class="text-gray-500 text-sm">Total Cabang</p>
                <p class="text-2xl font-bold">{{ $cabangs->count() }}</p>
            </div>
        </div>
        {{-- <div class="glass-card p-4 flex items-center gap-3">
            <i class="fas fa-check-circle text-3xl text-green-500"></i>
            <div>
                <p class="text-gray-500 text-sm">Cabang Aktif</p>
                <p class="text-2xl font-bold" id="cabangAktif">0</p>
            </div>
        </div> --}}
    </div>

    <!-- Filter & Pencarian -->
    <form method="GET" action="/adminKelolaCabang"
        class="glass-card p-4 mb-6 flex flex-wrap gap-3 justify-between items-center">

        <div class="relative flex-1 max-w-md">
            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama cabang..."
                class="pl-10 pr-4 py-2 rounded-full border border-gray-300 w-full bg-white/80">
        </div>

        <button type="submit" class="bg-[#E63946] text-white px-4 py-2 rounded-full text-sm">
            Cari
        </button>
    </form>

    <!-- Daftar Cabang (Card Grid) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

        @forelse($cabangs as $cab)
            <div class="bg-white/70 rounded-xl p-4 shadow-sm border border-white/40 hover:shadow-md transition">

                <div class="flex justify-between items-start">
                    <div>
                        <h4 class="font-bold text-gray-800">{{ $cab->nama }}</h4>

                        <p class="text-sm text-gray-500 mt-1">
                            <i class="fas fa-map-marker-alt mr-1 text-[#E63946]"></i>
                            {{ $cab->alamat }}
                        </p>
                    </div>
                </div>

                <div class="flex justify-end gap-2 mt-3 pt-2 border-t border-gray-100">

                    <!-- EDIT -->
                    <button class="editCabang text-blue-500 hover:text-blue-700 text-sm" data-id="{{ $cab->id }}"
                        data-nama="{{ $cab->nama }}" data-alamat="{{ $cab->alamat }}">
                        <i class="fas fa-edit mr-1"></i> Edit
                    </button>

                    <!-- DELETE -->
                    <form method="POST" action="/adminKelolaCabang/delete/{{ $cab->id }}">
                        @csrf
                        <button onclick="return confirm('Yakin ingin menghapus cabang ini?')"
                            class="text-red-500 hover:text-red-700 text-sm">
                            <i class="fas fa-trash-alt mr-1"></i> Hapus
                        </button>
                    </form>

                </div>

            </div>

        @empty
            <p class="text-center py-6 text-gray-400 col-span-3">
                Belum ada cabang. Klik "Tambah Cabang"
            </p>
        @endforelse

    </div>

    <!-- Modal Form Tambah/Edit Cabang -->
    <div id="modalCabang"
        class="fixed inset-0 bg-black/40 flex items-center justify-center z-50 modal-transition invisible opacity-0 p-4"
        style="transition: opacity 0.2s ease, visibility 0.2s;">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-800" id="modalTitle">Tambah Cabang</h3>
                <button id="closeModalBtn" class="text-gray-400 hover:text-gray-600"><i
                        class="fas fa-times text-xl"></i></button>
            </div>
            <form method="POST" action="/adminKelolaCabang/store" id="cabangForm">
                @csrf

                <input type="hidden" name="id" id="editId">

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-1">Nama Cabang</label>
                    <input type="text" name="nama" id="namaCabang" required placeholder="Contoh: Cabang Gubeng"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:border-[#E63946] focus:ring-1 focus:ring-[#E63946] outline-none">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-1">Alamat</label>
                    <textarea name="alamat" id="alamatCabang" rows="2" placeholder="Jl. Contoh No. 123, Surabaya"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:border-[#E63946] focus:ring-1 focus:ring-[#E63946] outline-none"></textarea>
                </div>

                <div class="flex gap-3 justify-end">
                    <button type="button" id="cancelModalBtn"
                        class="px-4 py-2 border border-gray-300 rounded-full text-gray-600 hover:bg-gray-100">
                        Batal
                    </button>

                    <button type="submit"
                        class="px-5 py-2 bg-[#E63946] hover:bg-red-700 text-white rounded-full font-semibold">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Toast Notifikasi -->
    <div id="toastMessage" class="fixed bottom-5 left-1/2 transform -translate-x-1/2 z-50 hidden"></div>
@endsection

@section('scripts')
    <script>
        // Toast notification
        function showToast(msg, isError = false) {
            const toast = document.getElementById('toastMessage');
            toast.innerHTML =
                `<div class="bg-gray-800 text-white px-5 py-3 rounded-full shadow-lg text-sm flex items-center gap-2">
                <i class="fas ${isError ? 'fa-exclamation-triangle' : 'fa-check-circle'}"></i> ${msg}
            </div>`;
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 2500);
        }

        // ===== MODAL =====
        const modal = document.getElementById('modalCabang');
        const modalTitle = document.getElementById('modalTitle');
        const editIdInput = document.getElementById('editId');
        const namaInput = document.getElementById('namaCabang');
        const alamatInput = document.getElementById('alamatCabang');
        const form = document.getElementById('cabangForm');

        function openModal(mode, data = null) {
            if (mode === 'add') {
                modalTitle.innerText = 'Tambah Cabang';
                editIdInput.value = '';
                namaInput.value = '';
                alamatInput.value = '';

                // arahkan ke store
                form.action = '/adminKelolaCabang/store';

            } else if (mode === 'edit' && data) {
                modalTitle.innerText = 'Edit Cabang';
                editIdInput.value = data.id;
                namaInput.value = data.nama;
                alamatInput.value = data.alamat;

                // arahkan ke update
                form.action = '/adminKelolaCabang/update';
            }

            modal.classList.remove('invisible', 'opacity-0');
            modal.classList.add('visible', 'opacity-100');
        }

        function closeModal() {
            modal.classList.add('invisible', 'opacity-0');
            modal.classList.remove('visible', 'opacity-100');
        }

        // tombol tambah
        document.getElementById('btnTambahCabang')
            .addEventListener('click', () => openModal('add'));

        // close modal
        document.getElementById('closeModalBtn')
            .addEventListener('click', closeModal);

        document.getElementById('cancelModalBtn')
            .addEventListener('click', closeModal);

        // klik luar modal
        window.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        document.querySelectorAll('.editCabang').forEach(btn => {
            btn.addEventListener('click', () => {

                openModal('edit', {
                    id: btn.dataset.id,
                    nama: btn.dataset.nama,
                    alamat: btn.dataset.alamat
                });

            });
        });
    </script>
@endsection
