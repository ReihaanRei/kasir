<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestStokDetail extends Model
{
    use HasFactory;

    protected $table = 'request_stok_details';

    protected $fillable = [
        'request_stok_id',
        'produk_produksi_id',
        'jumlah_diminta',
        'jumlah_disetujui',
    ];

    public function requestStok()
    {
        return $this->belongsTo(RequestStok::class, 'request_stok_id');
    }

    public function produkProduksi()
    {
        return $this->belongsTo(ProdukProduksi::class, 'produk_produksi_id');
    }
}
