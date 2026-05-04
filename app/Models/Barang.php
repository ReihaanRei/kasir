<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barangs';

    protected $fillable = ['nama', 'harga', 'gambar', 'kategori_id'];

    protected $casts = [
        'harga' => 'integer',
    ];

    // FORMAT HARGA
    public function getHargaFormatAttribute()
    {
        return number_format($this->harga, 0, ',', '.');
    }

    // URL GAMBAR
    public function getGambarUrlAttribute()
    {
        if ($this->gambar) {
            return asset('storage/' . $this->gambar);
        }

        return asset('images/no-image.png');
    }

    public function stoks()
    {
        return $this->hasMany(Stok::class);
    }

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'barang_id');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
