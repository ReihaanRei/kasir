# 🍜 Sistem POS & Manajemen Stok Produksi "Ini Jajans"

Sistem Manajemen Stok & Penjualan Point of Sales (POS) berbasis web yang dirancang khusus untuk UMKM kuliner **"Ini Jajans"** (Spesialis Dimsum Premium, Gyoza, dan Lumpia Kulit Tahu). 

Sistem ini menggunakan arsitektur **Laravel** dengan bundler **Vite** dan framework **Tailwind CSS v4** yang di-compile secara lokal (tanpa CDN) untuk menjamin kecepatan, keandalan, dan responsivitas tampilan premium bertema *glassmorphism*.

---

## 🌟 Fitur Utama (Hasil Refactoring)

1. **Stok Berbasis Produk Produksi (Bahan Baku):**
   Stok dipantau berdasarkan produk dasar hasil produksi mingguan (Dimsum, Gyoza, Lumpia Kulit Tahu, dsb.), bukan berdasarkan paket menu yang dijual ke pelanggan.

2. **Manajemen Bahan Baku & Resep Dinamis:**
   Admin dapat mengelola bahan baku secara penuh dan mengaitkannya ke menu penjualan lewat penentuan resep (komposisi bahan) secara dinamis.

3. **Dukungan Menu Mix Topping:**
   Mendukung menu campuran (seperti *Mix Paket isi 8*). Kasir dapat menentukan kombinasi dimsum/gyoza pilihan pembeli di dalam modal interaktif saat transaksi berlangsung, dan stok bahan baku terkait akan berkurang secara akurat.

4. **Injeksi Produksi Mingguan:**
   Admin dapat menambahkan pasokan produksi mingguan dalam jumlah massal (bulk) untuk didistribusikan ke seluruh cabang atau cabang pilihan dengan pencatatan mutasi riwayat stok.

5. **Laporan & Ekspor Ganda (CSV & PDF):**
   * **Laporan Penjualan (Menu):** Rekap penjualan finansial kasir.
   * **Laporan Penggunaan Bahan (Produk Produksi):** Rekap jumlah fisik bahan baku yang telah dikonsumsi.
   * **Ekspor Data:** Mendukung unduhan data laporan dalam format CSV (Excel) serta cetak PDF premium via DomPDF.

---

## ⚙️ Persyaratan Sistem

Sebelum melakukan instalasi, pastikan perangkat Anda telah terpasang:
* **PHP v8.3** atau versi terbaru.
* **Composer** (Dependency Manager untuk PHP).
* **Node.js** & **NPM** (untuk kompilasi Vite & Tailwind CSS).
* **Laragon / XAMPP** (sebagai local server Apache & database MySQL).

---

## 🚀 Panduan Instalasi Langkah-Demi-Langkah

Ikuti langkah berikut untuk memasang program di perangkat lokal Anda:

