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
    <nav class="bg-white/90 backdrop-blur-md shadow-xs sticky top-0 z-30 border-b border-white/50">
        <div class="max-w-[1600px] mx-auto px-3 sm:px-5 lg:px-8">
            <div class="flex justify-between items-center py-2.5 sm:py-3 flex-wrap gap-2 sm:gap-3">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-full bg-[#FEF3E2] border-2 border-dashed border-[#E63946] flex items-center justify-center shadow-xs overflow-hidden shrink-0">
                        @if (file_exists(public_path('images/logo.png')))
                            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-chef-hat text-[#E63946] text-xl"></i>
                        @endif
                    </div>
                    <div>
                        <h1 class="font-extrabold text-base sm:text-lg leading-tight" style="color: #FFD700; text-shadow: 1px 1px 0 #E63946;">ini
                            jajans</h1>
                        <p class="text-[11px] text-gray-500 font-semibold">Mode Kasir</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2 sm:gap-3 text-xs sm:text-sm">
                    <div class="text-gray-600 bg-white/60 px-3 py-1.5 rounded-full border border-gray-100 hidden sm:flex items-center">
                        <i class="fas fa-calendar-alt mr-1.5 text-[#E63946]"></i>
                        {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                    </div>
                    <div class="flex items-center gap-1.5 bg-white rounded-full px-3 py-1.5 shadow-xs border border-gray-100 font-semibold text-gray-700">
                        <i class="fas fa-store text-[#E63946]"></i>
                        <span>
                            @if (session('role') == 'admin')
                                Semua Cabang
                            @else
                                {{ session('cabang_nama') }}
                            @endif
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="flex items-center gap-1.5 bg-white rounded-full px-3 py-1.5 shadow-xs border border-gray-100">
                            <i class="fas fa-user-circle text-lg text-[#E63946]"></i>
                            <span class="font-semibold text-gray-800 text-xs sm:text-sm">{{ session('name') }}</span>
                        </div>
                        <form method="POST" action="/logout">
                            @csrf
                            <button type="submit"
                                class="bg-[#E63946] hover:bg-red-700 active:scale-95 text-white px-3 py-2 rounded-full text-xs font-bold transition flex items-center gap-1.5 shadow-xs touch-target cursor-pointer">
                                <i class="fas fa-sign-out-alt"></i> <span class="hidden sm:inline">Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-[1600px] mx-auto px-2 sm:px-4 lg:px-6 py-4 md:py-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 lg:gap-6 items-start">
            <!-- Kiri: Daftar Menu -->
            <div class="lg:col-span-7 xl:col-span-8">
                <div class="glass-card p-3.5 sm:p-5">
                    <div class="flex flex-col sm:flex-row justify-between items-stretch sm:items-center mb-4 gap-3">
                        <h2 class="text-lg sm:text-xl font-bold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-boxes text-[#E63946]"></i> Pilih Menu
                        </h2>
                        <div class="relative w-full sm:w-64">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-xs sm:text-sm"></i>
                            <input type="text" id="searchBarang" placeholder="Cari menu..."
                                class="pl-9 pr-8 py-2 rounded-full border border-gray-300 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none text-xs sm:text-sm w-full bg-white/90">
                            <button id="clearSearch"
                                class="absolute right-2.5 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 hidden">
                                <i class="fas fa-times-circle"></i>
                            </button>
                        </div>
                    </div>
                    <!-- Filter Kategori (scroll horizontal di tablet/mobile) -->
                    <div id="kategoriFilter" class="flex gap-2 mb-4 overflow-x-auto pb-2 kategori-scroll">
                        <!-- akan diisi JS -->
                    </div>
                    <!-- Grid produk responsif khusus Tablet Landscape (10") & Desktop -->
                    <div id="barangContainer"
                        class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4 max-h-[calc(100vh-230px)] min-h-[400px] overflow-y-auto barang-list pr-1">
                        <div class="col-span-full text-center text-gray-400 py-8">Memuat menu...</div>
                    </div>
                </div>
            </div>

            <!-- Kanan: Keranjang Belanja (sticky di tablet landscape & desktop) -->
            <div class="lg:col-span-5 xl:col-span-4">
                <div class="glass-card p-4 sm:p-5 lg:sticky lg:top-20 rounded-2xl shadow-xs flex flex-col max-h-[calc(100vh-100px)]">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 flex items-center gap-2">
                        <i class="fas fa-shopping-cart text-[#E63946]"></i> Keranjang
                        <span id="cartCountBadge"
                            class="ml-auto bg-[#E63946] text-white text-xs font-bold rounded-full px-2.5 py-0.5 shadow-xs">0</span>
                    </h2>
                    <div id="cartContainer" class="flex-1 overflow-y-auto mb-3 space-y-2 pr-1 min-h-[160px] max-h-[360px] lg:max-h-[calc(100vh-320px)]">
                        <div class="text-center text-gray-400 py-6">Keranjang kosong</div>
                    </div>
                    <div class="border-t border-gray-200/80 pt-3 space-y-3 shrink-0">
                        <div class="flex justify-between items-center text-base sm:text-lg font-bold">
                            <span class="text-gray-700">Total:</span>
                            <span id="cartTotal" class="text-[#E63946] text-xl font-black">Rp 0</span>
                        </div>
                        <div class="flex gap-2.5">
                            <button id="clearCartBtn"
                                class="w-1/3 py-2.5 border border-gray-300 rounded-full text-gray-600 hover:bg-gray-100 active:scale-95 transition text-xs sm:text-sm font-bold touch-target cursor-pointer">Kosongkan</button>
                            <button id="checkoutBtn"
                                class="w-2/3 bg-[#E63946] hover:bg-red-700 active:scale-95 text-white font-bold py-2.5 rounded-full flex items-center justify-center gap-2 transition disabled:opacity-50 disabled:cursor-not-allowed shadow-md text-xs sm:text-sm touch-target cursor-pointer"
                                disabled>
                                <span class="btn-text"><i class="fas fa-receipt"></i> Bayar Transaksi</span>
                                <span class="btn-spinner"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Pilih Metode Pembayaran -->
    <div id="modalPembayaran"
        class="fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center z-50 transition-all duration-200 invisible opacity-0 p-3 sm:p-4">
        <div class="bg-white rounded-2xl max-w-md w-full max-h-[92vh] flex flex-col shadow-2xl p-4 sm:p-6 transform scale-95 transition-all duration-200">
            <div class="flex justify-between items-center mb-3 border-b border-gray-100 pb-3 shrink-0">
                <div class="flex items-center gap-2">
                    <div class="w-9 h-9 rounded-full bg-[#E63946]/10 flex items-center justify-center">
                        <i class="fas fa-wallet text-[#E63946]"></i>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-gray-800">Pembayaran Transaksi</h3>
                </div>
                <button type="button" onclick="closePaymentModal()" class="text-gray-400 hover:text-gray-600 w-8 h-8 rounded-full hover:bg-gray-100 flex items-center justify-center transition cursor-pointer">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto pr-1 space-y-4">
                <!-- Total Tagihan Card -->
                <div class="bg-red-50/80 border border-red-100 rounded-xl p-3.5 text-center">
                    <span class="text-xs text-gray-500 font-semibold block uppercase tracking-wider">Total Tagihan</span>
                    <span class="text-2xl sm:text-3xl font-extrabold text-[#E63946]" id="paymentModalTotal">Rp 0</span>
                </div>

                <!-- Pilih Metode Pembayaran -->
                <div>
                    <label class="block text-xs sm:text-sm font-bold text-gray-700 mb-2">Pilih Metode Pembayaran <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" id="btnMetodeTunai" onclick="selectPaymentMethod('tunai')"
                            class="border-2 border-[#E63946] bg-red-50/40 text-[#E63946] rounded-xl p-3 flex flex-col items-center justify-center gap-1 font-bold text-xs sm:text-sm transition cursor-pointer shadow-xs active:scale-95 touch-target">
                            <i class="fas fa-money-bill-wave text-lg"></i>
                            <span>💵 Tunai</span>
                        </button>
                        <button type="button" id="btnMetodeQris" onclick="selectPaymentMethod('qris')"
                            class="border-2 border-gray-200 text-gray-600 rounded-xl p-3 flex flex-col items-center justify-center gap-1 font-bold text-xs sm:text-sm transition cursor-pointer hover:border-blue-400 hover:text-blue-600 active:scale-95 touch-target">
                            <i class="fas fa-qrcode text-lg"></i>
                            <span>📱 QRIS</span>
                        </button>
                    </div>
                </div>

                <!-- Dynamic Section: Tunai -->
                <div id="sectionTunai" class="space-y-3">
                    <div>
                        <label class="block text-xs sm:text-sm font-bold text-gray-700 mb-1">
                            Nominal Tunai Diterima (Rp) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 font-bold text-gray-400 text-sm">Rp</span>
                            <input type="number" id="inputBayarTunai" placeholder="Masukkan jumlah nominal..."
                                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-300 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none text-base font-bold text-gray-800">
                        </div>
                    </div>

                    <!-- Tombol Cepat Nominal -->
                    <div>
                        <span class="text-xs font-semibold text-gray-500 block mb-1.5">Nominal Cepat:</span>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" onclick="setQuickCash('pas')" class="px-3 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-xs font-bold text-gray-700 transition cursor-pointer active:scale-95 touch-target">Uang Pas</button>
                            <button type="button" onclick="setQuickCash(10000)" class="px-3 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-xs font-bold text-gray-700 transition cursor-pointer active:scale-95 touch-target">10k</button>
                            <button type="button" onclick="setQuickCash(20000)" class="px-3 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-xs font-bold text-gray-700 transition cursor-pointer active:scale-95 touch-target">20k</button>
                            <button type="button" onclick="setQuickCash(50000)" class="px-3 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-xs font-bold text-gray-700 transition cursor-pointer active:scale-95 touch-target">50k</button>
                            <button type="button" onclick="setQuickCash(100000)" class="px-3 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-xs font-bold text-gray-700 transition cursor-pointer active:scale-95 touch-target">100k</button>
                        </div>
                    </div>

                    <!-- Status Kembalian -->
                    <div id="kembalianBox" class="p-3 rounded-xl border bg-gray-50 text-sm">
                        <div class="flex justify-between items-center">
                            <span class="font-medium text-gray-600" id="kembalianLabel">Uang Kembalian:</span>
                            <span class="font-bold text-base text-gray-800" id="kembalianValue">Rp 0</span>
                        </div>
                        <p id="kembalianWarning" class="text-xs text-red-500 font-semibold mt-1 hidden"></p>
                    </div>
                </div>

                <!-- Dynamic Section: QRIS -->
                <div id="sectionQris" class="hidden">
                    <div class="bg-blue-50/70 border border-blue-100 rounded-xl p-4 text-center space-y-2">
                        <i class="fas fa-qrcode text-4xl text-blue-600"></i>
                        <p class="text-xs font-bold text-blue-900">Pembayaran QRIS</p>
                        <p class="text-xs text-gray-600">Nominal pembayaran disesuaikan otomatis sebesar <b id="qrisTotalNotice" class="text-blue-700">Rp 0</b> (tanpa uang kembalian).</p>
                    </div>
                </div>
            </div>

            <!-- Modal Actions Sticky Footer -->
            <div class="flex gap-3 justify-end pt-3 border-t border-gray-100 mt-auto shrink-0">
                <button type="button" onclick="closePaymentModal()"
                    class="px-4 py-2.5 rounded-xl border border-gray-300 text-gray-600 hover:bg-gray-50 text-xs sm:text-sm font-semibold transition cursor-pointer touch-target">
                    Batal
                </button>
                <button type="button" id="submitPaymentBtn" onclick="processCheckoutWithPayment()"
                    class="flex-1 py-2.5 rounded-xl bg-[#E63946] hover:bg-red-700 text-white text-xs sm:text-sm font-bold shadow-md btn-hover transition flex items-center justify-center gap-2 cursor-pointer touch-target">
                    <i class="fas fa-check-circle"></i> Selesaikan Transaksi
                </button>
            </div>
        </div>
    </div>

    <!-- Toast & Modal Struk -->
    <div id="toast" class="toast-notification"></div>

    <div id="strukModal"
        class="fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center z-50 modal-transition invisible opacity-0 p-3 sm:p-4">
        <div class="bg-white rounded-2xl max-w-md w-full max-h-[92vh] flex flex-col shadow-2xl p-5 sm:p-6">
            <div class="flex justify-between items-center mb-3 border-b border-gray-100 pb-3 shrink-0">
                <h3 class="text-lg font-bold text-gray-800"><i class="fas fa-receipt text-[#E63946]"></i> Struk Pembayaran</h3>
                <button id="closeStrukBtn" class="text-gray-400 hover:text-gray-600 transition cursor-pointer"><i class="fas fa-times text-xl"></i></button>
            </div>
            <div id="strukContent" class="text-sm font-mono space-y-2 flex-1 overflow-y-auto pr-1 my-2"></div>
            <div class="flex gap-3 pt-3 border-t border-gray-100 shrink-0">
                <button id="printStrukBtn"
                    class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-full flex items-center justify-center gap-2 text-xs sm:text-sm transition shadow-sm cursor-pointer touch-target">Cetak</button>
                <button id="newTransactionBtn"
                    class="flex-1 bg-[#E63946] hover:bg-red-700 text-white font-bold py-2.5 rounded-full text-xs sm:text-sm transition shadow-sm cursor-pointer touch-target">Transaksi Baru</button>
            </div>
        </div>
    </div>

    <!-- Modal Mix Menu (Kombinasi Kustom - STICKY FOOTER & RESPONSIVE TOUCH) -->
    <div id="mixModal"
        class="fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center z-50 modal-transition invisible opacity-0 p-3 sm:p-4" style="transition: opacity 0.2s ease, visibility 0.2s;">
        <div class="bg-white rounded-2xl max-w-lg w-full max-h-[92vh] flex flex-col shadow-2xl p-4 sm:p-6">
            <!-- Modal Header (Sticky Top) -->
            <div class="flex justify-between items-center pb-3 border-b border-gray-100 shrink-0">
                <h3 class="text-base sm:text-lg font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-cubes text-[#E63946]"></i>
                    Pilih Kombinasi Menu Mix
                </h3>
                <button id="closeMixModalBtn" class="text-gray-400 hover:text-gray-600 transition w-8 h-8 rounded-full hover:bg-gray-100 flex items-center justify-center cursor-pointer">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>
            
            <!-- Modal Body (Scrollable) -->
            <div class="flex-1 overflow-y-auto pr-1 my-3 space-y-4">
                <p class="text-xs sm:text-sm text-gray-500" id="mixModalDescription">Silakan tentukan rincian isi paket kombinasi kustom.</p>
                
                <!-- Section Isi Paket -->
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-xs font-bold text-gray-700"><i class="fas fa-box-open text-[#E63946] mr-1"></i> Isi Paket</span>
                        <button type="button" id="quickAutoSplitItemsBtn" class="text-[11px] font-bold text-blue-600 hover:text-blue-800 bg-blue-50 px-3 py-1.5 rounded-full border border-blue-200 transition flex items-center gap-1 cursor-pointer touch-target">
                            <i class="fas fa-magic text-[10px]"></i> Bagi Rata Isi
                        </button>
                    </div>

                    <div id="mixOptionsContainer" class="space-y-2.5 max-h-[240px] overflow-y-auto pr-1">
                        <!-- Dinamis via JS -->
                    </div>
                </div>

                <!-- Section Pilih Saus (Mix) -->
                <div id="mixSauceWrapper" class="pt-3 border-t border-gray-100 hidden">
                    <div class="flex justify-between items-center mb-2 flex-wrap gap-1">
                        <label class="block text-xs font-bold text-gray-700">
                            <i class="fas fa-wine-bottle text-[#E63946] mr-1"></i> Pilih Saus (Gramasi)
                        </label>
                        <div class="flex items-center gap-2">
                            <button type="button" id="quickAutoSplitSaucesBtn" class="text-[11px] font-bold text-emerald-700 hover:text-emerald-900 bg-emerald-50 px-3 py-1.5 rounded-full border border-emerald-200 transition flex items-center gap-1 cursor-pointer touch-target">
                                <i class="fas fa-bolt text-[10px]"></i> Bagi Rata Saus
                            </button>
                            <span id="mixSauceTotalSelected" class="text-xs font-bold text-[#E63946]">0 / 0 gram</span>
                        </div>
                    </div>
                    <div id="mixSauceOptionsContainer" class="space-y-2 max-h-[180px] overflow-y-auto pr-1 mb-2">
                        <!-- Dinamis via JS -->
                    </div>
                </div>
                
                <div class="bg-[#FFE6C9]/40 rounded-xl p-3 flex justify-between items-center text-xs sm:text-sm font-semibold border border-[#FFE6C9]/60">
                    <span class="text-gray-700">Total Isi Ditambahkan:</span>
                    <span id="mixTotalSelected" class="text-[#E63946] text-sm sm:text-base font-extrabold">0 / 0 pcs</span>
                </div>
            </div>

            <!-- Modal Footer (Sticky Bottom Always Visible!) -->
            <div class="flex gap-3 pt-3 border-t border-gray-100 shrink-0 mt-auto">
                <button id="cancelMixBtn" class="flex-1 py-2.5 border border-gray-300 rounded-full text-gray-600 hover:bg-gray-100 transition text-xs sm:text-sm font-bold cursor-pointer touch-target">
                    Batal
                </button>
                <button id="confirmMixBtn" class="flex-1 bg-[#E63946] hover:bg-red-700 text-white font-bold py-2.5 rounded-full transition disabled:opacity-50 disabled:cursor-not-allowed text-xs sm:text-sm shadow-md cursor-pointer touch-target" disabled>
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
            if (!barang) return 0;
            if (barang.is_mix) {
                let totalStock = 0;
                if (barang.reseps && Array.isArray(barang.reseps)) {
                    barang.reseps.forEach(r => {
                        const prodId = r.produk_produksi_id;
                        totalStock += stokData[prodId]?.stok ?? 0;
                    });
                }
                return Math.floor(totalStock / (barang.total_pcs || 1));
            } else {
                if (!barang.reseps || !Array.isArray(barang.reseps) || barang.reseps.length === 0) return 0;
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

        function validateCartStocks(additionalId = null, additionalQty = 1, additionalBreakdown = null, additionalSauces = null) {
            let tempCart = JSON.parse(JSON.stringify(cart));
            if (additionalId) {
                const existing = tempCart.find(i => i.id === additionalId && JSON.stringify(i.breakdown) === JSON.stringify(additionalBreakdown) && JSON.stringify(i.sauces) === JSON.stringify(additionalSauces));
                if (existing) {
                    existing.jumlah += additionalQty;
                } else {
                    const barang = daftarBarang.find(b => b.id === additionalId);
                    if (barang) {
                        tempCart.push({
                            id: additionalId,
                            jumlah: additionalQty,
                            is_mix: barang.is_mix,
                            breakdown: additionalBreakdown,
                            sauces: additionalSauces,
                            saus_id: barang.saus_id,
                            gramasi_saus: barang.gramasi_saus,
                            free_item_id: barang.free_item_id,
                            free_item_qty: barang.free_item_qty,
                            reseps: barang.reseps
                        });
                    }
                }
            }
            
            let req = {};
            for (let item of tempCart) {
                // 1. Base Products
                if (item.is_mix) {
                    if (item.breakdown) {
                        for (let prodId in item.breakdown) {
                            const qty = item.breakdown[prodId];
                            if (!req[prodId]) req[prodId] = 0;
                            req[prodId] += qty * item.jumlah;
                        }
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

                // 2. Sauces
                if (item.is_mix) {
                    if (item.sauces) {
                        for (let sausId in item.sauces) {
                            const grams = item.sauces[sausId];
                            if (grams > 0) {
                                if (!req[sausId]) req[sausId] = 0;
                                req[sausId] += grams * item.jumlah;
                            }
                        }
                    }
                } else {
                    if (item.saus_id && item.gramasi_saus > 0) {
                        const sausId = item.saus_id;
                        if (!req[sausId]) req[sausId] = 0;
                        req[sausId] += item.gramasi_saus * item.jumlah;
                    }
                }

                // 3. Free Items
                if (item.free_item_id && item.free_item_qty > 0) {
                    const freeId = item.free_item_id;
                    if (!req[freeId]) req[freeId] = 0;
                    req[freeId] += item.free_item_qty * item.jumlah;
                }
            }
            
            for (let prodId in req) {
                const available = stokData[prodId]?.stok ?? 0;
                if (req[prodId] > available) {
                    const name = stokData[prodId]?.nama ?? 'Bahan';
                    return {
                        valid: false,
                        msg: `Stok ${name} tidak mencukupi (Dibutuhkan: ${req[prodId]}, Tersedia: ${available})`
                    };
                }
            }
            return { valid: true };
        }

        function validateMixSauceStock(sausId, targetGrams) {
            let cartSauceUsed = 0;
            cart.forEach(item => {
                if (item.is_mix && item.sauces && item.sauces[sausId]) {
                    cartSauceUsed += item.sauces[sausId] * item.jumlah;
                } else if (!item.is_mix && item.saus_id == sausId && item.gramasi_saus > 0) {
                    cartSauceUsed += item.gramasi_saus * item.jumlah;
                }
            });

            const available = stokData[sausId]?.stok ?? 0;
            const maxAvailableForThisPortion = available - cartSauceUsed;

            if (targetGrams > maxAvailableForThisPortion) {
                const sausName = stokData[sausId]?.nama ?? 'Saus';
                showToast(`Stok ${sausName} tidak mencukupi (Tersedia untuk porsi ini: ${Math.max(0, maxAvailableForThisPortion)} gram)`, 'error');
                return false;
            }
            return true;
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

        let activeMixSauceBreakdown = {};

        function openMixModal(barangId) {
            const barang = daftarBarang.find(b => b.id === barangId);
            if (!barang) return;
            
            activeMixBarangId = barangId;
            activeMixBreakdown = {};
            activeMixSauceBreakdown = {};
            
            barang.reseps.forEach(r => {
                activeMixBreakdown[r.produk_produksi_id] = 0;
            });
            
            renderMixOptions(barang);
            renderMixSauceOptions(barang);
            updateMixTotalStatus(barang);
            
            mixModal.classList.remove('invisible', 'opacity-0');
            mixModal.classList.add('visible', 'opacity-100');
        }

        function closeMixModal() {
            mixModal.classList.add('invisible', 'opacity-0');
            mixModal.classList.remove('visible', 'opacity-100');
            activeMixBarangId = null;
            activeMixBreakdown = {};
            activeMixSauceBreakdown = {};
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
                        <div class="flex items-center gap-1.5">
                            <button type="button" class="mix-item-full-btn px-2 py-1 rounded-lg bg-red-50 text-[#E63946] hover:bg-[#E63946] hover:text-white text-[10px] font-bold border border-red-200 transition cursor-pointer" 
                                data-prod-id="${prodId}">Penuh</button>
                            <button class="mix-qty-btn w-7 h-7 rounded-full bg-white border border-gray-200 flex items-center justify-center font-bold text-gray-600 hover:bg-gray-150 transition cursor-pointer" 
                                data-prod-id="${prodId}" data-delta="-1">-</button>
                            <span class="w-6 text-center text-sm font-semibold mix-qty-value" data-prod-id="${prodId}">0</span>
                            <button class="mix-qty-btn w-7 h-7 rounded-full bg-white border border-gray-200 flex items-center justify-center font-bold text-gray-600 hover:bg-gray-150 transition cursor-pointer" 
                                data-prod-id="${prodId}" data-delta="1">+</button>
                        </div>
                    </div>
                `;
            }).join('');
            
            document.querySelectorAll('.mix-qty-btn').forEach(btn => {
                btn.addEventListener('click', handleMixQtyClick);
            });

            document.querySelectorAll('.mix-item-full-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const prodId = parseInt(e.currentTarget.dataset.prodId);
                    const barangObj = daftarBarang.find(b => b.id === activeMixBarangId);
                    if (!barangObj) return;

                    const cartUsedCheck = validateCartStocks(activeMixBarangId, 1, { [prodId]: barangObj.total_pcs });
                    if (!cartUsedCheck.valid) {
                        showToast(cartUsedCheck.msg, 'error');
                        return;
                    }

                    for (let pId in activeMixBreakdown) {
                        activeMixBreakdown[pId] = (parseInt(pId) === prodId) ? barangObj.total_pcs : 0;
                        const valEl = document.querySelector(`.mix-qty-value[data-prod-id="${pId}"]`);
                        if (valEl) valEl.textContent = activeMixBreakdown[pId];
                    }
                    updateMixTotalStatus(barangObj);
                });
            });
        }

        function renderMixSauceOptions(barang) {
            const wrapper = document.getElementById('mixSauceWrapper');
            const container = document.getElementById('mixSauceOptionsContainer');
            if (!wrapper || !container) return;

            const totalGram = parseFloat(barang.total_gramasi_saus || 0);
            let allowedIds = [];
            try {
                if (typeof barang.allowed_saus_ids === 'string') {
                    allowedIds = JSON.parse(barang.allowed_saus_ids);
                } else if (Array.isArray(barang.allowed_saus_ids)) {
                    allowedIds = barang.allowed_saus_ids;
                }
            } catch(e) {}
            allowedIds = (allowedIds || []).map(x => parseInt(x));

            if (totalGram > 0 && allowedIds.length > 0) {
                wrapper.classList.remove('hidden');
                container.innerHTML = allowedIds.map(sausId => {
                    const prodName = stokData[sausId]?.nama ?? 'Saus';
                    const available = stokData[sausId]?.stok ?? 0;
                    activeMixSauceBreakdown[sausId] = 0;

                    return `
                        <div class="flex justify-between items-center bg-gray-50 rounded-xl p-2.5 border border-gray-100">
                            <div>
                                <div class="font-semibold text-xs text-gray-800">${escapeHtml(prodName)}</div>
                                <div class="text-[10px] text-gray-400">Stok: ${available} gram</div>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <button type="button" class="quick-sauce-full-btn px-2 py-1 rounded-lg bg-red-50 text-[#E63946] hover:bg-[#E63946] hover:text-white text-[10px] font-bold border border-red-200 transition cursor-pointer whitespace-nowrap"
                                    data-saus-id="${sausId}">Full (${totalGram}g)</button>
                                ${allowedIds.length > 1 ? `
                                    <button type="button" class="quick-sauce-half-btn px-1.5 py-1 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 text-[10px] font-bold border border-gray-200 transition cursor-pointer"
                                        data-saus-id="${sausId}">50%</button>
                                ` : ''}
                                <input type="number" class="mix-sauce-input w-16 border border-gray-300 rounded-lg px-1.5 py-1 text-center text-xs outline-none focus:border-[#E63946]" 
                                    data-saus-id="${sausId}" min="0" step="any" value="0" placeholder="0">
                                <span class="text-xs text-gray-500 font-medium">g</span>
                            </div>
                        </div>
                    `;
                }).join('');

                document.querySelectorAll('.mix-sauce-input').forEach(input => {
                    input.addEventListener('input', handleMixSauceInput);
                });

                document.querySelectorAll('.quick-sauce-full-btn').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        const sausId = parseInt(e.currentTarget.dataset.sausId);
                        const barangObj = daftarBarang.find(b => b.id === activeMixBarangId);
                        if (!barangObj) return;

                        if (!validateMixSauceStock(sausId, totalGram)) return;

                        for (let sId in activeMixSauceBreakdown) {
                            const currentSausId = parseInt(sId);
                            const val = (currentSausId === sausId) ? totalGram : 0;
                            activeMixSauceBreakdown[currentSausId] = val;
                            const input = document.querySelector(`.mix-sauce-input[data-saus-id="${currentSausId}"]`);
                            if (input) input.value = val;
                        }
                        updateMixTotalStatus(barangObj);
                    });
                });

                document.querySelectorAll('.quick-sauce-half-btn').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        const sausId = parseInt(e.currentTarget.dataset.sausId);
                        const barangObj = daftarBarang.find(b => b.id === activeMixBarangId);
                        if (!barangObj) return;

                        const halfGram = Math.round(totalGram / 2);
                        if (!validateMixSauceStock(sausId, halfGram)) return;

                        activeMixSauceBreakdown[sausId] = halfGram;
                        const input = document.querySelector(`.mix-sauce-input[data-saus-id="${sausId}"]`);
                        if (input) input.value = halfGram;
                        updateMixTotalStatus(barangObj);
                    });
                });
            } else {
                wrapper.classList.add('hidden');
                container.innerHTML = '';
            }
        }

        function handleMixSauceInput(e) {
            const sausId = parseInt(e.currentTarget.dataset.sausId);
            const val = parseFloat(e.currentTarget.value) || 0;
            const barang = daftarBarang.find(b => b.id === activeMixBarangId);
            if (!barang) return;

            if (val > 0 && !validateMixSauceStock(sausId, val)) {
                e.currentTarget.value = activeMixSauceBreakdown[sausId] || 0;
                return;
            }

            activeMixSauceBreakdown[sausId] = Math.max(0, val);
            updateMixTotalStatus(barang);
        }

        document.getElementById('quickAutoSplitItemsBtn')?.addEventListener('click', () => {
            const barang = daftarBarang.find(b => b.id === activeMixBarangId);
            if (!barang || !barang.reseps || barang.reseps.length === 0) return;

            const totalPcs = barang.total_pcs;
            const count = barang.reseps.length;
            const baseQty = Math.floor(totalPcs / count);
            let remainder = totalPcs % count;

            let proposedBreakdown = {};
            barang.reseps.forEach((r, idx) => {
                const prodId = r.produk_produksi_id;
                proposedBreakdown[prodId] = baseQty + (idx < remainder ? 1 : 0);
            });

            const cartUsedCheck = validateCartStocks(activeMixBarangId, 1, proposedBreakdown);
            if (!cartUsedCheck.valid) {
                showToast(cartUsedCheck.msg, 'error');
                return;
            }

            activeMixBreakdown = proposedBreakdown;
            for (let prodId in activeMixBreakdown) {
                const valEl = document.querySelector(`.mix-qty-value[data-prod-id="${prodId}"]`);
                if (valEl) valEl.textContent = activeMixBreakdown[prodId];
            }
            updateMixTotalStatus(barang);
        });

        document.getElementById('quickAutoSplitSaucesBtn')?.addEventListener('click', () => {
            const barang = daftarBarang.find(b => b.id === activeMixBarangId);
            if (!barang) return;

            const totalGram = parseFloat(barang.total_gramasi_saus || 0);
            let allowedIds = [];
            try {
                if (typeof barang.allowed_saus_ids === 'string') {
                    allowedIds = JSON.parse(barang.allowed_saus_ids);
                } else if (Array.isArray(barang.allowed_saus_ids)) {
                    allowedIds = barang.allowed_saus_ids;
                }
            } catch(e) {}
            allowedIds = (allowedIds || []).map(x => parseInt(x));

            if (totalGram <= 0 || allowedIds.length === 0) return;

            const count = allowedIds.length;
            const baseGram = Math.floor(totalGram / count);
            let remainder = totalGram % count;

            let valid = true;
            allowedIds.forEach((sausId, idx) => {
                const gram = baseGram + (idx < remainder ? 1 : 0);
                if (!validateMixSauceStock(sausId, gram)) {
                    valid = false;
                }
            });

            if (!valid) return;

            allowedIds.forEach((sausId, idx) => {
                const gram = baseGram + (idx < remainder ? 1 : 0);
                activeMixSauceBreakdown[sausId] = gram;
                const input = document.querySelector(`.mix-sauce-input[data-saus-id="${sausId}"]`);
                if (input) input.value = gram;
            });
            updateMixTotalStatus(barang);
        });

        function handleMixQtyClick(e) {
            const prodId = parseInt(e.currentTarget.dataset.prodId);
            const delta = parseInt(e.currentTarget.dataset.delta);
            const barang = daftarBarang.find(b => b.id === activeMixBarangId);
            if (!barang) return;
            
            const currentQty = activeMixBreakdown[prodId] || 0;
            const newQty = currentQty + delta;
            
            if (newQty < 0) return;
            
            const available = stokData[prodId]?.stok ?? 0;
            const currentTotal = Object.values(activeMixBreakdown).reduce((sum, v) => sum + v, 0);
            const newTotal = currentTotal + delta;
            
            if (delta > 0 && newTotal > barang.total_pcs) {
                showToast(`Total kombinasi tidak boleh melebihi ${barang.total_pcs} pcs`, 'error');
                return;
            }
            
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
            
            const itemValid = (total === barang.total_pcs);
            if (itemValid) {
                mixTotalSelected.classList.remove('text-[#E63946]');
                mixTotalSelected.classList.add('text-green-600');
            } else {
                mixTotalSelected.classList.remove('text-green-600');
                mixTotalSelected.classList.add('text-[#E63946]');
            }

            const targetSauceGram = parseFloat(barang.total_gramasi_saus || 0);
            let sauceValid = true;

            const sauceTotalSelected = document.getElementById('mixSauceTotalSelected');
            if (targetSauceGram > 0) {
                const sauceTotal = Object.values(activeMixSauceBreakdown).reduce((sum, v) => sum + v, 0);
                if (sauceTotalSelected) {
                    sauceTotalSelected.textContent = `${sauceTotal} / ${targetSauceGram} gram`;
                }
                
                sauceValid = (Math.abs(sauceTotal - targetSauceGram) < 0.01);
                if (sauceTotalSelected) {
                    if (sauceValid) {
                        sauceTotalSelected.classList.remove('text-[#E63946]');
                        sauceTotalSelected.classList.add('text-green-600');
                    } else {
                        sauceTotalSelected.classList.remove('text-green-600');
                        sauceTotalSelected.classList.add('text-[#E63946]');
                    }
                }
            }

            confirmMixBtn.disabled = !(itemValid && sauceValid);
        }

        document.getElementById('confirmMixBtn').addEventListener('click', () => {
            const barang = daftarBarang.find(b => b.id === activeMixBarangId);
            const itemValid = Object.values(activeMixBreakdown).reduce((sum, v) => sum + v, 0) === barang.total_pcs;
            const targetSauceGram = parseFloat(barang.total_gramasi_saus || 0);
            let sauceValid = true;
            if (targetSauceGram > 0) {
                const sauceTotal = Object.values(activeMixSauceBreakdown).reduce((sum, v) => sum + v, 0);
                sauceValid = (Math.abs(sauceTotal - targetSauceGram) < 0.01);
            }

            if (activeMixBarangId && barang && itemValid && sauceValid) {
                tambahMixKeKeranjang(activeMixBarangId, { ...activeMixBreakdown }, { ...activeMixSauceBreakdown });
                closeMixModal();
            }
        });

        document.getElementById('cancelMixBtn').addEventListener('click', closeMixModal);
        document.getElementById('closeMixModalBtn').addEventListener('click', closeMixModal);

        function tambahMixKeKeranjang(barangId, breakdown, sauces) {
            const barang = daftarBarang.find(b => b.id === barangId);
            if (!barang) return;
            
            const existing = cart.find(i => i.id === barangId && JSON.stringify(i.breakdown) === JSON.stringify(breakdown) && JSON.stringify(i.sauces) === JSON.stringify(sauces));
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
                    sauces: sauces,
                    free_item_id: barang.free_item_id,
                    free_item_qty: barang.free_item_qty,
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
                        sauces: null,
                        saus_id: barang.saus_id,
                        gramasi_saus: barang.gramasi_saus,
                        free_item_id: barang.free_item_id,
                        free_item_qty: barang.free_item_qty,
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

                if (pool && pool.remainingDiscountableQty > 0) {
                    const qtyToDiscount = Math.min(item.jumlah, pool.remainingDiscountableQty);
                    itemDiscount = pool.unitDiscount * qtyToDiscount;
                    pool.remainingDiscountableQty -= qtyToDiscount;
                    promoApplied = true;
                    promoMessage = `Hemat ${formatRupiah(itemDiscount)} (${pool.activePromo.nama_promo})`;
                } else if (pool && !pool.promoApplied) {
                    promoMessage = `Beli ${pool.sisa} lagi untuk diskon ${pool.promoText} (${pool.activePromo.nama_promo})`;
                }

                item.subtotal = Math.max(0, (item.harga * item.jumlah) - itemDiscount);

                let breakdownStr = '';
                if (item.is_mix && item.breakdown) {
                    const parts = Object.entries(item.breakdown).filter(([p, q]) => q > 0).map(([prodId, qty]) => {
                        const prodName = stokData[prodId]?.nama.replace(' (pcs)', '').replace(' (portion)', '') ?? 'Produk';
                        return `${qty} ${prodName}`;
                    });
                    let sauceStr = '';
                    if (item.sauces) {
                        const sauceParts = Object.entries(item.sauces).filter(([s, g]) => g > 0).map(([sausId, grams]) => {
                            const sausName = stokData[sausId]?.nama ?? 'Saus';
                            return `${sausName} ${grams}g`;
                        });
                        if (sauceParts.length > 0) {
                            sauceStr = ` | Saus: ${sauceParts.join(', ')}`;
                        }
                    }
                    breakdownStr = `<div class="text-xs text-gray-500 italic mt-0.5">${parts.join(', ')}${sauceStr}</div>`;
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
                    const check = validateCartStocks(item.id, 1, item.breakdown, item.sauces);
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
        // Payment Modal State & Functions
        let activePaymentMethod = 'tunai';

        function openPaymentModal() {
            if (cart.length === 0) {
                showToast('Keranjang belanja masih kosong', 'error');
                return;
            }
            const total = cart.reduce((sum, item) => sum + item.subtotal, 0);
            document.getElementById('paymentModalTotal').innerText = formatRupiah(total);
            document.getElementById('qrisTotalNotice').innerText = formatRupiah(total);

            // Reset modal state to Tunai
            selectPaymentMethod('tunai');
            const inputTunai = document.getElementById('inputBayarTunai');
            if (inputTunai) inputTunai.value = '';
            calculateChange();

            const modal = document.getElementById('modalPembayaran');
            if (modal) {
                modal.classList.remove('invisible', 'opacity-0');
                modal.classList.add('visible', 'opacity-100');
                modal.querySelector('div')?.classList.remove('scale-95');
                modal.querySelector('div')?.classList.add('scale-100');
            }
        }

        function closePaymentModal() {
            const modal = document.getElementById('modalPembayaran');
            if (modal) {
                modal.classList.add('invisible', 'opacity-0');
                modal.classList.remove('visible', 'opacity-100');
                modal.querySelector('div')?.classList.remove('scale-100');
                modal.querySelector('div')?.classList.add('scale-95');
            }
        }

        function selectPaymentMethod(metode) {
            activePaymentMethod = metode;
            const btnTunai = document.getElementById('btnMetodeTunai');
            const btnQris = document.getElementById('btnMetodeQris');
            const sectionTunai = document.getElementById('sectionTunai');
            const sectionQris = document.getElementById('sectionQris');

            if (metode === 'tunai') {
                if (btnTunai) btnTunai.className = 'border-2 border-[#E63946] bg-red-50/40 text-[#E63946] rounded-xl p-3 flex flex-col items-center justify-center gap-1 font-bold text-sm transition cursor-pointer shadow-sm';
                if (btnQris) btnQris.className = 'border-2 border-gray-200 text-gray-600 rounded-xl p-3 flex flex-col items-center justify-center gap-1 font-bold text-sm transition cursor-pointer hover:border-blue-400 hover:text-blue-600';
                sectionTunai?.classList.remove('hidden');
                sectionQris?.classList.add('hidden');
                calculateChange();
            } else {
                if (btnQris) btnQris.className = 'border-2 border-blue-600 bg-blue-50/40 text-blue-700 rounded-xl p-3 flex flex-col items-center justify-center gap-1 font-bold text-sm transition cursor-pointer shadow-sm';
                if (btnTunai) btnTunai.className = 'border-2 border-gray-200 text-gray-600 rounded-xl p-3 flex flex-col items-center justify-center gap-1 font-bold text-sm transition cursor-pointer hover:border-red-400 hover:text-red-600';
                sectionQris?.classList.remove('hidden');
                sectionTunai?.classList.add('hidden');

                const submitBtn = document.getElementById('submitPaymentBtn');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }
        }

        function setQuickCash(val) {
            const total = cart.reduce((sum, item) => sum + item.subtotal, 0);
            const input = document.getElementById('inputBayarTunai');
            if (!input) return;
            if (val === 'pas') {
                input.value = total;
            } else {
                input.value = val;
            }
            calculateChange();
        }

        function calculateChange() {
            if (activePaymentMethod !== 'tunai') return;
            
            const total = cart.reduce((sum, item) => sum + item.subtotal, 0);
            const inputVal = parseFloat(document.getElementById('inputBayarTunai')?.value || 0);
            const submitBtn = document.getElementById('submitPaymentBtn');
            const kembalianBox = document.getElementById('kembalianBox');
            const kembalianValue = document.getElementById('kembalianValue');
            const kembalianWarning = document.getElementById('kembalianWarning');

            if (!inputVal || inputVal < total) {
                const kekurangan = total - inputVal;
                if (kembalianValue) kembalianValue.innerText = 'Rp 0';
                if (kembalianWarning) {
                    kembalianWarning.innerText = `⚠️ Nominal pembayaran kurang ${formatRupiah(kekurangan)}`;
                    kembalianWarning.classList.remove('hidden');
                }
                if (kembalianBox) kembalianBox.className = 'p-3 rounded-xl border border-red-200 bg-red-50/70 text-sm';
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                }
            } else {
                const kembalian = inputVal - total;
                if (kembalianWarning) {
                    kembalianWarning.classList.add('hidden');
                    kembalianWarning.innerText = '';
                }
                if (kembalianValue) {
                    kembalianValue.innerText = kembalian === 0 ? 'Rp 0 (Uang Pas)' : formatRupiah(kembalian);
                }
                if (kembalianBox) kembalianBox.className = 'p-3 rounded-xl border border-emerald-200 bg-emerald-50/70 text-sm';
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }
        }

        document.getElementById('inputBayarTunai')?.addEventListener('input', calculateChange);

        // Checkout Button membuka modal pembayaran
        const checkoutBtn = document.getElementById('checkoutBtn');
        if (checkoutBtn) {
            checkoutBtn.addEventListener('click', () => {
                if (cart.length === 0) return;
                openPaymentModal();
            });
        }

        // Proses Checkout sesungguhnya dari Modal Pembayaran
        async function processCheckoutWithPayment() {
            if (cart.length === 0) return;
            if (isProcessing) return;

            const total = cart.reduce((sum, item) => sum + item.subtotal, 0);
            let bayarNominal = total;

            if (activePaymentMethod === 'tunai') {
                bayarNominal = parseFloat(document.getElementById('inputBayarTunai')?.value || 0);
                if (bayarNominal < total) {
                    showToast('Nominal tunai diterima kurang dari total belanja', 'error');
                    return;
                }
            }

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
                        items: cart,
                        metode_pembayaran: activePaymentMethod,
                        bayar: bayarNominal
                    })
                });

                const result = await res.json();
                if (!res.ok) throw new Error(result.message || 'Server error');

                if (result.success) {
                    closePaymentModal();

                    const info = {
                        kode: result.kode_transaksi,
                        kasir: result.kasir,
                        cabang: result.cabang,
                        metode_pembayaran: result.metode_pembayaran,
                        bayar: result.bayar,
                        kembali: result.kembali,
                        total_harga: result.total_harga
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

            const metodePembayaranText = (info.metode_pembayaran || 'TUNAI').toUpperCase();
            let paymentDetailsHtml = '';
            if (metodePembayaranText === 'TUNAI') {
                paymentDetailsHtml = `
                    <div class="flex justify-between items-center text-xs text-gray-600 mt-1">
                        <span>Metode Pembayaran</span>
                        <span class="font-bold text-gray-800">💵 TUNAI</span>
                    </div>
                    <div class="flex justify-between items-center text-xs text-gray-600 mt-1">
                        <span>Tunai Diterima</span>
                        <span>${formatRupiah(info.bayar || total)}</span>
                    </div>
                    <div class="flex justify-between items-center text-xs text-emerald-700 font-bold mt-1">
                        <span>Uang Kembalian</span>
                        <span>${formatRupiah(info.kembali || 0)}</span>
                    </div>
                `;
            } else {
                paymentDetailsHtml = `
                    <div class="flex justify-between items-center text-xs text-gray-600 mt-1">
                        <span>Metode Pembayaran</span>
                        <span class="font-bold text-blue-700">📱 QRIS</span>
                    </div>
                    <div class="flex justify-between items-center text-xs text-emerald-700 font-bold mt-1">
                        <span>Status Pembayaran</span>
                        <span>LUNAS (${formatRupiah(total)})</span>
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
                            <div class="mt-1 space-y-1">${itemsHtml}</div>
                        </div>
                        <div class="border-t-2 border-dashed border-gray-200 pt-3 mb-3 space-y-1">
                            ${summaryHtml}
                            <div class="flex justify-between items-center"><span class="font-bold text-gray-800">TOTAL BAYAR</span><div class="text-right"><span class="font-extrabold text-xl text-[#E63946]">${formatRupiah(total)}</span></div></div>
                            ${totalDiskon > 0 ? `<div class="text-right text-[11px] text-emerald-600 font-bold mt-1">🎉 Anda Hemat ${formatRupiah(totalDiskon)}</div>` : ''}
                            <div class="border-t border-dashed border-gray-200 pt-2 mt-2">
                                ${paymentDetailsHtml}
                            </div>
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
                `<!DOCTYPE html><html><head><title>Struk Ini Jajans</title><meta charset="UTF-8"><style>*{margin:0;padding:0;box-sizing:border-box;}body{font-family:'Courier New',monospace;padding:20px;font-size:12px;line-height:1.4;color:#1f2937;max-width:350px;margin:0 auto;}.struk-paper{background:white;}.text-center{text-align:center;}.border-dashed{border-style:dashed;}.border-gray-200{border-color:#e5e7eb;}.border-b{border-bottom-width:1px;}.border-t{border-top-width:1px;}.border-b-2{border-bottom-width:2px;}.border-t-2{border-top-width:2px;}.pb-3{padding-bottom:0.75rem;}.pt-3{padding-top:0.75rem;}.mb-3{margin-bottom:0.75rem;}.mt-1{margin-top:0.25rem;}.mt-2{margin-top:0.5rem;}.flex{display:flex;}.justify-between{justify-content:space-between;}.justify-center{justify-content:center;}.items-center{align-items:center;}.font-bold{font-weight:700;}.font-extrabold{font-weight:800;}.font-semibold{font-weight:600;}.font-mono{font-family:monospace;}.text-xs{font-size:10px;}.text-sm{font-size:11px;}.text-xl{font-size:16px;}.text-gray-400{color:#9ca3af;}.text-gray-500{color:#6b7280;}.text-gray-800{color:#1f2937;}.text-\\[\\#E63946\\]{color:#E63946;}.bg-gray-50{background-color:#f9fafb;}.rounded-lg{border-radius:0.5rem;}.p-2{padding:0.5rem;}.uppercase{text-transform:uppercase;}.tracking-wider{letter-spacing:0.05em;}.space-y-1>*+*{margin-top:0.25rem;}@media print{body{padding:0;margin:0;}}</style></head><body>${originalContent}<div class="text-center text-xs text-gray-400 mt-4 no-print"><button onclick="window.print()" style="padding:8px 16px;background:#E63946;color:white;border:none;border-radius:8px;cursor:pointer;">Cetak Struk</button></div><script>window.onload=function(){setTimeout(function(){window.print();},500);};<\/script></body></html>`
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