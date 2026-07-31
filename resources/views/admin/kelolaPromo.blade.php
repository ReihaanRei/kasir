{{-- resources/views/admin/kelolaPromo.blade.php --}}
@extends('layouts.app')

@section('title', 'Kelola Promo · Ini Jajans')

@section('content')
    <div class="flex flex-wrap justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">🎁 Kelola Promo</h2>
            <p class="text-gray-500">Atur program diskon dan penawaran spesial untuk produk</p>
        </div>
        <button onclick="openModalAdd()"
            class="bg-[#E63946] hover:bg-red-700 text-white font-bold py-2.5 px-6 rounded-full shadow-md flex items-center gap-2 transition-all btn-hover mt-3 md:mt-0">
            <i class="fas fa-plus-circle"></i> Tambah Promo
        </button>
    </div>

    <!-- Kartu Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        <div class="glass-card p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                <i class="fas fa-tags text-2xl text-blue-600"></i>
            </div>
            <div>
                <p class="text-gray-500 text-xs">Total Promo</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalPromo }}</p>
            </div>
        </div>

        <div class="glass-card p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-emerald-100 flex items-center justify-center">
                <i class="fas fa-check-circle text-2xl text-emerald-600"></i>
            </div>
            <div>
                <p class="text-gray-500 text-xs">Berjalan (Aktif)</p>
                <p class="text-2xl font-bold text-emerald-600">{{ $totalAktif }}</p>
            </div>
        </div>

        <div class="glass-card p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-amber-100 flex items-center justify-center">
                <i class="fas fa-clock text-2xl text-amber-600"></i>
            </div>
            <div>
                <p class="text-gray-500 text-xs">Belum Dimulai</p>
                <p class="text-2xl font-bold text-amber-600">{{ $totalBelumDimulai }}</p>
            </div>
        </div>

        <div class="glass-card p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center">
                <i class="fas fa-hourglass-end text-2xl text-gray-600"></i>
            </div>
            <div>
                <p class="text-gray-500 text-xs">Telah Berakhir</p>
                <p class="text-2xl font-bold text-gray-700">{{ $totalBerakhir }}</p>
            </div>
        </div>

        <div class="glass-card p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center">
                <i class="fas fa-ban text-2xl text-red-600"></i>
            </div>
            <div>
                <p class="text-gray-500 text-xs">Nonaktif</p>
                <p class="text-2xl font-bold text-red-600">{{ $totalNonaktif }}</p>
            </div>
        </div>
    </div>

    <!-- Filter & Pencarian -->
    <div class="glass-card p-5 mb-6">
        <form method="GET" action="{{ url('/adminKelolaPromo') }}" class="flex flex-wrap gap-4 items-end">
            <!-- Search -->
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-semibold text-gray-600 mb-1">Cari Promo</label>
                <div class="relative">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama promo..."
                        class="w-full border border-gray-300 rounded-full pl-10 pr-4 py-2 bg-white/60 focus:ring-2 focus:ring-[#E63946]/20 focus:border-[#E63946] outline-none transition text-sm">
                </div>
            </div>

            <!-- Filter Status -->
            <div class="w-full sm:w-48">
                <label class="block text-sm font-semibold text-gray-600 mb-1">Status Promo</label>
                <select name="status"
                    class="w-full border border-gray-300 rounded-full px-4 py-2 bg-white/60 focus:ring-2 focus:ring-[#E63946]/20 focus:border-[#E63946] outline-none transition text-sm">
                    <option value="all" {{ request('status', 'all') == 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif (Berjalan)</option>
                    <option value="belum_dimulai" {{ request('status') == 'belum_dimulai' ? 'selected' : '' }}>Belum Dimulai</option>
                    <option value="berakhir" {{ request('status') == 'berakhir' ? 'selected' : '' }}>Berakhir</option>
                    <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex gap-2">
                <button type="submit"
                    class="bg-[#E63946] hover:bg-red-700 text-white font-semibold py-2 px-6 rounded-full shadow-md btn-hover flex items-center gap-2 transition text-sm">
                    <i class="fas fa-filter"></i> Filter
                </button>
                @if (request()->has('search') || request()->has('status'))
                    <a href="{{ url('/adminKelolaPromo') }}"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-4 rounded-full shadow-sm flex items-center gap-2 transition text-sm">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Promo -->
    <div class="glass-card overflow-hidden mb-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#E63946]/5 border-b border-gray-200 text-gray-700 font-bold text-xs uppercase tracking-wider">
                        <th class="py-4 px-4">#</th>
                        <th class="py-4 px-4">Promo & Deskripsi</th>
                        <th class="py-4 px-4">Produk Target</th>
                        <th class="py-4 px-4">Diskon</th>
                        <th class="py-4 px-4">Kuantitas</th>
                        <th class="py-4 px-4">Periode</th>
                        <th class="py-4 px-4 text-center">Status</th>
                        <th class="py-4 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse ($promos as $index => $promo)
                        <tr class="hover:bg-white/40 transition">
                            <td class="py-3 px-4 font-semibold text-gray-500">
                                {{ $promos->firstItem() + $index }}
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-gray-800">{{ $promo->nama_promo }}</div>
                                @if ($promo->deskripsi)
                                    <div class="text-xs text-gray-500 line-clamp-1 max-w-xs">{{ $promo->deskripsi }}</div>
                                @else
                                    <div class="text-xs text-gray-400 italic">Tanpa deskripsi</div>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-gray-800">{{ $promo->barang->nama ?? '-' }}</div>
                                <div class="text-xs text-gray-500">
                                    {{ $promo->barang->kategori->nama ?? 'Tanpa Kategori' }} · 
                                    <span class="text-[#E63946] font-medium">Rp {{ number_format($promo->barang->harga ?? 0, 0, ',', '.') }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold shadow-sm
                                    {{ $promo->tipe_diskon === 'persen' ? 'bg-purple-100 text-purple-700 border border-purple-200' : 'bg-blue-100 text-blue-700 border border-blue-200' }}">
                                    <i class="fas {{ $promo->tipe_diskon === 'persen' ? 'fa-percent' : 'fa-coins' }} mr-1.5"></i>
                                    {{ $promo->diskon_format }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-xs">
                                <div class="text-gray-700 font-medium">Min: <span class="font-bold">{{ $promo->min_qty }} pcs</span></div>
                                <div class="text-gray-500">
                                    Maks Diskon: 
                                    <span class="font-semibold">{{ $promo->max_qty_diskon ? $promo->max_qty_diskon . ' pcs' : 'Tak Terbatas' }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-xs">
                                <div class="font-semibold text-gray-800">
                                    <i class="far fa-calendar-alt mr-1 text-[#E63946]"></i>
                                    {{ \Carbon\Carbon::parse($promo->tanggal_mulai)->format('d M Y') }}
                                </div>
                                <div class="text-gray-500">
                                    s/d {{ \Carbon\Carbon::parse($promo->tanggal_selesai)->format('d M Y') }}
                                </div>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @php
                                    $st = $promo->status_code;
                                @endphp
                                @if ($st === 'aktif')
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 border border-emerald-300 shadow-sm">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Aktif
                                    </span>
                                @elseif ($st === 'belum_dimulai')
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 border border-amber-300 shadow-sm">
                                        <i class="fas fa-clock text-xs"></i>
                                        Belum Dimulai
                                    </span>
                                @elseif ($st === 'berakhir')
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-600 border border-gray-300">
                                        <i class="fas fa-history text-xs"></i>
                                        Berakhir
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 border border-red-300">
                                        <i class="fas fa-power-off text-xs"></i>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Toggle Status Button -->
                                    <form action="{{ url('/adminKelolaPromo/toggle-status/' . $promo->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                            title="{{ $promo->is_aktif ? 'Nonaktifkan Promo' : 'Aktifkan Promo' }}"
                                            class="w-8 h-8 rounded-full transition flex items-center justify-center text-xs font-bold
                                            {{ $promo->is_aktif ? 'bg-amber-50 text-amber-600 hover:bg-amber-500 hover:text-white' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-500 hover:text-white' }}">
                                            <i class="fas {{ $promo->is_aktif ? 'fa-pause' : 'fa-play' }}"></i>
                                        </button>
                                    </form>

                                    <!-- Edit Button -->
                                    <button onclick='openModalEdit(@json($promo))'
                                        title="Edit Promo"
                                        class="w-8 h-8 rounded-full bg-blue-50 text-blue-500 hover:bg-blue-500 hover:text-white transition flex items-center justify-center">
                                        <i class="fas fa-edit text-xs"></i>
                                    </button>

                                    <!-- Delete Button -->
                                    <form action="{{ url('/adminKelolaPromo/delete/' . $promo->id) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus promo ini?')">
                                        @csrf
                                        <button type="submit" title="Hapus Promo"
                                            class="w-8 h-8 rounded-full bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition flex items-center justify-center">
                                            <i class="fas fa-trash-alt text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-12">
                                <div class="flex flex-col items-center gap-3">
                                    <i class="fas fa-tags text-5xl text-gray-300"></i>
                                    <p class="text-gray-400 font-medium">Belum ada promo yang terdaftar</p>
                                    <button onclick="openModalAdd()" class="mt-1 bg-[#E63946] text-white px-4 py-2 rounded-full text-xs font-bold hover:bg-red-700 transition">
                                        <i class="fas fa-plus-circle mr-1"></i> Buat Promo Baru
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($promos->hasPages())
            <div class="px-4 py-3 border-t border-gray-100">
                {{ $promos->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Form Tambah / Edit Promo -->
    <div id="modalPromo" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 invisible opacity-0 transition-all duration-200 p-4">
        <div class="bg-white rounded-2xl w-full max-w-lg p-6 shadow-2xl transform scale-95 transition-all duration-200 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-5 border-b border-gray-100 pb-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#E63946]/10 flex items-center justify-center">
                        <i class="fas fa-tags text-[#E63946]"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800" id="modalTitle">Tambah Promo Baru</h3>
                </div>
                <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition w-8 h-8 rounded-full hover:bg-gray-100 flex items-center justify-center">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form method="POST" action="{{ url('/adminKelolaPromo/store') }}" id="promoForm" class="space-y-4">
                @csrf
                <input type="hidden" name="id" id="promoId">

                <!-- Nama Promo -->
                <div>
                    <label class="block text-gray-700 font-semibold text-sm mb-1">
                        <i class="fas fa-tag text-[#E63946] mr-1"></i> Nama Promo <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama_promo" id="namaPromo" required
                        placeholder="Contoh: Diskon Spesial Merdeka 20%"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition">
                </div>

                <!-- Deskripsi -->
                <div>
                    <label class="block text-gray-700 font-semibold text-sm mb-1">
                        <i class="fas fa-align-left text-[#E63946] mr-1"></i> Deskripsi Promo
                    </label>
                    <textarea name="deskripsi" id="deskripsiPromo" rows="2"
                        placeholder="Deskripsi singkat mengenai syarat dan penawaran promo..."
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition"></textarea>
                </div>

                <!-- Produk Target -->
                <div>
                    <label class="block text-gray-700 font-semibold text-sm mb-1">
                        <i class="fas fa-box text-[#E63946] mr-1"></i> Produk Target <span class="text-red-500">*</span>
                    </label>
                    <select name="barang_id" id="barangSelect" required onchange="validateDiskonBounds()"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition">
                        <option value="">-- Pilih Produk --</option>
                        @foreach ($barangs as $b)
                            <option value="{{ $b->id }}" data-harga="{{ $b->harga }}">
                                {{ $b->nama }} ({{ $b->kategori->nama ?? 'Tanpa Kategori' }}) — Rp {{ number_format($b->harga, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tipe Diskon & Nilai Diskon -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-gray-700 font-semibold text-sm mb-1">
                            <i class="fas fa-percent text-[#E63946] mr-1"></i> Jenis Diskon <span class="text-red-500">*</span>
                        </label>
                        <select name="tipe_diskon" id="tipeDiskon" required onchange="validateDiskonBounds()"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition">
                            <option value="persen">Persentase (%)</option>
                            <option value="nominal">Nominal Potongan (Rp)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold text-sm mb-1">
                            <i class="fas fa-coins text-[#E63946] mr-1"></i> Nilai Diskon <span class="text-red-500">*</span>
                        </label>
                        <input type="number" step="0.01" min="0.01" name="nilai_diskon" id="nilaiDiskon" required oninput="validateDiskonBounds()"
                            placeholder="Contoh: 10 atau 5000"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition">
                    </div>
                </div>
                <p id="diskonValidationHint" class="text-xs text-red-500 hidden font-semibold"></p>

                <!-- Min Qty & Max Qty Diskon -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-gray-700 font-semibold text-sm mb-1">
                            <i class="fas fa-sort-numeric-up text-[#E63946] mr-1"></i> Min. Qty Pembelian <span class="text-red-500">*</span>
                        </label>
                        <input type="number" min="1" value="1" name="min_qty" id="minQty" required
                            class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition">
                        <span class="text-[11px] text-gray-400">Minimal pcs agar diskon berlaku</span>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold text-sm mb-1">
                            <i class="fas fa-ban text-[#E63946] mr-1"></i> Maks. Qty Diskon
                        </label>
                        <input type="number" min="1" name="max_qty_diskon" id="maxQtyDiskon"
                            placeholder="Kosongkan jika tak terbatas"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition">
                        <span class="text-[11px] text-gray-400">Batas pcs diskon dalam 1 nota</span>
                    </div>
                </div>

                <!-- Periode Tanggal -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-gray-700 font-semibold text-sm mb-1">
                            <i class="far fa-calendar-alt text-[#E63946] mr-1"></i> Tanggal Mulai <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="tanggal_mulai" id="tanggalMulai" required onchange="validateDateBounds()"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold text-sm mb-1">
                            <i class="far fa-calendar-check text-[#E63946] mr-1"></i> Tanggal Berakhir <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="tanggal_selesai" id="tanggalSelesai" required onchange="validateDateBounds()"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition">
                    </div>
                </div>
                <p id="dateValidationHint" class="text-xs text-red-500 hidden font-semibold"></p>

                <!-- Checkbox Aktif -->
                <div class="flex items-center gap-3 pt-2">
                    <input type="checkbox" name="is_aktif" id="isAktif" value="1" checked
                        class="w-5 h-5 text-[#E63946] border-gray-300 rounded focus:ring-[#E63946] cursor-pointer">
                    <label for="isAktif" class="text-sm font-semibold text-gray-700 cursor-pointer">
                        Aktifkan promo ini secara langsung
                    </label>
                </div>

                <!-- Buttons -->
                <div class="flex gap-3 justify-end mt-6 pt-4 border-t border-gray-100">
                    <button type="button" onclick="closeModal()"
                        class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-600 hover:bg-gray-50 text-sm font-semibold transition">
                        Batal
                    </button>
                    <button type="submit" id="submitBtn"
                        class="px-6 py-2.5 rounded-xl bg-[#E63946] hover:bg-red-700 text-white text-sm font-bold shadow-md btn-hover transition">
                        Simpan Promo
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const modal = document.getElementById('modalPromo');
        const modalTitle = document.getElementById('modalTitle');
        const form = document.getElementById('promoForm');
        const promoIdInput = document.getElementById('promoId');
        const namaPromoInput = document.getElementById('namaPromo');
        const deskripsiInput = document.getElementById('deskripsiPromo');
        const barangSelect = document.getElementById('barangSelect');
        const tipeDiskonSelect = document.getElementById('tipeDiskon');
        const nilaiDiskonInput = document.getElementById('nilaiDiskon');
        const minQtyInput = document.getElementById('minQty');
        const maxQtyDiskonInput = document.getElementById('maxQtyDiskon');
        const tanggalMulaiInput = document.getElementById('tanggalMulai');
        const tanggalSelesaiInput = document.getElementById('tanggalSelesai');
        const isAktifCheckbox = document.getElementById('isAktif');
        const diskonHint = document.getElementById('diskonValidationHint');
        const dateHint = document.getElementById('dateValidationHint');

        function openModalAdd() {
            modalTitle.innerText = 'Tambah Promo Baru';
            form.action = '{{ url('/adminKelolaPromo/store') }}';
            promoIdInput.value = '';
            namaPromoInput.value = '';
            deskripsiInput.value = '';
            barangSelect.value = '';
            tipeDiskonSelect.value = 'persen';
            nilaiDiskonInput.value = '';
            minQtyInput.value = '1';
            maxQtyDiskonInput.value = '';
            
            const todayStr = new Date().toISOString().split('T')[0];
            tanggalMulaiInput.value = todayStr;
            tanggalSelesaiInput.value = todayStr;
            isAktifCheckbox.checked = true;

            hideHints();
            modal.classList.remove('invisible', 'opacity-0');
            modal.classList.add('visible', 'opacity-100');
            modal.querySelector('div').classList.remove('scale-95');
            modal.querySelector('div').classList.add('scale-100');
            document.body.style.overflow = 'hidden';
        }

        function openModalEdit(promo) {
            modalTitle.innerText = 'Edit Promo';
            form.action = '{{ url('/adminKelolaPromo/update') }}';
            promoIdInput.value = promo.id;
            namaPromoInput.value = promo.nama_promo || '';
            deskripsiInput.value = promo.deskripsi || '';
            barangSelect.value = promo.barang_id || '';
            tipeDiskonSelect.value = promo.tipe_diskon || 'persen';
            nilaiDiskonInput.value = promo.nilai_diskon || '';
            minQtyInput.value = promo.min_qty || 1;
            maxQtyDiskonInput.value = promo.max_qty_diskon || '';

            if (promo.tanggal_mulai) {
                tanggalMulaiInput.value = promo.tanggal_mulai.split('T')[0];
            }
            if (promo.tanggal_selesai) {
                tanggalSelesaiInput.value = promo.tanggal_selesai.split('T')[0];
            }
            isAktifCheckbox.checked = promo.is_aktif == true || promo.is_aktif == 1;

            hideHints();
            validateDiskonBounds();
            validateDateBounds();

            modal.classList.remove('invisible', 'opacity-0');
            modal.classList.add('visible', 'opacity-100');
            modal.querySelector('div').classList.remove('scale-95');
            modal.querySelector('div').classList.add('scale-100');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            modal.classList.add('invisible', 'opacity-0');
            modal.classList.remove('visible', 'opacity-100');
            modal.querySelector('div').classList.remove('scale-100');
            modal.querySelector('div').classList.add('scale-95');
            document.body.style.overflow = '';
        }

        function hideHints() {
            diskonHint.classList.add('hidden');
            dateHint.classList.add('hidden');
        }

        function validateDiskonBounds() {
            const tipe = tipeDiskonSelect.value;
            const nilai = parseFloat(nilaiDiskonInput.value || 0);
            const selectedOption = barangSelect.options[barangSelect.selectedIndex];
            const harga = selectedOption ? parseFloat(selectedOption.dataset.harga || 0) : 0;

            diskonHint.classList.add('hidden');
            diskonHint.innerHTML = '';

            if (tipe === 'persen' && nilai > 100) {
                diskonHint.innerHTML = '<i class="fas fa-exclamation-triangle mr-1"></i> Nilai diskon persentase tidak boleh melebihi 100%';
                diskonHint.classList.remove('hidden');
                return false;
            }

            if (tipe === 'nominal' && harga > 0 && nilai > harga) {
                diskonHint.innerHTML = `<i class="fas fa-exclamation-triangle mr-1"></i> Nilai diskon nominal tidak boleh melebihi harga produk (Rp ${harga.toLocaleString('id-ID')})`;
                diskonHint.classList.remove('hidden');
                return false;
            }
            return true;
        }

        function validateDateBounds() {
            const tglMulai = tanggalMulaiInput.value;
            const tglSelesai = tanggalSelesaiInput.value;

            dateHint.classList.add('hidden');
            dateHint.innerHTML = '';

            if (tglMulai && tglSelesai && tglSelesai < tglMulai) {
                dateHint.innerHTML = '<i class="fas fa-exclamation-triangle mr-1"></i> Tanggal berakhir promo tidak boleh lebih awal dari tanggal mulai.';
                dateHint.classList.remove('hidden');
                return false;
            }
            return true;
        }

        form.addEventListener('submit', function(e) {
            if (!validateDiskonBounds() || !validateDateBounds()) {
                e.preventDefault();
            }
        });
    </script>
@endsection
