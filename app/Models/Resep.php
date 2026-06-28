<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    protected $table = 'reseps';

    protected $fillable = [
        'barang_id',
        'produk_produksi_id',
        'jumlah'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function produkProduksi()
    {
        return $this->belongsTo(ProdukProduksi::class, 'produk_produksi_id');
    }
}
