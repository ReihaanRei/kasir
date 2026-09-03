<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Cabang;

class AuthenticationAndAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->cabang = Cabang::create([
            'nama' => 'Cabang Test Authentication',
            'alamat' => 'Jl. Test No. 1'
        ]);

        $this->admin = User::create([
            'name' => 'Admin Test',
            'username' => 'admintest',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'is_aktif' => true,
            'cabang_id' => $this->cabang->id
        ]);

        $this->kasir = User::create([
            'name' => 'Kasir Test',
            'username' => 'kasirtest',
            'password' => bcrypt('password123'),
            'role' => 'kasir',
            'is_aktif' => true,
            'cabang_id' => $this->cabang->id
        ]);

        $this->inactiveUser = User::create([
            'name' => 'Inactive User',
            'username' => 'nonaktif',
            'password' => bcrypt('password123'),
            'role' => 'kasir',
            'is_aktif' => false,
            'cabang_id' => $this->cabang->id
        ]);
    }

    /**
     * TC-01: Login dengan data valid
     * Aspek: Functionality | Sub Karakteristik: Suitability
     * Input: Username dan password benar
     * Output: Pengguna berhasil masuk ke halaman utama sesuai hak akses
     */
    public function test_tc01_login_dengan_data_valid()
    {
        $response = $this->post('/login', [
            'username' => 'admintest',
            'password' => 'password123'
        ]);

        $response->assertRedirect('/admin');
        $this->assertEquals($this->admin->id, session('user_id'));
        $this->assertEquals('admin', session('role'));
    }

    /**
     * TC-02: Login dengan data tidak valid
     * Aspek: Functionality | Sub Karakteristik: Accuracy
     * Input: Username atau password salah
     * Output: Sistem menampilkan pesan kesalahan login
     */
    public function test_tc02_login_dengan_data_tidak_valid()
    {
        $response = $this->post('/login', [
            'username' => 'admintest',
            'password' => 'passwordsalah'
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors(['login' => 'Username atau password salah']);
        $this->assertNull(session('user_id'));
    }

    /**
     * TC-03: Login menggunakan akun yang tidak aktif
     * Aspek: Functionality | Sub Karakteristik: Security
     * Input: Akun berstatus nonaktif (is_aktif = false)
     * Output: Sistem menolak akses pengguna
     */
    public function test_tc03_login_menggunakan_akun_tidak_aktif()
    {
        $response = $this->post('/login', [
            'username' => 'nonaktif',
            'password' => 'password123'
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors(['login' => 'Akun Anda telah dinonaktifkan. Silakan hubungi Administrator.']);
        $this->assertNull(session('user_id'));
    }

    /**
     * TC-04: Mengakses fitur sesuai role pengguna
     * Aspek: Functionality | Sub Karakteristik: Security
     * Input: Akun dengan role kasir mencoba mengakses halaman admin cabang khusus
     * Output: Sistem hanya menampilkan fitur sesuai hak akses pengguna (Menolak / Abort 403)
     */
    public function test_tc04_mengakses_fitur_sesuai_role_pengguna()
    {
        // Login sebagai Kasir
        $sessionData = [
            'user_id' => $this->kasir->id,
            'name' => $this->kasir->name,
            'role' => 'kasir',
            'cabang_id' => $this->cabang->id
        ];

        // Mencoba mengakses halaman khusus Admin Cabang
        $response = $this->withSession($sessionData)->get('/admin-cabang/stok');
        
        $response->assertStatus(403);
    }
}
