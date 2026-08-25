# 🍜 Sistem POS & Manajemen Stok Produksi "Ini Jajans"

Sistem Manajemen Stok & Penjualan Point of Sales (POS) berbasis web yang dirancang khusus untuk UMKM kuliner **"Ini Jajans"** (Spesialis Dimsum Premium, Gyoza, dan Lumpia Kulit Tahu). 

Sistem ini menggunakan arsitektur **Laravel** dengan bundler **Vite** dan framework **Tailwind CSS v4** yang di-compile secara lokal (tanpa CDN) untuk menjamin kecepatan, keandalan, dan responsivitas tampilan premium bertema *glassmorphism* serta dioptimalkan khusus untuk **Tablet Landscape 10 Inci, Desktop, dan Mobile**.

---

## 🌟 Fitur Utama Sistem

1. **Multi-Role Authentication (4 Peran Pengguna):**
   * **Admin Utama:** Hak akses penuh untuk mengelola master barang, resep, cabang, pengguna (Admin Utama, Admin Cabang, Kasir, Owner), bahan baku, promo, persetujuan permintaan restok cabang, dan laporan global.
   * **Admin Cabang:** Pengelolaan stok cabang spesifik, pengajuan permintaan restok (*Request Stok*) multi-item ke Admin Utama, konfirmasi barang sampai, dan laporan penjualan cabang.
   * **Kasir:** Operasional Point of Sales (POS) transaksi harian cabang, pemilihan menu standar & *Menu Mix Topping*, konfigurasi saus & free item, kalkulasi otomatis tunai/QRIS, dan cetak struk.
   * **Owner:** Hak akses khusus (*read-only*) untuk pemantauan dan pencetakan laporan penjualan & penggunaan bahan secara eksekutif.

2. **Stok Berbasis Produk Produksi (Bahan Baku) & Cabang:**
   Stok dipantau berdasarkan produk dasar hasil produksi (Dimsum, Gyoza, Lumpia Kulit Tahu, Saus Mentai, Spicy Mayo, Saus Keju, Chili Oil, dsb.) per cabang terisolasi, bukan sekadar paket menu yang dijual ke pelanggan.

3. **Manajemen Bahan Baku, Resep & Saus Gramasi:**
   * **Menu Standar:** Pengurangan stok bahan baku berdasarkan resep porsi tetap.
   * **Menu Mix Topping:** Kombinasi dinamis topping pilihan pembeli (Dimsum/Gyoza/Lumpia) saat transaksi kasir.
   * **Saus & Free Item:** Pengurangan stok saus berdasarkan gramasi (misal: 8g, 16g, 24g Saus Mentai/Spicy Mayo/Saus Keju) dan free item Chili Oil (pcs).

4. **Sistem Permintaan Restok (Request Stok Lifecycle):**
   Alur permintaan stok terintegrasi antara Admin Cabang dan Admin Utama:
   `Menunggu Persetujuan` ➡️ `Dikonfirmasi` ➡️ `Dikirim` ➡️ `Selesai` (Stok cabang bertambah hanya setelah Admin Cabang mengklik konfirmasi barang diterima).

5. **Diskon & Promo Dinamis:**
   Mendukung promo diskon nominal (Rp) maupun persentase (%) yang terintegrasi otomatis dalam transaksi kasir dan rekapan laporan.

6. **Laporan Penjualan & Ekspor Ganda (CSV & PDF):**
   * **Laporan Penjualan (Menu):** Rekapitulasi transaksi, metode pembayaran (Tunai/QRIS), dan promo.
   * **Laporan Penggunaan Bahan:** Rekapitulasi fisik konsumsi bahan baku.
   * **Ekspor Data:** Fitur unduh laporan ke format CSV (Excel) dan dokumen PDF siap cetak via DomPDF.

7. **Responsive & Touchscreen-Friendly UI/UX:**
   Dioptimalkan khusus untuk **Tablet Landscape 10 Inci** (perangkat utama Kasir & Admin Cabang) dengan *sticky cart sidebar*, modal *Menu Mix* ber-footer mengambang, *touch target* minimal 44px, serta *Mobile Off-Canvas Drawer Navigation*.

---

## ⚙️ Persyaratan Sistem

Sebelum melakukan instalasi, pastikan perangkat Anda telah terpasang:
* **PHP v8.2+ / v8.3**
* **Composer** (Dependency Manager PHP)
* **Node.js & NPM** (untuk kompilasi Vite & Tailwind CSS)
* **Laragon / XAMPP** (Local Server Apache & MySQL)

---

## 🚀 Panduan Instalasi Langkah-Demi-Langkah

### 1. Persiapan Dependensi
```bash
# Masuk ke direktori proyek
cd c:/laragon/www/kasir

# Pasang dependensi PHP
composer install

# Pasang dependensi Frontend
npm install
```

### 2. Konfigurasi Environment (`.env`)
Salin file `.env.example` ke `.env` dan sesuaikan koneksi MySQL Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kasir
DB_USERNAME=root
DB_PASSWORD=
```
Jalankan perintah penjelas kunci aplikasi:
```bash
php artisan key:generate
```

### 3. Migrasi & Seeding Database
```bash
php artisan migrate:fresh --seed
```

### 4. Kompilasi Aset Production
```bash
npm run build
```

---

## 🔑 Akun & Kredensial Default

Setelah database berhasil di-seed, Anda dapat menggunakan kredensial default berikut:

| Peran (Role) | Username | Password | Hak Akses & Cabang |
| :--- | :--- | :--- | :--- |
| **Admin Utama** | `admin` | `admin` | Pengelolaan Master & Restok (Semua Cabang) |
| **Admin Cabang** | `admin_cabang_bdg` | `password` | Pengelolaan Stok & Request Restok (Cabang Bandung) |
| **Kasir** | `kevin` | `password` | Transaksi POS Kasir (Cabang Bandung) |
| **Owner** | `owner` | `owner` | Laporan Executive Read-Only (Semua Cabang) |

---

## 🔄 Alur Pengoperasian Ringkas

```mermaid
graph TD
    A[Admin Utama: Atur Bahan & Resep Menu] --> B[Admin Utama: Injeksi Produksi Mingguan]
    B --> C[Admin Cabang: Buat Request Stok]
    C --> D[Admin Utama: Konfirmasi & Kirim Restok]
    D --> E[Admin Cabang: Konfirmasi Barang Sampai]
    E --> F[Kasir: Melayani Transaksi POS & Cetak Struk]
    F --> G[Owner / Admin: Pantau Laporan & Ekspor CSV/PDF]
```

---

## 📝 Lisensi & Hak Cipta
Program ini dikembangkan untuk operasional internal UMKM **Ini Jajans**. Hak cipta dilindungi.
