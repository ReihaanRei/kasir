<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Cabang;

class LaporanPenjualanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cabang = Cabang::create([
            'nama' => 'Cabang Laporan Test',
            'alamat' => 'Jl. Laporan No. 1'
        ]);

        $this->admin = User::create([
            'name' => 'Admin Laporan',
            'username' => 'adminlap',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'is_aktif' => true
        ]);

        $this->owner = User::create([
            'name' => 'Owner Laporan',
            'username' => 'ownerlap',
            'password' => bcrypt('password123'),
            'role' => 'owner',
            'is_aktif' => true
        ]);
    }

    /**
     * TC-30: Menampilkan dan mengunduh laporan penjualan
     * Aspek: Functionality | Sub Karakteristik: Suitability
     * Input: Periode dan format laporan (Tampilan Web, CSV, & PDF)
     * Output: Laporan ditampilkan sesuai periode dan file berhasil dihasilkan
     */
    public function test_tc30_menampilkan_dan_mengunduh_laporan_penjualan()
    {
        $sessionAdmin = [
            'user_id' => $this->admin->id,
            'name' => $this->admin->name,
            'role' => 'admin'
        ];

        // 1. Menampilkan Laporan Penjualan (HTML View)
        $responseView = $this->withSession($sessionAdmin)->get('/adminLaporanPenjualan?periode=minggu');
        $responseView->assertStatus(200);
        $responseView->assertSee('Laporan Penjualan');

        // 2. Mengunduh Laporan Format CSV
        $responseCsv = $this->withSession($sessionAdmin)->get('/admin/laporan/export?periode=minggu');
        $responseCsv->assertStatus(200);
        $this->assertTrue(str_contains($responseCsv->headers->get('content-type'), 'text/csv'));

        // 3. Mengunduh Laporan Format PDF
        $responsePdf = $this->withSession($sessionAdmin)->get('/admin/laporan/export-pdf?periode=minggu');
        $responsePdf->assertStatus(200);
        $this->assertTrue(str_contains($responsePdf->headers->get('content-disposition'), 'laporan_'));
    }
}
