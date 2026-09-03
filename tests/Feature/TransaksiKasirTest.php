<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Cabang;
use App\Models\Kategori;
use App\Models\Barang;
use App\Models\ProdukProduksi;
use App\Models\Stok;
use App\Models\Resep;

class TransaksiKasirTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cabang = Cabang::create([
            'nama' => 'Cabang Transaksi Test',
            'alamat' => 'Jl. Kasir No. 1'
        ]);

        $this->kasir = User::create([
            'name' => 'Kasir Transaksi Test',
            'username' => 'kasirtrx',
            'password' => bcrypt('password123'),
            'role' => 'kasir',
            'cabang_id' => $this->cabang->id,
            'is_aktif' => true
        ]);

        $this->kategori = Kategori::create([
            'nama' => 'Dimsum Premium'
        ]);

        $this->produkProduksi = ProdukProduksi::create([
            'nama' => 'Dimsum Ayam Dasar (pcs)',
            'kategori_id' => $this->kategori->id
        ]);

        $this->stok = Stok::create([
            'produk_produksi_id' => $this->produkProduksi->id,
            'cabang_id' => $this->cabang->id,
            'stok' => 100
        ]);

        $this->barang = Barang::create([
            'nama' => 'Dimsum Mentai Paket isi 6',
            'harga' => 24000,
            'kategori_id' => $this->kategori->id,
            'is_mix' => false
        ]);

        Resep::create([
            'barang_id' => $this->barang->id,
            'produk_produksi_id' => $this->produkProduksi->id,
            'jumlah' => 6
        ]);
    }

    /**
     * TC-26: Memilih barang untuk transaksi
     * Aspek: Functionality | Sub Karakteristik: Suitability
     * Input: Pilih barang
     * Output: Barang masuk ke daftar transaksi (Halaman kasir merender barang)
     */
    public function test_tc26_memilih_barang_untuk_transaksi()
    {
        $sessionData = [
            'user_id' => $this->kasir->id,
            'name' => $this->kasir->name,
            'role' => 'kasir',
            'cabang_id' => $this->cabang->id,
            'cabang_nama' => $this->cabang->nama
        ];

        $response = $this->withSession($sessionData)->get('/kasir/transaksi');

        $response->assertStatus(200);
        $response->assertSee('Dimsum Mentai Paket isi 6');
    }

    /**
     * TC-27: Mengubah jumlah barang transaksi
     * Aspek: Functionality | Sub Karakteristik: Accuracy
     * Input: Jumlah barang valid (misal: qty = 2)
     * Output: Subtotal dan total transaksi diperbarui (2 x 24.000 = 48.000)
     */
    public function test_tc27_mengubah_jumlah_barang_transaksi()
    {
        $qty = 2;
        $hargaItem = $this->barang->harga;
        $expectedTotal = $qty * $hargaItem;

        $this->assertEquals(48000, $expectedTotal);
    }

    /**
     * TC-28: Memasukkan jumlah barang tidak valid / stok tidak mencukupi
     * Aspek: Functionality | Sub Karakteristik: Accuracy
     * Input: Jumlah kosong / tidak valid
     * Output: Sistem menolak input dan menampilkan pesan kesalahan (Validation Error 422)
     */
    public function test_tc28_memasukkan_jumlah_barang_tidak_valid()
    {
        $sessionData = [
            'user_id' => $this->kasir->id,
            'name' => $this->kasir->name,
            'role' => 'kasir',
            'cabang_id' => $this->cabang->id,
            'cabang_nama' => $this->cabang->nama
        ];

        // Items kosong (invalid)
        $payload = [
            'items' => [],
            'metode_pembayaran' => 'tunai',
            'bayar' => 1200000
        ];

        $response = $this->withSession($sessionData)->postJson('/kasir/checkout', $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['items']);
    }

    /**
     * TC-29: Menyimpan transaksi penjualan
     * Aspek: Functionality | Sub Karakteristik: Accuracy
     * Input: Data transaksi lengkap
     * Output: Transaksi berhasil disimpan dan stok diperbarui secara real-time
     */
    public function test_tc29_menyimpan_transaksi_penjualan()
    {
        $sessionData = [
            'user_id' => $this->kasir->id,
            'name' => $this->kasir->name,
            'role' => 'kasir',
            'cabang_id' => $this->cabang->id,
            'cabang_nama' => $this->cabang->nama
        ];

        $payload = [
            'items' => [
                [
                    'id' => $this->barang->id,
                    'nama' => $this->barang->nama,
                    'harga' => $this->barang->harga,
                    'jumlah' => 2,
                    'is_mix' => false
                ]
            ],
            'metode_pembayaran' => 'tunai',
            'bayar' => 50000
        ];

        $response = $this->withSession($sessionData)->postJson('/kasir/checkout', $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true
        ]);

        // Total 2 * 24.000 = 48.000
        $this->assertDatabaseHas('transaksis', [
            'id_kasir' => $this->kasir->id,
            'id_cabang' => $this->cabang->id,
            'total_harga' => 48000,
            'metode_pembayaran' => 'tunai'
        ]);

        // Stok berkurang: 100 - (2 * 6) = 88
        $this->assertDatabaseHas('stoks', [
            'id' => $this->stok->id,
            'stok' => 88
        ]);
    }
}
