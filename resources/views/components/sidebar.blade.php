<!-- MOBILE / TABLET PORTRAIT TOP BAR -->
<div class="lg:hidden bg-white/90 backdrop-blur-md border-b border-gray-200 px-4 py-3 sticky top-0 z-40 flex items-center justify-between shadow-sm">
    <div class="flex items-center gap-3">
        <button id="mobileMenuToggleBtn" type="button" aria-label="Buka Navigasi"
            class="w-10 h-10 rounded-xl bg-red-50 text-[#E63946] flex items-center justify-center hover:bg-red-100 transition active:scale-95 touch-target cursor-pointer">
            <i class="fas fa-bars text-lg"></i>
        </button>
        <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-full overflow-hidden border border-[#E63946]/30 shrink-0">
                <img src="/images/logo.png" alt="logo" class="w-full h-full object-cover">
            </div>
            <div>
                <h1 class="font-extrabold text-base leading-none" style="color: #FFD700; text-shadow: 1px 1px 0 #E63946;">
                    ini jajans
                </h1>
                <p class="text-[10px] text-gray-500 font-semibold mt-0.5">
                    {{ session('role') === 'owner' ? 'Owner' : (session('role') === 'admin_cabang' ? 'Admin Cabang' : (session('role') === 'admin' ? 'Admin Utama' : 'Kasir')) }}
                </p>
            </div>
        </div>
    </div>

    <div class="flex items-center gap-2">
        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#E63946] to-red-500 text-white flex items-center justify-center text-xs font-bold shadow-xs">
            {{ strtoupper(substr(session('name', 'U'), 0, 1)) }}
        </div>
        <form method="POST" action="/logout" class="shrink-0">
            @csrf
            <button type="submit" title="Logout"
                class="w-9 h-9 rounded-xl bg-red-50 text-red-500 flex items-center justify-center hover:bg-red-100 transition active:scale-95 cursor-pointer">
                <i class="fas fa-sign-out-alt text-xs"></i>
            </button>
        </form>
    </div>
</div>

<!-- MOBILE OFF-CANVAS BACKDROP OVERLAY -->
<div id="mobileDrawerBackdrop"
    class="fixed inset-0 bg-black/50 backdrop-blur-xs z-50 transition-opacity duration-300 opacity-0 pointer-events-none lg:hidden"
    onclick="closeMobileDrawer()"></div>

<!-- MOBILE OFF-CANVAS DRAWER -->
<aside id="mobileSidebarDrawer"
    class="fixed top-0 left-0 bottom-0 w-72 max-w-[85vw] bg-white backdrop-blur-xl z-50 shadow-2xl transition-transform duration-300 -translate-x-full lg:hidden flex flex-col justify-between p-5 overflow-y-auto sidebar-scroll" style="background-color: #ffffff !important;">
    <div>
        <div class="flex items-center justify-between mb-5 pb-4 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-[#E63946]/30 shadow-xs">
                    <img src="/images/logo.png" alt="logo" class="w-full h-full object-cover">
                </div>
                <div>
                    <h1 class="font-extrabold text-lg" style="color: #FFD700; text-shadow: 1px 1px 0 #E63946;">
                        ini jajans
                    </h1>
                    <p class="text-xs text-gray-500">
                        {{ session('role') === 'owner' ? 'Owner Panel' : (session('role') === 'admin_cabang' ? 'Admin Cabang Panel' : (session('role') === 'admin' ? 'Admin Panel' : 'Kasir Panel')) }}
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeMobileDrawer()"
                class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center hover:bg-gray-200 transition">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="mb-5 p-3 rounded-xl bg-gray-50 flex items-center justify-between gap-3 border border-gray-100">
            <div class="flex items-center gap-3 overflow-hidden">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[#E63946] to-red-500 text-white flex items-center justify-center font-bold shadow shrink-0">
                    {{ strtoupper(substr(session('name', 'U'), 0, 1)) }}
                </div>
                <div class="flex-1 truncate">
                    <p class="font-semibold text-sm leading-tight text-gray-800 truncate">{{ session('name') }}</p>
                    <p class="text-xs text-gray-500">{{ session('role') === 'admin' ? 'Admin Utama' : (session('role') === 'owner' ? 'Owner' : (session('role') === 'admin_cabang' ? 'Admin Cabang' : 'Kasir')) }}</p>
                </div>
            </div>
            <form method="POST" action="/logout" class="shrink-0">
                @csrf
                <button type="submit" class="p-2 rounded-lg bg-red-50 text-red-500 hover:bg-red-100 transition">
                    <i class="fas fa-sign-out-alt text-xs"></i>
                </button>
            </form>
        </div>

        @include('components.sidebar-links')
    </div>
</aside>

<!-- DESKTOP & TABLET LANDSCAPE PERMANENT SIDEBAR -->
<aside class="hidden lg:flex lg:w-64 xl:w-72 lg:shrink-0 bg-white border-r border-gray-200/80 p-5 sidebar-scroll flex-col justify-between sticky top-0 h-screen z-30 shadow-xs overflow-y-auto" style="background-color: #ffffff !important;">
    <div>
        <!-- HEADER -->
        <div class="flex items-center gap-3 mb-5 pb-4 border-b border-gray-200">
            <div class="w-11 h-11 rounded-full overflow-hidden border-2 border-[#E63946]/30 shadow-xs shrink-0">
                <img src="/images/logo.png" alt="logo" class="w-full h-full object-cover">
            </div>
            <div class="overflow-hidden">
                <h1 class="font-extrabold text-lg leading-tight" style="color: #FFD700; text-shadow: 1px 1px 0 #E63946;">
                    ini jajans
                </h1>
                <p class="text-xs text-gray-500 truncate">
                    {{ session('role') === 'owner' ? 'Owner Panel' : (session('role') === 'admin_cabang' ? 'Admin Cabang Panel' : (session('role') === 'admin' ? 'Admin Panel' : 'Kasir Panel')) }}
                </p>
            </div>
        </div>

        <!-- USER INFO & LOGOUT -->
        <div class="mb-5 p-3 rounded-xl bg-white/70 hover:bg-white transition shadow-xs border border-gray-100 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 overflow-hidden">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#E63946] to-red-500 text-white flex items-center justify-center font-bold shadow-xs shrink-0">
                    {{ strtoupper(substr(session('name', 'U'), 0, 1)) }}
                </div>
                <div class="flex-1 truncate">
                    <p class="font-semibold text-sm leading-tight text-gray-800 truncate" title="{{ session('name') }}">
                        {{ session('name') }}
                    </p>
                    <p class="text-xs font-medium text-gray-500 truncate">
                        {{ session('role') === 'admin' ? 'Admin Utama' : (session('role') === 'owner' ? 'Owner' : (session('role') === 'admin_cabang' ? 'Admin Cabang (' . session('cabang_nama') . ')' : 'Kasir')) }}
                    </p>
                </div>
            </div>

            <form method="POST" action="/logout" class="shrink-0">
                @csrf
                <button type="submit" title="Logout / Keluar"
                    class="p-2.5 rounded-xl bg-red-50 text-red-500 hover:bg-red-100 hover:text-[#E63946] transition active:scale-95 flex items-center justify-center cursor-pointer touch-target">
                    <i class="fas fa-sign-out-alt text-sm"></i>
                </button>
            </form>
        </div>

        <!-- NAVIGATION LINKS -->
        @include('components.sidebar-links')
    </div>
</aside>

<script>
    function openMobileDrawer() {
        const backdrop = document.getElementById('mobileDrawerBackdrop');
        const drawer = document.getElementById('mobileSidebarDrawer');
        if (backdrop && drawer) {
            backdrop.classList.remove('opacity-0', 'pointer-events-none');
            backdrop.classList.add('opacity-100', 'pointer-events-auto');
            drawer.classList.remove('-translate-x-full');
            drawer.classList.add('translate-x-0');
        }
    }

    function closeMobileDrawer() {
        const backdrop = document.getElementById('mobileDrawerBackdrop');
        const drawer = document.getElementById('mobileSidebarDrawer');
        if (backdrop && drawer) {
            backdrop.classList.remove('opacity-100', 'pointer-events-auto');
            backdrop.classList.add('opacity-0', 'pointer-events-none');
            drawer.classList.remove('translate-x-0');
            drawer.classList.add('-translate-x-full');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const toggleBtn = document.getElementById('mobileMenuToggleBtn');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', openMobileDrawer);
        }
    });
</script>