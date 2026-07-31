{{-- resources/views/kasir.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Transaksi Kasir · Ini Jajans</title>
    <!-- Google Fonts + Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <!-- Vite CSS (Tailwind sudah dikompilasi) -->
    @vite('resources/css/app.css')
    <style>
        /* Loading Animation */
        .global-loading-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(4px);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            visibility: hidden;
            opacity: 0;
            transition: visibility 0.2s, opacity 0.2s;
        }

        .global-loading-overlay.show {
            visibility: visible;
            opacity: 1;
        }

        .loading-ripple {
            position: relative;
            width: 60px;
            height: 60px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.2);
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

        .loading-ripple i {
            font-size: 24px;
            color: #E63946;
            animation: pulse-icon 1s ease-in-out infinite;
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

        @keyframes pulse-icon {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
        }

        /* Checkout Button Loading */
        .btn-checkout-loading {
            opacity: 0.7;
            cursor: not-allowed;
            position: relative;
        }

        .btn-checkout-loading .btn-text {
            display: none;
        }

        .btn-checkout-loading .btn-spinner {
            display: inline-block;
        }

        .btn-spinner {
            display: none;
            width: 18px;
            height: 18px;
            border: 2px solid white;
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(4px);
            border-radius: 1.5rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .btn-hover {
            transition: all 0.2s ease;
        }

        .btn-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(230, 57, 70, 0.2);
        }

        .modal-transition {
            transition: opacity 0.2s ease, visibility 0.2s;
        }

        .barang-list::-webkit-scrollbar {
            width: 6px;
        }

        .barang-list::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .barang-list::-webkit-scrollbar-thumb {
            background: #E63946;
            border-radius: 10px;
        }

        /* ========== RESPONSIVE CARD ========== */
        .product-card {
            background: white;
            border-radius: 1rem;
            transition: all 0.25s ease;
            cursor: pointer;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.05);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.15);
            border-color: rgba(230, 57, 70, 0.3);
        }

        .product-image {
            width: 100%;
            aspect-ratio: 1 / 1;
            background-color: #FFF3E6;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .product-card:hover .product-image {
            transform: scale(1.02);
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-image i {
            font-size: 48px;
            color: #E63946;
        }

        .product-info {
            padding: 0.75rem;
            text-align: center;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .product-name {
            font-weight: 700;
            font-size: 0.9rem;
            color: #1f2937;
            margin-bottom: 0.25rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.5rem;
        }

        .product-price {
            color: #E63946;
            font-weight: 800;
            font-size: 1rem;
            margin: 0.25rem 0;
        }

        .stok-menipis {
            color: #dc2626;
            font-weight: 600;
        }

        /* Tombol quantity di keranjang */
        .qty-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background-color: #f3f4f6;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.2s;
        }

        .qty-btn:hover {
            background-color: #e5e7eb;
            transform: scale(1.05);
        }

        .remove-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            color: #ef4444;
        }

        .remove-btn:hover {
            background-color: #fee2e2;
            transform: scale(1.05);
        }

        .toast-notification {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #1f2937;
            color: white;
            padding: 10px 20px;
            border-radius: 9999px;
            font-size: 14px;
            z-index: 1000;
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
            white-space: nowrap;
        }

        .toast-notification.show {
            opacity: 1;
        }

        .success-toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #10b981;
            color: white;
            padding: 12px 20px;
            border-radius: 12px;
            font-size: 14px;
            z-index: 1000;
            transform: translateX(120%);
            transition: transform 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .success-toast.show {
            transform: translateX(0);
        }

        /* ========== RESPONSIVE TABLET & MOBILE ========== */
        @media (max-width: 1024px) {
            .container-padding {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            .glass-card {
                border-radius: 1.2rem;
            }
        }

        @media (max-width: 768px) {
            .product-name {
                font-size: 0.8rem;
            }

            .product-price {
                font-size: 0.9rem;
            }

            .qty-btn,
            .remove-btn {
                width: 36px;
                height: 36px;
            }

            .kategori-btn {
                padding: 4px 12px;
                font-size: 11px;
            }
        }

        @media (max-width: 640px) {

            .qty-btn,
            .remove-btn {
                width: 40px;
                height: 40px;
            }

            .product-name {
                font-size: 0.7rem;
            }

            .product-price {
                font-size: 0.85rem;
            }

            .btn-text i {
                margin-right: 0;
            }
        }

        /* Filter Kategori Button */
        .kategori-btn {
            padding: 6px 16px;
            border-radius: 9999px;
            background: #f3f4f6;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.2s;
            border: 1px solid transparent;
        }

        .kategori-btn:hover {
            background: #e5e7eb;
        }

        .kategori-btn.active {
            background: #E63946;
            color: white;
            box-shadow: 0 2px 6px rgba(230, 57, 70, 0.3);
        }

        /* Scrollbar untuk kategori */
        .kategori-scroll {
            scrollbar-width: thin;
            -webkit-overflow-scrolling: touch;
        }

        /* Struk Modal Styles */
        .struk-paper {
            font-family: 'Courier New', monospace, 'Quicksand';
        }

        #strukContent {
            max-height: 500px;
            overflow-y: auto;
        }

        #strukContent::-webkit-scrollbar {
            width: 4px;
        }

        #strukContent::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        #strukContent::-webkit-scrollbar-thumb {
            background: #E63946;
            border-radius: 10px;
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        #strukModal.visible {
            visibility: visible !important;
            opacity: 1 !important;
        }

        #strukModal .bg-white {
            animation: fadeInScale 0.2s ease-out;
        }

        /* Sticky keranjang di tablet */
        @media (min-width: 768px) and (max-width: 1024px) {
            .sticky-cart {
                position: sticky;
                top: 1rem;
            }
        }
    </style>
</head>

