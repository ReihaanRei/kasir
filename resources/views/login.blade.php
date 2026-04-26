{{-- resources/views/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Ini Jajans · Login | Homemade Dimsum & Made with Love</title>
    <!-- Google Fonts + Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Vite CSS (Tailwind sudah dikompilasi di sini) -->
    @vite('resources/css/app.css')
    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(8px);
            border-radius: 2rem;
            box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.1);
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
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-15px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .delay-1 {
            animation-delay: 1s;
        }

        .delay-2 {
            animation-delay: 2s;
        }
    </style>
</head>

<body class="font-['Quicksand'] bg-gradient-to-br from-[#FFF9EF] to-[#FFE6C9] overflow-x-hidden relative">

    <!-- Background dekorasi -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-64 h-64 bg-[#C7E9B0] rounded-full opacity-30 blur-3xl floating"></div>
        <div
            class="absolute bottom-20 right-10 w-80 h-80 bg-[#FFD1DC] rounded-full opacity-30 blur-3xl floating delay-1">
        </div>
        <div
            class="absolute top-1/3 right-1/4 w-40 h-40 bg-[#B5E2FA] rounded-full opacity-40 blur-2xl floating delay-2">
        </div>
        <div class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-[#E0C9A6] to-transparent"></div>
        <div class="absolute bottom-0 left-10 w-12 h-20 bg-[#C29B6B] rounded-t-lg"></div>
        <div class="absolute bottom-0 left-24 w-16 h-28 bg-[#B88A5A] rounded-t-lg"></div>
        <div class="absolute bottom-0 left-48 w-10 h-16 bg-[#A57142] rounded-t-lg"></div>
        <div class="absolute bottom-0 right-20 w-6 h-24 bg-[#8B5A2B] rounded"></div>
        <div class="absolute bottom-20 right-14 w-16 h-16 bg-[#C7E9B0] rounded-full opacity-70"></div>
        <div class="absolute bottom-24 right-8 w-12 h-12 bg-[#A8E6A3] rounded-full opacity-70"></div>
    </div>

    <!-- Container utama -->
    <div
        class="relative z-10 w-full max-w-6xl mx-auto px-4 py-8 flex flex-col lg:flex-row items-center justify-between gap-10">

        <!-- Bagian Kiri: Branding -->
        <div class="w-full lg:w-1/2 text-center lg:text-left flex flex-col items-center lg:items-start space-y-6">

            <div class="relative inline-block group">
                <div
                    class="w-64 h-64 md:w-72 md:h-72 rounded-full border-4 border-dashed border-[#E63946]/30 bg-[#FFF9EF] shadow-xl flex items-center justify-center transition-all duration-300 group-hover:scale-105">

                    <div
                        class="w-56 h-56 md:w-64 md:h-64 rounded-full bg-[#FEF3E2] shadow-inner flex flex-col items-center justify-center relative">

                        {{-- LOGO BESAR --}}
                        <div class="flex items-center justify-center mb-2">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo ini jajans"
                                class="w-40 md:w-48 object-contain drop-shadow-xl transition-transform duration-300 group-hover:scale-110">
                        </div>

                        {{-- TAGLINE --}}
                        <p
                            class="text-xs md:text-sm text-gray-600 mt-2 font-semibold bg-white/60 px-3 py-1 rounded-full">
                            homemade dimsum & made with love ❤️
                        </p>

                    </div>
                </div>

                {{-- BADGE HALAL --}}
                <div class="absolute -top-2 -right-2 bg-white rounded-full p-1 shadow-md">
                    <span
                        class="flex items-center gap-1 bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded-full">
                        <i class="fas fa-check-circle"></i> Halal
                    </span>
                </div>
            </div>

            {{-- TEXT --}}
            <div class="max-w-md">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-800">
                    Dimsum Premium <span class="text-[#E63946]">Homemade</span> with ❤️
                </h2>
                <p class="text-gray-600 mt-2">
                    Cita rasa autentik, bahan berkualitas, dan penuh kehangatan. Siap menemani harimu!
                </p>
            </div>

            {{-- SOSIAL --}}
            <div class="flex flex-wrap gap-4 mt-2">
                <a href="#"
                    class="flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-5 rounded-full transition-all shadow-md hover:shadow-lg">
                    <i class="fab fa-whatsapp text-xl"></i> WhatsApp
                </a>
                <a href="#"
                    class="flex items-center gap-2 bg-gradient-to-r from-pink-500 to-purple-500 hover:from-pink-600 hover:to-purple-600 text-white font-bold py-2 px-5 rounded-full transition-all shadow-md hover:shadow-lg">
                    <i class="fab fa-instagram text-xl"></i> @inijajans
                </a>
            </div>

            {{-- RATING --}}
            <div
                class="flex items-center gap-2 text-sm text-gray-500 bg-white/60 backdrop-blur-sm p-3 rounded-2xl mt-4">
                <i class="fas fa-star text-yellow-400"></i>
                <i class="fas fa-star text-yellow-400"></i>
                <i class="fas fa-star text-yellow-400"></i>
                <i class="fas fa-star text-yellow-400"></i>
                <i class="fas fa-star text-yellow-400"></i>
                <span class="ml-2">4.9 · 500+ ulasan</span>
            </div>

        </div>

        <!-- Bagian Kanan: Form Login -->
        <div class="w-full lg:w-1/2 glass-card p-6 md:p-8 border border-white/40">
            <div class="text-center mb-6">
                <i class="fas fa-user-circle text-5xl text-[#E63946] opacity-80"></i>
                <h3 class="text-2xl font-bold text-gray-800 mt-2">Masuk ke Akunmu</h3>
                <p class="text-gray-500 text-sm">Gen Z bisnis kekinian, yuk login!</p>
            </div>

            <form method="POST" action="/login" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-gray-700 font-semibold mb-1">
                        <i class="fas fa-envelope mr-2 text-[#E63946]"></i> Username
                    </label>
                    <input type="text" name="username" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/30">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-1">
                        <i class="fas fa-lock mr-2 text-[#E63946]"></i> Password
                    </label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/30">
                </div>

                @error('username')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror

                <button type="submit"
                    class="btn-hover w-full bg-[#E63946] hover:bg-red-700 text-white font-bold py-3 rounded-xl">
                    Login Sekarang
                </button>
            </form>

            {{-- <div id="demoMessage"
                class="mt-4 text-center text-sm text-gray-500 bg-yellow-50 p-2 rounded-lg hidden transition-all"></div> --}}

            {{-- <div class="mt-6 text-center text-xs text-gray-400 border-t border-gray-200 pt-4">
                <p>✨ Demo: gunakan <span class="font-mono bg-gray-100 px-1 rounded">admin@inijajans.com</span> / <span
                        class="font-mono bg-gray-100 px-1 rounded">123</span> atau <span
                        class="font-mono bg-gray-100 px-1 rounded">kasir</span> / <span
                        class="font-mono bg-gray-100 px-1 rounded">123</span> ✨</p>
                <p class="mt-1">Sistem Informasi Penjualan · Multi Cabang · Real-time</p>
            </div> --}}
        </div>
    </div>
    @if (session('error'))
        <p style="color:red">{{ session('error') }}</p>
    @endif

    <!-- Footer -->
    <div class="relative z-10 text-center text-gray-500 text-xs py-4 mt-8 border-t border-white/30 w-full">
        <p>© 2026 Ini Jajans — Homemade Dimsum & Made with Love | <i class="fab fa-whatsapp text-green-500"></i> +62
            812-3456-7890 | <i class="fab fa-instagram text-pink-500"></i> @inijajans</p>
    </div>

    {{-- <script>
        const form = document.getElementById('loginForm');
        const demoMsg = document.getElementById('demoMessage');

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();

            const validCreds = [{
                    user: 'admin@inijajans.com',
                    pass: '123',
                    role: 'Admin'
                },
                {
                    user: 'kasir',
                    pass: '123',
                    role: 'Kasir'
                },
                {
                    user: 'owner',
                    pass: '123',
                    role: 'Owner'
                }
            ];

            const match = validCreds.find(cred => cred.user === username && cred.pass === password);

            if (match) {
                demoMsg.className = "mt-4 text-center text-sm bg-green-100 text-green-700 p-2 rounded-lg";
                demoMsg.innerHTML =
                    `<i class="fas fa-check-circle"></i> Login berhasil! Selamat datang, ${match.role}. (Demo - akan diarahkan ke dashboard)`;
                setTimeout(() => {
                    alert(`✨ Halo ${match.role}! ✨\nSelamat datang di sistem Ini Jajans.`);
                }, 800);
            } else {
                demoMsg.className = "mt-4 text-center text-sm bg-red-100 text-red-600 p-2 rounded-lg";
                demoMsg.innerHTML =
                    `<i class="fas fa-exclamation-triangle"></i> Username atau password salah. Coba lagi ya!`;
            }
        });
    </script> --}}
</body>

</html>
