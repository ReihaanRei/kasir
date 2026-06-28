{{-- resources/views/admin/kelolaStok.blade.php --}}
@extends('layouts.app')

@section('title', 'Kelola Stok · Ini Jajans')

@section('content')
    <div class="flex flex-wrap justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">📦 Kelola Stok</h2>
            <p class="text-gray-500">Pantau dan atur stok barang per cabang</p>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            <button id="btnWeeklyProduction" onclick="openWeeklyProductionModal()"
                class="bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 px-6 rounded-full shadow-md flex items-center gap-2 transition-all btn-hover mt-3 md:mt-0">
                <i class="fas fa-industry"></i> Produksi Mingguan
            </button>
            <div class="mt-3 md:mt-0 text-sm bg-yellow-100 px-3 py-1.5 rounded-full text-yellow-700 flex items-center gap-2">
                <i class="fas fa-bell animate-pulse"></i>
                Stok menipis: <span class="font-bold">{{ $stokMenipis }}</span> barang
            </div>
        </div>
    </div>

    <!-- Statistik singkat -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="glass-card p-4 flex items-center gap-3 hover:shadow-lg transition">
            <div class="w-12 h-12 rounded-full bg-[#E63946]/10 flex items-center justify-center">
                <i class="fas fa-boxes text-2xl text-[#E63946]"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Total Produk Produksi</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalProduk }}</p>
            </div>
        </div>
        <div class="glass-card p-4 flex items-center gap-3 hover:shadow-lg transition">
            <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
                <i class="fas fa-check-circle text-2xl text-green-600"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Stok Aman (>5)</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stokAman }}</p>
            </div>
        </div>
        <div class="glass-card p-4 flex items-center gap-3 hover:shadow-lg transition">
            <div class="w-12 h-12 rounded-full bg-orange-100 flex items-center justify-center">
                <i class="fas fa-exclamation-triangle text-2xl text-orange-600"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Stok Menipis (≤5)</p>
                <p class="text-2xl font-bold text-orange-600">{{ $stokMenipis }}</p>
            </div>
        </div>
    </div>

    <!-- Loading Overlay untuk Pencarian & Filter Stok -->
    <div id="tableLoadingOverlay"
        class="hidden fixed inset-0 bg-black/20 backdrop-blur-sm z-40 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-6 shadow-2xl flex flex-col items-center gap-3">
            <div class="loading-spinner"></div>
            <p class="text-gray-600 text-sm font-medium">Memuat data stok...</p>
        </div>
    </div>

    <!-- Filter & Pencarian Stok -->
    <div class="glass-card p-4 mb-6">
        <form method="GET" action="{{ url('/adminKelolaStok') }}" class="flex flex-wrap gap-3 justify-between items-end"
            id="stokFilterForm">
            <div class="relative flex-1 max-w-md">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama barang..."
                    class="pl-10 pr-4 py-2.5 rounded-full border border-gray-300 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none w-full bg-white/80 transition-all">
            </div>
            <div class="flex flex-wrap gap-2">
                <select name="kategori"
                    class="border border-gray-300 rounded-full px-4 py-2.5 bg-white/80 text-sm focus:border-[#E63946] focus:ring-1 focus:ring-[#E63946] outline-none">
                    <option value="all">📂 Semua Kategori</option>
                    @foreach ($kategoris as $k)
                        <option value="{{ $k->id }}" {{ request('kategori') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama }}
                        </option>
                    @endforeach
                </select>
                <select name="cabang"
                    class="border border-gray-300 rounded-full px-4 py-2.5 bg-white/80 text-sm focus:border-[#E63946] focus:ring-1 focus:ring-[#E63946] outline-none">
                    <option value="all">🏢 Semua Cabang</option>
                    @foreach ($cabangs as $cabang)
                        <option value="{{ $cabang->id }}" {{ request('cabang') == $cabang->id ? 'selected' : '' }}>
                            {{ $cabang->nama }}
                        </option>
                    @endforeach
                </select>
                <select name="status"
                    class="border border-gray-300 rounded-full px-4 py-2.5 bg-white/80 text-sm focus:border-[#E63946] focus:ring-1 focus:ring-[#E63946] outline-none">
                    <option value="all">📊 Semua Status</option>
                    <option value="aman" {{ request('status') == 'aman' ? 'selected' : '' }}>✅ Stok Aman</option>
                    <option value="menipis" {{ request('status') == 'menipis' ? 'selected' : '' }}>⚠️ Stok Menipis</option>
                </select>
                @if (request('search') || request('cabang') != 'all' || request('status') != 'all' || request('kategori') != 'all')
                    <a href="{{ url('/adminKelolaStok') }}"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2.5 rounded-full text-sm transition flex items-center gap-2">
                        <i class="fas fa-times"></i> Reset
                    </a>
                @endif
                <button type="submit"
                    class="bg-[#E63946] hover:bg-red-700 text-white px-5 py-2.5 rounded-full text-sm transition flex items-center gap-2">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Stok dengan PAGINATION -->
    <div class="glass-card overflow-hidden mb-8">
        <div class="overflow-x-auto border-b border-gray-100">
            <table class="min-w-full text-sm">
                <thead class="bg-[#E63946]/5 border-b border-gray-200">
                    <tr class="text-left text-gray-650 bg-white">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Nama Produk Produksi</th>
                        <th class="py-3 px-4">Cabang</th>
                        <th class="py-3 px-4">Stok</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stoks as $index => $stok)
                        <tr class="border-b border-gray-100 hover:bg-white/40 transition group">
                            <td class="py-3 px-4 text-gray-500 text-xs">{{ $index + $stoks->firstItem() }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-1 rounded-full text-xs bg-blue-100 text-blue-700">
                                    {{ $stok->produk->kategori->nama ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-full bg-[#FFF3E6] flex items-center justify-center">
                                        <i class="fas fa-box text-[#E63946] text-xs"></i>
                                    </div>
                                    <span class="font-semibold text-gray-800">{{ $stok->produk->nama }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="flex items-center gap-1 text-sm">
                                    <i class="fas fa-store text-[#E63946] text-xs"></i>
                                    {{ $stok->cabang->nama }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                @if ($stok->is_new)
                                    <span class="text-gray-400 italic text-sm flex items-center gap-1">
                                        <i class="fas fa-minus-circle"></i> Belum diset
                                    </span>
                                @else
                                    <span
                                        class="font-bold text-lg {{ $stok->stok <= 5 ? 'text-red-600' : 'text-gray-800' }}">
                                        {{ $stok->stok }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                @if ($stok->is_new)
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                        <i class="fas fa-clock mr-1"></i> Belum diset
                                    </span>
                                @elseif($stok->stok <= 5)
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                        <i class="fas fa-exclamation-triangle mr-1"></i> Menipis
                                    </span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                        <i class="fas fa-check-circle mr-1"></i> Aman
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <button
                                    onclick='openStockModal({{ $stok->produk_produksi_id }}, {{ $stok->cabang_id }}, "{{ addslashes($stok->produk->kategori->nama ?? "-") }}", "{{ addslashes($stok->produk->nama) }}", "{{ addslashes($stok->cabang->nama) }}", {{ $stok->stok }})'
                                    class="px-3 py-1.5 rounded-lg bg-blue-500 hover:bg-blue-600 text-white text-xs transition flex items-center gap-1 mx-auto">
                                    <i class="fas fa-edit"></i> Atur Stok
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-12">
                                <div class="flex flex-col items-center gap-3">
                                    <i class="fas fa-box-open text-5xl text-gray-300"></i>
                                    <p class="text-gray-400">Belum ada data stok</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 bg-white border-t border-gray-100 flex flex-wrap justify-between items-center gap-2">
            <span class="text-xs text-gray-500">
                Menampilkan {{ $stoks->firstItem() ?? 0 }} - {{ $stoks->lastItem() ?? 0 }} dari {{ $stoks->total() }} stok
            </span>
            <div class="pagination-container">
                {{ $stoks->links() }}
            </div>
        </div>
    </div>

    <!-- Loading Overlay untuk Riwayat -->
    <div id="historyLoadingOverlay"
        class="hidden fixed inset-0 bg-black/20 backdrop-blur-sm z-40 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-6 shadow-2xl flex flex-col items-center gap-3">
            <div class="loading-spinner"></div>
            <p class="text-gray-600 text-sm font-medium">Memuat riwayat stok...</p>
        </div>
    </div>

    <!-- Filter Riwayat Mutasi Stok -->
    <div class="flex justify-between items-center mb-4 flex-wrap gap-2">
        <h3 class="text-lg font-bold text-gray-800">
            <i class="fas fa-history text-[#E63946] mr-2"></i> Riwayat Perubahan Stok
        </h3>
        <form action="{{ url('/adminKelolaStok/clearHistory') }}" method="POST" id="clearHistoryForm"
            onsubmit="return confirmClearHistory(event)">
            @csrf
            <button type="submit" id="clearHistoryBtn"
                class="text-xs bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-full transition flex items-center gap-1">
                <i class="fas fa-trash-alt"></i> Hapus Riwayat
            </button>
        </form>
    </div>

    <div class="glass-card p-4 mb-6">
        <form method="GET" action="{{ url('/adminKelolaStok') }}" class="flex flex-wrap gap-2 items-end"
            id="historyFilterForm">
            <div class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" name="h_search" value="{{ request('h_search') }}" placeholder="Cari barang..."
                    class="pl-8 pr-3 py-2 rounded-full border border-gray-300 text-sm w-40 md:w-48 bg-white/80">
            </div>
            <select name="h_kategori" class="px-3 py-1.5 border rounded-full text-sm">
                <option value="all">📂 Semua Kategori</option>
                @foreach ($kategoris as $k)
                    <option value="{{ $k->id }}" {{ request('h_kategori') == $k->id ? 'selected' : '' }}>
                        {{ $k->nama }}
                    </option>
                @endforeach
            </select>
            <select name="h_cabang" class="border border-gray-300 rounded-full px-3 py-2 text-sm bg-white/80">
                <option value="all">🏢 Semua Cabang</option>
                @foreach ($cabangs as $cabang)
                    <option value="{{ $cabang->id }}" {{ request('h_cabang') == $cabang->id ? 'selected' : '' }}>
                        {{ $cabang->nama }}
                    </option>
                @endforeach
            </select>
            <select name="h_aksi" class="border border-gray-300 rounded-full px-3 py-2 text-sm bg-white/80">
                <option value="all">🔄 Semua Aksi</option>
                <option value="masuk" {{ request('h_aksi') == 'masuk' ? 'selected' : '' }}>⬆️ Tambah</option>
                <option value="keluar" {{ request('h_aksi') == 'keluar' ? 'selected' : '' }}>⬇️ Kurang</option>
                <option value="set" {{ request('h_aksi') == 'set' ? 'selected' : '' }}>🎯 Set</option>
            </select>
            <!-- RESET -->
            @if (request('h_search') || request('h_cabang') != 'all' || request('h_aksi') != 'all' || request('h_kategori') != 'all')
                <a href="{{ url('/adminKelolaStok') }}"
                    class="bg-gray-200 px-3 py-1.5 rounded-full text-sm flex items-center gap-1">
                    <i class="fas fa-times"></i> Reset
                </a>
            @endif
            <button type="submit"
                class="bg-[#E63946] hover:bg-red-700 text-white px-4 py-2 rounded-full text-sm transition">
                <i class="fas fa-filter"></i> Filter
            </button>
        </form>
    </div>

    <!-- Tabel Riwayat Mutasi Stok -->
    <div class="glass-card p-5">
        <div class="overflow-x-auto border-b border-gray-100">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100">
                    <tr class="text-left text-gray-600 bg-white">
                        <th class="py-2 px-3">Waktu</th>
                        <th class="py-2 px-3">Kategori</th>
                        <th class="py-2 px-3">Barang</th>
                        <th class="py-2 px-3">Cabang</th>
                        <th class="py-2 px-3">Aksi</th>
                        <th class="py-2 px-3">Jumlah</th>
                        <th class="py-2 px-3">Stok Akhir</th>
                        <th class="py-2 px-3">User</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($histories as $h)
                        <tr class="border-b border-gray-100 hover:bg-white/40 transition">
                            <td class="py-2 px-3 text-gray-500 whitespace-nowrap text-xs">
                                {{ $h->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="py-2 px-3">
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                                    {{ $h->produkProduksi->kategori->nama ?? '-' }}
                                </span>
                            </td>
                            <td class="py-2 px-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-[#FFF3E6] flex items-center justify-center">
                                        <i class="fas fa-box text-[#E63946] text-[10px]"></i>
                                    </div>
                                    <span class="font-semibold text-gray-800">
                                        {{ $h->produkProduksi->nama }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-2 px-3">
                                <span class="flex items-center gap-1">
                                    <i class="fas fa-store text-[#E63946] text-xs"></i>
                                    {{ $h->cabang->nama }}
                                </span>
                            </td>
                            <td class="py-2 px-3">
                                @if ($h->aksi == 'masuk')
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                        ⬆️ Tambah
                                    </span>
                                @elseif($h->aksi == 'keluar')
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                        ⬇️ Kurang
                                    </span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                                        🎯 Set
                                    </span>
                                @endif
                            </td>
                            <td class="py-2 px-3">
                                @if ($h->aksi == 'masuk')
                                    <span class="text-green-600 font-semibold">+{{ $h->jumlah }}</span>
                                @elseif($h->aksi == 'keluar')
                                    <span class="text-red-600 font-semibold">-{{ $h->jumlah }}</span>
                                @else
                                    <span class="text-blue-600 font-semibold">{{ $h->jumlah }}</span>
                                @endif
                            </td>
                            <td class="py-2 px-3">
                                <span class="font-bold text-gray-800">{{ $h->stok_sesudah }}</span>
                            </td>
                            <td class="py-2 px-3 text-gray-500 text-xs">
                                <i class="fas fa-user mr-1"></i>{{ $h->user->name ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-12">
                                <div class="flex flex-col items-center gap-3">
                                    <i class="fas fa-history text-5xl text-gray-300"></i>
                                    <p class="text-gray-400">Belum ada riwayat perubahan stok</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 bg-white border-t border-gray-100 flex flex-wrap justify-between items-center gap-2 mt-3">
            <span class="text-xs text-gray-500">
                Menampilkan {{ $histories->firstItem() ?? 0 }} - {{ $histories->lastItem() ?? 0 }} dari {{ $histories->total() }} riwayat
            </span>
            <div class="pagination-container">
                {{ $histories->links() }}
            </div>
        </div>
    </div>

    <!-- Modal Atur Stok -->
    <div id="stockModal"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 modal-transition invisible opacity-0 p-4"
        style="transition: opacity 0.25s ease, visibility 0.25s;">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl transform transition-all scale-95">
            <div class="flex justify-between items-center mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#E63946]/10 flex items-center justify-center">
                        <i class="fas fa-boxes text-[#E63946]"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800" id="modalTitle">Atur Stok</h3>
                </div>
                <button id="closeModalBtn"
                    class="text-gray-400 hover:text-gray-600 transition w-8 h-8 rounded-full hover:bg-gray-100">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="modalContent"></div>
        </div>
    </div>

    <!-- Modal Produksi Mingguan -->
    <div id="weeklyProductionModal"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 modal-transition invisible opacity-0 p-4"
        style="transition: opacity 0.25s ease, visibility 0.25s;">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl transform transition-all scale-95">
            <div class="flex justify-between items-center mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-green-150 flex items-center justify-center bg-green-100">
                        <i class="fas fa-industry text-green-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Produksi Mingguan</h3>
                </div>
                <button onclick="closeWeeklyProductionModal()"
                    class="text-gray-400 hover:text-gray-600 transition w-8 h-8 rounded-full hover:bg-gray-100">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form method="POST" action="{{ url('/adminKelolaStok/weeklyProduction') }}" id="weeklyProductionForm">
                @csrf
                <div class="space-y-4">
                    <div>
                         <label class="block text-gray-700 font-semibold mb-2">
                             <i class="fas fa-store mr-2 text-[#E63946]"></i> Distribusi ke Cabang
                         </label>
                         <select name="cabang_id" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition">
                             <option value="all">🌐 Semua Cabang (Distribusi Merata)</option>
                             @foreach ($cabangs as $cabang)
                                 <option value="{{ $cabang->id }}">{{ $cabang->nama }}</option>
                             @endforeach
                         </select>
                    </div>
                    
                    <div class="border-t border-gray-100 pt-3">
                         <label class="block text-gray-700 font-semibold mb-2">
                             <i class="fas fa-cubes mr-2 text-[#E63946]"></i> Jumlah Tambahan Produksi (pcs)
                         </label>
                         <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
                             @foreach($produkProduksis as $prod)
                                 <div class="flex items-center justify-between bg-white px-3 py-2 rounded-lg border border-gray-100">
                                     <span class="text-sm font-medium text-gray-700">{{ $prod->nama }}</span>
                                     <input type="number" name="produksi[{{ $prod->id }}]" class="w-24 border border-gray-300 rounded-lg px-2 py-1 text-center text-sm focus:border-green-550 outline-none" value="0" min="0">
                                 </div>
                             @endforeach
                         </div>
                    </div>
                </div>
                
                <div class="flex gap-3 justify-end mt-6 pt-4 border-t border-gray-100">
                     <button type="button" onclick="closeWeeklyProductionModal()" 
                         class="px-5 py-2 border border-gray-300 rounded-full text-gray-600 hover:bg-gray-100 transition font-medium">
                         Batal
                     </button>
                     <button type="submit" 
                         class="px-5 py-2 bg-green-600 hover:bg-green-700 text-white rounded-full font-semibold transition flex items-center gap-2">
                         <i class="fas fa-industry"></i> Tambah Hasil Produksi
                     </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Loading Overlay Global untuk Submit -->
    <div id="globalLoading"
        class="hidden fixed inset-0 bg-black/30 backdrop-blur-sm z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-6 shadow-2xl flex flex-col items-center gap-3">
            <div class="loading-ripple"></div>
            <p class="text-gray-600 text-sm font-medium" id="loadingMessage">Menyimpan data...</p>
        </div>
    </div>

    <!-- Toast Notifikasi -->
    <div id="toastMessage" class="fixed bottom-5 left-1/2 transform -translate-x-1/2 z-50 hidden"></div>

    <style>
        .modal-transition .bg-white {
            transition: transform 0.25s ease;
        }

        .modal-transition.visible .bg-white {
            transform: scale(1);
        }

        .modal-transition:not(.visible) .bg-white {
            transform: scale(0.95);
        }

        .animate-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.7;
            }
        }

        .sticky {
            position: sticky;
            background: inherit;
        }

        /* ========== ANIMASI LOADING UNIK ========== */

        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #E63946;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        .loading-ripple {
            position: relative;
            width: 50px;
            height: 50px;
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

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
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

        .btn-loading-state {
            opacity: 0.7;
            cursor: not-allowed !important;
        }
    </style>
@endsection

@section('scripts')
    <script>
        // =========================
        // TOAST
        // =========================
        function showToast(msg, isError = false) {
            const toast = document.getElementById('toastMessage');
            toast.innerHTML =
                `<div class="bg-gray-800 text-white px-5 py-3 rounded-full shadow-lg text-sm">${isError ? '❌' : '✅'} ${msg}</div>`;
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 3000);
        }

        // =========================
        // LOADING UTILS
        // =========================
        function showGlobalLoading(message = 'Menyimpan data...') {
            const overlay = document.getElementById('globalLoading');
            const msgSpan = document.getElementById('loadingMessage');
            msgSpan.innerText = message;
            overlay.classList.remove('hidden');
        }

        function hideGlobalLoading() {
            const overlay = document.getElementById('globalLoading');
            overlay.classList.add('hidden');
        }

        function showTableLoading() {
            const overlay = document.getElementById('tableLoadingOverlay');
            overlay.classList.remove('hidden');
        }

        function hideTableLoading() {
            const overlay = document.getElementById('tableLoadingOverlay');
            overlay.classList.add('hidden');
        }

        function showHistoryLoading() {
            const overlay = document.getElementById('historyLoadingOverlay');
            overlay.classList.remove('hidden');
        }

        function hideHistoryLoading() {
            const overlay = document.getElementById('historyLoadingOverlay');
            overlay.classList.add('hidden');
        }

        // =========================
        // MODAL STOCK
        // =========================
        const modal = document.getElementById('stockModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalContent = document.getElementById('modalContent');

        function openStockModal(produkProduksiId, cabangId, kategori, nama, cabang, stokSekarang) {
            modalTitle.innerText = `Atur Stok - ${kategori} ${nama} (${cabang})`;

            modalContent.innerHTML = `
            <form method="POST" action="{{ url('/adminKelolaStok/store') }}" id="stokForm">
                @csrf
                <input type="hidden" name="produk_produksi_id" value="${produkProduksiId}">
                <input type="hidden" name="cabang_id" value="${cabangId}">
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-store mr-2 text-[#E63946]"></i> Cabang
                        </label>
                        <input type="text" value="${cabang}" disabled 
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 bg-gray-100 text-gray-600">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-box mr-2 text-[#E63946]"></i> Stok Saat Ini
                        </label>
                        <input type="text" value="${stokSekarang}" disabled 
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 bg-gray-100 text-gray-600">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-cog mr-2 text-[#E63946]"></i> Aksi
                        </label>
                        <select id="aksi" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition">
                            <option value="set">🎯 Set Stok</option>
                            <option value="tambah">⬆️ Tambah</option>
                            <option value="kurang">⬇️ Kurang</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-number mr-2 text-[#E63946]"></i> Jumlah
                        </label>
                        <input type="number" id="jumlah" value="0" min="0"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none transition"
                            placeholder="Masukkan jumlah">
                    </div>
                    
                    <input type="hidden" name="stok" id="stokFinal">
                </div>
                
                <div class="flex gap-3 justify-end mt-6 pt-4 border-t border-gray-100">
                    <button type="button" onclick="closeModal()" 
                        class="px-5 py-2 border border-gray-300 rounded-full text-gray-600 hover:bg-gray-100 transition font-medium">
                        Batal
                    </button>
                    <button type="button" onclick="hitungDanSubmit(${stokSekarang})" 
                        class="px-5 py-2 bg-[#E63946] hover:bg-red-700 text-white rounded-full font-semibold transition flex items-center gap-2">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        `;

            modal.classList.remove('invisible', 'opacity-0');
            modal.classList.add('visible', 'opacity-100');
            document.body.style.overflow = 'hidden';
        }

        function hitungDanSubmit(stokSekarang) {
            const aksi = document.getElementById('aksi').value;
            const jumlah = parseInt(document.getElementById('jumlah').value) || 0;
            let hasil = stokSekarang;

            if (aksi === 'tambah') {
                hasil = stokSekarang + jumlah;
            } else if (aksi === 'kurang') {
                hasil = Math.max(0, stokSekarang - jumlah);
            } else if (aksi === 'set') {
                hasil = jumlah;
            }

            document.getElementById('stokFinal').value = hasil;

            showGlobalLoading('Mengatur stok...');
            document.getElementById('stokForm').submit();
        }

        function closeModal() {
            modal.classList.add('invisible', 'opacity-0');
            modal.classList.remove('visible', 'opacity-100');
            document.body.style.overflow = '';
        }

        const weeklyProductionModal = document.getElementById('weeklyProductionModal');

        function openWeeklyProductionModal() {
            weeklyProductionModal.classList.remove('invisible', 'opacity-0');
            weeklyProductionModal.classList.add('visible', 'opacity-100');
            document.body.style.overflow = 'hidden';
        }

        function closeWeeklyProductionModal() {
            weeklyProductionModal.classList.add('invisible', 'opacity-0');
            weeklyProductionModal.classList.remove('visible', 'opacity-100');
            document.body.style.overflow = '';
        }

        document.getElementById('closeModalBtn').addEventListener('click', closeModal);
        window.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
            if (e.target === weeklyProductionModal) closeWeeklyProductionModal();
        });

        const weeklyProductionForm = document.getElementById('weeklyProductionForm');
        if (weeklyProductionForm) {
            weeklyProductionForm.addEventListener('submit', function() {
                showGlobalLoading('Memproses produksi mingguan...');
            });
        }

        // =========================
        // LOADING UNTUK FILTER & PENCARIAN
        // =========================
        const stokFilterForm = document.getElementById('stokFilterForm');
        if (stokFilterForm) {
            stokFilterForm.addEventListener('submit', function() {
                showTableLoading();
            });
        }

        const historyFilterForm = document.getElementById('historyFilterForm');
        if (historyFilterForm) {
            historyFilterForm.addEventListener('submit', function() {
                showHistoryLoading();
            });
        }

        // Reset filter links
        document.querySelectorAll('.bg-gray-200 a, .bg-gray-200[href]').forEach(link => {
            if (link.getAttribute('href') && link.getAttribute('href') !== '#') {
                link.addEventListener('click', function() {
                    showTableLoading();
                });
            }
        });

        // =========================
        // HAPUS RIWAYAT DENGAN LOADING
        // =========================
        function confirmClearHistory(event) {
            event.preventDefault();
            if (confirm('Yakin ingin menghapus semua riwayat stok?')) {
                showGlobalLoading('Menghapus riwayat...');
                document.getElementById('clearHistoryForm').submit();
            }
            return false;
        }

        // =========================
        // NOTIFIKASI SESSION
        // =========================
        @if (session('success'))
            showToast('{{ session('success') }}');
        @endif

        @if (session('error'))
            showToast('{{ session('error') }}', true);
        @endif

        @if ($errors->any())
            showToast('{{ $errors->first() }}', true);
        @endif

        // Sembunyikan loading setelah halaman selesai load
        window.addEventListener('load', function() {
            hideGlobalLoading();
            hideTableLoading();
            hideHistoryLoading();
        });
    </script>
@endsection
