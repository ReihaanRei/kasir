{{-- resources/views/admin/kelolaPengguna.blade.php --}}
@extends('layouts.app')

@section('title', 'Kelola Pengguna · Ini Jajans')

@section('content')
    <div class="flex flex-wrap justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">👥 Kelola Pengguna</h2>
            <p class="text-gray-500">Kelola status dan akun pegawai (Tambah, Edit, & Aktif/Nonaktif)</p>
        </div>
        <button id="btnTambahPengguna"
            class="bg-[#E63946] hover:bg-red-700 text-white font-bold py-2.5 px-6 rounded-full shadow-md flex items-center gap-2 transition-all btn-hover mt-3 md:mt-0">
            <i class="fas fa-user-plus"></i> Tambah Pengguna
        </button>
    </div>

    <!-- Statistik singkat -->
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-7 gap-3 mb-6">
        <div class="glass-card p-3 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-[#E63946]/10 flex items-center justify-center shrink-0">
                <i class="fas fa-users text-lg text-[#E63946]"></i>
            </div>
            <div>
                <p class="text-gray-500 text-xs font-medium">Total User</p>
                <p class="text-lg font-bold text-gray-800">{{ $totalUsers }}</p>
            </div>
        </div>
        <div class="glass-card p-3 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center shrink-0">
                <i class="fas fa-user-tie text-lg text-blue-600"></i>
            </div>
            <div>
                <p class="text-gray-500 text-xs font-medium">Admin</p>
                <p class="text-lg font-bold text-gray-800">{{ $totalAdmin }}</p>
            </div>
        </div>
        <div class="glass-card p-3 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center shrink-0">
                <i class="fas fa-user-cog text-lg text-indigo-600"></i>
            </div>
            <div>
                <p class="text-gray-500 text-xs font-medium">Admin Cabang</p>
                <p class="text-lg font-bold text-gray-800">{{ $totalAdminCabang ?? 0 }}</p>
            </div>
        </div>
        <div class="glass-card p-3 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center shrink-0">
                <i class="fas fa-user-shield text-lg text-amber-600"></i>
            </div>
            <div>
                <p class="text-gray-500 text-xs font-medium">Owner</p>
                <p class="text-lg font-bold text-gray-800">{{ $totalOwner ?? 0 }}</p>
            </div>
        </div>
        <div class="glass-card p-3 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center shrink-0">
                <i class="fas fa-user text-lg text-purple-600"></i>
            </div>
            <div>
                <p class="text-gray-500 text-xs font-medium">Kasir</p>
                <p class="text-lg font-bold text-gray-800">{{ $totalKasir }}</p>
            </div>
        </div>
        <div class="glass-card p-3 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                <i class="fas fa-user-check text-lg text-emerald-600"></i>
            </div>
            <div>
                <p class="text-gray-500 text-xs font-medium">Aktif</p>
                <p class="text-lg font-bold text-emerald-600">{{ $totalAktif }}</p>
            </div>
        </div>
        <div class="glass-card p-3 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center shrink-0">
                <i class="fas fa-user-slash text-lg text-red-600"></i>
            </div>
            <div>
                <p class="text-gray-500 text-xs font-medium">Nonaktif</p>
                <p class="text-lg font-bold text-red-600">{{ $totalNonaktif }}</p>
            </div>
        </div>
    </div>

    <!-- Loading Overlay untuk Pencarian & Pagination -->
    <div id="tableLoadingOverlay"
        class="hidden fixed inset-0 bg-black/20 backdrop-blur-sm z-40 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-6 shadow-2xl flex flex-col items-center gap-3">
            <div class="loading-spinner"></div>
            <p class="text-gray-600 text-sm font-medium">Memuat data pengguna...</p>
        </div>
    </div>

    <!-- Filter & Pencarian -->
    <div class="glass-card p-4 mb-6">
        <form method="GET" action="{{ url('/adminKelolaPengguna') }}"
            class="flex flex-wrap gap-3 justify-between items-end" id="searchForm">
            <div class="relative flex-1 max-w-md">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama atau username..."
                    class="pl-10 pr-4 py-2.5 rounded-full border border-gray-300 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none w-full bg-white/80 transition-all text-sm">
            </div>
            <div class="flex flex-wrap gap-2">
                <select name="role"
                    class="border border-gray-300 rounded-full px-4 py-2.5 bg-white/80 text-sm focus:border-[#E63946] focus:ring-1 focus:ring-[#E63946] outline-none">
                    <option value="all">Semua Role</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin Utama</option>
                    <option value="admin_cabang" {{ request('role') == 'admin_cabang' ? 'selected' : '' }}>Admin Cabang</option>
                    <option value="kasir" {{ request('role') == 'kasir' ? 'selected' : '' }}>Kasir</option>
                    <option value="owner" {{ request('role') == 'owner' ? 'selected' : '' }}>Owner</option>
                </select>

                <select name="cabang"
                    class="border border-gray-300 rounded-full px-4 py-2.5 bg-white/80 text-sm focus:border-[#E63946] focus:ring-1 focus:ring-[#E63946] outline-none">
                    <option value="all">Semua Cabang</option>
                    @foreach ($cabangs as $cab)
                        <option value="{{ $cab->id }}" {{ request('cabang') == $cab->id ? 'selected' : '' }}>
                            {{ $cab->nama }}
                        </option>
                    @endforeach
                </select>

                <select name="status"
                    class="border border-gray-300 rounded-full px-4 py-2.5 bg-white/80 text-sm focus:border-[#E63946] focus:ring-1 focus:ring-[#E63946] outline-none">
                    <option value="all">Semua Status</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>🟢 Aktif (Bekerja)</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>🔴 Nonaktif</option>
                </select>

                @if (request('search') || request('role') != 'all' || request('cabang') != 'all' || request('status') != 'all')
                    <a href="{{ url('/adminKelolaPengguna') }}"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2.5 rounded-full text-sm transition flex items-center gap-2">
                        <i class="fas fa-times"></i> Reset
                    </a>
                @endif

                <button type="submit"
                    class="bg-[#E63946] hover:bg-red-700 text-white px-5 py-2.5 rounded-full text-sm transition flex items-center gap-2">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </div>
        </form>
    </div>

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
                        <th class="py-3 px-4">Status Pekerjaan</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr class="border-b border-gray-100 hover:bg-white/40 transition group {{ !$user->is_aktif ? 'bg-gray-50/60' : '' }}">
                            <td class="py-3 px-4 font-mono text-xs text-gray-500">#{{ $user->id }}</td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-full {{ $user->is_aktif ? 'bg-[#E63946]/10 text-[#E63946]' : 'bg-gray-200 text-gray-400' }} flex items-center justify-center">
                                        <i class="fas {{ $user->is_aktif ? 'fa-user' : 'fa-user-slash' }} text-xs"></i>
                                    </div>
                                    <div>
                                        <div class="font-semibold {{ $user->is_aktif ? 'text-gray-800' : 'text-gray-400 line-through' }}">{{ $user->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-mono text-xs {{ $user->is_aktif ? 'text-gray-700' : 'text-gray-400' }}">{{ $user->username }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span
                                    class="px-2.5 py-1 rounded-full text-xs font-semibold 
                                    {{ $user->role == 'admin' ? 'bg-blue-100 text-blue-700' : ($user->role == 'owner' ? 'bg-amber-100 text-amber-800' : ($user->role == 'admin_cabang' ? 'bg-indigo-100 text-indigo-700' : 'bg-purple-100 text-purple-700')) }}">
                                    <i class="fas {{ $user->role == 'admin' ? 'fa-user-tie' : ($user->role == 'owner' ? 'fa-user-shield' : ($user->role == 'admin_cabang' ? 'fa-user-cog' : 'fa-user')) }} mr-1"></i>
                                    {{ $user->role == 'admin_cabang' ? 'Admin Cabang' : ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="text-xs text-gray-600">
                                    <i class="fas fa-store text-[#E63946] mr-1"></i>
                                    {{ $user->cabang->nama ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                @if($user->is_aktif)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Aktif (Bekerja)
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                        <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button
                                        onclick='openModalEdit({{ $user->id }}, "{{ addslashes($user->name) }}", "{{ $user->username }}", "{{ $user->role }}", {{ $user->cabang_id ?? "null" }}, {{ $user->is_aktif ? 1 : 0 }})'
                                        class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 hover:bg-blue-500 hover:text-white transition flex items-center justify-center"
                                        title="Edit Pengguna">
                                        <i class="fas fa-edit text-xs"></i>
                                    </button>
                                    
                                    <form action="{{ url('/adminKelolaPengguna/toggle-status/' . $user->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                            class="w-8 h-8 rounded-full {{ $user->is_aktif ? 'bg-amber-50 text-amber-600 hover:bg-amber-500' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-500' }} hover:text-white transition flex items-center justify-center"
                                            title="{{ $user->is_aktif ? 'Nonaktifkan Pengguna' : 'Aktifkan Kembali Pengguna' }}">
                                            <i class="fas {{ $user->is_aktif ? 'fa-user-slash' : 'fa-user-check' }} text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12">
                                <div class="flex flex-col items-center gap-3">
                                    <i class="fas fa-users-slash text-5xl text-gray-300"></i>
                                    <p class="text-gray-400">Belum ada data pengguna</p>
                                    <button onclick="openModalAdd()"
                                        class="mt-2 bg-[#E63946] text-white px-4 py-2 rounded-full text-sm hover:bg-red-700 transition">
                                        <i class="fas fa-user-plus"></i> Tambah Pengguna Sekarang
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($users->hasPages())
            <div class="px-4 py-3 border-t border-gray-100" id="paginationLinks">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Form Tambah/Edit Pengguna -->
    <div id="modalUser"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 modal-transition invisible opacity-0 p-4"
        style="transition: opacity 0.25s ease, visibility 0.25s;">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl transform transition-all scale-95">
            <div class="flex justify-between items-center mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#E63946]/10 flex items-center justify-center">
                        <i class="fas fa-user-cog text-[#E63946]"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800" id="modalTitle">Tambah Pengguna</h3>
                </div>
                <button id="closeModalBtn"
                    class="text-gray-400 hover:text-gray-600 transition w-8 h-8 rounded-full hover:bg-gray-100">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form method="POST" action="" id="formUser">
                @csrf
                <input type="hidden" name="id" id="editId" value="">

                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2 text-sm">
                            <i class="fas fa-user mr-2 text-[#E63946]"></i> Nama Lengkap
                        </label>
                        <input type="text" name="name" id="fullname" required
                            class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition text-sm"
                            placeholder="Masukkan nama lengkap">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2 text-sm">
                            <i class="fas fa-at mr-2 text-[#E63946]"></i> Username
                        </label>
                        <input type="text" name="username" id="username" required
                            class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition text-sm"
                            placeholder="Masukkan username">
                    </div>

                    <div id="passwordField">
                        <label class="block text-gray-700 font-semibold mb-2 text-sm">
                            <i class="fas fa-lock mr-2 text-[#E63946]"></i> Password
                        </label>
                        <input type="password" name="password" id="password"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition text-sm"
                            placeholder="Masukkan password">
                        <p class="text-xs text-gray-400 mt-1" id="passwordHint">Kosongkan jika tidak mengubah password</p>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2 text-sm">
                            <i class="fas fa-tag mr-2 text-[#E63946]"></i> Role
                        </label>
                        <select name="role" id="role"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition text-sm">
                            <option value="kasir">👤 Kasir</option>
                            <option value="admin_cabang">🏬 Admin Cabang</option>
                            <option value="admin">👑 Admin Utama</option>
                            <option value="owner">🛡️ Owner</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2 text-sm">
                            <i class="fas fa-store mr-2 text-[#E63946]"></i> Cabang
                        </label>
                        <select name="cabang_id" id="cabang"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition text-sm">
                            <option value="">-- Pilih Cabang --</option>
                            @foreach ($cabangs as $cab)
                                <option value="{{ $cab->id }}">{{ $cab->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2 text-sm">
                            <i class="fas fa-[#E63946] fa-toggle-on mr-2 text-[#E63946]"></i> Status Pekerjaan
                        </label>
                        <select name="is_aktif" id="is_aktif"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition text-sm">
                            <option value="1">🟢 Aktif (Masih Bekerja)</option>
                            <option value="0">🔴 Nonaktif (Sudah Tidak Bekerja)</option>
                        </select>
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
    <div id="globalLoading"
        class="hidden fixed inset-0 bg-black/30 backdrop-blur-sm z-50 flex items-center justify-center">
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
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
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
        const modal = document.getElementById('modalUser');
        const modalTitle = document.getElementById('modalTitle');
        const editIdInput = document.getElementById('editId');
        const fullnameInput = document.getElementById('fullname');
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');
        const roleSelect = document.getElementById('role');
        const cabangSelect = document.getElementById('cabang');
        const passwordHint = document.getElementById('passwordHint');
        const form = document.getElementById('formUser');
        const submitBtn = document.getElementById('submitBtn');
        const isAktifSelect = document.getElementById('is_aktif');

        function openModalAdd() {
            modalTitle.innerText = 'Tambah Pengguna';
            editIdInput.value = '';
            fullnameInput.value = '';
            usernameInput.value = '';
            passwordInput.value = '';
            passwordInput.required = true;
            passwordHint.innerText = 'Password wajib diisi untuk pengguna baru';
            roleSelect.value = 'kasir';
            cabangSelect.value = '';
            isAktifSelect.value = '1';
            form.action = '{{ url('/adminKelolaPengguna/store') }}';

            modal.classList.remove('invisible', 'opacity-0');
            modal.classList.add('visible', 'opacity-100');
            document.body.style.overflow = 'hidden';
        }

        function openModalEdit(id, name, username, role, cabangId, isAktif) {
            modalTitle.innerText = 'Edit Pengguna';
            editIdInput.value = id;
            fullnameInput.value = name;
            usernameInput.value = username;
            passwordInput.value = '';
            passwordInput.required = false;
            passwordHint.innerText = 'Kosongkan jika tidak ingin mengubah password';
            roleSelect.value = role;
            cabangSelect.value = cabangId || '';
            isAktifSelect.value = isAktif ? '1' : '0';
            form.action = '{{ url('/adminKelolaPengguna/update') }}';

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
            if (!fullnameInput.value.trim()) {
                e.preventDefault();
                showToast('Nama lengkap harus diisi', true);
                return;
            }

            if (!usernameInput.value.trim()) {
                e.preventDefault();
                showToast('Username harus diisi', true);
                return;
            }

            if (modalTitle.innerText === 'Tambah Pengguna' && !passwordInput.value) {
                e.preventDefault();
                showToast('Password wajib diisi untuk pengguna baru', true);
                return;
            }

            if (roleSelect.value === 'kasir' && !cabangSelect.value) {
                e.preventDefault();
                showToast('Kasir wajib pilih cabang', true);
                return;
            }

            // Tampilkan loading
            showGlobalLoading(
                modalTitle.innerText === 'Tambah Pengguna' ?
                'Menambahkan pengguna...' :
                'Menyimpan perubahan...'
            );

            setButtonLoading(submitBtn, true);
        });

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
        document.getElementById('btnTambahPengguna').addEventListener('click', openModalAdd);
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
        @if (session('success'))
            showToast('{{ session('success') }}');
        @endif

        @if (session('error'))
            showToast('{{ session('error') }}', true);
        @endif

        @if ($errors->any())
            showToast('{{ $errors->first() }}', true);
        @endif
    </script>
@endsection
