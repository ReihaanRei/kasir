<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KasirController;

use App\Http\Controllers\OwnerController;
use App\Http\Controllers\AdminCabangController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/login', function () {
//     return view('login');
// });

Route::get('/', [UserController::class, 'loginForm']);
Route::get('/login', [UserController::class, 'loginForm']);
Route::post('/login', [UserController::class, 'login']);
Route::post('/logout', [UserController::class, 'logout']);

// ================== ADMIN ==================
Route::get('/admin', [AdminController::class, 'dashboard']);

Route::get('/adminKelolaBarang', [AdminController::class, 'barang']);
Route::get('/adminKelolaCabang', [AdminController::class, 'cabang']);
Route::get('/adminKelolaPengguna', [AdminController::class, 'pengguna']);
Route::get('/adminKelolaStok', [AdminController::class, 'stok']);
Route::get('/adminLaporanPenjualan', [AdminController::class, 'laporan']);

Route::post('/adminKelolaPengguna/store', [AdminController::class, 'storeUser']);
Route::post('/adminKelolaPengguna/update', [AdminController::class, 'updateUser']);
Route::post('/adminKelolaPengguna/toggle-status/{id}', [AdminController::class, 'toggleStatusUser']);

Route::post('/adminKelolaCabang/store', [AdminController::class, 'storeCabang']);
Route::post('/adminKelolaCabang/update', [AdminController::class, 'updateCabang']);
Route::post('/adminKelolaCabang/delete/{id}', [AdminController::class, 'deleteCabang']);

Route::post('/adminKelolaBarang/store', [AdminController::class, 'storeBarang']);
Route::post('/adminKelolaBarang/update', [AdminController::class, 'updateBarang']);
Route::post('/adminKelolaBarang/delete/{id}', [AdminController::class, 'deleteBarang']);

Route::post('/adminKelolaBarang/kategori/store', [AdminController::class, 'storeKategori']);
Route::post('/adminKelolaBarang/kategori/delete/{id}', [AdminController::class, 'deleteKategori']);

Route::post('/adminKelolaStok/store', [AdminController::class, 'storeStok']);
Route::post('/adminKelolaStok/weeklyProduction', [AdminController::class, 'weeklyProduction']);
Route::post('/adminKelolaStok/clearHistory', [AdminController::class, 'clearHistory']);

Route::get('/adminKelolaBahan', [AdminController::class, 'bahan']);
Route::post('/adminKelolaBahan/store', [AdminController::class, 'storeBahanBaku']);
Route::post('/adminKelolaBahan/update', [AdminController::class, 'updateBahanBaku']);
Route::post('/adminKelolaBahan/delete/{id}', [AdminController::class, 'deleteBahanBaku']);

Route::get('/adminKelolaPromo', [AdminController::class, 'promo']);
Route::post('/adminKelolaPromo/store', [AdminController::class, 'storePromo']);
Route::post('/adminKelolaPromo/update', [AdminController::class, 'updatePromo']);
Route::post('/adminKelolaPromo/delete/{id}', [AdminController::class, 'deletePromo']);
Route::post('/adminKelolaPromo/toggle-status/{id}', [AdminController::class, 'toggleStatusPromo']);

Route::get('/admin/laporan/export', [AdminController::class, 'exportCsv']);
Route::get('/admin/laporan/export-pdf', [AdminController::class, 'exportPdf']);

// PERMINTAAN RESTOK (ADMIN UTAMA)
Route::get('/admin/permintaan-restok', [AdminController::class, 'permintaanRestok']);
Route::get('/admin/permintaan-restok/json/{id}', [AdminController::class, 'detailRequestStokJson']);
Route::post('/admin/permintaan-restok/update-items/{id}', [AdminController::class, 'updateRequestStokItems']);
Route::post('/admin/permintaan-restok/konfirmasi/{id}', [AdminController::class, 'konfirmasiRequestStok']);
Route::post('/admin/permintaan-restok/kirim/{id}', [AdminController::class, 'kirimRequestStok']);
Route::post('/admin/permintaan-restok/batalkan/{id}', [AdminController::class, 'batalkanRequestStok']);

// ================== ADMIN CABANG ==================
Route::get('/admin-cabang', function () {
    return redirect('/admin-cabang/stok');
});
Route::get('/admin-cabang/stok', [AdminCabangController::class, 'stok']);
Route::get('/admin-cabang/request-stok', [AdminCabangController::class, 'requestStok']);
Route::post('/admin-cabang/request-stok/store', [AdminCabangController::class, 'storeRequestStok']);
Route::post('/admin-cabang/request-stok/konfirmasi-diterima/{id}', [AdminCabangController::class, 'konfirmasiDiterima']);
Route::get('/admin-cabang/laporan', [AdminCabangController::class, 'laporan']);
Route::get('/admin-cabang/laporan/export', [AdminCabangController::class, 'exportCsv']);
Route::get('/admin-cabang/laporan/export-pdf', [AdminCabangController::class, 'exportPdf']);

// ================== OWNER ==================
Route::get('/owner', function () {
    return redirect('/owner/laporan');
});
Route::get('/owner/laporan', [OwnerController::class, 'laporan']);
Route::get('/owner/laporan/export', [OwnerController::class, 'exportCsv']);
Route::get('/owner/laporan/export-pdf', [OwnerController::class, 'exportPdf']);

// ================== KASIR ==================
Route::get('/kasir/transaksi', [KasirController::class, 'transaksi']);

Route::post('/kasir/checkout', [KasirController::class, 'checkout']);