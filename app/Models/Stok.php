<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stok extends Model
{
    protected $table = 'stoks';

    protected $fillable = [
        'produk_produksi_id',
        'cabang_id',
        'stok'
    ];

    public function produkProduksi()
    {
        return $this->belongsTo(ProdukProduksi::class, 'produk_produksi_id');
    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class);
    }
}
