<nav class="space-y-1 text-sm font-semibold">
    @if (session('role') === 'owner')
        <!-- OWNER NAV -->
        <a href="/owner/laporan"
            class="group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 touch-target
            {{ request()->is('owner*') ? 'bg-[#E63946]/10 text-[#E63946] font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="absolute left-0 top-0 h-full w-1 rounded-r bg-[#E63946] {{ request()->is('owner*') ? '' : 'opacity-0 group-hover:opacity-50' }}"></span>
            <i class="fas fa-chart-line w-5 text-center transition group-hover:scale-110"></i>
            <span>Laporan Penjualan</span>
        </a>
    @elseif (session('role') === 'admin_cabang')
        <!-- ADMIN CABANG NAV -->
        <a href="/admin-cabang/stok"
            class="group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 touch-target
            {{ request()->is('admin-cabang/stok*') ? 'bg-[#E63946]/10 text-[#E63946] font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="absolute left-0 top-0 h-full w-1 rounded-r bg-[#E63946] {{ request()->is('admin-cabang/stok*') ? '' : 'opacity-0 group-hover:opacity-50' }}"></span>
            <i class="fas fa-cubes w-5 text-center transition group-hover:scale-110"></i>
            <span>Stok Cabang Saya</span>
        </a>

        <a href="/admin-cabang/request-stok"
            class="group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 touch-target
            {{ request()->is('admin-cabang/request-stok*') ? 'bg-[#E63946]/10 text-[#E63946] font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="absolute left-0 top-0 h-full w-1 rounded-r bg-[#E63946] {{ request()->is('admin-cabang/request-stok*') ? '' : 'opacity-0 group-hover:opacity-50' }}"></span>
            <i class="fas fa-truck-loading w-5 text-center transition group-hover:scale-110"></i>
            <span>Permintaan Restok</span>
        </a>

        <a href="/admin-cabang/laporan"
            class="group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 touch-target
            {{ request()->is('admin-cabang/laporan*') ? 'bg-[#E63946]/10 text-[#E63946] font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="absolute left-0 top-0 h-full w-1 rounded-r bg-[#E63946] {{ request()->is('admin-cabang/laporan*') ? '' : 'opacity-0 group-hover:opacity-50' }}"></span>
            <i class="fas fa-chart-line w-5 text-center transition group-hover:scale-110"></i>
            <span>Laporan Penjualan</span>
        </a>
    @else
        <!-- ADMIN UTAMA / FULL NAV -->
        <a href="/admin"
            class="group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 touch-target
            {{ request()->is('admin') ? 'bg-[#E63946]/10 text-[#E63946] font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="absolute left-0 top-0 h-full w-1 rounded-r bg-[#E63946] {{ request()->is('admin') ? '' : 'opacity-0 group-hover:opacity-50' }}"></span>
            <i class="fas fa-tachometer-alt w-5 text-center transition group-hover:scale-110"></i>
            <span>Dashboard</span>
        </a>

        <a href="/adminKelolaBarang"
            class="group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 touch-target
            {{ request()->is('adminKelolaBarang*') ? 'bg-[#E63946]/10 text-[#E63946] font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="absolute left-0 top-0 h-full w-1 rounded-r bg-[#E63946] {{ request()->is('adminKelolaBarang*') ? '' : 'opacity-0 group-hover:opacity-50' }}"></span>
            <i class="fas fa-boxes w-5 text-center transition group-hover:scale-110"></i>
            <span>Barang</span>
        </a>

        <a href="/adminKelolaCabang"
            class="group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 touch-target
            {{ request()->is('adminKelolaCabang*') ? 'bg-[#E63946]/10 text-[#E63946] font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="absolute left-0 top-0 h-full w-1 rounded-r bg-[#E63946] {{ request()->is('adminKelolaCabang*') ? '' : 'opacity-0 group-hover:opacity-50' }}"></span>
            <i class="fas fa-store w-5 text-center transition group-hover:scale-110"></i>
            <span>Cabang</span>
        </a>

        <a href="/adminKelolaPengguna"
            class="group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 touch-target
            {{ request()->is('adminKelolaPengguna*') ? 'bg-[#E63946]/10 text-[#E63946] font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="absolute left-0 top-0 h-full w-1 rounded-r bg-[#E63946] {{ request()->is('adminKelolaPengguna*') ? '' : 'opacity-0 group-hover:opacity-50' }}"></span>
            <i class="fas fa-users w-5 text-center transition group-hover:scale-110"></i>
            <span>Pengguna</span>
        </a>

        <a href="/adminKelolaStok"
            class="group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 touch-target
            {{ request()->is('adminKelolaStok*') ? 'bg-[#E63946]/10 text-[#E63946] font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="absolute left-0 top-0 h-full w-1 rounded-r bg-[#E63946] {{ request()->is('adminKelolaStok*') ? '' : 'opacity-0 group-hover:opacity-50' }}"></span>
            <i class="fas fa-cubes w-5 text-center transition group-hover:scale-110"></i>
            <span>Stok</span>
        </a>

        <a href="/adminKelolaBahan"
            class="group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 touch-target
            {{ request()->is('adminKelolaBahan*') ? 'bg-[#E63946]/10 text-[#E63946] font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="absolute left-0 top-0 h-full w-1 rounded-r bg-[#E63946] {{ request()->is('adminKelolaBahan*') ? '' : 'opacity-0 group-hover:opacity-50' }}"></span>
            <i class="fas fa-mortar-pestle w-5 text-center transition group-hover:scale-110"></i>
            <span>Bahan Baku</span>
        </a>

        @php
            $pendingRestokCount = \App\Models\RequestStok::where('status', 'menunggu')->count();
        @endphp
        <a href="/admin/permintaan-restok"
            class="group relative flex items-center justify-between gap-3 px-4 py-3 rounded-xl transition-all duration-200 touch-target
            {{ request()->is('admin/permintaan-restok*') ? 'bg-[#E63946]/10 text-[#E63946] font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="absolute left-0 top-0 h-full w-1 rounded-r bg-[#E63946] {{ request()->is('admin/permintaan-restok*') ? '' : 'opacity-0 group-hover:opacity-50' }}"></span>
            <div class="flex items-center gap-3 truncate">
                <i class="fas fa-truck-loading w-5 text-center transition group-hover:scale-110"></i>
                <span>Permintaan Restok</span>
            </div>
            @if ($pendingRestokCount > 0)
                <span class="bg-[#E63946] text-white text-[11px] font-black px-2 py-0.5 rounded-full shadow-xs shrink-0 animate-pulse" title="{{ $pendingRestokCount }} Permintaan Restok Menunggu">
                    {{ $pendingRestokCount }}
                </span>
            @endif
        </a>

        <a href="/adminKelolaPromo"
            class="group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 touch-target
            {{ request()->is('adminKelolaPromo*') ? 'bg-[#E63946]/10 text-[#E63946] font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="absolute left-0 top-0 h-full w-1 rounded-r bg-[#E63946] {{ request()->is('adminKelolaPromo*') ? '' : 'opacity-0 group-hover:opacity-50' }}"></span>
            <i class="fas fa-tags w-5 text-center transition group-hover:scale-110"></i>
            <span>Promo</span>
        </a>

        <a href="/adminLaporanPenjualan"
            class="group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 touch-target
            {{ request()->is('adminLaporanPenjualan*') ? 'bg-[#E63946]/10 text-[#E63946] font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="absolute left-0 top-0 h-full w-1 rounded-r bg-[#E63946] {{ request()->is('adminLaporanPenjualan*') ? '' : 'opacity-0 group-hover:opacity-50' }}"></span>
            <i class="fas fa-chart-line w-5 text-center transition group-hover:scale-110"></i>
            <span>Laporan</span>
        </a>
    @endif
</nav>
