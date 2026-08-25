@extends('layouts.app')

@section('title', 'Stok Bahan Baku Cabang · Ini Jajans')

@section('content')
    <div class="flex flex-wrap justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800 flex items-center gap-2">
                <i class="fas fa-cubes text-[#E63946]"></i> Stok Bahan Baku - {{ $cabangNama }}
            </h2>
            <p class="text-gray-500 text-sm">Pantau jumlah stok bahan baku di cabang Anda & buat permintaan restok ke Admin Utama.</p>
        </div>
        <a href="/admin-cabang/request-stok"
            class="bg-[#E63946] hover:bg-red-700 text-white font-bold py-2.5 px-6 rounded-full shadow-md flex items-center gap-2 transition-all btn-hover mt-3 md:mt-0">
            <i class="fas fa-paper-plane"></i> Buat Permintaan Restok
        </a>
    </div>

    <!-- Alert Success / Error -->
    @if (session('success'))
        <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-2xl flex items-center gap-3 shadow-sm">
            <i class="fas fa-check-circle text-lg shrink-0"></i>
            <span class="text-sm font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-5 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-2xl flex items-center gap-3 shadow-sm">
            <i class="fas fa-exclamation-circle text-lg shrink-0"></i>
            <span class="text-sm font-semibold">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Cards Stats Stok -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        @php
            $totalBahan = $bahanBakus->count();
            $menipisCount = 0;
            $habisCount = 0;

            foreach ($bahanBakus as $b) {
                $stokVal = $b->stoks->first()->stok ?? 0;
                if ($stokVal <= 0) {
                    $habisCount++;
                } elseif ($stokVal <= 10) {
                    $menipisCount++;
                }
            }
        @endphp
        <div class="glass-card p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-blue-100 flex items-center justify-center shrink-0">
                <i class="fas fa-boxes text-xl text-blue-600"></i>
            </div>
            <div>
                <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Total Bahan Baku</p>
                <p class="text-2xl font-black text-gray-800">{{ $totalBahan }} Item</p>
            </div>
        </div>
        <div class="glass-card p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-amber-100 flex items-center justify-center shrink-0">
                <i class="fas fa-exclamation-triangle text-xl text-amber-600"></i>
            </div>
            <div>
                <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Stok Menipis (≤ 10)</p>
                <p class="text-2xl font-black text-amber-600">{{ $menipisCount }} Item</p>
            </div>
        </div>
        <div class="glass-card p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-red-100 flex items-center justify-center shrink-0">
                <i class="fas fa-times-circle text-xl text-red-600"></i>
            </div>
            <div>
                <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Stok Habis (0)</p>
                <p class="text-2xl font-black text-red-600">{{ $habisCount }} Item</p>
            </div>
        </div>
    </div>

    <!-- Tabel Stok Bahan Baku -->
    <div class="glass-card overflow-hidden">
        <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-bold text-gray-800 text-base flex items-center gap-2">
                <i class="fas fa-list text-[#E63946]"></i> Daftar Stok Bahan Baku Cabang
            </h3>
            <span class="text-xs font-medium text-gray-500">Real-time Data Cabang {{ $cabangNama }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100/70 text-gray-600 text-xs uppercase tracking-wider font-semibold">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Nama Bahan Baku</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4 text-center">Stok Saat Ini</th>
                        <th class="py-3 px-4 text-center">Status Stok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($bahanBakus as $index => $bahan)
                        @php
                            $stokRecord = $bahan->stoks->first();
                            $stokQty = $stokRecord ? (float) $stokRecord->stok : 0;
                            
                            $unit = 'pcs';
                            if (str_contains(strtolower($bahan->nama), 'saus')) {
                                $unit = 'gram';
                            }
                        @endphp
                        <tr class="hover:bg-white/60 transition">
                            <td class="py-3 px-4 text-gray-500 font-mono text-xs">{{ $index + 1 }}</td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-gray-800">{{ $bahan->nama }}</span>
                            </td>
                            <td class="py-3 px-4 text-gray-500 text-xs">
                                <span class="px-2.5 py-1 rounded-full bg-gray-100 text-gray-600 font-medium">
                                    {{ $bahan->kategori->nama ?? 'Umum' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center font-bold text-gray-800">
                                <span class="text-base {{ $stokQty <= 0 ? 'text-red-600' : ($stokQty <= 10 ? 'text-amber-600' : 'text-emerald-600') }}">
                                    {{ rtrim(rtrim(number_format($stokQty, 2, '.', ''), '0'), '.') }}
                                </span>
                                <span class="text-xs text-gray-500 font-normal ml-1">{{ $unit }}</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($stokQty <= 0)
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold bg-red-100 text-red-700">
                                        <i class="fas fa-exclamation-circle text-xs"></i> Habis
                                    </span>
                                @elseif($stokQty <= 10)
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold bg-amber-100 text-amber-700">
                                        <i class="fas fa-exclamation-triangle text-xs"></i> Menipis
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
                                        <i class="fas fa-check-circle text-xs"></i> Aman
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-gray-400">Belum ada bahan baku yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
