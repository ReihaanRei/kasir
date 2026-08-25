@extends('layouts.app')

@section('title', 'Permintaan Restok Cabang · Ini Jajans')

@section('content')
    <div class="flex flex-wrap justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800 flex items-center gap-2">
                <i class="fas fa-truck-loading text-[#E63946]"></i> Permintaan Restok Stok
            </h2>
            <p class="text-gray-500 text-sm">Buat permintaan restok bahan baku ke Admin Utama & pantau status prosesnya.</p>
        </div>
        <button onclick="openModalRequest()"
            class="bg-[#E63946] hover:bg-red-700 text-white font-bold py-2.5 px-6 rounded-full shadow-md flex items-center gap-2 transition-all btn-hover mt-3 md:mt-0 cursor-pointer">
            <i class="fas fa-plus-circle"></i> Buat Permintaan Baru
        </button>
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

    <!-- Tabel Daftar Request Stok -->
    <div class="glass-card overflow-hidden">
        <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-bold text-gray-800 text-base flex items-center gap-2">
                <i class="fas fa-history text-[#E63946]"></i> Riwayat Permintaan Restok
            </h3>
            <span class="text-xs font-medium text-gray-500">Cabang {{ session('cabang_nama') }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100/70 text-gray-600 text-xs uppercase tracking-wider font-semibold">
                        <th class="py-3 px-4">Kode Request</th>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Pemohon</th>
                        <th class="py-3 px-4 text-center">Jumlah Item</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($requests as $req)
                        <tr class="hover:bg-white/60 transition">
                            <td class="py-3 px-4 font-mono font-bold text-gray-800">
                                {{ $req->kode_request }}
                            </td>
                            <td class="py-3 px-4 text-gray-600 text-xs">
                                {{ $req->created_at->format('d M Y, H:i') }}
                            </td>
                            <td class="py-3 px-4 text-gray-700">
                                {{ $req->user->name ?? '-' }}
                            </td>
                            <td class="py-3 px-4 text-center font-semibold text-gray-800">
                                {{ $req->details->count() }} Bahan Baku
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($req->status === 'menunggu')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700">
                                        <i class="fas fa-clock mr-1"></i> Menunggu Konfirmasi
                                    </span>
                                @elseif($req->status === 'dikonfirmasi')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">
                                        <i class="fas fa-check-circle mr-1"></i> Dikonfirmasi Admin
                                    </span>
                                @elseif($req->status === 'dikirim')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-700 animate-pulse">
                                        <i class="fas fa-truck mr-1"></i> Sedang Dikirim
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
                                <div class="flex items-center justify-center gap-2">
                                    <button onclick="showDetailModal({{ json_encode($req) }})"
                                        class="px-3 py-1.5 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-500 hover:text-white text-xs font-bold transition flex items-center gap-1 cursor-pointer">
                                        <i class="fas fa-eye"></i> Detail
                                    </button>

                                    @if($req->status === 'dikirim')
                                        <form action="/admin-cabang/request-stok/konfirmasi-diterima/{{ $req->id }}" method="POST" onsubmit="return confirm('Apakah Anda yakin barang/stok sudah benar-benar sampai di cabang?');">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-sm flex items-center gap-1 cursor-pointer">
                                                <i class="fas fa-check-double"></i> Konfirmasi Sampai
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-10 text-gray-400">Belum ada riwayat permintaan restok dari cabang Anda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Form Buat Request Stok (Multi-Item) -->
    <div id="modalRequest" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 modal-transition invisible opacity-0 p-4" style="transition: opacity 0.2s, visibility 0.2s;">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
            <div class="flex justify-between items-center pb-4 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-paper-plane text-[#E63946]"></i> Buat Permintaan Restok
                </h3>
                <button onclick="closeModalRequest()" class="text-gray-400 hover:text-gray-600 transition cursor-pointer">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>

            <form action="/admin-cabang/request-stok/store" method="POST" class="flex flex-col flex-1 overflow-hidden mt-4">
                @csrf
                
                <div class="flex-1 overflow-y-auto pr-1 space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Catatan Tambahan (Opsional)</label>
                        <textarea name="catatan" rows="2" class="w-full border border-gray-300 rounded-xl p-2.5 text-xs outline-none focus:border-[#E63946]" placeholder="Contoh: Stok Saus Mentai sangat mendesak untuk akhir pekan"></textarea>
                    </div>

                    <div class="border-t border-gray-100 pt-3">
                        <div class="flex justify-between items-center mb-3">
                            <label class="block text-xs font-bold text-gray-700">Daftar Bahan Baku yang Diminta</label>
                            <button type="button" onclick="addRequestRow()" class="text-xs font-bold text-[#E63946] hover:text-red-700 bg-red-50 px-3 py-1 rounded-full border border-red-200 transition cursor-pointer">
                                <i class="fas fa-plus text-[10px]"></i> Tambah Bahan
                            </button>
                        </div>

                        <div id="requestItemsContainer" class="space-y-3">
                            <!-- Rows via JS -->
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100 flex gap-3 mt-4">
                    <button type="button" onclick="closeModalRequest()" class="flex-1 py-2 border border-gray-300 rounded-full text-gray-600 hover:bg-gray-100 text-xs font-bold transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 bg-[#E63946] hover:bg-red-700 text-white font-bold py-2 rounded-full text-xs transition cursor-pointer shadow-md">
                        Kirim Permintaan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Detail Request & Audit History -->
    <div id="modalDetail" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 modal-transition invisible opacity-0 p-4" style="transition: opacity 0.2s, visibility 0.2s;">
        <div class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl max-h-[90vh] flex flex-col">
            <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                <div>
                    <h3 class="text-base font-bold text-gray-800 flex items-center gap-2" id="detailModalTitle">
                        Detail Request #REQ-000
                    </h3>
                    <p class="text-xs text-gray-500" id="detailModalSubtitle">Status & Alur Permintaan</p>
                </div>
                <button onclick="closeModalDetail()" class="text-gray-400 hover:text-gray-600 transition cursor-pointer">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto pr-1 my-4 space-y-4">
                <!-- Tabel Item Diminta vs Disetujui -->
                <div>
                    <h4 class="text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Item Bahan Baku</h4>
                    <div class="border border-gray-100 rounded-xl overflow-hidden">
                        <table class="w-full text-xs text-left">
                            <thead class="bg-gray-50 text-gray-600 font-bold border-b border-gray-100">
                                <tr>
                                    <th class="py-2 px-3">Bahan Baku</th>
                                    <th class="py-2 px-3 text-center">Jumlah Diminta</th>
                                    <th class="py-2 px-3 text-center">Disetujui Admin</th>
                                </tr>
                            </thead>
                            <tbody id="detailItemsTableBody" class="divide-y divide-gray-100">
                                <!-- Dinamis via JS -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Audit Log History -->
                <div>
                    <h4 class="text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Riwayat Proses & Audit Log</h4>
                    <div id="detailHistoriesContainer" class="space-y-2">
                        <!-- Dinamis via JS -->
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-gray-100 flex justify-end" id="detailModalActionFooter">
                <button onclick="closeModalDetail()" class="px-5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-full transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        const bahanBakusData = @json($bahanBakus);

        function openModalRequest() {
            const container = document.getElementById('requestItemsContainer');
            container.innerHTML = '';
            addRequestRow();
            const modal = document.getElementById('modalRequest');
            modal.classList.remove('invisible', 'opacity-0');
            modal.classList.add('visible', 'opacity-100');
        }

        function closeModalRequest() {
            const modal = document.getElementById('modalRequest');
            modal.classList.add('invisible', 'opacity-0');
            modal.classList.remove('visible', 'opacity-100');
        }

        function addRequestRow() {
            const container = document.getElementById('requestItemsContainer');
            const rowId = Date.now() + Math.random().toString(36).substr(2, 4);

            const optionsHtml = bahanBakusData.map(b => {
                let unit = strContainsSaus(b.nama) ? 'gram' : 'pcs';
                return `<option value="${b.id}">${escapeHtml(b.nama)} (${unit})</option>`;
            }).join('');

            const rowHtml = `
                <div class="flex items-center gap-2 bg-gray-50 p-2.5 rounded-xl border border-gray-100" id="row_${rowId}">
                    <select name="items[${rowId}][produk_produksi_id]" class="flex-1 border border-gray-300 rounded-lg px-2.5 py-1.5 text-xs outline-none focus:border-[#E63946]">
                        ${optionsHtml}
                    </select>
                    <input type="number" step="any" min="0.1" name="items[${rowId}][jumlah]" placeholder="Jumlah" required class="w-24 border border-gray-300 rounded-lg px-2 py-1.5 text-center text-xs outline-none focus:border-[#E63946]">
                    <button type="button" onclick="removeRequestRow('${rowId}')" class="w-8 h-8 rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition flex items-center justify-center cursor-pointer shrink-0">
                        <i class="fas fa-trash-alt text-xs"></i>
                    </button>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', rowHtml);
        }

        function removeRequestRow(rowId) {
            const row = document.getElementById(`row_${rowId}`);
            if (row) row.remove();
        }

        function strContainsSaus(str) {
            return str.toLowerCase().includes('saus');
        }

        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        function showDetailModal(req) {
            document.getElementById('detailModalTitle').textContent = `Detail Request #${req.kode_request}`;
            document.getElementById('detailModalSubtitle').textContent = `Dibuat oleh ${req.user?.name ?? 'Admin Cabang'} pada ${new Date(req.created_at).toLocaleString('id-ID')}`;

            const tbody = document.getElementById('detailItemsTableBody');
            tbody.innerHTML = req.details.map(d => {
                const unit = strContainsSaus(d.produk_produksi?.nama ?? '') ? 'gram' : 'pcs';
                return `
                    <tr>
                        <td class="py-2.5 px-3 font-semibold text-gray-800">${escapeHtml(d.produk_produksi?.nama ?? 'Bahan')}</td>
                        <td class="py-2.5 px-3 text-center font-bold text-gray-700">${d.jumlah_diminta} ${unit}</td>
                        <td class="py-2.5 px-3 text-center font-bold text-[#E63946]">${d.jumlah_disetujui} ${unit}</td>
                    </tr>
                `;
            }).join('');

            const historiesContainer = document.getElementById('detailHistoriesContainer');
            if (req.histories && req.histories.length > 0) {
                historiesContainer.innerHTML = req.histories.map(h => `
                    <div class="bg-gray-50 border border-gray-100 rounded-xl p-2.5 text-xs">
                        <div class="flex justify-between items-center font-semibold text-gray-800">
                            <span class="text-[#E63946]"><i class="fas fa-circle text-[8px] mr-1"></i> ${escapeHtml(h.aksi)}</span>
                            <span class="text-gray-400 font-normal text-[11px]">${new Date(h.created_at).toLocaleString('id-ID')}</span>
                        </div>
                        <p class="text-gray-600 mt-1">${escapeHtml(h.keterangan)}</p>
                    </div>
                `).join('');
            } else {
                historiesContainer.innerHTML = '<p class="text-xs text-gray-400">Belum ada catatan aktivitas.</p>';
            }

            const modal = document.getElementById('modalDetail');
            modal.classList.remove('invisible', 'opacity-0');
            modal.classList.add('visible', 'opacity-100');
        }

        function closeModalDetail() {
            const modal = document.getElementById('modalDetail');
            modal.classList.add('invisible', 'opacity-0');
            modal.classList.remove('visible', 'opacity-100');
        }
    </script>
@endsection
