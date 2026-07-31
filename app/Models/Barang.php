<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barangs';

    protected $fillable = ['nama', 'harga', 'gambar', 'kategori_id', 'is_mix', 'total_pcs'];

    protected $casts = [
        'harga' => 'integer',
        'is_mix' => 'boolean',
        'total_pcs' => 'integer',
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

    public function reseps()
    {
        return $this->hasMany(Resep::class, 'barang_id');
    }

    public function promos()
    {
        return $this->hasMany(Promo::class, 'barang_id');
    }
}
