<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Cabang;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cabang = Cabang::create([
            'nama' => 'Cabang Test User Management',
            'alamat' => 'Jl. Pengguna No. 5'
        ]);

        $this->admin = User::create([
            'name' => 'Admin Utama Test',
            'username' => 'adminuser',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'is_aktif' => true,
            'cabang_id' => $this->cabang->id
        ]);
    }

    /**
     * TC-05: Menambah data pengguna
     * Aspek: Functionality | Sub Karakteristik: Suitability
     * Input: Data pengguna lengkap
     * Output: Data pengguna berhasil disimpan
     */
    public function test_tc05_menambah_data_pengguna()
    {
        $sessionData = [
            'user_id' => $this->admin->id,
            'name' => $this->admin->name,
            'role' => 'admin'
        ];

        $payload = [
            'name' => 'Budi Pegawai',
            'username' => 'budikasir',
            'password' => 'password123',
            'role' => 'kasir',
            'cabang_id' => $this->cabang->id,
            'is_aktif' => 1
        ];

        $response = $this->withSession($sessionData)->post('/adminKelolaPengguna/store', $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Pengguna berhasil ditambahkan');
        $this->assertDatabaseHas('users', [
            'username' => 'budikasir',
            'role' => 'kasir',
            'name' => 'Budi Pegawai'
        ]);
    }

    /**
     * TC-06: Mengubah data pengguna
     * Aspek: Functionality | Sub Karakteristik: Accuracy
     * Input: Data pengguna yang diperbarui
     * Output: Data pengguna berhasil diperbarui
     */
    public function test_tc06_mengubah_data_pengguna()
    {
        $targetUser = User::create([
            'name' => 'User Lama',
            'username' => 'userlama',
            'password' => bcrypt('password123'),
            'role' => 'kasir',
            'is_aktif' => true,
            'cabang_id' => $this->cabang->id
        ]);

        $sessionData = [
            'user_id' => $this->admin->id,
            'name' => $this->admin->name,
            'role' => 'admin'
        ];

        $updatePayload = [
            'id' => $targetUser->id,
            'name' => 'User Baru Diperbarui',
            'username' => 'userbaru',
            'role' => 'admin_cabang',
            'cabang_id' => $this->cabang->id,
            'is_aktif' => 1
        ];

        $response = $this->withSession($sessionData)->post('/adminKelolaPengguna/update', $updatePayload);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Pengguna berhasil diupdate');
        $this->assertDatabaseHas('users', [
            'id' => $targetUser->id,
            'name' => 'User Baru Diperbarui',
            'username' => 'userbaru',
            'role' => 'admin_cabang'
        ]);
    }

    /**
     * TC-07: Mengubah status pengguna
     * Aspek: Functionality | Sub Karakteristik: Security
     * Input: Status aktif atau nonaktif
     * Output: Status pengguna berhasil diperbarui
     */
    public function test_tc07_mengubah_status_pengguna()
    {
        $targetUser = User::create([
            'name' => 'User Nonaktif Test',
            'username' => 'usernonaktif',
            'password' => bcrypt('password123'),
            'role' => 'kasir',
            'is_aktif' => true,
            'cabang_id' => $this->cabang->id
        ]);

        $sessionData = [
            'user_id' => $this->admin->id,
            'name' => $this->admin->name,
            'role' => 'admin'
        ];

        $response = $this->withSession($sessionData)->post('/adminKelolaPengguna/toggle-status/' . $targetUser->id);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('users', [
            'id' => $targetUser->id,
            'is_aktif' => 0
        ]);
    }
}
