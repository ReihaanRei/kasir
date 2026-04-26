<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Cabang;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function barang()
    {
        return view('admin.kelolaBarang');
    }

    public function cabang(Request $request)
    {
        $query = Cabang::query();

        // SEARCH
        if ($request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        $cabangs = $query->get();

        return view('admin.kelolaCabang', compact('cabangs'));
    }

    public function pengguna(Request $request)
    {
        $query = User::with('cabang');

        // SEARCH
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')->orWhere('username', 'like', '%' . $request->search . '%');
            });
        }

        // ROLE
        if ($request->role && $request->role != 'all') {
            $query->where('role', $request->role);
        }

        // CABANG 🔥
        if ($request->cabang && $request->cabang != 'all') {
            $query->where('cabang_id', $request->cabang);
        }

        $users = $query->get();
        $cabangs = Cabang::all();

        return view('admin.kelolaPengguna', compact('users', 'cabangs'));
    }

    public function stok()
    {
        return view('admin.kelolaStok');
    }

    public function laporan()
    {
        return view('admin.laporanPenjualan');
    }

    public function storeUser(Request $request)
    {
        // validasi
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username,',
            'role' => 'required',
            'password' => 'nullable|min:3',
            'cabang_id' => 'nullable|exists:cabangs,id',
        ]);
        // simpan ke database
        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => strtolower($request->role),
            'cabang_id' => $request->cabang_id,
        ]);

        return redirect()->back()->with('success', 'Pengguna berhasil ditambahkan');
    }

    public function updateUser(Request $request)
    {
        $user = User::findOrFail($request->id);

        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username,' . $user->id,
            'role' => 'required',
            'password' => 'nullable|min:3',
            'cabang_id' => 'nullable|exists:cabangs,id',
        ]);

        $user->update([
            'name' => $request->name,
            'username' => $request->username,
            'role' => strtolower($request->role),
            'cabang_id' => $request->cabang_id, // 🔥 WAJIB
            'password' => $request->password ? Hash::make($request->password) : $user->password,
        ]);

        return back()->with('success', 'Pengguna berhasil diupdate');
    }

    public function storeCabang(Request $request)
    {
        $request->validate([
            'nama' => 'required',
        ]);

        Cabang::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
        ]);

        return back()->with('success', 'Cabang berhasil ditambahkan');
    }

    public function updateCabang(Request $request)
    {
        $cabang = Cabang::findOrFail($request->id);

        $request->validate([
            'nama' => 'required',
        ]);

        $cabang->update([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
        ]);

        return back()->with('success', 'Cabang berhasil diupdate');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus');
    }

    public function deleteCabang($id)
    {
        $cabang = Cabang::findOrFail($id);

        if ($cabang->users()->count() > 0) {
            return back()->with('error', 'Cabang masih digunakan oleh user');
        }

        $cabang->delete();

        return back()->with('success', 'Cabang berhasil dihapus');
    }
}
