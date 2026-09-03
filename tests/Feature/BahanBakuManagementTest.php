<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Kategori;
use App\Models\ProdukProduksi;

class BahanBakuManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Utama',
            'username' => 'adminbahan',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'is_aktif' => true
        ]);

        $this->kategori = Kategori::create([
            'nama' => 'Bahan Mentah Series'
        ]);
    }

    /**
     * TC-14: Menambah data bahan baku
     * Aspek: Functionality | Sub Karakteristik: Suitability
     * Input: Data bahan baku lengkap
     * Output: Data bahan baku berhasil disimpan
     */
    public function test_tc14_menambah_data_bahan_baku()
    {
        $sessionData = [
            'user_id' => $this->admin->id,
            'name' => $this->admin->name,
            'role' => 'admin'
        ];

        $payload = [
            'nama' => 'Gyoza Udang (pcs)',
            'kategori_id' => $this->kategori->id
        ];

        $response = $this->withSession($sessionData)->post('/adminKelolaBahan/store', $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Bahan baku berhasil ditambahkan');
        $this->assertDatabaseHas('produk_produksis', [
            'nama' => 'Gyoza Udang (pcs)',
            'kategori_id' => $this->kategori->id
        ]);
    }

    /**
     * TC-15: Mengubah data bahan baku
     * Aspek: Functionality | Sub Karakteristik: Accuracy
     * Input: Data bahan baku yang diperbarui
     * Output: Data bahan baku berhasil diperbarui
     */
    public function test_tc15_mengubah_data_bahan_baku()
    {
        $produk = ProdukProduksi::create([
            'nama' => 'Bahan Baku Lama',
            'kategori_id' => $this->kategori->id
        ]);

        $sessionData = [
            'user_id' => $this->admin->id,
            'name' => $this->admin->name,
            'role' => 'admin'
        ];

        $updatePayload = [
            'id' => $produk->id,
            'nama' => 'Bahan Baku Terbaru Diperbarui',
            'kategori_id' => $this->kategori->id
        ];

        $response = $this->withSession($sessionData)->post('/adminKelolaBahan/update', $updatePayload);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Bahan baku berhasil diupdate');
        $this->assertDatabaseHas('produk_produksis', [
            'id' => $produk->id,
            'nama' => 'Bahan Baku Terbaru Diperbarui'
        ]);
    }

    /**
     * TC-16: Menghapus data bahan baku
     * Aspek: Functionality | Sub Karakteristik: Accuracy
     * Input: Pilih data bahan baku
     * Output: Data bahan baku berhasil dihapus
     */
    public function test_tc16_menghapus_data_bahan_baku()
    {
        $produk = ProdukProduksi::create([
            'nama' => 'Bahan Baku Hapus Test',
            'kategori_id' => $this->kategori->id
        ]);

        $sessionData = [
            'user_id' => $this->admin->id,
            'name' => $this->admin->name,
            'role' => 'admin'
        ];

        $response = $this->withSession($sessionData)->post('/adminKelolaBahan/delete/' . $produk->id);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Bahan baku berhasil dihapus');
        $this->assertDatabaseMissing('produk_produksis', [
            'id' => $produk->id
        ]);
    }
}
