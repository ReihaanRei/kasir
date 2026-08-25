<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $table = 'users';

    protected $fillable = ['name', 'username', 'password', 'role', 'cabang_id', 'is_aktif'];

    protected $hidden = ['password'];

    protected $casts = [
        'is_aktif' => 'boolean',
    ];

    // helper role
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isKasir()
    {
        return $this->role === 'kasir';
    }

    public function isOwner()
    {
        return $this->role === 'owner';
    }

    public function isAdminCabang()
    {
        return $this->role === 'admin_cabang';
    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class);
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'id_kasir');
    }
}
