<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokHistory extends Model
{
    protected $table = 'stok_histories';

    protected $fillable = [
        'produk_produksi_id',
        'cabang_id',
        'user_id',
        'aksi',
        'jumlah',
        'stok_sebelum',
        'stok_sesudah',
        'keterangan',
    ];

    public function produkProduksi()
    {
        return $this->belongsTo(ProdukProduksi::class, 'produk_produksi_id');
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