### 1. Salin Proyek & Konfigurasi Depedensi
Buka terminal/command prompt pada direktori web server Anda (misalnya `C:\laragon\www\`), lalu jalankan:

```bash
# Masuk ke folder proyek
cd kasir

# Pasang dependensi PHP via Composer
composer install

# Pasang dependensi Frontend via NPM
npm install
```

### 2. Konfigurasi Lingkungan (`.env`)
Salin file konfigurasi `.env` dan buat database baru di MySQL:

```bash
# Salin konfigurasi environment
copy .env.example .env
```
Buka file `.env` yang baru dibuat menggunakan teks editor, lalu sesuaikan konfigurasi database Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kasir
DB_USERNAME=root
DB_PASSWORD=
```

Kemudian generate key aplikasi:
```bash
php artisan key:generate
```

### 3. Migrasi & Seeding Database Default
Sistem ini menggunakan seeder bawaan yang bersih, hanya menyisakan data cabang dan akun pengguna agar Anda dapat mengoperasikan sistem dari awal. Jalankan:

```bash
php artisan migrate:fresh --seed
```

### 4. Kompilasi Aset Tailwind CSS Lokal
Kompilasikan seluruh aset frontend secara fisik agar tidak memerlukan CDN internet:

```bash
npm run build
```

---

## 🔑 Akun & Kredensial Default

Setelah database berhasil di-seed, Anda dapat login menggunakan akun default berikut:

| Peran (Role) | Username | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| **Admin Utama** | `admin` | `admin` | Pengelolaan data master cabang, user, bahan, resep menu, stok, dan laporan |
| **Kasir Cabang 1** | `kevin` | `password` | Khusus transaksi di **Ini Jajans - Cabang Bandung** |
| **Kasir Cabang 2** | `fedo` | `password` | Khusus transaksi di **Ini Jajans - Cabang Jakarta** |

---

## 🔄 Alur Pengoperasian Program

Berikut alur kerja operasional program untuk Administrator dan Kasir dari kondisi database kosong:

### 1. Alur Kerja Administrator (Admin Utama)

```mermaid
graph TD
    A[Login Admin] --> B[Kelola Bahan Baku]
    B --> C[Kelola Menu & Resep]
    C --> D[Kelola Pengguna & Cabang]
    D --> E[Isi Stok Produksi Mingguan]
    E --> F[Pantau Laporan Penjualan & Bahan]
```

1. **Kelola Kategori & Bahan Baku:**
   * Buka menu **Bahan Baku** (ikon mortar & pestle). Tambahkan bahan baku produksi dasar (contoh: *Dimsum (pcs)*, *Gyoza (pcs)*, *Lumpia Kulit Tahu (pcs)*). Sistem secara otomatis menginisialisasi stok bahan tersebut di angka `0` untuk seluruh cabang.
2. **Kelola Barang (Menu Penjualan & Resep):**
   * Buka menu **Barang**. Klik **Tambah Barang**.
   * Isi nama menu, harga, kategori, dan unggah foto.
   * **Tipe Menu Standar:** Pilih bahan baku penyusunnya (misal: *Dimsum (pcs)*) dan tentukan jumlah porsi per kemasan (misal: `6` pcs).
   * **Tipe Menu Mix:** Centang pilihan **Menu Mix** dan daftarkan bahan baku dasar pilihan topping yang diperbolehkan (isikan jumlah porsi = `0` agar dinamis saat transaksi kasir).
3. **Isi Stok Awal (Weekly Production):**
   * Masuk ke menu **Stok**. Klik **Produksi Mingguan**.
   * Masukkan jumlah pasokan produksi minggu ini (misal: `1000` pcs Dimsum, `1000` pcs Gyoza) dan distribusikan ke cabang tujuan.
4. **Pantau Laporan Keuangan & Penggunaan Bahan:**
   * Buka menu **Laporan Penjualan**. Filter berdasarkan rentang tanggal/periode dan cabang.
   * Gunakan tombol **Unduh CSV** dan **Unduh PDF** untuk mengarsipkan rekap laporan penjualan maupun rincian konsumsi bahan baku fisik.

---

### 2. Alur Kerja Kasir (Transaksi Harian)

```mermaid
graph TD
    A[Login Kasir] --> B[Pilih Menu Penjualan]
    B --> C{Apakah Menu Mix?}
    C -- Ya --> D[Pilih Detail Topping Pembeli]
    C -- Tidak --> E[Tambahkan Langsung ke Keranjang]
    D --> F[Validasi Jumlah Topping & Saldo Stok]
    E --> G[Selesaikan Pembayaran & Cetak Struk]
    F --> G
```

1. **Login Sesuai Cabang:**
   * Kasir masuk menggunakan akun cabang masing-masing (misal: kasir `kevin` untuk Cabang Bandung).
2. **Memilih Menu Pelanggan:**
   * **Menu Standar (Contoh: Paket isi 6):** Sistem akan secara otomatis memvalidasi apakah stok fisik bahan baku (Dimsum) di cabang tersebut mencukupi untuk kelipatan porsi yang dipesan. Jika cukup, item masuk ke keranjang belanja.
   * **Menu Mix (Contoh: Mix Paket isi 8):** Klik menu mix, modal interaktif pilihan topping akan terbuka. Kasir memasukkan kombinasi topping pilihan pelanggan (misal: 4 Dimsum, 2 Gyoza, 2 Lumpia). Sistem memvalidasi real-time agar jumlah total topping pas dengan target (`8` pcs) dan saldo stok masing-masing topping di cabang tersebut mencukupi.
3. **Checkout Transaksi:**
   * Klik **Bayar**, masukkan nominal uang kembalian, lalu selesaikan transaksi.
   * Sistem akan mengurangi stok bahan baku dasar di cabang tersebut secara real-time dan mencatatkan riwayat konsumsi bahan baku ke database.

---

## 🛠️ Pemecahan Masalah (Troubleshooting)

* **Eror: `Target class [dompdf.wrapper] does not exist`**
  Ini terjadi karena cache Laravel belum diperbarui. Pastikan `Barryvdh\DomPDF\ServiceProvider::class` sudah terdaftar di `bootstrap/providers.php`, lalu jalankan perintah pembersihan cache:
  ```bash
  php artisan config:clear
  ```

* **Masalah PowerShell Execution Policy pada Windows:**
  Jika Anda mendapatkan pesan keamanan saat menjalankan `npm` atau `gulp` di Windows PowerShell, jalankan perintah di bawah ini atau jalankan perintah menggunakan Command Prompt (`cmd.exe`):
  ```powershell
  Set-ExecutionPolicy -ExecutionPolicy Bypass -Scope Process
  ```

---

## 📝 Lisensi
Program ini merupakan hasil pengembangan internal UMKM **Ini Jajans**. Hak cipta dilindungi undang-undang.
