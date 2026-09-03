<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Cabang;
use App\Models\Kategori;
use App\Models\ProdukProduksi;
use App\Models\Stok;

class StokManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Utama',
            'username' => 'adminstok',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'is_aktif' => true
        ]);

        $this->cabang = Cabang::create([
            'nama' => 'Cabang Test Stok',
            'alamat' => 'Jl. Stok No. 1'
        ]);

        $this->kategori = Kategori::create([
            'nama' => 'Dimsum Series'
        ]);

        $this->produkProduksi = ProdukProduksi::create([
            'nama' => 'Dimsum Ayam Stok Test (pcs)',
            'kategori_id' => $this->kategori->id
        ]);

        $this->stok = Stok::create([
            'produk_produksi_id' => $this->produkProduksi->id,
            'cabang_id' => $this->cabang->id,
            'stok' => 50
        ]);
    }

    /**
     * TC-17: Menambah stok barang/bahan
     * Aspek: Functionality | Sub Karakteristik: Accuracy
     * Input: Barang dan jumlah stok penambahan (target stok 70)
     * Output: Jumlah stok berhasil bertambah
     */
    public function test_tc17_menambah_stok_barang()
    {
        $sessionData = [
            'user_id' => $this->admin->id,
            'name' => $this->admin->name,
            'role' => 'admin'
        ];

        $payload = [
            'produk_produksi_id' => $this->produkProduksi->id,
            'cabang_id' => $this->cabang->id,
            'jenis_aksi' => 'masuk',
            'stok' => 70,
            'keterangan' => 'Penambahan Pasokan Injeksi'
        ];

        $response = $this->withSession($sessionData)->post('/adminKelolaStok/store', $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        
        $this->assertDatabaseHas('stoks', [
            'id' => $this->stok->id,
            'stok' => 70
        ]);
    }

    /**
     * TC-18: Mengurangi stok barang/bahan
     * Aspek: Functionality | Sub Karakteristik: Accuracy
     * Input: Barang dan jumlah pengurangan (target stok 35)
     * Output: Jumlah stok berhasil berkurang
     */
    public function test_tc18_mengurangi_stok_barang()
    {
        $sessionData = [
            'user_id' => $this->admin->id,
            'name' => $this->admin->name,
            'role' => 'admin'
        ];

        $payload = [
            'produk_produksi_id' => $this->produkProduksi->id,
            'cabang_id' => $this->cabang->id,
            'jenis_aksi' => 'keluar',
            'stok' => 35,
            'keterangan' => 'Pengurangan Kerusakan Bahan'
        ];

        $response = $this->withSession($sessionData)->post('/adminKelolaStok/store', $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('stoks', [
            'id' => $this->stok->id,
            'stok' => 35
        ]);
    }

    /**
     * TC-19: Menyesuaikan jumlah stok
     * Aspek: Functionality | Sub Karakteristik: Accuracy
     * Input: Data penyesuaian stok (target stok 100)
     * Output: Jumlah stok diperbarui sesuai input
     */
    public function test_tc19_menyesuaikan_jumlah_stok()
    {
        $sessionData = [
            'user_id' => $this->admin->id,
            'name' => $this->admin->name,
            'role' => 'admin'
        ];

        $payload = [
            'produk_produksi_id' => $this->produkProduksi->id,
            'cabang_id' => $this->cabang->id,
            'jenis_aksi' => 'penyesuaian',
            'stok' => 100,
            'keterangan' => 'Stock Opname Fisik Akhir Bulan'
        ];

        $response = $this->withSession($sessionData)->post('/adminKelolaStok/store', $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('stoks', [
            'id' => $this->stok->id,
            'stok' => 100
        ]);
    }
}
