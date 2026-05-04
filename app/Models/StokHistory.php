<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokHistory extends Model
{
    protected $fillable = [
        'barang_id',
        'cabang_id',
        'user_id',
        'aksi',
        'jumlah',
        'stok_sebelum',
        'stok_sesudah',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
