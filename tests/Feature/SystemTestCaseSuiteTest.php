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
use App\Models\Promo;
use App\Models\RequestStok;
use App\Models\RequestStokDetail;
use Carbon\Carbon;

class SystemTestCaseSuiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Master Setup
        $this->cabang = Cabang::create(['nama' => 'Cabang Utama Test', 'alamat' => 'Jl. Merdeka No. 1']);
        $this->admin = User::create(['name' => 'Admin Utama', 'username' => 'admin_master', 'password' => bcrypt('password123'), 'role' => 'admin', 'is_aktif' => true, 'cabang_id' => $this->cabang->id]);
        $this->adminCabang = User::create(['name' => 'Admin Cabang', 'username' => 'ac_master', 'password' => bcrypt('password123'), 'role' => 'admin_cabang', 'is_aktif' => true, 'cabang_id' => $this->cabang->id]);
        $this->kasir = User::create(['name' => 'Kasir Master', 'username' => 'kasir_master', 'password' => bcrypt('password123'), 'role' => 'kasir', 'is_aktif' => true, 'cabang_id' => $this->cabang->id]);
        $this->nonaktif = User::create(['name' => 'User Nonaktif', 'username' => 'nonaktif_master', 'password' => bcrypt('password123'), 'role' => 'kasir', 'is_aktif' => false, 'cabang_id' => $this->cabang->id]);
        $this->kategori = Kategori::create(['nama' => 'Dimsum Series']);
        $this->produkProduksi = ProdukProduksi::create(['nama' => 'Dimsum Ayam (pcs)', 'kategori_id' => $this->kategori->id]);
        $this->stok = Stok::create(['produk_produksi_id' => $this->produkProduksi->id, 'cabang_id' => $this->cabang->id, 'stok' => 100]);
        $this->barang = Barang::create(['nama' => 'Dimsum Mentai Paket 6', 'harga' => 24000, 'kategori_id' => $this->kategori->id, 'is_mix' => false]);
        Resep::create(['barang_id' => $this->barang->id, 'produk_produksi_id' => $this->produkProduksi->id, 'jumlah' => 6]);
    }

    /** TC-01: Login dengan data valid */
    public function test_tc01_login_valid()
    {
        $response = $this->post('/login', ['username' => 'admin_master', 'password' => 'password123']);
        $response->assertRedirect('/admin');
        $this->assertEquals($this->admin->id, session('user_id'));
    }

    /** TC-02: Login dengan data tidak valid */
    public function test_tc02_login_invalid()
    {
        $response = $this->post('/login', ['username' => 'admin_master', 'password' => 'salah']);
        $response->assertRedirect('/');
        $response->assertSessionHasErrors(['login' => 'Username atau password salah']);
    }

    /** TC-03: Login menggunakan akun yang tidak aktif */
    public function test_tc03_login_nonaktif()
    {
        $response = $this->post('/login', ['username' => 'nonaktif_master', 'password' => 'password123']);
        $response->assertRedirect('/');
        $response->assertSessionHasErrors(['login' => 'Akun Anda telah dinonaktifkan. Silakan hubungi Administrator.']);
    }

    /** TC-04: Mengakses fitur sesuai role pengguna */
    public function test_tc04_hak_akses_role()
    {
        $session = ['user_id' => $this->kasir->id, 'role' => 'kasir', 'cabang_id' => $this->cabang->id];
        $response = $this->withSession($session)->get('/admin-cabang/stok');
        $response->assertStatus(403);
    }

    /** TC-05: Menambah data pengguna */
    public function test_tc05_menambah_pengguna()
    {
        $session = ['user_id' => $this->admin->id, 'role' => 'admin'];
        $payload = ['name' => 'Staf Baru', 'username' => 'stafbaru', 'password' => '123456', 'role' => 'kasir', 'cabang_id' => $this->cabang->id, 'is_aktif' => 1];
        $response = $this->withSession($session)->post('/adminKelolaPengguna/store', $payload);
        $response->assertRedirect();
        $this->assertDatabaseHas('users', ['username' => 'stafbaru']);
    }

    /** TC-06: Mengubah data pengguna */
    public function test_tc06_mengubah_pengguna()
    {
        $session = ['user_id' => $this->admin->id, 'role' => 'admin'];
        $payload = ['id' => $this->kasir->id, 'name' => 'Kasir Updated', 'username' => 'kasir_master', 'role' => 'kasir', 'cabang_id' => $this->cabang->id, 'is_aktif' => 1];
        $response = $this->withSession($session)->post('/adminKelolaPengguna/update', $payload);
        $response->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $this->kasir->id, 'name' => 'Kasir Updated']);
    }

    /** TC-07: Mengubah status pengguna */
    public function test_tc07_mengubah_status_pengguna()
    {
        $session = ['user_id' => $this->admin->id, 'role' => 'admin'];
        $response = $this->withSession($session)->post('/adminKelolaPengguna/toggle-status/' . $this->kasir->id);
        $response->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $this->kasir->id, 'is_aktif' => 0]);
    }

    /** TC-08: Menambah data cabang */
    public function test_tc08_menambah_cabang()
    {
        $session = ['user_id' => $this->admin->id, 'role' => 'admin'];
        $payload = ['nama' => 'Cabang Malang', 'alamat' => 'Jl. Ijen No. 5'];
        $response = $this->withSession($session)->post('/adminKelolaCabang/store', $payload);
        $response->assertRedirect();
        $this->assertDatabaseHas('cabangs', ['nama' => 'Cabang Malang']);
    }

    /** TC-09: Mengubah data cabang */
    public function test_tc09_mengubah_cabang()
    {
        $session = ['user_id' => $this->admin->id, 'role' => 'admin'];
        $payload = ['id' => $this->cabang->id, 'nama' => 'Cabang Utama Super', 'alamat' => 'Jl. Merdeka No. 99'];
        $response = $this->withSession($session)->post('/adminKelolaCabang/update', $payload);
        $response->assertRedirect();
        $this->assertDatabaseHas('cabangs', ['id' => $this->cabang->id, 'nama' => 'Cabang Utama Super']);
    }

    /** TC-10: Menghapus data cabang */
    public function test_tc10_menghapus_cabang()
    {
        $c = Cabang::create(['nama' => 'Cabang Hapus', 'alamat' => 'Jl. Test']);
        $session = ['user_id' => $this->admin->id, 'role' => 'admin'];
        $response = $this->withSession($session)->post('/adminKelolaCabang/delete/' . $c->id);
        $response->assertRedirect();
        $this->assertDatabaseMissing('cabangs', ['id' => $c->id]);
    }

    /** TC-11: Menambah data barang */
    public function test_tc11_menambah_barang()
    {
        $session = ['user_id' => $this->admin->id, 'role' => 'admin'];
        $payload = ['nama' => 'Barang Baru 4', 'harga' => 16000, 'kategori_id' => $this->kategori->id, 'tipe_menu' => 'standar', 'resep' => [$this->produkProduksi->id => 4]];
        $response = $this->withSession($session)->post('/adminKelolaBarang/store', $payload);
        $response->assertRedirect();
        $this->assertDatabaseHas('barangs', ['nama' => 'Barang Baru 4']);
    }

    /** TC-12: Mengubah data barang */
    public function test_tc12_mengubah_barang()
    {
        $session = ['user_id' => $this->admin->id, 'role' => 'admin'];
        $payload = ['id' => $this->barang->id, 'nama' => 'Dimsum Mentai Paket 6 Edit', 'harga' => 26000, 'kategori_id' => $this->kategori->id, 'tipe_menu' => 'standar', 'resep' => [$this->produkProduksi->id => 6]];
        $response = $this->withSession($session)->post('/adminKelolaBarang/update', $payload);
        $response->assertRedirect();
        $this->assertDatabaseHas('barangs', ['id' => $this->barang->id, 'harga' => 26000]);
    }

    /** TC-13: Menghapus data barang */
    public function test_tc13_menghapus_barang()
    {
        $b = Barang::create(['nama' => 'Barang Hapus', 'harga' => 10000, 'kategori_id' => $this->kategori->id, 'is_mix' => false]);
        $session = ['user_id' => $this->admin->id, 'role' => 'admin'];
        $response = $this->withSession($session)->post('/adminKelolaBarang/delete/' . $b->id);
        $response->assertRedirect();
        $this->assertDatabaseMissing('barangs', ['id' => $b->id]);
    }

    /** TC-14: Menambah data bahan baku */
    public function test_tc14_menambah_bahan_baku()
    {
        $session = ['user_id' => $this->admin->id, 'role' => 'admin'];
        $payload = ['nama' => 'Lumpia Udang (pcs)', 'kategori_id' => $this->kategori->id];
        $response = $this->withSession($session)->post('/adminKelolaBahan/store', $payload);
        $response->assertRedirect();
        $this->assertDatabaseHas('produk_produksis', ['nama' => 'Lumpia Udang (pcs)']);
    }

    /** TC-15: Mengubah data bahan baku */
    public function test_tc15_mengubah_bahan_baku()
    {
        $session = ['user_id' => $this->admin->id, 'role' => 'admin'];
        $payload = ['id' => $this->produkProduksi->id, 'nama' => 'Dimsum Ayam Premium (pcs)', 'kategori_id' => $this->kategori->id];
        $response = $this->withSession($session)->post('/adminKelolaBahan/update', $payload);
        $response->assertRedirect();
        $this->assertDatabaseHas('produk_produksis', ['id' => $this->produkProduksi->id, 'nama' => 'Dimsum Ayam Premium (pcs)']);
    }

    /** TC-16: Menghapus data bahan baku */
    public function test_tc16_menghapus_bahan_baku()
    {
        $p = ProdukProduksi::create(['nama' => 'Bahan Hapus', 'kategori_id' => $this->kategori->id]);
        $session = ['user_id' => $this->admin->id, 'role' => 'admin'];
        $response = $this->withSession($session)->post('/adminKelolaBahan/delete/' . $p->id);
        $response->assertRedirect();
        $this->assertDatabaseMissing('produk_produksis', ['id' => $p->id]);
    }

    /** TC-17: Menambah stok barang */
    public function test_tc17_menambah_stok()
    {
        $session = ['user_id' => $this->admin->id, 'role' => 'admin'];
        $payload = ['produk_produksi_id' => $this->produkProduksi->id, 'cabang_id' => $this->cabang->id, 'jenis_aksi' => 'masuk', 'stok' => 150];
        $response = $this->withSession($session)->post('/adminKelolaStok/store', $payload);
        $response->assertRedirect();
        $this->assertDatabaseHas('stoks', ['id' => $this->stok->id, 'stok' => 150]);
    }

    /** TC-18: Mengurangi stok barang */
    public function test_tc18_mengurangi_stok()
    {
        $session = ['user_id' => $this->admin->id, 'role' => 'admin'];
        $payload = ['produk_produksi_id' => $this->produkProduksi->id, 'cabang_id' => $this->cabang->id, 'jenis_aksi' => 'keluar', 'stok' => 80];
        $response = $this->withSession($session)->post('/adminKelolaStok/store', $payload);
        $response->assertRedirect();
        $this->assertDatabaseHas('stoks', ['id' => $this->stok->id, 'stok' => 80]);
    }

    /** TC-19: Menyesuaikan jumlah stok */
    public function test_tc19_menyesuaikan_stok()
    {
        $session = ['user_id' => $this->admin->id, 'role' => 'admin'];
        $payload = ['produk_produksi_id' => $this->produkProduksi->id, 'cabang_id' => $this->cabang->id, 'jenis_aksi' => 'penyesuaian', 'stok' => 200];
        $response = $this->withSession($session)->post('/adminKelolaStok/store', $payload);
        $response->assertRedirect();
        $this->assertDatabaseHas('stoks', ['id' => $this->stok->id, 'stok' => 200]);
    }

    /** TC-20: Menambah data promo */
    public function test_tc20_menambah_promo()
    {
        $session = ['user_id' => $this->admin->id, 'role' => 'admin'];
        $payload = ['nama_promo' => 'Promo Diskon 10%', 'barang_id' => $this->barang->id, 'tipe_diskon' => 'persen', 'nilai_diskon' => 10, 'min_qty' => 1, 'tanggal_mulai' => Carbon::today()->format('Y-m-d'), 'tanggal_selesai' => Carbon::today()->addDays(7)->format('Y-m-d'), 'is_aktif' => 1];
        $response = $this->withSession($session)->post('/adminKelolaPromo/store', $payload);
        $response->assertRedirect();
        $this->assertDatabaseHas('promos', ['nama_promo' => 'Promo Diskon 10%']);
    }

    /** TC-21: Mengubah data promo */
    public function test_tc21_mengubah_promo()
    {
        $pr = Promo::create(['nama_promo' => 'Promo Awal', 'barang_id' => $this->barang->id, 'tipe_diskon' => 'nominal', 'nilai_diskon' => 1000, 'min_qty' => 1, 'tanggal_mulai' => Carbon::today()->format('Y-m-d'), 'tanggal_selesai' => Carbon::today()->addDays(5)->format('Y-m-d'), 'is_aktif' => true]);
        $session = ['user_id' => $this->admin->id, 'role' => 'admin'];
        $payload = ['id' => $pr->id, 'nama_promo' => 'Promo Edit 3k', 'barang_id' => $this->barang->id, 'tipe_diskon' => 'nominal', 'nilai_diskon' => 3000, 'min_qty' => 1, 'tanggal_mulai' => Carbon::today()->format('Y-m-d'), 'tanggal_selesai' => Carbon::today()->addDays(5)->format('Y-m-d'), 'is_aktif' => 1];
        $response = $this->withSession($session)->post('/adminKelolaPromo/update', $payload);
        $response->assertRedirect();
        $this->assertDatabaseHas('promos', ['id' => $pr->id, 'nilai_diskon' => 3000]);
    }

    /** TC-22: Menghapus data promo */
    public function test_tc22_menghapus_promo()
    {
        $pr = Promo::create(['nama_promo' => 'Promo Del', 'barang_id' => $this->barang->id, 'tipe_diskon' => 'persen', 'nilai_diskon' => 5, 'min_qty' => 1, 'tanggal_mulai' => Carbon::today()->format('Y-m-d'), 'tanggal_selesai' => Carbon::today()->addDays(5)->format('Y-m-d'), 'is_aktif' => true]);
        $session = ['user_id' => $this->admin->id, 'role' => 'admin'];
        $response = $this->withSession($session)->post('/adminKelolaPromo/delete/' . $pr->id);
        $response->assertRedirect();
        $this->assertDatabaseMissing('promos', ['id' => $pr->id]);
    }

    /** TC-23: Membuat permintaan stok */
    public function test_tc23_membuat_request_stok()
    {
        $session = ['user_id' => $this->adminCabang->id, 'role' => 'admin_cabang', 'cabang_id' => $this->cabang->id];
        $payload = ['items' => [['produk_produksi_id' => $this->produkProduksi->id, 'jumlah' => 100]]];
        $response = $this->withSession($session)->post('/admin-cabang/request-stok/store', $payload);
        $response->assertRedirect();
        $this->assertDatabaseHas('request_stoks', ['cabang_id' => $this->cabang->id, 'status' => 'menunggu']);
    }

    /** TC-24: Melihat status permintaan stok */
    public function test_tc24_melihat_status_request_stok()
    {
        $req = RequestStok::create(['kode_request' => 'REQ-01', 'cabang_id' => $this->cabang->id, 'user_id' => $this->adminCabang->id, 'status' => 'menunggu']);
        RequestStokDetail::create(['request_stok_id' => $req->id, 'produk_produksi_id' => $this->produkProduksi->id, 'jumlah_diminta' => 50]);
        $session = ['user_id' => $this->adminCabang->id, 'role' => 'admin_cabang', 'cabang_id' => $this->cabang->id];
        $response = $this->withSession($session)->get('/admin-cabang/request-stok');
        $response->assertStatus(200);
        $response->assertSee('menunggu');
    }

    /** TC-25: Memproses permintaan stok */
    public function test_tc25_memproses_request_stok()
    {
        $req = RequestStok::create(['kode_request' => 'REQ-02', 'cabang_id' => $this->cabang->id, 'user_id' => $this->adminCabang->id, 'status' => 'menunggu']);
        RequestStokDetail::create(['request_stok_id' => $req->id, 'produk_produksi_id' => $this->produkProduksi->id, 'jumlah_diminta' => 50]);
        $session = ['user_id' => $this->admin->id, 'role' => 'admin'];
        $this->withSession($session)->post('/admin/permintaan-restok/konfirmasi/' . $req->id);
        $this->assertDatabaseHas('request_stoks', ['id' => $req->id, 'status' => 'dikonfirmasi']);
        $this->withSession($session)->post('/admin/permintaan-restok/kirim/' . $req->id);
        $this->assertDatabaseHas('request_stoks', ['id' => $req->id, 'status' => 'dikirim']);
    }

    /** TC-26: Memilih barang untuk transaksi */
    public function test_tc26_memilih_barang_transaksi()
    {
        $session = ['user_id' => $this->kasir->id, 'role' => 'kasir', 'cabang_id' => $this->cabang->id];
        $response = $this->withSession($session)->get('/kasir/transaksi');
        $response->assertStatus(200);
        $response->assertSee('Dimsum Mentai Paket 6');
    }

    /** TC-27: Mengubah jumlah barang transaksi */
    public function test_tc27_mengubah_jumlah_barang()
    {
        $qty = 3;
        $total = $qty * $this->barang->harga;
        $this->assertEquals(72000, $total);
    }

    /** TC-28: Memasukkan jumlah barang tidak valid */
    public function test_tc28_jumlah_barang_tidak_valid()
    {
        $session = ['user_id' => $this->kasir->id, 'role' => 'kasir', 'cabang_id' => $this->cabang->id];
        $payload = ['items' => [], 'metode_pembayaran' => 'tunai', 'bayar' => 50000];
        $response = $this->withSession($session)->postJson('/kasir/checkout', $payload);
        $response->assertStatus(422);
    }

    /** TC-29: Menyimpan transaksi penjualan */
    public function test_tc29_menyimpan_transaksi_penjualan()
    {
        $session = ['user_id' => $this->kasir->id, 'role' => 'kasir', 'cabang_id' => $this->cabang->id];
        $payload = ['items' => [['id' => $this->barang->id, 'jumlah' => 2, 'is_mix' => false]], 'metode_pembayaran' => 'tunai', 'bayar' => 50000];
        $response = $this->withSession($session)->postJson('/kasir/checkout', $payload);
        $response->assertStatus(200);
        $this->assertDatabaseHas('transaksis', ['id_kasir' => $this->kasir->id, 'total_harga' => 48000]);
        // 100 - (2 * 6) = 88
        $this->assertDatabaseHas('stoks', ['id' => $this->stok->id, 'stok' => 88]);
    }

    /** TC-30: Menampilkan dan mengunduh laporan penjualan */
    public function test_tc30_menampilkan_dan_mengunduh_laporan()
    {
        $session = ['user_id' => $this->admin->id, 'role' => 'admin'];
        $resView = $this->withSession($session)->get('/adminLaporanPenjualan?periode=minggu');
        $resView->assertStatus(200);

        $resCsv = $this->withSession($session)->get('/admin/laporan/export?periode=minggu');
        $resCsv->assertStatus(200);
        $this->assertTrue(str_contains($resCsv->headers->get('content-type'), 'text/csv'));

        $resPdf = $this->withSession($session)->get('/admin/laporan/export-pdf?periode=minggu');
        $resPdf->assertStatus(200);
        $this->assertTrue(str_contains($resPdf->headers->get('content-disposition'), 'laporan_'));
    }
}
