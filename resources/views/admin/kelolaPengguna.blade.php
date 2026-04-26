{{-- resources/views/kelolaPengguna.blade.php --}}
@extends('layouts.app')

@section('title', 'Kelola Pengguna · Ini Jajans')

@section('content')
    <div class="flex flex-wrap justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">👥 Kelola Pengguna</h2>
            <p class="text-gray-500">Tambah, edit, atau hapus akun kasir & admin</p>
        </div>
        <button id="btnTambahPengguna"
            class="bg-[#E63946] hover:bg-red-700 text-white font-bold py-2 px-5 rounded-full shadow-md flex items-center gap-2 transition-all btn-hover mt-3 md:mt-0">
            <i class="fas fa-user-plus"></i> Tambah Pengguna
        </button>
    </div>

    <!-- Statistik singkat -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="glass-card p-4 flex items-center gap-3">
            <i class="fas fa-users text-3xl text-[#E63946]"></i>
            <div>
                <p class="text-gray-500 text-sm">Total Pengguna</p>
                <p class="text-2xl font-bold">{{ $users->count() }}</p>
            </div>
        </div>
        <div class="glass-card p-4 flex items-center gap-3">
            <i class="fas fa-user-tie text-3xl text-blue-500"></i>
            <div>
                <p class="text-gray-500 text-sm">Admin</p>
                <p class="text-2xl font-bold">
                    {{ $users->where('role', 'admin')->count() }}
                </p>
            </div>
        </div>
        <div class="glass-card p-4 flex items-center gap-3">
            <i class="fas fa-user text-3xl text-green-500"></i>
            <div>
                <p class="text-gray-500 text-sm">Kasir</p>
                <p class="text-2xl font-bold">
                    {{ $users->where('role', 'kasir')->count() }}
                </p>
            </div>
        </div>
    </div>

    <!-- Filter & Pencarian -->
    <form method="GET" action="/adminKelolaPengguna"
        class="glass-card p-4 mb-6 flex flex-wrap gap-3 justify-between items-center">

        <div class="relative flex-1 max-w-md">
            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau username..."
                class="pl-10 pr-4 py-2 rounded-full border border-gray-300 w-full bg-white/80">
        </div>

        <div class="flex flex-wrap gap-2">

            {{-- FILTER ROLE --}}
            <select name="role" class="border border-gray-300 rounded-full px-4 py-2 bg-white/60 text-sm">
                <option value="all">Semua Role</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="kasir" {{ request('role') == 'kasir' ? 'selected' : '' }}>Kasir</option>
            </select>

            {{-- FILTER CABANG --}}
            <select name="cabang" class="border border-gray-300 rounded-full px-4 py-2 bg-white/60 text-sm">
                <option value="all">Semua Cabang</option>

                @foreach ($cabangs as $cab)
                    <option value="{{ $cab->id }}" {{ request('cabang') == $cab->id ? 'selected' : '' }}>
                        {{ $cab->nama }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="bg-[#E63946] text-white px-4 py-2 rounded-full text-sm">
                Filter
            </button>
        </div>
    </form>

    <!-- Tabel Daftar Pengguna -->
    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-[#E63946]/5 border-b border-gray-200">
                    <tr class="text-left text-gray-600">
                        <th class="py-3 px-4">ID</th>
                        <th class="py-3 px-4">Nama Lengkap</th>
                        <th class="py-3 px-4">Username</th>
                        <th class="py-3 px-4">Role</th>
                        <th class="py-3 px-4">Cabang</th>
                        {{-- <th class="py-3 px-4">Status</th> --}}
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr class="border-b border-gray-100 hover:bg-white/40 transition">
                            <td class="py-3 px-4 font-mono text-xs">#{{ $user->id }}</td>

                            <td class="py-3 px-4 font-semibold">
                                {{ $user->name }}
                            </td>

                            <td class="py-3 px-4">
                                {{ $user->username }}
                            </td>

                            <td class="py-3 px-4">
                                <span
                                    class="px-2 py-1 rounded-full text-xs font-medium 
        {{ $user->role == 'admin' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>

                            <td class="py-3 px-4">
                                {{ $user->cabang->nama ?? '-' }}
                            </td>

                            {{-- <td class="py-3 px-4">
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                    Aktif
                                </span>
                            </td> --}}

                            <td class="py-3 px-4 text-center">
                                <button class="text-blue-500 hover:text-blue-700 btnEdit" data-id="{{ $user->id }}"
                                    data-name="{{ $user->name }}" data-username="{{ $user->username }}"
                                    data-role="{{ $user->role }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form method="POST" action="/adminKelolaPengguna/delete/{{ $user->id }}"
                                    onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')" class="inline">
                                    @csrf
                                    <button type="submit" class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-6 text-gray-400">
                                Belum ada data pengguna
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div id="emptyMessage" class="text-center py-8 text-gray-400 hidden">Belum ada data pengguna. Klik "Tambah Pengguna"
            untuk menambahkan.</div>
    </div>

    <!-- Modal Form Tambah/Edit Pengguna -->
    <div id="modalUser"
        class="fixed inset-0 bg-black/40 flex items-center justify-center z-50 modal-transition invisible opacity-0 p-4"
        style="transition: opacity 0.2s ease, visibility 0.2s;">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-800" id="modalTitle">Tambah Pengguna</h3>
                <button id="closeModalBtn" class="text-gray-400 hover:text-gray-600"><i
                        class="fas fa-times text-xl"></i></button>
            </div>
            @if (session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif
            <form method="POST" action="/adminKelolaPengguna/store" id="formUser">
                @csrf
                <input type="hidden" name="id" id="editId" value="">
                <div class="mb-3">
                    <label class="block text-gray-700 font-semibold mb-1">Nama Lengkap</label>
                    <input type="text" name="name" id="fullname" required
                        class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:border-[#E63946] focus:ring-1 focus:ring-[#E63946] outline-none">
                </div>
                <div class="mb-3">
                    <label class="block text-gray-700 font-semibold mb-1">Username</label>
                    <input type="text" name="username" id="username" required
                        class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:border-[#E63946] focus:ring-1 focus:ring-[#E63946] outline-none">
                </div>
                <div class="mb-3" id="passwordField">
                    <label class="block text-gray-700 font-semibold mb-1">Password</label>
                    <input type="password" name="password" id="password"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:border-[#E63946] focus:ring-1 focus:ring-[#E63946] outline-none">
                    <p class="text-xs text-gray-400 mt-1" id="passwordHint">Kosongkan jika tidak mengubah password (untuk
                        edit)</p>
                </div>
                <div class="mb-3">
                    <label class="block text-gray-700 font-semibold mb-1">Role</label>
                    <select name="role" id="role" class="w-full border border-gray-300 rounded-xl px-4 py-2">
                        <option value="kasir">Kasir</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="block text-gray-700 font-semibold mb-1">Cabang</label>
                    <select name="cabang_id" id="cabang" class="w-full border border-gray-300 rounded-xl px-4 py-2">

                        <option value="">-- Pilih Cabang --</option>

                        @foreach ($cabangs as $cab)
                            <option value="{{ $cab->id }}">{{ $cab->nama }}</option>
                        @endforeach

                    </select>
                </div>
                {{-- <div class="mb-3">
                <label class="block text-gray-700 font-semibold mb-1">Cabang</label>
                <select id="cabang" class="w-full border border-gray-300 rounded-xl px-4 py-2">
                    <option value="Cabang Utama">Cabang Utama</option>
                    <option value="Cabang Gubeng">Cabang Gubeng</option>
                    <option value="Cabang Wonokromo">Cabang Wonokromo</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-1">Status</label>
                <select id="status" class="w-full border border-gray-300 rounded-xl px-4 py-2">
                    <option value="Aktif">Aktif</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                </select>
            </div> --}}
                <div class="flex gap-3 justify-end">
                    <button type="button" id="cancelModalBtn"
                        class="px-4 py-2 border border-gray-300 rounded-full text-gray-600 hover:bg-gray-100">Batal</button>
                    <button type="submit"
                        class="px-5 py-2 bg-[#E63946] hover:bg-red-700 text-white rounded-full font-semibold">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Toast Notifikasi -->
    <div id="toastMessage" class="fixed bottom-5 left-1/2 transform -translate-x-1/2 z-50 hidden"></div>
@endsection

@section('scripts')
    <script>
        const modal = document.getElementById('modalUser');

        const btnTambah = document.getElementById('btnTambahPengguna');
        const closeBtn = document.getElementById('closeModalBtn');
        const cancelBtn = document.getElementById('cancelModalBtn');

        // buka modal
        // btnTambah.addEventListener('click', () => {
        //     modal.classList.remove('invisible', 'opacity-0');
        //     modal.classList.add('visible', 'opacity-100');
        // });

        // tutup modal
        function closeModal() {
            modal.classList.add('invisible', 'opacity-0');
            modal.classList.remove('visible', 'opacity-100');
        }

        closeBtn.addEventListener('click', closeModal);
        cancelBtn.addEventListener('click', closeModal);

        // klik luar modal
        window.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeModal();
            }
        });

        const form = document.getElementById('formUser');
        const fullname = document.getElementById('fullname');
        const username = document.getElementById('username');
        const role = document.getElementById('role');
        const password = document.getElementById('password');
        const modalTitle = document.getElementById('modalTitle');
        const editId = document.getElementById('editId');

        // event edit
        btnTambah.addEventListener('click', () => {

            editId.value = '';

            form.action = '/adminKelolaPengguna/store';

            fullname.value = '';
            username.value = '';
            password.value = '';
            role.value = 'kasir';

            modalTitle.innerText = 'Tambah Pengguna';

            modal.classList.remove('invisible', 'opacity-0');
            modal.classList.add('visible', 'opacity-100');
        });

        document.querySelectorAll('.btnEdit').forEach(btn => {
            btn.addEventListener('click', () => {

                editId.value = btn.dataset.id;
                fullname.value = btn.dataset.name;
                username.value = btn.dataset.username;
                role.value = btn.dataset.role;
                password.value = '';

                modalTitle.innerText = 'Edit Pengguna';

                // ubah action
                form.action = '/adminKelolaPengguna/update';

                modal.classList.remove('invisible', 'opacity-0');
                modal.classList.add('visible', 'opacity-100');
            });
        });
    </script>
@endsection
