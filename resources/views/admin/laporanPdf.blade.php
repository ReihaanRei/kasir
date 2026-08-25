<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekap Penjualan - Ini Jajans</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            font-size: 11px;
            line-height: 1.4;
        }
        .header {
            margin-bottom: 20px;
            border-bottom: 2px solid #E63946;
            padding-bottom: 10px;
        }
        .logo-title {
            float: left;
        }
        .logo-title h1 {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
            color: #E63946;
            text-transform: uppercase;
        }
        .logo-title p {
            margin: 2px 0 0 0;
            font-size: 10px;
            color: #666;
        }
        .meta-info {
            float: right;
            text-align: right;
            font-size: 10px;
            color: #444;
        }
        .meta-info p {
            margin: 2px 0;
        }
        .clear {
            clear: both;
        }
        .section-title {
            font-size: 13px;
            font-weight: bold;
            color: #2D3748;
            margin-top: 20px;
            margin-bottom: 10px;
            border-bottom: 1px solid #E2E8F0;
            padding-bottom: 5px;
        }
        /* Stats Table */
        .stats-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .stats-table td {
            width: 20%;
            padding: 8px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 4px;
            text-align: center;
        }
        .stats-label {
            font-size: 8px;
            color: #64748B;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .stats-value {
            font-size: 12px;
            font-weight: bold;
            color: #0F172A;
        }
        /* Data Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .data-table th {
            background-color: #E63946;
            color: white;
            text-align: left;
            padding: 6px 8px;
            font-weight: bold;
            font-size: 10px;
            border: 1px solid #E63946;
        }
        .data-table td {
            padding: 6px 8px;
            border: 1px solid #E2E8F0;
            vertical-align: top;
        }
        .data-table tr:nth-child(even) {
            background-color: #F8FAFC;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 9999px;
            font-size: 9px;
            font-weight: bold;
            background-color: #E0F2FE;
            color: #0369A1;
        }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
            color: #94A3B8;
            border-top: 1px solid #E2E8F0;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="logo-title">
            <h1>Ini Jajans</h1>
            <p>Homemade Dimsum & Made with Love</p>
        </div>
        <div class="meta-info">
            <p><strong>Laporan Rekapitulasi</strong></p>
            <p>Periode: {{ ucfirst($periode) }} ({{ \Carbon\Carbon::parse($start)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($end)->format('d/m/Y') }})</p>
            <p>Cabang: {{ $namaCabang }}</p>
        </div>
        <div class="clear"></div>
    </div>

    <!-- Ringkasan Statistik -->
    <table class="stats-table">
        <tr>
            <td width="14%">
                <div class="stats-label">Total Penjualan</div>
                <div class="stats-value">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
            </td>
            <td width="14%">
                <div class="stats-label">Total Diskon Promo</div>
                <div class="stats-value" style="color: #059669;">Rp {{ number_format($totalPotonganDiskon ?? 0, 0, ',', '.') }}</div>
            </td>
            <td width="14%">
                <div class="stats-label">Jumlah Transaksi</div>
                <div class="stats-value">{{ $totalTransaksi }}</div>
            </td>
            <td width="14%">
                <div class="stats-label">Rata-rata / TRX</div>
                <div class="stats-value">Rp {{ number_format($rataTransaksi, 0, ',', '.') }}</div>
            </td>
            <td width="14%">
                <div class="stats-label">Total Item Terjual</div>
                <div class="stats-value">{{ $totalItemTerjual }}</div>
            </td>
            <td width="15%">
                <div class="stats-label">Produk Terlaris</div>
                <div class="stats-value" style="font-size: 8px;">{{ $namaProdukTerlaris }}</div>
            </td>
            <td width="15%">
                <div class="stats-label">Bahan Terbanyak</div>
                <div class="stats-value" style="font-size: 8px; color: #DC2626;">{{ $bahanTerkonsumsiTerbanyak ?? '-' }}</div>
            </td>
        </tr>
    </table>

    <!-- Ringkasan Metode Pembayaran -->
    <table class="stats-table" style="margin-top: -10px;">
        <tr>
            <td width="33%">
                <div class="stats-label">Pendapatan Tunai</div>
                <div class="stats-value" style="color: #047857;">Rp {{ number_format($totalTunaiPenjualan ?? 0, 0, ',', '.') }} <span style="font-size: 8px; color: #4b5563;">({{ $totalTunaiTransaksi ?? 0 }} TRX)</span></div>
            </td>
            <td width="33%">
                <div class="stats-label">Pendapatan QRIS</div>
                <div class="stats-value" style="color: #1d4ed8;">Rp {{ number_format($totalQrisPenjualan ?? 0, 0, ',', '.') }} <span style="font-size: 8px; color: #4b5563;">({{ $totalQrisTransaksi ?? 0 }} TRX)</span></div>
            </td>
            <td width="34%">
                <div class="stats-label">Total Pendapatan Keseluruhan</div>
                <div class="stats-value" style="color: #b91c1c;">Rp {{ number_format($totalPenjualan, 0, ',', '.') }} <span style="font-size: 8px; color: #4b5563;">({{ $totalTransaksi }} TRX)</span></div>
            </td>
        </tr>
    </table>

    <!-- Laporan Penjualan (Menu) -->
    <div class="section-title">Laporan Rincian Penjualan (Menu)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="10%">ID TRX</th>
                <th width="14%">Waktu</th>
                <th width="10%">Kasir</th>
                <th width="12%">Cabang</th>
                <th width="10%">Metode</th>
                <th width="24%">Item & Diskon Promo</th>
                <th width="10%" class="text-right">Subtotal</th>
                <th width="10%" class="text-right">Total Akhir</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksis as $t)
                <tr>
                    <td style="font-weight: bold; color: #1E293B;">{{ $t['id'] }}</td>
                    <td>{{ $t['tanggal'] }}</td>
                    <td>{{ $t['kasir'] }}</td>
                    <td>{{ $t['cabang'] }}</td>
                    <td>
                        @if(($t['metode_pembayaran'] ?? 'TUNAI') === 'QRIS')
                            <span style="color: #1d4ed8; font-weight: bold;">QRIS</span>
                        @else
                            <span style="color: #047857; font-weight: bold;">TUNAI</span>
                        @endif
                    </td>
                    <td style="font-size: 9px; color: #475569;">{{ $t['items'] }}</td>
                    <td class="text-right" style="font-size: 9px; color: #64748B;">
                        @if(($t['total_diskon'] ?? 0) > 0)
                            <span style="text-decoration: line-through;">Rp {{ number_format($t['total_kotor'], 0, ',', '.') }}</span><br>
                            <span style="color: #059669; font-size: 8px;">-Rp {{ number_format($t['total_diskon'], 0, ',', '.') }}</span>
                        @else
                            Rp {{ number_format($t['total'], 0, ',', '.') }}
                        @endif
                    </td>
                    <td class="text-right" style="font-weight: bold; color: #E63946;">Rp {{ number_format($t['total'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="color: #94A3B8; padding: 15px;">Belum ada data penjualan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Laporan Penggunaan Bahan Baku (Produk Produksi) -->
    <div class="section-title">Laporan Penggunaan Bahan Baku (Produk Produksi)</div>
    <table class="data-table" style="width: 60%; margin-left: 0;">
        <thead>
            <tr>
                <th width="10%">No</th>
                <th width="30%">Kategori</th>
                <th width="40%">Nama Bahan Baku</th>
                <th width="20%" class="text-right">Total Terpakai</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporanKomposisi as $index => $k)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        <span class="badge">{{ $k['kategori'] }}</span>
                    </td>
                    <td style="font-weight: bold; color: #1E293B;">{{ $k['nama'] }}</td>
                    <td class="text-right" style="font-weight: bold; color: #DC2626;">{{ number_format($k['total_pcs'], 0, ',', '.') }} pcs</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center" style="color: #94A3B8; padding: 15px;">Belum ada data penggunaan bahan baku pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Laporan Rekapitulasi Penjualan & Penggunaan Bahan Baku "Ini Jajans" — Dicetak otomatis pada: {{ now()->format('d-m-Y H:i:s') }}
    </div>

</body>
</html>
