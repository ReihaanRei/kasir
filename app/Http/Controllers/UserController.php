<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // tampilkan halaman login
    public function loginForm()
    {
        return view('login');
    }

    // proses login
    public function login(Request $request)
    {
        // validasi sederhana
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // cari user
        $user = User::with('cabang')->where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            // Cek apakah akun aktif
            if (!$user->is_aktif) {
                return back()->withErrors(['login' => 'Akun Anda telah dinonaktifkan. Silakan hubungi Administrator.']);
            }

            session([
                'user_id' => $user->id,
                'name' => $user->name,
                'role' => $user->role,
                'cabang_id' => $user->cabang_id,
                'cabang_nama' => $user->cabang->nama ?? '-',
            ]);

            // 🔥 tambahkan flash message
            $message = 'Login berhasil, selamat datang ' . $user->name . ' 👋';

            if ($user->role === 'admin') {
                return redirect('/admin')->with('success', $message);
            } elseif ($user->role === 'owner') {
                return redirect('/owner/laporan')->with('success', $message);
            } elseif ($user->role === 'admin_cabang') {
                return redirect('/admin-cabang/stok')->with('success', $message);
            } else {
                return redirect('/kasir/transaksi')->with('success', $message);
            }
        }

        // kalau gagal
        return back()->withErrors(['login' => 'Username atau password salah']);
    }

    // logout
    public function logout()
    {
        session()->flush();
        return redirect('/')->with('success', 'Logout berhasil, sampai jumpa kembali! 👋');
    }
}
