<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Promo;
use Carbon\Carbon;

class PromoManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Utama',
            'username' => 'adminpromo',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'is_aktif' => true
        ]);

        $this->kategori = Kategori::create([
            'nama' => 'Dimsum Promo Series'
        ]);

        $this->barang = Barang::create([
            'nama' => 'Dimsum Original Paket 6',
            'harga' => 20000,
            'kategori_id' => $this->kategori->id,
            'is_mix' => false
        ]);
    }

    /**
     * TC-20: Menambah data promo
     * Aspek: Functionality | Sub Karakteristik: Suitability
     * Input: Data promo lengkap
     * Output: Data promo berhasil disimpan
     */
    public function test_tc20_menambah_data_promo()
    {
        $sessionData = [
            'user_id' => $this->admin->id,
            'name' => $this->admin->name,
            'role' => 'admin'
        ];

        $payload = [
            'nama_promo' => 'Promo Diskon Merdeka 10%',
            'deskripsi' => 'Diskon 10% untuk Paket 6',
            'barang_id' => $this->barang->id,
            'tipe_diskon' => 'persen',
            'nilai_diskon' => 10,
            'min_qty' => 1,
            'tanggal_mulai' => Carbon::today()->format('Y-m-d'),
            'tanggal_selesai' => Carbon::today()->addDays(7)->format('Y-m-d'),
            'is_aktif' => 1
        ];

        $response = $this->withSession($sessionData)->post('/adminKelolaPromo/store', $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Promo berhasil ditambahkan.');
        $this->assertDatabaseHas('promos', [
            'nama_promo' => 'Promo Diskon Merdeka 10%',
            'barang_id' => $this->barang->id,
            'tipe_diskon' => 'persen',
            'nilai_diskon' => 10
        ]);
    }

    /**
     * TC-21: Mengubah data promo
     * Aspek: Functionality | Sub Karakteristik: Accuracy
     * Input: Data promo yang diperbarui
     * Output: Data promo berhasil diperbarui
     */
    public function test_tc21_mengubah_data_promo()
    {
        $promo = Promo::create([
            'nama_promo' => 'Promo Lama',
            'barang_id' => $this->barang->id,
            'tipe_diskon' => 'nominal',
            'nilai_diskon' => 2000,
            'min_qty' => 1,
            'tanggal_mulai' => Carbon::today()->format('Y-m-d'),
            'tanggal_selesai' => Carbon::today()->addDays(5)->format('Y-m-d'),
            'is_aktif' => true
        ]);

        $sessionData = [
            'user_id' => $this->admin->id,
            'name' => $this->admin->name,
            'role' => 'admin'
        ];

        $updatePayload = [
            'id' => $promo->id,
            'nama_promo' => 'Promo Diperbarui Rp 5.000',
            'deskripsi' => 'Diskon Rp 5.000',
            'barang_id' => $this->barang->id,
            'tipe_diskon' => 'nominal',
            'nilai_diskon' => 5000,
            'min_qty' => 1,
            'tanggal_mulai' => Carbon::today()->format('Y-m-d'),
            'tanggal_selesai' => Carbon::today()->addDays(10)->format('Y-m-d'),
            'is_aktif' => 1
        ];

        $response = $this->withSession($sessionData)->post('/adminKelolaPromo/update', $updatePayload);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Promo berhasil diupdate.');
        $this->assertDatabaseHas('promos', [
            'id' => $promo->id,
            'nama_promo' => 'Promo Diperbarui Rp 5.000',
            'nilai_diskon' => 5000
        ]);
    }

    /**
     * TC-22: Menghapus data promo
     * Aspek: Functionality | Sub Karakteristik: Accuracy
     * Input: Pilih data promo
     * Output: Data promo berhasil dihapus
     */
    public function test_tc22_menghapus_data_promo()
    {
        $promo = Promo::create([
            'nama_promo' => 'Promo Hapus Test',
            'barang_id' => $this->barang->id,
            'tipe_diskon' => 'persen',
            'nilai_diskon' => 5,
            'min_qty' => 1,
            'tanggal_mulai' => Carbon::today()->format('Y-m-d'),
            'tanggal_selesai' => Carbon::today()->addDays(5)->format('Y-m-d'),
            'is_aktif' => true
        ]);

        $sessionData = [
            'user_id' => $this->admin->id,
            'name' => $this->admin->name,
            'role' => 'admin'
        ];

        $response = $this->withSession($sessionData)->post('/adminKelolaPromo/delete/' . $promo->id);

        $response->assertRedirect();
        $response->assertSessionHas('success', "Promo '" . $promo->nama_promo . "' berhasil dihapus.");
        $this->assertDatabaseMissing('promos', [
            'id' => $promo->id
        ]);
    }
}
