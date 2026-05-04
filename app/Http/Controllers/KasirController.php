<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Barang;
use App\Models\Cabang;
use App\Models\User;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Stok;
use App\Models\StokHistory;

class KasirController extends Controller
{
    public function transaksi()
    {
        // ambil cabang dari session
        $cabangId = session('cabang_id');

        // ambil semua barang
        $barangs = Barang::with('kategori')->get();

        // ambil stok berdasarkan cabang kasir
        $stoks = Stok::where('cabang_id', $cabangId)->get()->keyBy('barang_id');

        return view('transaksiPenjualan', compact('barangs', 'stoks'));
    }

    public function checkout(Request $request)
    {
        // ======================
        // VALIDASI
        // ======================
        $request->validate([
            'items' => 'required|array',
        ]);

        DB::beginTransaction();

        try {
            $userId = session('user_id');
            $cabangId = session('cabang_id');

            // ======================
            // VALIDASI SESSION
            // ======================
            if (!$userId || !$cabangId) {
                throw new \Exception('Session tidak ditemukan, silakan login ulang');
            }

            // ======================
            // BUAT TRANSAKSI
            // ======================
            $transaksi = Transaksi::create([
                'tanggal_transaksi' => now(),
                'id_kasir' => $userId,
                'id_cabang' => $cabangId,
                'total_harga' => 0,
            ]);

            $total = 0;

            // ======================
            // LOOP ITEM
            // ======================
            foreach ($request->items as $item) {
                // ======================
                // AMBIL STOK (LOCK)
                // ======================
                $stok = Stok::where('barang_id', $item['id'])->where('cabang_id', $cabangId)->lockForUpdate()->first();

                if (!$stok) {
                    throw new \Exception("Stok {$item['nama']} belum di set untuk cabang ini");
                }

                // ======================
                // VALIDASI STOK
                // ======================
                if ($stok->stok < $item['jumlah']) {
                    throw new \Exception("Stok {$item['nama']} tidak cukup");
                }

                // ======================
                // SIMPAN DETAIL TRANSAKSI
                // ======================
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'barang_id' => $item['id'],
                    'jumlah' => $item['jumlah'],
                    'subtotal' => $item['jumlah'] * $item['harga'],
                ]);

                // ======================
                // UPDATE STOK + HISTORY
                // ======================
                $stokSebelum = $stok->stok;

                $stok->stok -= $item['jumlah'];
                $stok->save();

                StokHistory::create([
                    'barang_id' => $item['id'],
                    'cabang_id' => $cabangId,
                    'user_id' => $userId,
                    'aksi' => 'keluar',
                    'jumlah' => $item['jumlah'],
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stok->stok,
                ]);

                // ======================
                // HITUNG TOTAL
                // ======================
                $total += $item['jumlah'] * $item['harga'];
            }

            // ======================
            // UPDATE TOTAL TRANSAKSI
            // ======================
            $transaksi->update([
                'total_harga' => $total,
            ]);

            DB::commit();

            // ======================
            // RETURN DATA (UNTUK STRUK)
            // ======================
            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil',

                'kode_transaksi' => 'TRX-' . str_pad($transaksi->id, 5, '0', STR_PAD_LEFT),
                'kasir' => User::find($userId)->name ?? 'Kasir',
                'cabang' => Cabang::find($cabangId)->nama ?? 'Cabang',
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json(
                [
                    'success' => false,
                    'message' => $e->getMessage(),
                ],
                500,
            );
        }
    }
}
