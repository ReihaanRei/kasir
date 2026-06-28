<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Kategori;
use App\Models\Barang;
use App\Models\ProdukProduksi;
use App\Models\Resep;
use App\Models\Stok;
use App\Models\Cabang;

class KasirRefactorSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign keys to safely truncate
        DB::statement('SET FOREIGN_KEY_CHECKS = 0');

        // Truncate tables
        DB::table('detail_transaksi_komposisis')->truncate();
        DB::table('detail_transaksis')->truncate();
        DB::table('transaksis')->truncate();
        DB::table('stok_histories')->truncate();
        DB::table('stoks')->truncate();
        DB::table('reseps')->truncate();
        DB::table('barangs')->truncate();
        DB::table('kategoris')->truncate();
        DB::table('produk_produksis')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS = 1');

        // 1. Seed Categories
        $kategoriMentai = Kategori::create(['id' => 4, 'nama' => 'Dimsum Mentai']);
        $kategoriOriginal = Kategori::create(['id' => 5, 'nama' => 'Dimsum Original']);
        $kategoriMix = Kategori::create(['id' => 6, 'nama' => 'Dimsum Mix Topping']);
        $kategoriAddOn = Kategori::create(['id' => 7, 'nama' => 'Add On']);
        $kategoriKarage = Kategori::create(['id' => 8, 'nama' => 'Chicken Karage']);

        // 2. Seed Produk Produksi (Production Products)
        $prodDimsum = ProdukProduksi::create(['nama' => 'Dimsum (pcs)', 'kategori_id' => $kategoriOriginal->id]);
        $prodGyoza = ProdukProduksi::create(['nama' => 'Gyoza (pcs)', 'kategori_id' => $kategoriOriginal->id]);
        $prodLumpia = ProdukProduksi::create(['nama' => 'Lumpia Kulit Tahu (pcs)', 'kategori_id' => $kategoriOriginal->id]);
        $prodKarage = ProdukProduksi::create(['nama' => 'Chicken Karage (pcs)', 'kategori_id' => $kategoriKarage->id]);
        $prodDimsumKeju = ProdukProduksi::create(['nama' => 'Dimsum Keju Goreng (pcs)', 'kategori_id' => $kategoriOriginal->id]);
        $prodChiliOil = ProdukProduksi::create(['nama' => 'Chili Oil (portion)', 'kategori_id' => $kategoriAddOn->id]);

        // 3. Seed Menu Penjualan (Barang) & Recipe (Resep)
        
        // --- Dimsum Mentai Package (Standard Recipe) ---
        $menuMentai6 = Barang::create([
            'nama' => 'Paket isi 6',
            'harga' => 21000,
            'gambar' => 'barang/CS6RwCRkF9XwM4vXyvVqQhgAqQsiQlbVOgbpPIkr.jpg',
            'kategori_id' => $kategoriMentai->id,
            'is_mix' => false,
            'total_pcs' => 6
        ]);
        Resep::create(['barang_id' => $menuMentai6->id, 'produk_produksi_id' => $prodDimsum->id, 'jumlah' => 6]);

        $menuMentai8 = Barang::create([
            'nama' => 'Paket isi 8',
            'harga' => 27000,
            'gambar' => 'barang/aadlFuyY5fiT5QulAQeoTch88AYYjtzRCDICPpii.jpg',
            'kategori_id' => $kategoriMentai->id,
            'is_mix' => false,
            'total_pcs' => 8
        ]);
        Resep::create(['barang_id' => $menuMentai8->id, 'produk_produksi_id' => $prodDimsum->id, 'jumlah' => 8]);

        $menuMentai20 = Barang::create([
            'nama' => 'Paket isi 20',
            'harga' => 73000,
            'gambar' => 'barang/YZBTFChlHeSm7baHZtiMlXXweKw9BTwp0mAnyKA1.jpg',
            'kategori_id' => $kategoriMentai->id,
            'is_mix' => false,
            'total_pcs' => 20
        ]);
        Resep::create(['barang_id' => $menuMentai20->id, 'produk_produksi_id' => $prodDimsum->id, 'jumlah' => 20]);

        $menuMentai25 = Barang::create([
            'nama' => 'Paket isi 25',
            'harga' => 88000,
            'gambar' => 'barang/DDPP0lmvRyW0H1YCKT1jfkwt4huWG2tndiAXD5yn.jpg',
            'kategori_id' => $kategoriMentai->id,
            'is_mix' => false,
            'total_pcs' => 25
        ]);
        Resep::create(['barang_id' => $menuMentai25->id, 'produk_produksi_id' => $prodDimsum->id, 'jumlah' => 25]);

        $menuMentai30 = Barang::create([
            'nama' => 'Paket isi 30',
            'harga' => 103000,
            'gambar' => 'barang/mgsOkBt8elskuUJyj9uDQu2F2jITT8hYveVDejLH.jpg',
            'kategori_id' => $kategoriMentai->id,
            'is_mix' => false,
            'total_pcs' => 30
        ]);
        Resep::create(['barang_id' => $menuMentai30->id, 'produk_produksi_id' => $prodDimsum->id, 'jumlah' => 30]);


        // --- Dimsum Original (Standard Recipe) ---
        $menuOriginal30 = Barang::create([
            'nama' => 'Paket isi 30',
            'harga' => 90000,
            'gambar' => 'barang/aehVcONzJ3GJL1glWrXaXRfMW5EqMLuUNAQdEu9a.png',
            'kategori_id' => $kategoriOriginal->id,
            'is_mix' => false,
            'total_pcs' => 30
        ]);
        Resep::create(['barang_id' => $menuOriginal30->id, 'produk_produksi_id' => $prodDimsum->id, 'jumlah' => 30]);

        $menuKejuGoreng3 = Barang::create([
            'nama' => 'Dimsum Keju Goreng (3 Pcs)',
            'harga' => 26000,
            'gambar' => null,
            'kategori_id' => $kategoriOriginal->id,
            'is_mix' => false,
            'total_pcs' => 3
        ]);
        Resep::create(['barang_id' => $menuKejuGoreng3->id, 'produk_produksi_id' => $prodDimsumKeju->id, 'jumlah' => 3]);


        // --- Chicken Karage (Standard Recipe) ---
        $menuKarageRice = Barang::create([
            'nama' => 'Chicken Karage Mentai Rice',
            'harga' => 35000,
            'gambar' => null,
            'kategori_id' => $kategoriKarage->id,
            'is_mix' => false,
            'total_pcs' => 5 // uses 5 pcs of base karage
        ]);
        Resep::create(['barang_id' => $menuKarageRice->id, 'produk_produksi_id' => $prodKarage->id, 'jumlah' => 5]);


        // --- Add Ons (Standard Recipe) ---
        $menuChiliOil = Barang::create([
            'nama' => 'Chili Oil',
            'harga' => 3000,
            'gambar' => 'barang/i3nQzH8XJBh1hO5vr46hpaUE9iBhiWRnm7XcyuAE.png',
            'kategori_id' => $kategoriAddOn->id,
            'is_mix' => false,
            'total_pcs' => 1
        ]);
        Resep::create(['barang_id' => $menuChiliOil->id, 'produk_produksi_id' => $prodChiliOil->id, 'jumlah' => 1]);


        // --- Dimsum Mix Topping (Mix Recipe) ---
        $menuMix6 = Barang::create([
            'nama' => 'Mix Paket isi 6',
            'harga' => 23000,
            'gambar' => null,
            'kategori_id' => $kategoriMix->id,
            'is_mix' => true,
            'total_pcs' => 6
        ]);
        Resep::create(['barang_id' => $menuMix6->id, 'produk_produksi_id' => $prodDimsum->id, 'jumlah' => 0]);
        Resep::create(['barang_id' => $menuMix6->id, 'produk_produksi_id' => $prodGyoza->id, 'jumlah' => 0]);
        Resep::create(['barang_id' => $menuMix6->id, 'produk_produksi_id' => $prodLumpia->id, 'jumlah' => 0]);

        $menuMix8 = Barang::create([
            'nama' => 'Mix Paket isi 8',
            'harga' => 29000,
            'gambar' => null,
            'kategori_id' => $kategoriMix->id,
            'is_mix' => true,
            'total_pcs' => 8
        ]);
        Resep::create(['barang_id' => $menuMix8->id, 'produk_produksi_id' => $prodDimsum->id, 'jumlah' => 0]);
        Resep::create(['barang_id' => $menuMix8->id, 'produk_produksi_id' => $prodGyoza->id, 'jumlah' => 0]);
        Resep::create(['barang_id' => $menuMix8->id, 'produk_produksi_id' => $prodLumpia->id, 'jumlah' => 0]);

        $menuMix20 = Barang::create([
            'nama' => 'Mix Paket isi 20',
            'harga' => 81000,
            'gambar' => null,
            'kategori_id' => $kategoriMix->id,
            'is_mix' => true,
            'total_pcs' => 20
        ]);
        Resep::create(['barang_id' => $menuMix20->id, 'produk_produksi_id' => $prodDimsum->id, 'jumlah' => 0]);
        Resep::create(['barang_id' => $menuMix20->id, 'produk_produksi_id' => $prodGyoza->id, 'jumlah' => 0]);
        Resep::create(['barang_id' => $menuMix20->id, 'produk_produksi_id' => $prodLumpia->id, 'jumlah' => 0]);

        $menuMix30 = Barang::create([
            'nama' => 'Mix Paket isi 30',
            'harga' => 113000,
            'gambar' => 'barang/OY61pP9clDwfNoRW50amANms7zatLYAUPSg3QcOw.jpg',
            'kategori_id' => $kategoriMix->id,
            'is_mix' => true,
            'total_pcs' => 30
        ]);
        Resep::create(['barang_id' => $menuMix30->id, 'produk_produksi_id' => $prodDimsum->id, 'jumlah' => 0]);
        Resep::create(['barang_id' => $menuMix30->id, 'produk_produksi_id' => $prodGyoza->id, 'jumlah' => 0]);
        Resep::create(['barang_id' => $menuMix30->id, 'produk_produksi_id' => $prodLumpia->id, 'jumlah' => 0]);


        // 4. Seed initial stocks for all branches and production products
        $cabangs = Cabang::all();
        $produkProduksis = ProdukProduksi::all();

        foreach ($cabangs as $cabang) {
            foreach ($produkProduksis as $prod) {
                // Initial stock: 1000 units each for core products, 500 for others
                $initialStock = in_array($prod->id, [$prodDimsum->id, $prodGyoza->id, $prodLumpia->id]) ? 1000 : 500;
                Stok::create([
                    'produk_produksi_id' => $prod->id,
                    'cabang_id' => $cabang->id,
                    'stok' => $initialStock
                ]);
            }
        }
    }
}