<body class="font-['Quicksand'] bg-gradient-to-br from-[#FFF9EF] to-[#FFE6C9] min-h-screen">

    <!-- Global Loading Overlay -->
    <div id="globalLoading" class="global-loading-overlay">
        <div class="loading-ripple">
            <i class="fas fa-spinner"></i>
        </div>
    </div>


    <!-- Navbar -->
    <nav class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-20 border-b border-white/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-3 flex-wrap gap-3">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-full bg-[#FEF3E2] border-2 border-dashed border-[#E63946] flex items-center justify-center shadow-sm overflow-hidden">
                        @if (file_exists(public_path('images/logo.png')))
                            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-chef-hat text-[#E63946] text-xl"></i>
                        @endif
                    </div>
                    <div>
                        <h1 class="font-extrabold text-lg" style="color: #FFD700; text-shadow: 1px 1px 0 #E63946;">ini
                            jajans</h1>
                        <p class="text-xs text-gray-500">Mode Kasir</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <div class="text-sm text-gray-600 bg-white/50 px-3 py-1 rounded-full">
                        <i class="fas fa-calendar-alt mr-1 text-[#E63946]"></i>
                        {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                    </div>
                    <div class="flex items-center gap-2 bg-white rounded-full px-3 py-1 shadow-sm">
                        <i class="fas fa-store text-[#E63946]"></i>
                        <span class="text-sm font-semibold">
                            @if (session('role') == 'admin')
                                Semua Cabang
                            @else
                                {{ session('cabang_nama') }}
                            @endif
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-user-circle text-2xl text-[#E63946]"></i>
                        <div class="text-sm">
                            <p class="font-medium">Kasir : {{ session('name') }}</p>
                        </div>
                    </div>
                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit"
                            class="bg-[#E63946] text-white px-3 py-2 rounded-lg text-sm hover:bg-red-600 transition flex items-center gap-1">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-6 md:py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Kiri: Daftar Menu -->
            <div class="lg:col-span-2">
                <div class="glass-card p-5">
                    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-5 gap-3">
                        <h2 class="text-xl font-bold text-gray-800"><i class="fas fa-boxes text-[#E63946] mr-2"></i>
                            Pilih Menu</h2>
                        <div class="relative w-full md:w-auto">
                            <i
                                class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="text" id="searchBarang" placeholder="Cari menu..."
                                class="pl-10 pr-8 py-2 rounded-full border border-gray-300 focus:border-[#E63946] focus:ring-1 focus:ring-[#E63946] outline-none text-sm w-full md:w-64 bg-white/80">
                            <button id="clearSearch"
                                class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 hidden">
                                <i class="fas fa-times-circle"></i>
                            </button>
                        </div>
                    </div>
                    <!-- Filter Kategori (scroll horizontal di tablet/mobile) -->
                    <div id="kategoriFilter" class="flex gap-2 mb-4 overflow-x-auto pb-2 kategori-scroll">
                        <!-- akan diisi JS -->
                    </div>
                    <!-- Grid produk responsif -->
                    <div id="barangContainer"
                        class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 gap-4 max-h-[550px] overflow-y-auto barang-list pr-1">
                        <div class="col-span-full text-center text-gray-400 py-8">Memuat menu...</div>
                    </div>
                </div>
            </div>

            <!-- Kanan: Keranjang Belanja (sticky dengan breakpoint tablet) -->
            <div class="lg:col-span-1">
                <div class="glass-card p-5 sticky-cart lg:sticky lg:top-24 rounded-2xl shadow-sm">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-shopping-cart text-[#E63946]"></i> Keranjang
                        <span id="cartCountBadge"
                            class="ml-auto bg-[#E63946] text-white text-xs rounded-full px-2 py-0.5">0</span>
                    </h2>
                    <div id="cartContainer" class="max-h-[350px] overflow-y-auto mb-4 space-y-2 pr-1">
                        <div class="text-center text-gray-400 py-6">Keranjang kosong</div>
                    </div>
                    <div class="border-t border-gray-200 pt-4 space-y-3">
                        <div class="flex justify-between items-center text-lg font-semibold">
                            <span>Total:</span>
                            <span id="cartTotal" class="text-[#E63946] text-xl">Rp 0</span>
                        </div>
                        <div class="flex gap-3">
                            <button id="clearCartBtn"
                                class="flex-1 py-2 border border-gray-300 rounded-full text-gray-600 hover:bg-gray-100 transition text-sm">Kosongkan</button>
                            <button id="checkoutBtn"
                                class="flex-1 bg-[#E63946] hover:bg-red-700 text-white font-bold py-2 rounded-full flex items-center justify-center gap-2 transition disabled:opacity-50 disabled:cursor-not-allowed"
                                disabled>
                                <span class="btn-text"><i class="fas fa-receipt"></i> Bayar</span>
                                <span class="btn-spinner"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast & Modal -->
    <div id="toast" class="toast-notification"></div>

    <div id="strukModal"
        class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 modal-transition invisible opacity-0 p-4">
        <div class="bg-white rounded-2xl max-w-md w-full max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-gray-800"><i class="fas fa-receipt text-[#E63946]"></i> Struk
                        Pembayaran</h3>
                    <button id="closeStrukBtn" class="text-gray-400 hover:text-gray-600"><i
                            class="fas fa-times text-xl"></i></button>
                </div>
                <div id="strukContent" class="text-sm font-mono space-y-2"></div>
                <div class="flex gap-3 mt-6">
                    <button id="printStrukBtn"
                        class="flex-1 bg-green-600 hover:bg-green-700 text-white font-semibold py-2 rounded-full flex items-center justify-center gap-2">Cetak</button>
                    <button id="newTransactionBtn"
                        class="flex-1 bg-[#E63946] hover:bg-red-700 text-white font-semibold py-2 rounded-full">Transaksi
                        Baru</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Mix Menu (Kombinasi Kustom) -->
    <div id="mixModal"
        class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 modal-transition invisible opacity-0 p-4" style="transition: opacity 0.2s ease, visibility 0.2s;">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-cubes text-[#E63946]"></i>
                    Pilih Kombinasi
                </h3>
                <button id="closeMixModalBtn" class="text-gray-400 hover:text-gray-650 transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <p class="text-sm text-gray-500 mb-4" id="mixModalDescription">Silakan tentukan rincian isi paket kombinasi kustom.</p>
            
            <div id="mixOptionsContainer" class="space-y-3 mb-5 max-h-[300px] overflow-y-auto pr-1">
                <!-- Dinamis via JS -->
            </div>
            
            <div class="bg-[#FFE6C9]/35 rounded-xl p-3 mb-5 flex justify-between items-center text-sm font-semibold border border-[#FFE6C9]/50">
                <span class="text-gray-700">Total Ditambahkan:</span>
                <span id="mixTotalSelected" class="text-[#E63946] text-base">0 / 0 pcs</span>
            </div>
            
            <div class="flex gap-3">
                <button id="cancelMixBtn" class="flex-1 py-2 border border-gray-300 rounded-full text-gray-600 hover:bg-gray-100 transition text-sm">
                    Batal
                </button>
                <button id="confirmMixBtn" class="flex-1 bg-[#E63946] hover:bg-red-700 text-white font-bold py-2 rounded-full transition disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                    Tambahkan ke Keranjang
                </button>
            </div>
        </div>
    </div>

    <script>
        // =========================
        // LOADING UTILS
        // =========================
        function showGlobalLoading() {
            const overlay = document.getElementById('globalLoading');
            if (overlay) overlay.classList.add('show');
        }

        function hideGlobalLoading() {
            const overlay = document.getElementById('globalLoading');
            if (overlay) overlay.classList.remove('show');
        }

        function setCheckoutButtonLoading(isLoading) {
            const btn = document.getElementById('checkoutBtn');
            if (!btn) return;
            if (isLoading) {
                btn.classList.add('btn-checkout-loading');
                btn.disabled = true;
            } else {
                btn.classList.remove('btn-checkout-loading');
                btn.disabled = cart.length === 0 || isProcessing;
            }
        }

        // Data dari Laravel
        const daftarBarang = @json($barangs ?? []);
        const stokData = @json($stoks ?? []);

        let cart = [];
        let isProcessing = false;
        let kategoriAktif = 'all';

        // State untuk Mix Menu Modal
        let activeMixBarangId = null;
        let activeMixBreakdown = {};

        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }

        function getMenuMaxStock(barang) {
            if (barang.is_mix) {
                let totalStock = 0;
                barang.reseps.forEach(r => {
                    const prodId = r.produk_produksi_id;
                    totalStock += stokData[prodId]?.stok ?? 0;
                });
                return Math.floor(totalStock / (barang.total_pcs || 1));
            } else {
                if (!barang.reseps || barang.reseps.length === 0) return 0;
                let maxStock = Infinity;
                barang.reseps.forEach(r => {
                    const prodId = r.produk_produksi_id;
                    const reqQty = r.jumlah;
                    if (reqQty > 0) {
                        const currentStock = stokData[prodId]?.stok ?? 0;
                        const possible = Math.floor(currentStock / reqQty);
                        if (possible < maxStock) {
                            maxStock = possible;
                        }
                    }
                });
                return maxStock === Infinity ? 0 : maxStock;
            }
        }

        function validateCartStocks(additionalId = null, additionalQty = 1, additionalBreakdown = null) {
            let tempCart = JSON.parse(JSON.stringify(cart));
            if (additionalId) {
                const existing = tempCart.find(i => i.id === additionalId && JSON.stringify(i.breakdown) === JSON.stringify(additionalBreakdown));
                if (existing) {
                    existing.jumlah += additionalQty;
                } else {
                    const barang = daftarBarang.find(b => b.id === additionalId);
                    tempCart.push({
                        id: additionalId,
                        jumlah: additionalQty,
                        is_mix: barang.is_mix,
                        breakdown: additionalBreakdown,
                        reseps: barang.reseps
                    });
                }
            }
            
            let req = {};
            for (let item of tempCart) {
                if (item.is_mix) {
                    for (let prodId in item.breakdown) {
                        const qty = item.breakdown[prodId];
                        if (!req[prodId]) req[prodId] = 0;
                        req[prodId] += qty * item.jumlah;
                    }
                } else {
                    if (item.reseps) {
                        item.reseps.forEach(r => {
                            const prodId = r.produk_produksi_id;
                            if (!req[prodId]) req[prodId] = 0;
                            req[prodId] += r.jumlah * item.jumlah;
                        });
                    }
                }
            }
            
            for (let prodId in req) {
                const available = stokData[prodId]?.stok ?? 0;
                if (req[prodId] > available) {
                    return {
                        valid: false,
                        msg: `Stok ${stokData[prodId]?.nama ?? 'Produk'} tidak cukup (Dibutuh: ${req[prodId]}, Tersedia: ${available})`
                    };
                }
            }
            return { valid: true };
        }

        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            if (!toast) return;
            toast.textContent = message;
            toast.className = 'toast-notification'; // reset
            if (type === 'error') {
                toast.style.background = 'linear-gradient(to right, #EF4444, #DC2626)';
            } else {
                toast.style.background = '#1f2937';
            }
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 2000);
        }

        function updateCheckoutButton() {
            const btn = document.getElementById('checkoutBtn');
            if (btn) btn.disabled = cart.length === 0 || isProcessing;
        }

        function updateCartBadge() {
            const badge = document.getElementById('cartCountBadge');
            const totalItems = cart.reduce((sum, i) => sum + i.jumlah, 0);
            if (badge) badge.textContent = totalItems;
        }

        function calculateItemPriceInfo(item) {
            const activePromo = (item.promos && item.promos.length > 0) ? item.promos[0] : null;
            let basePrice = item.harga;
            let finalSubtotal = item.harga * item.jumlah;
            let discountAmount = 0;
            let promoApplied = false;
            let promoMessage = '';

            if (activePromo) {
                let promoText = activePromo.tipe_diskon === 'persen' ? `${parseFloat(activePromo.nilai_diskon)}%` : `Rp ${parseInt(activePromo.nilai_diskon).toLocaleString('id-ID')}`;
                
                if (item.jumlah >= activePromo.min_qty) {
                    const discountableQty = activePromo.max_qty_diskon ? Math.min(item.jumlah, activePromo.max_qty_diskon) : item.jumlah;
                    let unitDiscount = 0;
                    if (activePromo.tipe_diskon === 'persen') {
                        unitDiscount = (basePrice * activePromo.nilai_diskon) / 100;
                    } else {
                        unitDiscount = Math.min(basePrice, activePromo.nilai_diskon);
                    }
                    discountAmount = unitDiscount * discountableQty;
                    finalSubtotal = Math.max(0, (basePrice * item.jumlah) - discountAmount);
                    promoApplied = true;
                    promoMessage = `Hemat ${formatRupiah(discountAmount)} (${activePromo.nama_promo})`;
                } else {
                    const sisa = activePromo.min_qty - item.jumlah;
                    promoMessage = `Beli ${sisa} lagi untuk diskon ${promoText} (${activePromo.nama_promo})`;
                }
            }

            return {
                basePrice,
                finalSubtotal,
                discountAmount,
                promoApplied,
                promoMessage,
                activePromo
            };
        }

        function renderBarang() {
            const search = document.getElementById('searchBarang')?.value.toLowerCase() || '';
            const container = document.getElementById('barangContainer');
            const clearBtn = document.getElementById('clearSearch');
            const keyword = search.trim().toLowerCase();

            if (!container) return;
            if (clearBtn) {
                if (search.length > 0) clearBtn.classList.remove('hidden');
                else clearBtn.classList.add('hidden');
            }
            const filtered = daftarBarang.filter(item => {
                const fullText = (
                    (item.nama ?? '') + ' ' + (item.kategori?.nama ?? '')
                ).toLowerCase();

                const matchSearch = fullText.includes(keyword);

                const matchKategori =
                    kategoriAktif === 'all' ||
                    item.kategori?.id == kategoriAktif;

                return matchSearch && matchKategori;
            });
            if (filtered.length === 0) {
                container.innerHTML =
                    `<div class="col-span-full text-center text-gray-400 py-8">Tidak ada menu ditemukan</div>`;
                return;
            }
            container.innerHTML = filtered.map(item => {
                const maxStock = getMenuMaxStock(item);
                const isLowStock = maxStock <= 5 && maxStock > 0;
                const outOfStock = maxStock === 0;
                const activePromo = (item.promos && item.promos.length > 0) ? item.promos[0] : null;

                let promoBadge = '';
                let priceDisplay = formatRupiah(item.harga);

                if (activePromo) {
                    let diskonLabel = activePromo.tipe_diskon === 'persen' ? `${parseFloat(activePromo.nilai_diskon)}%` : `Rp ${parseInt(activePromo.nilai_diskon).toLocaleString('id-ID')}`;
                    promoBadge = `<div class="absolute top-2 right-2 bg-[#E63946] text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-md animate-pulse z-10">🔥 Promo ${diskonLabel}</div>`;
                    
                    if (activePromo.min_qty > 1) {
                        priceDisplay = `<span class="text-[#E63946] font-bold">${formatRupiah(item.harga)}</span> <span class="text-[10px] text-gray-500 font-normal block">(Min. ${activePromo.min_qty} pcs)</span>`;
                    } else {
                        let discountedUnitPrice = item.harga;
                        if (activePromo.tipe_diskon === 'persen') {
                            discountedUnitPrice = Math.max(0, item.harga - (item.harga * activePromo.nilai_diskon / 100));
                        } else {
                            discountedUnitPrice = Math.max(0, item.harga - activePromo.nilai_diskon);
                        }
                        priceDisplay = `<span class="line-through text-gray-400 text-xs mr-1">${formatRupiah(item.harga)}</span><span class="text-[#E63946] font-bold">${formatRupiah(discountedUnitPrice)}</span>`;
                    }
                }

                return `
                    <div class="product-card relative ${outOfStock ? 'opacity-70 cursor-not-allowed' : ''}" data-id="${item.id}">
                        ${promoBadge}
                        <div class="product-image">
                            ${item.gambar ? `<img src="/storage/${item.gambar}" alt="${item.nama}">` : `<i class="fas fa-utensils"></i>`}
                        </div>
                        <div class="product-info">
                            <div class="product-name">${escapeHtml((item.kategori?.nama ?? '-') + ' - ' + item.nama)}</div>
                            <div class="product-price">${priceDisplay}</div>
                            <div class="flex justify-between items-center text-xs mt-1">
                                <span class="${isLowStock ? 'stok-menipis' : outOfStock ? 'text-gray-400' : 'text-green-600'}">
                                    <i class="fas ${outOfStock ? 'fa-times-circle' : (isLowStock ? 'fa-exclamation-triangle' : 'fa-check-circle')} mr-1"></i>Stok: ${maxStock}
                                </span>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
            document.querySelectorAll('.product-card').forEach(el => {
                const id = parseInt(el.dataset.id);
                const item = daftarBarang.find(b => b.id === id);
                const maxStock = getMenuMaxStock(item);
                if (maxStock <= 0) {
                    el.style.cursor = 'not-allowed';
                    el.style.pointerEvents = 'none';
                } else {
                    el.style.cursor = 'pointer';
                    el.style.pointerEvents = 'auto';
                    const newEl = el.cloneNode(true);
                    el.parentNode.replaceChild(newEl, el);
                    newEl.addEventListener('click', () => tambahKeKeranjang(id));
                }
            });
        }

        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(
                /'/g, '&#39;');
        }

        // --- Mix Modal Logic ---
        const mixModal = document.getElementById('mixModal');
        const mixOptionsContainer = document.getElementById('mixOptionsContainer');
        const mixTotalSelected = document.getElementById('mixTotalSelected');
        const confirmMixBtn = document.getElementById('confirmMixBtn');

        function openMixModal(barangId) {
            const barang = daftarBarang.find(b => b.id === barangId);
            if (!barang) return;
            
            activeMixBarangId = barangId;
            activeMixBreakdown = {};
            
            barang.reseps.forEach(r => {
                activeMixBreakdown[r.produk_produksi_id] = 0;
            });
            
            renderMixOptions(barang);
            updateMixTotalStatus(barang);
            
            mixModal.classList.remove('invisible', 'opacity-0');
            mixModal.classList.add('visible', 'opacity-100');
        }

        function closeMixModal() {
            mixModal.classList.add('invisible', 'opacity-0');
            mixModal.classList.remove('visible', 'opacity-100');
            activeMixBarangId = null;
            activeMixBreakdown = {};
        }

        function renderMixOptions(barang) {
            mixOptionsContainer.innerHTML = barang.reseps.map(r => {
                const prodId = r.produk_produksi_id;
                const prodName = r.produk_produksi?.nama ?? 'Produk';
                const available = stokData[prodId]?.stok ?? 0;
                
                return `
                    <div class="flex justify-between items-center bg-gray-50 rounded-xl p-3 border border-gray-100">
                        <div>
                            <div class="font-semibold text-sm text-gray-800">${escapeHtml(prodName)}</div>
                            <div class="text-xs text-gray-500">Tersedia: ${available} pcs</div>
                        </div>
                        <div class="flex items-center gap-2">
                            <button class="mix-qty-btn w-8 h-8 rounded-full bg-white border border-gray-200 flex items-center justify-center font-bold text-gray-600 hover:bg-gray-150 transition" 
                                data-prod-id="${prodId}" data-delta="-1">-</button>
                            <span class="w-8 text-center text-sm font-semibold mix-qty-value" data-prod-id="${prodId}">0</span>
                            <button class="mix-qty-btn w-8 h-8 rounded-full bg-white border border-gray-200 flex items-center justify-center font-bold text-gray-600 hover:bg-gray-150 transition" 
                                data-prod-id="${prodId}" data-delta="1">+</button>
                        </div>
                    </div>
                `;
            }).join('');
            
            document.querySelectorAll('.mix-qty-btn').forEach(btn => {
                btn.addEventListener('click', handleMixQtyClick);
            });
        }

        function handleMixQtyClick(e) {
            const prodId = parseInt(e.currentTarget.dataset.prodId);
            const delta = parseInt(e.currentTarget.dataset.delta);
            const barang = daftarBarang.find(b => b.id === activeMixBarangId);
            if (!barang) return;
            
            const currentQty = activeMixBreakdown[prodId] || 0;
            const newQty = currentQty + delta;
            
            if (newQty < 0) return;
            
            // Check stock of this base product
            const available = stokData[prodId]?.stok ?? 0;
            
            // Check total selected
            const currentTotal = Object.values(activeMixBreakdown).reduce((sum, v) => sum + v, 0);
            const newTotal = currentTotal + delta;
            
            if (delta > 0 && newTotal > barang.total_pcs) {
                showToast(`Total kombinasi tidak boleh melebihi ${barang.total_pcs} pcs`, 'error');
                return;
            }
            
            // Validate cart stocks with this additional quantity
            const cartUsedCheck = validateCartStocks(activeMixBarangId, 1, {
                ...activeMixBreakdown,
                [prodId]: newQty
            });
            
            if (delta > 0 && !cartUsedCheck.valid) {
                showToast(cartUsedCheck.msg, 'error');
                return;
            }
            
            activeMixBreakdown[prodId] = newQty;
            document.querySelector(`.mix-qty-value[data-prod-id="${prodId}"]`).textContent = newQty;
            updateMixTotalStatus(barang);
        }

        function updateMixTotalStatus(barang) {
            const total = Object.values(activeMixBreakdown).reduce((sum, v) => sum + v, 0);
            mixTotalSelected.textContent = `${total} / ${barang.total_pcs} pcs`;
            
            if (total === barang.total_pcs) {
                confirmMixBtn.disabled = false;
                mixTotalSelected.classList.remove('text-[#E63946]');
                mixTotalSelected.classList.add('text-green-600');
            } else {
                confirmMixBtn.disabled = true;
                mixTotalSelected.classList.remove('text-green-600');
                mixTotalSelected.classList.add('text-[#E63946]');
            }
        }

        document.getElementById('confirmMixBtn').addEventListener('click', () => {
            const barang = daftarBarang.find(b => b.id === activeMixBarangId);
            if (activeMixBarangId && barang && Object.values(activeMixBreakdown).reduce((sum, v) => sum + v, 0) === barang.total_pcs) {
                tambahMixKeKeranjang(activeMixBarangId, { ...activeMixBreakdown });
                closeMixModal();
            }
        });

        document.getElementById('cancelMixBtn').addEventListener('click', closeMixModal);
        document.getElementById('closeMixModalBtn').addEventListener('click', closeMixModal);

        function tambahMixKeKeranjang(barangId, breakdown) {
            const barang = daftarBarang.find(b => b.id === barangId);
            if (!barang) return;
            
            const existing = cart.find(i => i.id === barangId && JSON.stringify(i.breakdown) === JSON.stringify(breakdown));
            if (existing) {
                existing.jumlah++;
            } else {
                cart.push({
                    id: barang.id,
                    kategori: barang.kategori?.nama ?? '-',
                    nama: barang.nama,
                    harga: barang.harga,
                    jumlah: 1,
                    is_mix: true,
                    breakdown: breakdown,
                    reseps: barang.reseps,
                    promos: barang.promos || []
                });
            }
            renderCart();
            showToast(`${(barang.kategori?.nama ?? '-') + ' - ' + barang.nama} (Kombinasi) ditambahkan`);
        }

        function tambahKeKeranjang(id) {
            const barang = daftarBarang.find(b => b.id === id);
            if (!barang) return;

            if (barang.is_mix) {
                openMixModal(barang.id);
            } else {
                const check = validateCartStocks(barang.id, 1, null);
                if (!check.valid) {
                    showToast(check.msg, 'error');
                    return;
                }
                const existing = cart.find(i => i.id === id);
                if (existing) {
                    existing.jumlah++;
                } else {
                    cart.push({
                        id: barang.id,
                        kategori: barang.kategori?.nama ?? '-',
                        nama: barang.nama,
                        harga: barang.harga,
                        jumlah: 1,
                        is_mix: false,
                        breakdown: null,
                        reseps: barang.reseps,
                        promos: barang.promos || []
                    });
                }
                renderCart();
                showToast(`${(barang.kategori?.nama ?? '-') + ' - ' + barang.nama} ditambahkan`);
            }
        }

        function renderCart() {
            const container = document.getElementById('cartContainer');
            if (!container) return;
            if (cart.length === 0) {
                container.innerHTML = `<div class="text-center text-gray-400 py-6">Keranjang kosong</div>`;
                document.getElementById('cartTotal').innerText = formatRupiah(0);
                updateCheckoutButton();
                updateCartBadge();
                return;
            }

            // Hitung total kuantitas per barang_id di seluruh keranjang untuk mengecek promo
            const barangTotalQtys = {};
            cart.forEach(item => {
                if (!barangTotalQtys[item.id]) barangTotalQtys[item.id] = 0;
                barangTotalQtys[item.id] += item.jumlah;
            });

            // Pre-calculate promo pool per barang_id
            const barangPromoPools = {};
            for (let bId in barangTotalQtys) {
                const totalQty = barangTotalQtys[bId];
                const barang = daftarBarang.find(b => b.id == bId);
                const activePromo = (barang && barang.promos && barang.promos.length > 0) ? barang.promos[0] : null;

                if (activePromo) {
                    let promoText = activePromo.tipe_diskon === 'persen' ? `${parseFloat(activePromo.nilai_diskon)}%` : `Rp ${parseInt(activePromo.nilai_diskon).toLocaleString('id-ID')}`;
                    if (totalQty >= activePromo.min_qty) {
                        const discountableQty = activePromo.max_qty_diskon ? Math.min(totalQty, activePromo.max_qty_diskon) : totalQty;
                        let unitDiscount = 0;
                        if (activePromo.tipe_diskon === 'persen') {
                            unitDiscount = (barang.harga * activePromo.nilai_diskon) / 100;
                        } else {
                            unitDiscount = Math.min(barang.harga, activePromo.nilai_diskon);
                        }
                        barangPromoPools[bId] = {
                            activePromo,
                            unitDiscount,
                            remainingDiscountableQty: discountableQty,
                            promoApplied: true,
                            promoText
                        };
                    } else {
                        const sisa = activePromo.min_qty - totalQty;
                        barangPromoPools[bId] = {
                            activePromo,
                            unitDiscount: 0,
                            remainingDiscountableQty: 0,
                            promoApplied: false,
                            sisa,
                            promoText
                        };
                    }
                }
            }

            container.innerHTML = cart.map((item, index) => {
                const pool = barangPromoPools[item.id];
                let itemDiscount = 0;
                let promoApplied = false;
                let promoMessage = '';

                if (pool) {
                    if (pool.promoApplied && pool.remainingDiscountableQty > 0) {
                        const qtyToDiscount = Math.min(item.jumlah, pool.remainingDiscountableQty);
                        itemDiscount = pool.unitDiscount * qtyToDiscount;
                        pool.remainingDiscountableQty -= qtyToDiscount;
                        promoApplied = itemDiscount > 0;
                        if (promoApplied) {
                            promoMessage = `Hemat ${formatRupiah(itemDiscount)} (${pool.activePromo.nama_promo})`;
                        }
                    } else if (!pool.promoApplied) {
                        promoMessage = `Beli ${pool.sisa} pcs lagi untuk diskon ${pool.promoText} (${pool.activePromo.nama_promo})`;
                    }
                }

                item.subtotal = Math.max(0, (item.harga * item.jumlah) - itemDiscount);

                let breakdownStr = '';
                if (item.is_mix && item.breakdown) {
                    const parts = Object.entries(item.breakdown).map(([prodId, qty]) => {
                        const prodName = stokData[prodId]?.nama.replace(' (pcs)', '').replace(' (portion)', '') ?? 'Produk';
                        return `${qty} ${prodName}`;
                    });
                    breakdownStr = `<div class="text-xs text-gray-500 italic mt-0.5">${parts.join(', ')}</div>`;
                }

                let promoInfoHtml = '';
                if (pool && pool.activePromo) {
                    if (promoApplied) {
                        promoInfoHtml = `<div class="text-[11px] text-emerald-600 font-bold flex items-center gap-1 mt-0.5"><i class="fas fa-tag"></i> ${promoMessage}</div>`;
                    } else if (!pool.promoApplied) {
                        promoInfoHtml = `<div class="text-[11px] text-amber-600 font-semibold flex items-center gap-1 mt-0.5"><i class="fas fa-info-circle"></i> ${promoMessage}</div>`;
                    }
                }

                let priceDisplay = formatRupiah(item.harga * item.jumlah);
                if (promoApplied) {
                    priceDisplay = `<span class="line-through text-gray-400 text-xs mr-1">${formatRupiah(item.harga * item.jumlah)}</span> <span class="font-bold text-[#E63946]">${formatRupiah(item.subtotal)}</span>`;
                }

                return `
                    <div class="flex justify-between items-center bg-white/70 rounded-lg p-2.5 shadow-sm border border-gray-100">
                        <div class="flex-1 pr-2">
                            <div class="font-semibold text-sm text-gray-800">${escapeHtml((item.kategori ?? '-') + ' - ' + item.nama)}</div>
                            ${breakdownStr}
                            ${promoInfoHtml}
                            <div class="text-xs text-gray-500 mt-0.5">${priceDisplay}</div>
                        </div>
                        <div class="flex items-center gap-2">
                            <button class="qty-btn" data-index="${index}" data-delta="-1">-</button>
                            <span class="w-6 text-center text-sm font-medium">${item.jumlah}</span>
                            <button class="qty-btn" data-index="${index}" data-delta="1">+</button>
                            <button class="remove-btn" data-index="${index}"><i class="fas fa-trash-alt text-sm"></i></button>
                        </div>
                    </div>
                `;
            }).join('');
            
            document.querySelectorAll('.qty-btn').forEach(btn => {
                btn.removeEventListener('click', handleQtyClick);
                btn.addEventListener('click', handleQtyClick);
            });
            document.querySelectorAll('.remove-btn').forEach(btn => {
                btn.removeEventListener('click', handleRemoveClick);
                btn.addEventListener('click', handleRemoveClick);
            });
            const total = cart.reduce((sum, i) => sum + i.subtotal, 0);
            document.getElementById('cartTotal').innerText = formatRupiah(total);
            updateCheckoutButton();
            updateCartBadge();
        }

        function handleQtyClick(e) {
            e.stopPropagation();
            const index = parseInt(e.currentTarget.dataset.index);
            const delta = parseInt(e.currentTarget.dataset.delta);
            updateJumlah(index, delta);
        }

        function handleRemoveClick(e) {
            e.stopPropagation();
            const index = parseInt(e.currentTarget.dataset.index);
            removeItem(index);
        }

        function updateJumlah(index, delta) {
            const item = cart[index];
            if (!item) return;

            const newQty = item.jumlah + delta;
            if (newQty <= 0) {
                removeItem(index);
            } else {
                if (delta > 0) {
                    const check = validateCartStocks(item.id, 1, item.breakdown);
                    if (!check.valid) {
                        showToast(check.msg, 'error');
                        return;
                    }
                }
                item.jumlah = newQty;
                item.subtotal = item.jumlah * item.harga;
                renderCart();
            }
        }

        function removeItem(index) {
            const item = cart[index];
            if (item) {
                cart.splice(index, 1);
                renderCart();
                showToast(`${item.nama} dihapus`);
            }
        }

        const clearSearchBtn = document.getElementById('clearSearch');
        if (clearSearchBtn) {
            clearSearchBtn.addEventListener('click', () => {
                const searchInput = document.getElementById('searchBarang');
                if (searchInput) {
                    searchInput.value = '';
                    renderBarang();
                }
            });
        }

        const clearCartBtn = document.getElementById('clearCartBtn');
        if (clearCartBtn) {
            clearCartBtn.addEventListener('click', () => {
                if (cart.length && confirm('Kosongkan keranjang?')) {
                    cart = [];
                    renderCart();
                    showToast('Keranjang dikosongkan');
                }
            });
        }

        // Checkout dengan loading animation
        const checkoutBtn = document.getElementById('checkoutBtn');
        if (checkoutBtn) {
            checkoutBtn.addEventListener('click', async () => {
                if (cart.length === 0) return;
                if (isProcessing) return;
                isProcessing = true;
                updateCheckoutButton();
                setCheckoutButtonLoading(true);
                showGlobalLoading();

                const csrf = document.querySelector('meta[name="csrf-token"]');
                if (!csrf) {
                    showToast('CSRF token tidak ditemukan', 'error');
                    isProcessing = false;
                    updateCheckoutButton();
                    setCheckoutButtonLoading(false);
                    hideGlobalLoading();
                    return;
                }
                try {
                    const res = await fetch('/kasir/checkout', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf.getAttribute('content')
                        },
                        body: JSON.stringify({
                            items: cart
                        })
                    });
                    const result = await res.json();
                    if (!res.ok) throw new Error(result.message || 'Server error');
                    if (result.success) {
                        const total = cart.reduce((sum, i) => sum + i.subtotal, 0);
                        const info = {
                            kode: result.kode_transaksi,
                            kasir: result.kasir,
                            cabang: result.cabang
                        };
                        showStrukModal(cart, total, info);
                        
                        // Decrement local stocks
                        cart.forEach(item => {
                            if (item.is_mix) {
                                for (let prodId in item.breakdown) {
                                    if (stokData[prodId]) {
                                        stokData[prodId].stok -= item.breakdown[prodId] * item.jumlah;
                                    }
                                }
                            } else {
                                item.reseps.forEach(r => {
                                    if (stokData[r.produk_produksi_id]) {
                                        stokData[r.produk_produksi_id].stok -= r.jumlah * item.jumlah;
                                    }
                                });
                            }
                        });
                        
                        cart = [];
                        renderCart();
                        renderBarang();
                        showToast('Transaksi berhasil 🎉');
                    } else {
                        showToast(result.message, 'error');
                    }
                } catch (err) {
                    console.error(err);
                    showToast(err.message, 'error');
                } finally {
                    isProcessing = false;
                    updateCheckoutButton();
                    setCheckoutButtonLoading(false);
                    hideGlobalLoading();
                }
            });
        }

        function showStrukModal(cart, total, info) {
            let subtotalKotor = 0;
            let totalDiskon = 0;

            const itemsHtml = cart.map(item => {
                const grossPrice = item.harga * item.jumlah;
                subtotalKotor += grossPrice;
                const itemDiscount = grossPrice - item.subtotal;
                if (itemDiscount > 0) {
                    totalDiskon += itemDiscount;
                }

                let breakdownText = '';
                if (item.is_mix && item.breakdown) {
                    const parts = Object.entries(item.breakdown).map(([prodId, qty]) => {
                        const prodName = stokData[prodId]?.nama.replace(' (pcs)', '').replace(' (portion)', '') ?? 'Produk';
                        return `${qty} ${prodName}`;
                    });
                    breakdownText = `<div class="text-[10px] text-gray-500 italic mt-0.5">(${parts.join(', ')})</div>`;
                }

                let discountRowHtml = '';
                if (itemDiscount > 0) {
                    discountRowHtml = `
                        <div class="text-[10px] text-emerald-600 font-semibold flex justify-between mt-0.5">
                            <span>Diskon Promo</span>
                            <span>-${formatRupiah(itemDiscount)}</span>
                        </div>
                    `;
                }
                
                return `
                    <div class="py-1.5 border-b border-dashed border-gray-100 last:border-0">
                        <div class="flex justify-between items-start">
                            <div class="flex-1 pr-2">
                                <div class="font-semibold text-sm text-gray-800">${escapeHtml((item.kategori ?? '-') + ' - ' + item.nama)}</div>
                                ${breakdownText}
                                <div class="text-xs text-gray-500 mt-0.5">${formatRupiah(item.harga)} × ${item.jumlah}</div>
                                ${discountRowHtml}
                            </div>
                            <div class="font-bold text-sm text-gray-800 text-right">
                                ${itemDiscount > 0 ? `<div class="line-through text-gray-400 text-xs">${formatRupiah(grossPrice)}</div>` : ''}
                                ${formatRupiah(item.subtotal)}
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
            
            const now = new Date();
            const tanggal = now.toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
            const waktu = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
            });

            let summaryHtml = '';
            if (totalDiskon > 0) {
                summaryHtml = `
                    <div class="space-y-1 mb-2">
                        <div class="flex justify-between items-center text-xs text-gray-500">
                            <span>Subtotal</span>
                            <span>${formatRupiah(subtotalKotor)}</span>
                        </div>
                        <div class="flex justify-between items-center text-xs text-emerald-600 font-bold">
                            <span>Total Diskon Promo</span>
                            <span>-${formatRupiah(totalDiskon)}</span>
                        </div>
                    </div>
                `;
            }

            const strukContent = document.getElementById('strukContent');
            if (strukContent) {
                strukContent.innerHTML = `
                    <div class="struk-paper">
                        <div class="text-center border-b-2 border-dashed border-gray-200 pb-3 mb-3">
                            <div class="font-extrabold text-xl" style="color: #FFD700; text-shadow: 1px 1px 0 #E63946;">ini jajans</div>
                            <div class="text-xs text-gray-500 mt-0.5">Homemade Dimsum & Made with Love ❤️</div>
                            <div class="text-xs text-gray-400 mt-2">📍 ${info.cabang}</div>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-2 mb-3 text-xs">
                            <div class="flex justify-between"><span class="text-gray-500">No. Transaksi</span><span class="font-mono font-semibold">${info.kode}</span></div>
                            <div class="flex justify-between mt-1"><span class="text-gray-500">Tanggal</span><span>${tanggal}</span></div>
                            <div class="flex justify-between mt-1"><span class="text-gray-500">Waktu</span><span>${waktu}</span></div>
                            <div class="flex justify-between mt-1"><span class="text-gray-500">Kasir</span><span class="font-semibold">${info.kasir}</span></div>
                        </div>
                        <div class="mb-3">
                            <div class="flex justify-between text-xs font-semibold text-gray-500 uppercase tracking-wider pb-1 border-b border-gray-200"><span>Item</span><span>Subtotal</span></div>
                            <div class="mt-1 space-y-1 max-h-48 overflow-y-auto">${itemsHtml}</div>
                        </div>
                        <div class="border-t-2 border-dashed border-gray-200 pt-3 mb-3">
                            ${summaryHtml}
                            <div class="flex justify-between items-center"><span class="font-bold text-gray-800">TOTAL BAYAR</span><div class="text-right"><span class="font-extrabold text-xl text-[#E63946]">${formatRupiah(total)}</span></div></div>
                            ${totalDiskon > 0 ? `<div class="text-right text-[11px] text-emerald-600 font-bold mt-1">🎉 Anda Hemat ${formatRupiah(totalDiskon)}</div>` : ''}
                        </div>
                        <div class="text-center border-t-2 border-dashed border-gray-200 pt-3">
                            <div class="text-xs text-gray-500">Terima kasih 🙏</div>
                            <div class="text-xs text-gray-400 mt-1">Selamat menikmati!</div>
                            <div class="text-xs text-gray-400 mt-2">⭐ Follow @ini.jajans untuk promo</div>
                        </div>
                    </div>
                `;
            }
            const modal = document.getElementById('strukModal');
            if (modal) {
                modal.classList.remove('invisible', 'opacity-0');
                modal.classList.add('visible', 'opacity-100');
            }
        }

        function closeStrukModal() {
            const modal = document.getElementById('strukModal');
            if (modal) {
                modal.classList.add('invisible', 'opacity-0');
                modal.classList.remove('visible', 'opacity-100');
            }
        }

        function printStruk() {
            const printContent = document.getElementById('strukContent');
            if (!printContent) return;
            const originalContent = printContent.innerHTML;
            const win = window.open('', '_blank', 'width=400,height=600');
            win.document.write(
                `<!DOCTYPE html><html><head><title>Struk Ini Jajans</title><meta charset="UTF-8"><style>*{margin:0;padding:0;box-sizing:border-box;}body{font-family:'Courier New',monospace;padding:20px;font-size:12px;line-height:1.4;color:#1f2937;max-width:350px;margin:0 auto;}.struk-paper{background:white;}.text-center{text-align:center;}.border-dashed{border-style:dashed;}.border-gray-200{border-color:#e5e7eb;}.border-b{border-bottom-width:1px;}.border-t{border-top-width:1px;}.border-b-2{border-bottom-width:2px;}.border-t-2{border-top-width:2px;}.pb-3{padding-bottom:0.75rem;}.pt-3{padding-top:0.75rem;}.mb-3{margin-bottom:0.75rem;}.mt-1{margin-top:0.25rem;}.mt-2{margin-top:0.5rem;}.flex{display:flex;}.justify-between{justify-content:space-between;}.justify-center{justify-content:center;}.items-center{align-items:center;}.font-bold{font-weight:700;}.font-extrabold{font-weight:800;}.font-semibold{font-weight:600;}.font-mono{font-family:monospace;}.text-xs{font-size:10px;}.text-sm{font-size:11px;}.text-xl{font-size:16px;}.text-gray-400{color:#9ca3af;}.text-gray-500{color:#6b7280;}.text-gray-800{color:#1f2937;}.text-\\[\\#E63946\\]{color:#E63946;}.bg-gray-50{background-color:#f9fafb;}.rounded-lg{border-radius:0.5rem;}.p-2{padding:0.5rem;}.uppercase{text-transform:uppercase;}.tracking-wider{letter-spacing:0.05em;}.space-y-1>*+*{margin-top:0.25rem;}.max-h-48{max-height:12rem;}.overflow-y-auto{overflow-y:auto;}@media print{body{padding:0;margin:0;}}</style></head><body>${originalContent}<div class="text-center text-xs text-gray-400 mt-4 no-print"><button onclick="window.print()" style="padding:8px 16px;background:#E63946;color:white;border:none;border-radius:8px;cursor:pointer;">Cetak Struk</button></div><script>window.onload=function(){setTimeout(function(){window.print();},500);};<\/script></body></html>`
            );
            win.document.close();
        }

        const printBtn = document.getElementById('printStrukBtn');
        if (printBtn) printBtn.addEventListener('click', (e) => {
            e.preventDefault();
            printStruk();
        });
        const closeBtn = document.getElementById('closeStrukBtn');
        if (closeBtn) closeBtn.addEventListener('click', closeStrukModal);
        const newTransactionBtn = document.getElementById('newTransactionBtn');
        if (newTransactionBtn) newTransactionBtn.addEventListener('click', closeStrukModal);

        function renderKategoriFilter() {
            const container = document.getElementById('kategoriFilter');
            if (!container) return;

            const kategoris = [...new Map(
                daftarBarang.map(item => [item.kategori?.id, item.kategori])
            ).values()].filter(k => k);

            container.innerHTML = `
                <button class="kategori-btn ${kategoriAktif === 'all' ? 'active' : ''}" data-id="all">Semua</button>
                ${kategoris.map(k => `
                    <button class="kategori-btn ${kategoriAktif == k.id ? 'active' : ''}" data-id="${k.id}">
                        ${k.nama}
                    </button>
                `).join('')}
            `;

            document.querySelectorAll('.kategori-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    kategoriAktif = btn.dataset.id;

                    document.querySelectorAll('.kategori-btn').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');

                    renderBarang();
                });
            });
        }

        // Inisialisasi
        renderKategoriFilter();
        renderBarang();
        renderCart();
        const searchInput = document.getElementById('searchBarang');
        if (searchInput) searchInput.addEventListener('input', renderBarang);
    </script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script>
        @if (session('success'))
            Toastify({
                text: {!! json_encode(session('success')) !!},
                duration: 4000,
                close: true,
                gravity: "top",
                position: "right",
                style: {
                    background: "linear-gradient(to right, #10B981, #059669)",
                    borderRadius: "10px"
                }
            }).showToast();
        @endif

        @if (session('error'))
            Toastify({
                text: {!! json_encode(session('error')) !!},
                duration: 4000,
                close: true,
                gravity: "top",
                position: "right",
                style: {
                    background: "linear-gradient(to right, #EF4444, #DC2626)",
                    borderRadius: "10px"
                }
            }).showToast();
        @endif
    </script>
</body>
</html>