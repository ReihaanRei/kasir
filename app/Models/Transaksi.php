<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'tanggal_transaksi',
        'id_kasir',
        'id_cabang',
        'total_harga',
        'metode_pembayaran',
        'bayar',
        'kembali'
    ];

    // ======================
    // RELASI
    // ======================

    // ke user (kasir)
    public function kasir()
    {
        return $this->belongsTo(User::class, 'id_kasir');
    }

    // ke cabang
    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang');
    }

    // ke detail transaksi
    public function details()
    {
        return $this->hasMany(DetailTransaksi::class, 'transaksi_id');
    }
}
