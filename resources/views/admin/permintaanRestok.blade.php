@extends('layouts.app')

@section('title', 'Manajemen Permintaan Restok · Ini Jajans')

@section('content')
    <div class="flex flex-wrap justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800 flex items-center gap-2">
                <i class="fas fa-truck-loading text-[#E63946]"></i> Kelola Permintaan Restok (Seluruh Cabang)
            </h2>
            <p class="text-gray-500 text-sm">Kelola, konfirmasi, edit kuantitas stok yang disetujui, dan kirim pasokan bahan baku ke cabang.</p>
        </div>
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

    <!-- Filter & Search Bar -->
    <div class="glass-card p-4 mb-6">
        <form method="GET" action="/admin/permintaan-restok" class="flex flex-wrap gap-3 justify-between items-end">
            <div class="relative flex-1 max-w-md">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari kode request atau nama cabang..."
                    class="pl-10 pr-4 py-2.5 rounded-full border border-gray-300 focus:border-[#E63946] focus:ring-2 focus:ring-[#E63946]/20 outline-none w-full bg-white/80 transition-all text-sm">
            </div>

            <div class="flex flex-wrap gap-2">
                <select name="cabang" class="border border-gray-300 rounded-full px-4 py-2.5 bg-white/80 text-sm focus:border-[#E63946] outline-none">
                    <option value="all">Semua Cabang</option>
                    @foreach($cabangs as $cab)
                        <option value="{{ $cab->id }}" {{ request('cabang') == $cab->id ? 'selected' : '' }}>
                            {{ $cab->nama }}
                        </option>
                    @endforeach
                </select>

                <select name="status" class="border border-gray-300 rounded-full px-4 py-2.5 bg-white/80 text-sm focus:border-[#E63946] outline-none">
                    <option value="all">Semua Status</option>
                    <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                    <option value="dikonfirmasi" {{ request('status') == 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                    <option value="dikirim" {{ request('status') == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>

                <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white font-bold px-5 py-2.5 rounded-full text-sm transition shadow-sm cursor-pointer">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Tabel Request Stok dari Cabang -->
    <div class="glass-card overflow-hidden">
        <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-bold text-gray-800 text-base flex items-center gap-2">
                <i class="fas fa-inbox text-[#E63946]"></i> Permintaan Restok dari Cabang
            </h3>
            <span class="text-xs font-semibold text-gray-500">Total: {{ $requests->total() }} Request</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100/70 text-gray-600 text-xs uppercase tracking-wider font-semibold">
                        <th class="py-3 px-4">Kode Request</th>
                        <th class="py-3 px-4">Cabang Pemohon</th>
                        <th class="py-3 px-4">Tanggal Request</th>
                        <th class="py-3 px-4 text-center">Jumlah Item</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-center">Aksi Manajemen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($requests as $req)
                        <tr class="hover:bg-white/60 transition">
                            <td class="py-3 px-4 font-mono font-bold text-gray-800">
                                {{ $req->kode_request }}
                            </td>
                            <td class="py-3 px-4 font-semibold text-gray-800">
                                <i class="fas fa-store text-[#E63946] mr-1"></i> {{ $req->cabang->nama ?? '-' }}
                                <div class="text-[11px] font-normal text-gray-400">Oleh: {{ $req->user->name ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-4 text-gray-600 text-xs">
                                {{ $req->created_at->format('d M Y, H:i') }}
                            </td>
                            <td class="py-3 px-4 text-center font-semibold text-gray-800">
                                {{ $req->details->count() }} Item
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($req->status === 'menunggu')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700">
                                        <i class="fas fa-clock mr-1"></i> Menunggu Konfirmasi
                                    </span>
                                @elseif($req->status === 'dikonfirmasi')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">
                                        <i class="fas fa-check-circle mr-1"></i> Dikonfirmasi
                                    </span>
                                @elseif($req->status === 'dikirim')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-700 animate-pulse">
                                        <i class="fas fa-truck mr-1"></i> Dikirim ke Cabang
                                    </span>
                                @elseif($req->status === 'selesai')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
                                        <i class="fas fa-box-open mr-1"></i> Selesai (Diterima)
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                        <i class="fas fa-times-circle mr-1"></i> Dibatalkan
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                    <button onclick="openModalAdminDetail({{ $req->id }})"
                                        class="px-3 py-1.5 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-500 hover:text-white text-xs font-bold transition flex items-center gap-1 cursor-pointer">
                                        <i class="fas fa-edit"></i> Detail & Edit
                                    </button>

                                    @if($req->status === 'menunggu')
                                        <form action="/admin/permintaan-restok/konfirmasi/{{ $req->id }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-sm cursor-pointer">
                                                <i class="fas fa-check"></i> Konfirmasi
                                            </button>
                                        </form>
                                    @endif

                                    @if(in_array($req->status, ['dikonfirmasi', 'menunggu']))
                                        <form action="/admin/permintaan-restok/kirim/{{ $req->id }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin stok sudah disiapkan dan siap dikirim?');">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold transition shadow-sm cursor-pointer">
                                                <i class="fas fa-paper-plane"></i> Kirim Stok
                                            </button>
                                        </form>
                                    @endif

                                    @if($req->status !== 'selesai' && $req->status !== 'dibatalkan')
                                        <button onclick="openModalBatalkan({{ $req->id }}, '{{ $req->kode_request }}')" class="px-2.5 py-1.5 rounded-xl bg-red-50 text-red-600 hover:bg-red-600 hover:text-white text-xs font-bold transition cursor-pointer">
                                            <i class="fas fa-times"></i> Batalkan
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-10 text-gray-400">Belum ada permintaan restok dari cabang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($requests->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $requests->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Detail & Edit Jumlah Disetujui (Admin Utama) -->
    <div id="modalAdminDetail" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 modal-transition invisible opacity-0 p-4" style="transition: opacity 0.2s, visibility 0.2s;">
        <div class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-2xl max-h-[90vh] flex flex-col">
            <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                <div>
                    <h3 class="text-base font-bold text-gray-800" id="adminModalTitle">
                        Detail Request #REQ-000
                    </h3>
                    <p class="text-xs text-gray-500" id="adminModalSubtitle">Cabang & Pemohon</p>
                </div>
                <button onclick="closeModalAdminDetail()" class="text-gray-400 hover:text-gray-600 transition cursor-pointer">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>

            <form id="formUpdateItems" action="" method="POST" class="flex flex-col flex-1 overflow-hidden mt-3">
                @csrf
                <div class="flex-1 overflow-y-auto pr-1 space-y-4">
                    <!-- Catatan Cabang -->
                    <div id="catatanCabangWrapper" class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-xs text-amber-800 hidden">
                        <span class="font-bold flex items-center gap-1 mb-1"><i class="fas fa-sticky-note"></i> Catatan dari Admin Cabang:</span>
                        <p id="catatanCabangText" class="italic"></p>
                    </div>

                    <!-- Tabel Edit Item Disetujui -->
                    <div>
                        <h4 class="text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Item Bahan Baku & Edit Kuantitas Disetujui</h4>
                        <div class="border border-gray-100 rounded-xl overflow-hidden">
                            <table class="w-full text-xs text-left">
                                <thead class="bg-gray-50 text-gray-600 font-bold border-b border-gray-100">
                                    <tr>
                                        <th class="py-2.5 px-3">Bahan Baku</th>
                                        <th class="py-2.5 px-3 text-center">Jumlah Diminta</th>
                                        <th class="py-2.5 px-3 text-center">Jumlah Disetujui Admin</th>
                                    </tr>
                                </thead>
                                <tbody id="adminDetailItemsTableBody" class="divide-y divide-gray-100">
                                    <!-- Dinamis via JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Audit Log History -->
                    <div>
                        <h4 class="text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Riwayat Audit Log & Aktivitas Aksi</h4>
                        <div id="adminDetailHistoriesContainer" class="space-y-2">
                            <!-- Dinamis via JS -->
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100 flex justify-between items-center gap-3">
                    <button type="button" onclick="closeModalAdminDetail()" class="px-5 py-2 border border-gray-300 rounded-full text-gray-600 hover:bg-gray-100 text-xs font-bold transition cursor-pointer">
                        Tutup
                    </button>
                    <button type="submit" id="btnSaveApprovedQty" class="px-6 py-2 bg-[#E63946] hover:bg-red-700 text-white font-bold text-xs rounded-full transition shadow-md cursor-pointer">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan Disetujui
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Batalkan Request -->
    <div id="modalBatalkan" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 modal-transition invisible opacity-0 p-4" style="transition: opacity 0.2s, visibility 0.2s;">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
            <h3 class="text-lg font-bold text-gray-800 mb-2">Batalkan Permintaan Restok</h3>
            <p class="text-xs text-gray-500 mb-4" id="batalkanSubtitle">Apakah Anda yakin ingin membatalkan request ini?</p>

            <form id="formBatalkan" action="" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Alasan Pembatalan (Opsional)</label>
                    <textarea name="alasan" rows="3" class="w-full border border-gray-300 rounded-xl p-2.5 text-xs outline-none focus:border-[#E63946]" placeholder="Contoh: Stok gudang pusat sedang kosong"></textarea>
                </div>

                <div class="flex gap-3 justify-end">
                    <button type="button" onclick="closeModalBatalkan()" class="px-4 py-2 border border-gray-300 rounded-full text-gray-600 hover:bg-gray-100 text-xs font-bold transition cursor-pointer">
                        Kembali
                    </button>
                    <button type="submit" class="px-5 py-2 bg-red-600 hover:bg-red-700 text-white font-bold text-xs rounded-full transition shadow-sm cursor-pointer">
                        Ya, Batalkan Request
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentEditingReqId = null;

        function openModalAdminDetail(reqId) {
            currentEditingReqId = reqId;
            const form = document.getElementById('formUpdateItems');
            form.action = `/admin/permintaan-restok/update-items/${reqId}`;

            fetch(`/admin/permintaan-restok/json/${reqId}`)
                .then(res => res.json())
                .then(result => {
                    if (!result.success) return;
                    const req = result.data;

                    document.getElementById('adminModalTitle').textContent = `Detail Request #${req.kode_request}`;
                    document.getElementById('adminModalSubtitle').textContent = `Cabang: ${req.cabang?.nama ?? '-'} | Pemohon: ${req.user?.name ?? '-'} (${new Date(req.created_at).toLocaleString('id-ID')})`;

                    const catWrapper = document.getElementById('catatanCabangWrapper');
                    if (req.catatan) {
                        document.getElementById('catatanCabangText').textContent = req.catatan;
                        catWrapper.classList.remove('hidden');
                    } else {
                        catWrapper.classList.add('hidden');
                    }

                    const isEditable = ['menunggu', 'dikonfirmasi'].includes(req.status);
                    const btnSave = document.getElementById('btnSaveApprovedQty');
                    if (isEditable) {
                        btnSave.classList.remove('hidden');
                    } else {
                        btnSave.classList.add('hidden');
                    }

                    const tbody = document.getElementById('adminDetailItemsTableBody');
                    tbody.innerHTML = req.details.map(d => {
                        const unit = strContainsSaus(d.produk_produksi?.nama ?? '') ? 'gram' : 'pcs';
                        return `
                            <tr>
                                <td class="py-2.5 px-3 font-semibold text-gray-800">${escapeHtml(d.produk_produksi?.nama ?? 'Bahan')}</td>
                                <td class="py-2.5 px-3 text-center font-bold text-gray-700">${d.jumlah_diminta} ${unit}</td>
                                <td class="py-2.5 px-3 text-center">
                                    ${isEditable ? `
                                        <div class="flex items-center justify-center gap-1">
                                            <input type="number" step="any" min="0" name="items[${d.id}][jumlah_disetujui]" value="${d.jumlah_disetujui}" required class="w-24 border border-gray-300 rounded-lg px-2 py-1 text-center font-bold text-xs outline-none focus:border-[#E63946]">
                                            <input type="hidden" name="items[${d.id}][id]" value="${d.id}">
                                            <span class="text-gray-500 text-[11px] font-medium">${unit}</span>
                                        </div>
                                    ` : `
                                        <span class="font-bold text-[#E63946]">${d.jumlah_disetujui} ${unit}</span>
                                    `}
                                </td>
                            </tr>
                        `;
                    }).join('');

                    const historiesContainer = document.getElementById('adminDetailHistoriesContainer');
                    if (req.histories && req.histories.length > 0) {
                        historiesContainer.innerHTML = req.histories.map(h => `
                            <div class="bg-gray-50 border border-gray-100 rounded-xl p-2.5 text-xs">
                                <div class="flex justify-between items-center font-semibold text-gray-800">
                                    <span class="text-[#E63946]"><i class="fas fa-circle text-[8px] mr-1"></i> ${escapeHtml(h.aksi)} oleh ${escapeHtml(h.user?.name ?? 'User')}</span>
                                    <span class="text-gray-400 font-normal text-[11px]">${new Date(h.created_at).toLocaleString('id-ID')}</span>
                                </div>
                                <p class="text-gray-600 mt-1">${escapeHtml(h.keterangan)}</p>
                            </div>
                        `).join('');
                    } else {
                        historiesContainer.innerHTML = '<p class="text-xs text-gray-400">Belum ada catatan aktivitas.</p>';
                    }

                    const modal = document.getElementById('modalAdminDetail');
                    modal.classList.remove('invisible', 'opacity-0');
                    modal.classList.add('visible', 'opacity-100');
                });
        }

        function closeModalAdminDetail() {
            const modal = document.getElementById('modalAdminDetail');
            modal.classList.add('invisible', 'opacity-0');
            modal.classList.remove('visible', 'opacity-100');
        }

        function openModalBatalkan(reqId, kode) {
            const form = document.getElementById('formBatalkan');
            form.action = `/admin/permintaan-restok/batalkan/${reqId}`;
            document.getElementById('batalkanSubtitle').textContent = `Apakah Anda yakin ingin membatalkan request #${kode}?`;

            const modal = document.getElementById('modalBatalkan');
            modal.classList.remove('invisible', 'opacity-0');
            modal.classList.add('visible', 'opacity-100');
        }

        function closeModalBatalkan() {
            const modal = document.getElementById('modalBatalkan');
            modal.classList.add('invisible', 'opacity-0');
            modal.classList.remove('visible', 'opacity-100');
        }

        function strContainsSaus(str) {
            return str.toLowerCase().includes('saus');
        }

        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }
    </script>
@endsection
