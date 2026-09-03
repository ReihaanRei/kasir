<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\ProdukProduksi;

class BarangManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Utama',
            'username' => 'adminbarang',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'is_aktif' => true
        ]);

        $this->kategori = Kategori::create([
            'nama' => 'Dimsum Series'
        ]);

        $this->produkProduksi = ProdukProduksi::create([
            'nama' => 'Dimsum Ayam Test (pcs)',
            'kategori_id' => $this->kategori->id
        ]);
    }

    /**
     * TC-11: Menambah data barang
     * Aspek: Functionality | Sub Karakteristik: Suitability
     * Input: Data barang lengkap
     * Output: Data barang berhasil disimpan
     */
    public function test_tc11_menambah_data_barang()
    {
        $sessionData = [
            'user_id' => $this->admin->id,
            'name' => $this->admin->name,
            'role' => 'admin'
        ];

        $payload = [
            'nama' => 'Dimsum Mentai Paket isi 6',
            'harga' => 24000,
            'kategori_id' => $this->kategori->id,
            'tipe_menu' => 'standar',
            'resep' => [
                $this->produkProduksi->id => 6
            ]
        ];

        $response = $this->withSession($sessionData)->post('/adminKelolaBarang/store', $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Barang berhasil ditambahkan');
        $this->assertDatabaseHas('barangs', [
            'nama' => 'Dimsum Mentai Paket isi 6',
            'harga' => 24000,
            'kategori_id' => $this->kategori->id
        ]);
    }

    /**
     * TC-12: Mengubah data barang
     * Aspek: Functionality | Sub Karakteristik: Accuracy
     * Input: Data barang yang diperbarui
     * Output: Data barang berhasil diperbarui
     */
    public function test_tc12_mengubah_data_barang()
    {
        $barang = Barang::create([
            'nama' => 'Dimsum Mentai Paket Lama',
            'harga' => 20000,
            'kategori_id' => $this->kategori->id,
            'is_mix' => false
        ]);

        $sessionData = [
            'user_id' => $this->admin->id,
            'name' => $this->admin->name,
            'role' => 'admin'
        ];

        $updatePayload = [
            'id' => $barang->id,
            'nama' => 'Dimsum Mentai Paket Super 8',
            'harga' => 32000,
            'kategori_id' => $this->kategori->id,
            'tipe_menu' => 'standar',
            'resep' => [
                $this->produkProduksi->id => 8
            ]
        ];

        $response = $this->withSession($sessionData)->post('/adminKelolaBarang/update', $updatePayload);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Barang berhasil diupdate');
        $this->assertDatabaseHas('barangs', [
            'id' => $barang->id,
            'nama' => 'Dimsum Mentai Paket Super 8',
            'harga' => 32000
        ]);
    }

    /**
     * TC-13: Menghapus data barang
     * Aspek: Functionality | Sub Karakteristik: Accuracy
     * Input: Pilih data barang
     * Output: Data barang berhasil dihapus
     */
    public function test_tc13_menghapus_data_barang()
    {
        $barang = Barang::create([
            'nama' => 'Barang Hapus Test',
            'harga' => 15000,
            'kategori_id' => $this->kategori->id,
            'is_mix' => false
        ]);

        $sessionData = [
            'user_id' => $this->admin->id,
            'name' => $this->admin->name,
            'role' => 'admin'
        ];

        $response = $this->withSession($sessionData)->post('/adminKelolaBarang/delete/' . $barang->id);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Barang berhasil dihapus');
        $this->assertDatabaseMissing('barangs', [
            'id' => $barang->id
        ]);
    }
}
