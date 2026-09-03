<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Cabang;

class CabangManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Utama',
            'username' => 'admincabangmgr',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'is_aktif' => true
        ]);
    }

    /**
     * TC-08: Menambah data cabang
     * Aspek: Functionality | Sub Karakteristik: Suitability
     * Input: Data cabang lengkap
     * Output: Data cabang berhasil disimpan
     */
    public function test_tc08_menambah_data_cabang()
    {
        $sessionData = [
            'user_id' => $this->admin->id,
            'name' => $this->admin->name,
            'role' => 'admin'
        ];

        $payload = [
            'nama' => 'Cabang Surabaya Premier',
            'alamat' => 'Jl. Tunjungan No. 10'
        ];

        $response = $this->withSession($sessionData)->post('/adminKelolaCabang/store', $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Cabang berhasil ditambahkan');
        $this->assertDatabaseHas('cabangs', [
            'nama' => 'Cabang Surabaya Premier',
            'alamat' => 'Jl. Tunjungan No. 10'
        ]);
    }

    /**
     * TC-09: Mengubah data cabang
     * Aspek: Functionality | Sub Karakteristik: Accuracy
     * Input: Data cabang yang diperbarui
     * Output: Data cabang berhasil diperbarui
     */
    public function test_tc09_mengubah_data_cabang()
    {
        $cabang = Cabang::create([
            'nama' => 'Cabang Lama',
            'alamat' => 'Alamat Lama'
        ]);

        $sessionData = [
            'user_id' => $this->admin->id,
            'name' => $this->admin->name,
            'role' => 'admin'
        ];

        $updatePayload = [
            'id' => $cabang->id,
            'nama' => 'Cabang Bandung Dipatiukur',
            'alamat' => 'Jl. Dipatiukur No. 88'
        ];

        $response = $this->withSession($sessionData)->post('/adminKelolaCabang/update', $updatePayload);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Cabang berhasil diupdate');
        $this->assertDatabaseHas('cabangs', [
            'id' => $cabang->id,
            'nama' => 'Cabang Bandung Dipatiukur',
            'alamat' => 'Jl. Dipatiukur No. 88'
        ]);
    }

    /**
     * TC-10: Menghapus data cabang
     * Aspek: Functionality | Sub Karakteristik: Accuracy
     * Input: Pilih data cabang
     * Output: Data cabang berhasil dihapus
     */
    public function test_tc10_menghapus_data_cabang()
    {
        $cabang = Cabang::create([
            'nama' => 'Cabang Hapus Test',
            'alamat' => 'Jl. Hapus No. 99'
        ]);

        $sessionData = [
            'user_id' => $this->admin->id,
            'name' => $this->admin->name,
            'role' => 'admin'
        ];

        $response = $this->withSession($sessionData)->post('/adminKelolaCabang/delete/' . $cabang->id);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Cabang berhasil dihapus');
        $this->assertDatabaseMissing('cabangs', [
            'id' => $cabang->id
        ]);
    }
}
