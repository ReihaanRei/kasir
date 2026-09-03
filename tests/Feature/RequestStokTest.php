<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Cabang;
use App\Models\Kategori;
use App\Models\ProdukProduksi;
use App\Models\RequestStok;
use App\Models\RequestStokDetail;

class RequestStokTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cabang = Cabang::create([
            'nama' => 'Cabang Request Test',
            'alamat' => 'Jl. Restok No. 10'
        ]);

        $this->adminCabang = User::create([
            'name' => 'Admin Cabang Test',
            'username' => 'ac_request_test',
            'password' => bcrypt('password123'),
            'role' => 'admin_cabang',
            'cabang_id' => $this->cabang->id,
            'is_aktif' => true
        ]);

        $this->adminUtama = User::create([
            'name' => 'Admin Utama',
            'username' => 'admin_utama_request',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'is_aktif' => true
        ]);

        $this->kategori = Kategori::create([
            'nama' => 'Bahan Restok'
        ]);

        $this->produkProduksi = ProdukProduksi::create([
            'nama' => 'Dimsum Ayam Restok (pcs)',
            'kategori_id' => $this->kategori->id
        ]);
    }

    /**
     * TC-23: Membuat permintaan stok
     * Aspek: Functionality | Sub Karakteristik: Suitability
     * Input: Bahan baku dan jumlah
     * Output: Permintaan stok berhasil dibuat
     */
    public function test_tc23_membuat_permintaan_stok()
    {
        $sessionData = [
            'user_id' => $this->adminCabang->id,
            'name' => $this->adminCabang->name,
            'role' => 'admin_cabang',
            'cabang_id' => $this->cabang->id,
            'cabang_nama' => $this->cabang->nama
        ];

        $payload = [
            'items' => [
                [
                    'produk_produksi_id' => $this->produkProduksi->id,
                    'jumlah' => 500,
                    'catatan' => 'Minta pasokan tambahan'
                ]
            ]
        ];

        $response = $this->withSession($sessionData)->post('/admin-cabang/request-stok/store', $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Permintaan restok berhasil dikirim ke Admin Utama! 🚀');
        
        $this->assertDatabaseHas('request_stoks', [
            'cabang_id' => $this->cabang->id,
            'user_id' => $this->adminCabang->id,
            'status' => 'menunggu'
        ]);
    }

    /**
     * TC-24: Melihat status permintaan stok
     * Aspek: Functionality | Sub Karakteristik: Accuracy
     * Input: Data request
     * Output: Sistem menampilkan status request
     */
    public function test_tc24_melihat_status_permintaan_stok()
    {
        $requestStok = RequestStok::create([
            'kode_request' => 'REQ-TEST-001',
            'cabang_id' => $this->cabang->id,
            'user_id' => $this->adminCabang->id,
            'status' => 'menunggu'
        ]);

        RequestStokDetail::create([
            'request_stok_id' => $requestStok->id,
            'produk_produksi_id' => $this->produkProduksi->id,
            'jumlah_diminta' => 300
        ]);

        $sessionData = [
            'user_id' => $this->adminCabang->id,
            'name' => $this->adminCabang->name,
            'role' => 'admin_cabang',
            'cabang_id' => $this->cabang->id,
            'cabang_nama' => $this->cabang->nama
        ];

        $response = $this->withSession($sessionData)->get('/admin-cabang/request-stok');

        $response->assertStatus(200);
        $response->assertSee('menunggu');
    }

    /**
     * TC-25: Memproses permintaan stok
     * Aspek: Functionality | Sub Karakteristik: Accuracy
     * Input: Data request dan status
     * Output: Status permintaan berhasil diperbarui (dikonfirmasi -> dikirim)
     */
    public function test_tc25_memproses_permintaan_stok()
    {
        $requestStok = RequestStok::create([
            'kode_request' => 'REQ-TEST-002',
            'cabang_id' => $this->cabang->id,
            'user_id' => $this->adminCabang->id,
            'status' => 'menunggu'
        ]);

        RequestStokDetail::create([
            'request_stok_id' => $requestStok->id,
            'produk_produksi_id' => $this->produkProduksi->id,
            'jumlah_diminta' => 200
        ]);

        $sessionAdmin = [
            'user_id' => $this->adminUtama->id,
            'name' => $this->adminUtama->name,
            'role' => 'admin'
        ];

        // 1. Konfirmasi Request
        $responseKonfirmasi = $this->withSession($sessionAdmin)->post('/admin/permintaan-restok/konfirmasi/' . $requestStok->id);
        $responseKonfirmasi->assertRedirect();
        $this->assertDatabaseHas('request_stoks', [
            'id' => $requestStok->id,
            'status' => 'dikonfirmasi'
        ]);

        // 2. Kirim Request
        $responseKirim = $this->withSession($sessionAdmin)->post('/admin/permintaan-restok/kirim/' . $requestStok->id);
        $responseKirim->assertRedirect();
        $this->assertDatabaseHas('request_stoks', [
            'id' => $requestStok->id,
            'status' => 'dikirim'
        ]);
    }
}
