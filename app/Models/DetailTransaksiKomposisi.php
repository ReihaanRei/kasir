<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksiKomposisi extends Model
{
    protected $table = 'detail_transaksi_komposisis';

    protected $fillable = [
        'detail_transaksi_id',
        'produk_produksi_id',
        'jumlah'
    ];

    public function detailTransaksi()
    {
        return $this->belongsTo(DetailTransaksi::class, 'detail_transaksi_id');
    }

    public function produkProduksi()
    {
        return $this->belongsTo(ProdukProduksi::class, 'produk_produksi_id');
    }
}
