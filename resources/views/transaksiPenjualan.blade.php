{{-- resources/views/kasir.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Transaksi Kasir · Ini Jajans</title>
    <!-- Google Fonts + Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Vite CSS (Tailwind sudah dikompilasi) -->
    @vite('resources/css/app.css')
    <style>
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

        .product-card {
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.15);
            background: rgba(255, 255, 255, 0.9);
        }
    </style>
</head>

<body class="font-['Quicksand'] bg-gradient-to-br from-[#FFF9EF] to-[#FFE6C9] min-h-screen">

    <nav class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-20 border-b border-white/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-3">

                {{-- LEFT --}}
                <div class="flex items-center gap-3">
                    <div
                        class="w-9 h-9 rounded-full bg-[#FFF9EF] border-2 border-dashed border-[#E63946] flex items-center justify-center">
                        <img src="/images/logo.png" alt="">
                    </div>
                    <div>
                        <h1 class="font-extrabold text-lg" style="color: #FFD700; text-shadow: 1px 1px 0 #E63946;">
                            ini jajans
                        </h1>
                        <p class="text-xs text-gray-500">Mode Kasir</p>
                    </div>
                </div>

                {{-- RIGHT --}}
                <div class="flex items-center gap-4">

                    {{-- TANGGAL --}}
                    <div class="text-sm text-gray-600">
                        {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                    </div>

                    {{-- CABANG --}}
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

                    {{-- USER --}}
                    <div class="flex items-center gap-2">
                        <i class="fas fa-user-circle text-2xl text-[#E63946]"></i>
                        <div class="text-sm">
                            <p class="font-medium">
                                Kasir : {{ session('name') }}
                            </p>

                            {{-- UCAPAN --}}
                            <p class="text-xs text-gray-500">
                                @php
                                    $hour = now()->format('H');
                                    if ($hour < 12) {
                                        echo 'Selamat pagi 👋';
                                    } elseif ($hour < 17) {
                                        echo 'Selamat siang ☀️';
                                    } elseif ($hour < 19) {
                                        echo 'Selamat sore 🌇';
                                    } else {
                                        echo 'Selamat malam 🌙';
                                    }
                                @endphp
                            </p>
                        </div>
                    </div>

                    {{-- LOGOUT --}}
                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit"
                            class="bg-[#E63946] text-white px-3 py-2 rounded-lg text-sm hover:bg-red-600 transition">
                            <i class="fas fa-sign-out-alt mr-1"></i> Logout
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-6 md:py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2">
                <div class="glass-card p-5">
                    <div class="flex justify-between items-center mb-5 flex-wrap gap-2">
                        <h2 class="text-xl font-bold text-gray-800"><i class="fas fa-boxes text-[#E63946] mr-2"></i>
                            Pilih Menu</h2>
                        <div class="relative">
                            <i
                                class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="text" id="searchBarang" placeholder="Cari menu..."
                                class="pl-10 pr-4 py-2 rounded-full border border-gray-300 focus:border-[#E63946] focus:ring-1 focus:ring-[#E63946] outline-none text-sm w-48 md:w-64 bg-white/80">
                        </div>
                    </div>
                    <div id="barangContainer"
                        class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 gap-4 max-h-[550px] overflow-y-auto barang-list pr-1">
                    </div>
                </div>
            </div>
            <div class="lg:col-span-1">
                <div class="glass-card p-5 sticky top-24">
                    <h2 class="text-xl font-bold text-gray-800 mb-4"><i
                            class="fas fa-shopping-cart text-[#E63946] mr-2"></i> Keranjang</h2>
                    <div id="cartContainer" class="max-h-[350px] overflow-y-auto mb-4 space-y-2 pr-1"></div>
                    <div class="border-t border-gray-200 pt-4 space-y-2">
                        <div class="flex justify-between text-lg font-semibold">
                            <span>Total:</span>
                            <span id="cartTotal" class="text-[#E63946]">Rp 0</span>
                        </div>
                        <div class="flex gap-3">
                            <button id="clearCartBtn"
                                class="flex-1 py-2 border border-gray-300 rounded-full text-gray-600 hover:bg-gray-100 transition">Kosongkan</button>
                            <button id="checkoutBtn"
                                class="flex-1 bg-[#E63946] hover:bg-red-700 text-white font-bold py-2 rounded-full btn-hover flex items-center justify-center gap-2">
                                <i class="fas fa-receipt"></i> Bayar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
                    <button id="newTransactionBtn"
                        class="flex-1 bg-[#E63946] hover:bg-red-700 text-white font-semibold py-2 rounded-full">Transaksi
                        Baru</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const daftarBarang = [{
                id: 1,
                nama: "Dimsum Ayam Premium",
                harga: 25000,
                stok: 45,
                icon: "fas fa-drumstick-bite"
            },
            {
                id: 2,
                nama: "Dimsum Udang Mentai",
                harga: 32000,
                stok: 28,
                icon: "fas fa-shrimp"
            },
            {
                id: 3,
                nama: "Mentai Sauce (100ml)",
                harga: 15000,
                stok: 7,
                icon: "fas fa-jar"
            },
            {
                id: 4,
                nama: "Es Teh Tarik",
                harga: 8000,
                stok: 20,
                icon: "fas fa-mug-hot"
            },
            {
                id: 5,
                nama: "Dimsum Sayuran",
                harga: 18000,
                stok: 12,
                icon: "fas fa-leaf"
            },
            {
                id: 6,
                nama: "Kulit Pangsit",
                harga: 10000,
                stok: 30,
                icon: "fas fa-wheat-awn"
            },
            {
                id: 7,
                nama: "Dimsum Salmon",
                harga: 38000,
                stok: 10,
                icon: "fas fa-fish"
            },
            {
                id: 8,
                nama: "Mochi Ice Cream",
                harga: 12000,
                stok: 25,
                icon: "fas fa-ice-cream"
            }
        ];

        let cart = [];

        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }

        function renderBarang() {
            const searchTerm = document.getElementById('searchBarang').value.toLowerCase();
            const filtered = daftarBarang.filter(item => item.nama.toLowerCase().includes(searchTerm) && item.stok > 0);
            const container = document.getElementById('barangContainer');
            if (filtered.length === 0) {
                container.innerHTML =
                    '<div class="col-span-full text-center text-gray-400 py-8">Tidak ada menu ditemukan</div>';
                return;
            }
            container.innerHTML = filtered.map(item => `
                <div class="product-card bg-white/80 rounded-xl p-4 shadow-sm border border-white/50" data-id="${item.id}">
                    <div class="flex flex-col items-center text-center">
                        <i class="${item.icon} text-4xl text-[#E63946] mb-2"></i>
                        <div class="font-bold text-gray-800 text-base">${item.nama}</div>
                        <div class="text-[#E63946] font-bold text-md mt-1">${formatRupiah(item.harga)}</div>
                        <div class="text-xs text-gray-500 mt-1"><i class="fas fa-box"></i> Stok: ${item.stok}</div>
                    </div>
                </div>
            `).join('');
            document.querySelectorAll('#barangContainer .product-card').forEach(el => {
                el.addEventListener('click', () => {
                    const id = parseInt(el.dataset.id);
                    tambahKeKeranjang(id);
                });
            });
        }

        function tambahKeKeranjang(idBarang) {
            const barang = daftarBarang.find(b => b.id === idBarang);
            if (!barang || barang.stok <= 0) return;
            const existing = cart.find(item => item.id === idBarang);
            if (existing) {
                if (existing.jumlah + 1 > barang.stok) {
                    alert(`Stok ${barang.nama} hanya tersisa ${barang.stok}`);
                    return;
                }
                existing.jumlah++;
                existing.subtotal = existing.jumlah * existing.harga;
            } else {
                cart.push({
                    id: barang.id,
                    nama: barang.nama,
                    harga: barang.harga,
                    jumlah: 1,
                    subtotal: barang.harga,
                    icon: barang.icon
                });
            }
            renderCart();
        }

        function renderCart() {
            const container = document.getElementById('cartContainer');
            if (cart.length === 0) {
                container.innerHTML = '<div class="text-center text-gray-400 py-6">Keranjang kosong</div>';
                document.getElementById('cartTotal').innerText = formatRupiah(0);
                return;
            }
            container.innerHTML = cart.map(item => `
                <div class="flex justify-between items-center bg-white/70 rounded-lg p-2 shadow-sm">
                    <div class="flex items-center gap-2 flex-1">
                        <i class="${item.icon} text-[#E63946] text-sm w-5"></i>
                        <div>
                            <div class="font-semibold text-sm">${item.nama}</div>
                            <div class="text-xs text-gray-500">${formatRupiah(item.harga)}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button class="qtyMinus w-6 h-6 rounded-full bg-gray-200 hover:bg-gray-300 text-gray-700" data-id="${item.id}">-</button>
                        <span class="w-8 text-center text-sm">${item.jumlah}</span>
                        <button class="qtyPlus w-6 h-6 rounded-full bg-gray-200 hover:bg-gray-300 text-gray-700" data-id="${item.id}">+</button>
                        <button class="removeItem text-red-500 hover:text-red-700 ml-1" data-id="${item.id}"><i class="fas fa-trash-alt text-sm"></i></button>
                    </div>
                </div>
            `).join('');
            const total = cart.reduce((sum, item) => sum + item.subtotal, 0);
            document.getElementById('cartTotal').innerText = formatRupiah(total);

            document.querySelectorAll('.qtyMinus').forEach(btn => {
                btn.removeEventListener('click', handleMinus);
                btn.addEventListener('click', handleMinus);
            });
            document.querySelectorAll('.qtyPlus').forEach(btn => {
                btn.removeEventListener('click', handlePlus);
                btn.addEventListener('click', handlePlus);
            });
            document.querySelectorAll('.removeItem').forEach(btn => {
                btn.removeEventListener('click', handleRemove);
                btn.addEventListener('click', handleRemove);
            });
        }

        function handleMinus(e) {
            const id = parseInt(e.currentTarget.dataset.id);
            updateJumlah(id, -1);
        }

        function handlePlus(e) {
            const id = parseInt(e.currentTarget.dataset.id);
            updateJumlah(id, 1);
        }

        function handleRemove(e) {
            const id = parseInt(e.currentTarget.dataset.id);
            cart = cart.filter(item => item.id !== id);
            renderCart();
        }

        function updateJumlah(id, delta) {
            const index = cart.findIndex(item => item.id === id);
            if (index === -1) return;
            const item = cart[index];
            const barang = daftarBarang.find(b => b.id === id);
            const newJumlah = item.jumlah + delta;
            if (newJumlah <= 0) {
                cart.splice(index, 1);
            } else if (barang && newJumlah > barang.stok) {
                alert(`Stok ${barang.nama} hanya ${barang.stok}`);
                return;
            } else {
                item.jumlah = newJumlah;
                item.subtotal = item.jumlah * item.harga;
            }
            renderCart();
        }

        document.getElementById('clearCartBtn').addEventListener('click', () => {
            if (cart.length > 0 && confirm('Kosongkan semua item di keranjang?')) {
                cart = [];
                renderCart();
            }
        });

        document.getElementById('checkoutBtn').addEventListener('click', () => {
            if (cart.length === 0) {
                alert('Keranjang masih kosong');
                return;
            }
            for (const item of cart) {
                const barang = daftarBarang.find(b => b.id === item.id);
                if (barang) barang.stok -= item.jumlah;
            }
            renderBarang();

            const now = new Date();
            const tanggal = now.toLocaleDateString('id-ID');
            const waktu = now.toLocaleTimeString('id-ID');
            const noStruk = 'INJ-' + now.getFullYear() + (now.getMonth() + 1).toString().padStart(2, '0') + now
                .getDate().toString().padStart(2, '0') + '-' + Math.floor(Math.random() * 1000);
            const totalBayar = cart.reduce((sum, i) => sum + i.subtotal, 0);

            const strukHtml = `
                <div class="text-center border-b pb-2">
                    <div class="font-extrabold text-lg" style="color: #FFD700; text-shadow: 1px 1px 0 #E63946;">ini jajans</div>
                    <div class="text-xs">Homemade Dimsum & Made with Love</div>
                    <div class="text-xs mt-1">Cabang Utama</div>
                    <div class="text-xs">${tanggal} ${waktu}</div>
                    <div class="text-xs">Kasir: Kevin</div>
                    <div class="text-xs font-mono">${noStruk}</div>
                </div>
                <div class="py-2 space-y-1">
                    ${cart.map(item => `
                                    <div class="flex justify-between text-xs">
                                        <span>${item.nama} x${item.jumlah}</span>
                                        <span>${formatRupiah(item.subtotal)}</span>
                                    </div>
                                `).join('')}
                </div>
                <div class="border-t pt-2 flex justify-between font-bold">
                    <span>TOTAL</span>
                    <span>${formatRupiah(totalBayar)}</span>
                </div>
                <div class="text-center text-xs text-gray-500 mt-3">Terima kasih! ❤️</div>
            `;
            document.getElementById('strukContent').innerHTML = strukHtml;

            document.getElementById('strukModal').classList.remove('invisible', 'opacity-0');
            document.getElementById('strukModal').classList.add('visible', 'opacity-100');

            cart = [];
            renderCart();
        });

        function closeStruk() {
            const modal = document.getElementById('strukModal');
            modal.classList.add('invisible', 'opacity-0');
            modal.classList.remove('visible', 'opacity-100');
        }
        document.getElementById('closeStrukBtn').addEventListener('click', closeStruk);
        document.getElementById('newTransactionBtn').addEventListener('click', () => {
            closeStruk();
            renderBarang();
        });

        renderBarang();
        renderCart();
        document.getElementById('searchBarang').addEventListener('input', renderBarang);
    </script>
</body>

</html>
