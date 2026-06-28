<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $fillable = [
        'transaksi_id',
        'barang_id',
        'jumlah',
        'subtotal'
    ];

    // ======================
    // RELASI
    // ======================

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function komposisis()
    {
        return $this->hasMany(DetailTransaksiKomposisi::class, 'detail_transaksi_id');
    }
}
