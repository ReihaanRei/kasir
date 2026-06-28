<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdukProduksi extends Model
{
    protected $table = 'produk_produksis';

    protected $fillable = [
        'nama',
        'kategori_id'
    ];

    public function stoks()
    {
        return $this->hasMany(Stok::class, 'produk_produksi_id');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function reseps()
    {
        return $this->hasMany(Resep::class, 'produk_produksi_id');
    }
}
