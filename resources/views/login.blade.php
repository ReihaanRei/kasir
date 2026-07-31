{{-- resources/views/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ini Jajans · Login | Homemade Dimsum & Made with Love</title>
    <!-- Google Fonts + Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <!-- Vite CSS (Tailwind sudah dikompilasi) -->
    @vite('resources/css/app.css')
    <style>
        /* Gaya dasar (dipertahankan) */
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(8px);
            border-radius: 2rem;
            box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 40px -12px rgba(0, 0, 0, 0.15);
        }
        .btn-hover {
            transition: all 0.2s ease;
        }
        .btn-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(230, 57, 70, 0.3);
        }
        .floating {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        .delay-1 { animation-delay: 1s; }
        .delay-2 { animation-delay: 2s; }

        /* Input group dengan animasi */
        .input-group {
            transition: all 0.2s ease;
        }
        .input-group:focus-within {
            transform: translateY(-2px);
        }
        .input-group input:focus {
            box-shadow: 0 0 0 3px rgba(230, 57, 70, 0.2);
        }

        /* Loading spinner pada tombol */
        .btn-loading {
            opacity: 0.8;
            cursor: not-allowed;
            position: relative;
            overflow: hidden;
        }
        .btn-loading .btn-text { display: none; }
        .btn-loading .spinner { display: inline-block; }
        .spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid white;
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Global loading overlay (ripple) */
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
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.2);
        }
        .loading-ripple::before,
        .loading-ripple::after {
            content: '';
            position: absolute;
            border: 3px solid #E63946;
            border-radius: 50%;
            animation: ripple 1.8s ease-out infinite;
        }
        .loading-ripple::after { animation-delay: -0.9s; }
        .loading-ripple i {
            font-size: 24px;
            color: #E63946;
            animation: pulse-icon 1s ease-in-out infinite;
        }
        @keyframes ripple {
            0% { width: 0; height: 0; opacity: 0.6; }
            100% { width: 80px; height: 80px; opacity: 0; }
        }
        @keyframes pulse-icon {
            0%,100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* Toast error */
        .toast-error {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #dc2626;
            color: white;
            padding: 12px 20px;
            border-radius: 9999px;
            font-size: 14px;
            z-index: 1000;
            transform: translateX(120%);
            transition: transform 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .toast-error.show { transform: translateX(0); }

        /* Responsive */
        @media (max-width: 1024px) {
            .glass-card { border-radius: 1.5rem; }
        }
        @media (max-width: 768px) {
            .glass-card:hover { transform: none; }
            .brand-logo { width: 12rem; height: 12rem; }
        }
        @media (max-width: 480px) {
            .brand-logo { width: 10rem; height: 10rem; }
            .glass-card { padding: 1.5rem; }
        }
    </style>
</head>

<body class="font-['Quicksand'] bg-gradient-to-br from-[#FFF9EF] to-[#FFE6C9] overflow-x-hidden relative">

    <!-- Background dekorasi (tetap) -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-64 h-64 bg-[#C7E9B0] rounded-full opacity-30 blur-3xl floating"></div>
        <div class="absolute bottom-20 right-10 w-80 h-80 bg-[#FFD1DC] rounded-full opacity-30 blur-3xl floating delay-1"></div>
        <div class="absolute top-1/3 right-1/4 w-40 h-40 bg-[#B5E2FA] rounded-full opacity-40 blur-2xl floating delay-2"></div>
        <div class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-[#E0C9A6] to-transparent"></div>
        <div class="absolute bottom-0 left-10 w-12 h-20 bg-[#C29B6B] rounded-t-lg"></div>
        <div class="absolute bottom-0 left-24 w-16 h-28 bg-[#B88A5A] rounded-t-lg"></div>
        <div class="absolute bottom-0 left-48 w-10 h-16 bg-[#A57142] rounded-t-lg"></div>
        <div class="absolute bottom-0 right-20 w-6 h-24 bg-[#8B5A2B] rounded"></div>
        <div class="absolute bottom-20 right-14 w-16 h-16 bg-[#C7E9B0] rounded-full opacity-70"></div>
        <div class="absolute bottom-24 right-8 w-12 h-12 bg-[#A8E6A3] rounded-full opacity-70"></div>
    </div>

    <!-- Global Loading Overlay -->
    <div id="globalLoading" class="global-loading-overlay">
        <div class="loading-ripple">
            <i class="fas fa-spinner"></i>
        </div>
    </div>

    <!-- Toast Error -->
    <div id="toastError" class="toast-error">
        <i class="fas fa-exclamation-circle mr-2"></i>
        <span id="toastMessage"></span>
    </div>

    <!-- Container utama -->
    <div class="relative z-10 w-full max-w-6xl mx-auto px-4 py-8 flex flex-col lg:flex-row items-center justify-between gap-10 min-h-screen lg:min-h-0">
        <!-- Bagian Kiri: Branding (dipercantik) -->
        <div class="w-full lg:w-1/2 text-center lg:text-left flex flex-col items-center lg:items-start space-y-6">
            <div class="relative inline-block group">
                <div class="w-64 h-64 md:w-72 md:h-72 rounded-full border-4 border-dashed border-[#E63946]/30 bg-[#FFF9EF] shadow-xl flex items-center justify-center transition-all duration-300 group-hover:scale-105">
                    <div class="w-56 h-56 md:w-64 md:h-64 rounded-full overflow-hidden shadow-inner">
                        @if (file_exists(public_path('images/logo.png')))
                            <img src="{{ asset('images/logo.png') }}" alt="Logo ini jajans" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-[#FEF3E2]">
                                <i class="fas fa-chef-hat text-7xl text-[#E63946]"></i>
                            </div>
                        @endif
                    </div>
                </div>
                <p class="text-xs md:text-sm text-gray-600 mt-2 font-semibold bg-white/60 px-3 py-1 rounded-full">
                    homemade dimsum & made with love ❤️
                </p>
                <div class="absolute -top-2 -right-2 bg-white rounded-full p-1 shadow-md">
                    <span class="flex items-center gap-1 bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded-full">
                        <i class="fas fa-check-circle"></i> Halal
                    </span>
                </div>
            </div>

            <div class="max-w-md">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-800">
                    Dimsum Premium <span class="text-[#E63946]">Homemade</span> with ❤️
                </h2>
                <p class="text-gray-600 mt-2">
                    Cita rasa autentik, bahan berkualitas, dan penuh kehangatan. Siap menemani harimu!
                </p>
            </div>

            <!-- Informasi tambahan (kontak & demo) -->
            <div class="flex flex-wrap gap-3 mt-2 text-xs text-gray-500">
                <span class="bg-white/50 px-3 py-1 rounded-full"><i class="fab fa-whatsapp text-green-600"></i> +62 812-2272-5881</span>
                <span class="bg-white/50 px-3 py-1 rounded-full"><i class="fab fa-instagram text-pink-500"></i> @ini.jajans</span>
            </div>
        </div>

        <!-- Bagian Kanan: Form Login (didesain ulang lebih interaktif) -->
        <div class="w-full lg:w-1/2 glass-card p-6 md:p-8 border border-white/40">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-[#E63946]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-user-circle text-4xl text-[#E63946]"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mt-2">Selamat Datang!</h3>
                <p class="text-gray-500 text-sm">Masuk untuk memulai transaksi</p>
            </div>

            <form id="loginForm" method="POST" action="/login" class="space-y-5">
                @csrf

                <div class="input-group">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-user mr-2 text-[#E63946]"></i> Username
                    </label>
                    <input type="text" name="username" id="username" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-[#E63946] focus:ring-0 outline-none transition-all bg-white/80"
                        placeholder="Masukkan username">
                    <p id="usernameError" class="text-red-500 text-xs mt-1 hidden">Username tidak boleh kosong</p>
                </div>

                <div class="input-group">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-lock mr-2 text-[#E63946]"></i> Password
                    </label>
                    <div class="relative">
                        <input type="password" name="password" id="password" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-[#E63946] focus:ring-0 outline-none transition-all bg-white/80 pr-12"
                            placeholder="Masukkan password">
                        <button type="button" id="togglePassword"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <p id="passwordError" class="text-red-500 text-xs mt-1 hidden">Password tidak boleh kosong</p>
                </div>

                @if ($errors->any())
                    <div class="bg-red-50 text-red-600 p-3 rounded-lg text-sm flex items-center gap-2">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <button type="submit" id="submitBtn"
                    class="btn-hover w-full bg-[#E63946] hover:bg-red-700 text-white font-bold py-3 rounded-xl flex items-center justify-center gap-2 transition-all">
                    <span class="btn-text">Login Sekarang</span>
                    <span class="spinner"></span>
                </button>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <div class="relative z-10 text-center text-gray-500 text-xs py-4 mt-8 border-t border-white/30 w-full">
        <p>© 2026 Ini Jajans — Homemade Dimsum & Made with Love </p>
    </div>

    <script>
        // Toast dan loading (sama)
        function showToast(message) {
            const toast = document.getElementById('toastError');
            const msgSpan = document.getElementById('toastMessage');
            msgSpan.innerText = message;
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 3000);
        }

        function showGlobalLoading() { document.getElementById('globalLoading').classList.add('show'); }
        function hideGlobalLoading() { document.getElementById('globalLoading').classList.remove('show'); }

        // Toggle password
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        if (togglePassword) {
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.querySelector('i').classList.toggle('fa-eye');
                this.querySelector('i').classList.toggle('fa-eye-slash');
            });
        }

        // Validasi real-time sederhana (client side)
        const usernameInput = document.getElementById('username');
        const usernameError = document.getElementById('usernameError');
        const passwordError = document.getElementById('passwordError');

        usernameInput.addEventListener('blur', function() {
            if (!this.value.trim()) usernameError.classList.remove('hidden');
            else usernameError.classList.add('hidden');
        });
        usernameInput.addEventListener('input', function() { usernameError.classList.add('hidden'); });

        passwordInput.addEventListener('blur', function() {
            if (!this.value.trim()) passwordError.classList.remove('hidden');
            else passwordError.classList.add('hidden');
        });
        passwordInput.addEventListener('input', function() { passwordError.classList.add('hidden'); });

        // Submit dengan loading & validasi tambahan
        const loginForm = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');

        loginForm.addEventListener('submit', function(e) {
            let isValid = true;
            if (!usernameInput.value.trim()) { usernameError.classList.remove('hidden'); isValid = false; }
            if (!passwordInput.value.trim()) { passwordError.classList.remove('hidden'); isValid = false; }
            if (!isValid) {
                e.preventDefault();
                showToast('Username dan password harus diisi!');
                return;
            }
            submitBtn.classList.add('btn-loading');
            submitBtn.disabled = true;
            showGlobalLoading();
        });

        // Hilangkan error session setelah 3 detik
        @if ($errors->any())
            setTimeout(() => {
                const errorDiv = document.querySelector('.bg-red-50');
                if (errorDiv) errorDiv.style.opacity = '0';
                setTimeout(() => errorDiv?.remove(), 300);
            }, 3000);
        @endif

        window.addEventListener('pageshow', function() {
            hideGlobalLoading();
            submitBtn.classList.remove('btn-loading');
            submitBtn.disabled = false;
        });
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