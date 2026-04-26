<aside
    class="w-full md:w-72 bg-white/80 backdrop-blur-md border-r border-white/40 shadow-xl md:shadow-none p-5 md:min-h-screen sidebar-scroll">

    <div class="flex items-center gap-3 mb-8 pb-4 border-b border-gray-200">
        <div
            class="w-10 h-10 rounded-full bg-[#FFF9EF] border-2 border-dashed border-[#E63946] flex items-center justify-center">
            <img src="/images/logo.png" alt="">
        </div>
        <div>
            <h1 class="font-extrabold text-xl" style="color: #FFD700; text-shadow: 1px 1px 0 #E63946;">ini jajans</h1>
            <p class="text-xs text-gray-500">Admin Panel</p>
        </div>
    </div>

    <nav class="space-y-2">

        {{-- DASHBOARD --}}
        <a href="/admin"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
           {{ request()->is('admin')
               ? 'bg-[#E63946]/10 text-[#E63946] font-semibold border-l-4 border-[#E63946]'
               : 'hover:bg-gray-100 text-gray-700' }}">
            <i class="fas fa-tachometer-alt w-5"></i> Dashboard
        </a>

        {{-- BARANG --}}
        <a href="/adminKelolaBarang"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
           {{ request()->is('adminKelolaBarang*')
               ? 'bg-[#E63946]/10 text-[#E63946] font-semibold border-l-4 border-[#E63946]'
               : 'hover:bg-gray-100 text-gray-700' }}">
            <i class="fas fa-boxes w-5"></i> Kelola Barang
        </a>

        {{-- CABANG --}}
        <a href="/adminKelolaCabang"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
           {{ request()->is('adminKelolaCabang*')
               ? 'bg-[#E63946]/10 text-[#E63946] font-semibold border-l-4 border-[#E63946]'
               : 'hover:bg-gray-100 text-gray-700' }}">
            <i class="fas fa-store w-5"></i> Kelola Cabang
        </a>

        {{-- USER --}}
        <a href="/adminKelolaPengguna"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
           {{ request()->is('adminKelolaPengguna*')
               ? 'bg-[#E63946]/10 text-[#E63946] font-semibold border-l-4 border-[#E63946]'
               : 'hover:bg-gray-100 text-gray-700' }}">
            <i class="fas fa-users w-5"></i> Kelola Pengguna
        </a>

        {{-- STOK --}}
        <a href="/adminKelolaStok"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
           {{ request()->is('adminKelolaStok*')
               ? 'bg-[#E63946]/10 text-[#E63946] font-semibold border-l-4 border-[#E63946]'
               : 'hover:bg-gray-100 text-gray-700' }}">
            <i class="fas fa-cubes w-5"></i> Kelola Stok
        </a>

        {{-- LAPORAN --}}
        <a href="/adminLaporanPenjualan"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
           {{ request()->is('adminLaporanPenjualan*')
               ? 'bg-[#E63946]/10 text-[#E63946] font-semibold border-l-4 border-[#E63946]'
               : 'hover:bg-gray-100 text-gray-700' }}">
            <i class="fas fa-chart-line w-5"></i> Laporan Penjualan
        </a>

    </nav>

    <div class="mt-10 pt-6 border-t border-gray-200">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-[#E63946] text-white flex items-center justify-center font-bold">RA
            </div>
            <div>
                <p class="font-semibold text-sm">Reihan Ananta</p>
                <p class="text-xs text-gray-500">Admin Utama</p>
            </div>
            <form method="POST" action="/logout" class="ml-auto">
                @csrf
                <button type="submit" class="text-gray-400 hover:text-[#E63946] transition">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </div>

</aside>
