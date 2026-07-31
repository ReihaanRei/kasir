<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Cabang;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Disable foreign keys to safely truncate
        DB::statement('SET FOREIGN_KEY_CHECKS = 0');

        // Truncate users and cabangs
        DB::table('users')->truncate();
        DB::table('cabangs')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS = 1');

        // 1. Seed Cabangs (Branches)
        $cabangBandung = Cabang::create([
            'nama' => 'Ini Jajans - Cabang Bandung',
            'alamat' => 'Jl. Dipatiukur No. 12, Bandung',
        ]);

        $cabangJakarta = Cabang::create([
            'nama' => 'Ini Jajans - Cabang Jakarta',
            'alamat' => 'Jl. Kemang Raya No. 45, Jakarta Selatan',
        ]);

        // 2. Seed Users
        // Admin
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('admin'), // Password default: admin
            'role' => 'admin',
            'cabang_id' => null, // Admin tidak terikat cabang tertentu
        ]);

        // Kasir Cabang Bandung (Kevin)
        User::create([
            'name' => 'Kevin (Kasir Bandung)',
            'username' => 'kevin',
            'password' => Hash::make('password'), // Password default: password
            'role' => 'kasir',
            'cabang_id' => $cabangBandung->id,
        ]);

        // Kasir Cabang Jakarta (Fedo)
        User::create([
            'name' => 'Fedo (Kasir Jakarta)',
            'username' => 'fedo',
            'password' => Hash::make('password'), // Password default: password
            'role' => 'kasir',
            'cabang_id' => $cabangJakarta->id,
        ]);
    }
}
