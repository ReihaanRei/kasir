<aside
    class="w-full md:w-72 bg-white/80 backdrop-blur-md border-r border-white/40 shadow-xl md:shadow-none p-5 md:min-h-screen sidebar-scroll transition-all duration-300 flex flex-col justify-between">

    <!-- TOP -->
    <div>

        <!-- HEADER -->
        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-200">
            <div class="w-12 h-12 rounded-full overflow-hidden border-2 border-[#E63946]/30 shadow-sm">
                <img src="/images/logo.png" alt="logo" class="w-full h-full object-cover">
            </div>
            <div>
                <h1 class="font-extrabold text-lg" style="color: #FFD700; text-shadow: 1px 1px 0 #E63946;">
                    ini jajans
                </h1>
                <p class="text-xs text-gray-500">Admin Panel</p>
            </div>
        </div>

        <!-- NAV -->
        <nav class="space-y-1">

            <!-- MENU ITEM -->
            <a href="/admin"
                class="group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                {{ request()->is('admin')
                    ? 'bg-[#E63946]/10 text-[#E63946] font-semibold'
                    : 'text-gray-700 hover:bg-gray-100' }}">

                <!-- ACTIVE INDICATOR -->
                <span class="absolute left-0 top-0 h-full w-1 rounded-r bg-[#E63946] 
                    {{ request()->is('admin') ? '' : 'opacity-0 group-hover:opacity-50' }}"></span>

                <i class="fas fa-tachometer-alt w-5 transition group-hover:scale-110"></i>
                <span>Dashboard</span>
            </a>

            <a href="/adminKelolaBarang"
                class="group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                {{ request()->is('adminKelolaBarang*')
                    ? 'bg-[#E63946]/10 text-[#E63946] font-semibold'
                    : 'text-gray-700 hover:bg-gray-100' }}">

                <span class="absolute left-0 top-0 h-full w-1 rounded-r bg-[#E63946]
                    {{ request()->is('adminKelolaBarang*') ? '' : 'opacity-0 group-hover:opacity-50' }}"></span>

                <i class="fas fa-boxes w-5 transition group-hover:scale-110"></i>
                <span>Barang</span>
            </a>

            <a href="/adminKelolaCabang"
                class="group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                {{ request()->is('adminKelolaCabang*')
                    ? 'bg-[#E63946]/10 text-[#E63946] font-semibold'
                    : 'text-gray-700 hover:bg-gray-100' }}">

                <span class="absolute left-0 top-0 h-full w-1 rounded-r bg-[#E63946]
                    {{ request()->is('adminKelolaCabang*') ? '' : 'opacity-0 group-hover:opacity-50' }}"></span>

                <i class="fas fa-store w-5 transition group-hover:scale-110"></i>
                <span>Cabang</span>
            </a>

            <a href="/adminKelolaPengguna"
                class="group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                {{ request()->is('adminKelolaPengguna*')
                    ? 'bg-[#E63946]/10 text-[#E63946] font-semibold'
                    : 'text-gray-700 hover:bg-gray-100' }}">

                <span class="absolute left-0 top-0 h-full w-1 rounded-r bg-[#E63946]
                    {{ request()->is('adminKelolaPengguna*') ? '' : 'opacity-0 group-hover:opacity-50' }}"></span>

                <i class="fas fa-users w-5 transition group-hover:scale-110"></i>
                <span>Pengguna</span>
            </a>

            <a href="/adminKelolaStok"
                class="group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                {{ request()->is('adminKelolaStok*')
                    ? 'bg-[#E63946]/10 text-[#E63946] font-semibold'
                    : 'text-gray-700 hover:bg-gray-100' }}">

                <span class="absolute left-0 top-0 h-full w-1 rounded-r bg-[#E63946]
                    {{ request()->is('adminKelolaStok*') ? '' : 'opacity-0 group-hover:opacity-50' }}"></span>

                <i class="fas fa-cubes w-5 transition group-hover:scale-110"></i>
                <span>Stok</span>
            </a>

            <a href="/adminKelolaBahan"
                class="group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                {{ request()->is('adminKelolaBahan*')
                    ? 'bg-[#E63946]/10 text-[#E63946] font-semibold'
                    : 'text-gray-700 hover:bg-gray-100' }}">

                <span class="absolute left-0 top-0 h-full w-1 rounded-r bg-[#E63946]
                    {{ request()->is('adminKelolaBahan*') ? '' : 'opacity-0 group-hover:opacity-50' }}"></span>

                <i class="fas fa-mortar-pestle w-5 transition group-hover:scale-110"></i>
                <span>Bahan Baku</span>
            </a>

            <a href="/adminKelolaPromo"
                class="group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                {{ request()->is('adminKelolaPromo*')
                    ? 'bg-[#E63946]/10 text-[#E63946] font-semibold'
                    : 'text-gray-700 hover:bg-gray-100' }}">

                <span class="absolute left-0 top-0 h-full w-1 rounded-r bg-[#E63946]
                    {{ request()->is('adminKelolaPromo*') ? '' : 'opacity-0 group-hover:opacity-50' }}"></span>

                <i class="fas fa-[#E63946] fa-tags w-5 transition group-hover:scale-110"></i>
                <span>Promo</span>
            </a>

            <a href="/adminLaporanPenjualan"
                class="group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                {{ request()->is('adminLaporanPenjualan*')
                    ? 'bg-[#E63946]/10 text-[#E63946] font-semibold'
                    : 'text-gray-700 hover:bg-gray-100' }}">

                <span class="absolute left-0 top-0 h-full w-1 rounded-r bg-[#E63946]
                    {{ request()->is('adminLaporanPenjualan*') ? '' : 'opacity-0 group-hover:opacity-50' }}"></span>

                <i class="fas fa-chart-line w-5 transition group-hover:scale-110"></i>
                <span>Laporan</span>
            </a>

        </nav>

        <!-- USER INFO -->
        <div class="mt-6 pt-6 border-t border-gray-200">
            <div class="flex items-center gap-3 p-3 rounded-xl bg-white/60 hover:bg-white transition shadow-sm">
    
                <!-- Avatar -->
                <div
                    class="w-10 h-10 rounded-full bg-gradient-to-br from-[#E63946] to-red-500 text-white flex items-center justify-center font-bold shadow">
                    {{ strtoupper(substr(session('name'), 0, 1)) }}
                </div>
    
                <!-- Info -->
                <div class="flex-1">
                    <p class="font-semibold text-sm leading-tight">
                        {{ session('name') }}
                    </p>
                    <p class="text-xs text-gray-500">
                        {{ session('role') === 'admin' ? 'Admin' : 'Kasir' }}
                    </p>
                </div>
    
                <!-- Logout -->
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit"
                        class="text-gray-400 hover:text-[#E63946] transition hover:scale-110">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>


</aside>