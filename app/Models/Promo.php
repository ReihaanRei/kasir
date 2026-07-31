<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Promo extends Model
{
    protected $table = 'promos';

    protected $fillable = [
        'nama_promo',
        'deskripsi',
        'barang_id',
        'tipe_diskon',
        'nilai_diskon',
        'min_qty',
        'max_qty_diskon',
        'tanggal_mulai',
        'tanggal_selesai',
        'is_aktif',
    ];

    protected $casts = [
        'nilai_diskon' => 'float',
        'min_qty' => 'integer',
        'max_qty_diskon' => 'integer',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'is_aktif' => 'boolean',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function getStatusCodeAttribute()
    {
        if (!$this->is_aktif) {
            return 'nonaktif';
        }

        $today = Carbon::today();
        $start = Carbon::parse($this->tanggal_mulai)->startOfDay();
        $end = Carbon::parse($this->tanggal_selesai)->endOfDay();

        if ($today->lt($start)) {
            return 'belum_dimulai';
        }

        if ($today->gt($end)) {
            return 'berakhir';
        }

        return 'aktif';
    }

    public function getStatusLabelAttribute()
    {
        switch ($this->status_code) {
            case 'aktif':
                return 'Aktif';
            case 'nonaktif':
                return 'Nonaktif';
            case 'belum_dimulai':
                return 'Belum Dimulai';
            case 'berakhir':
                return 'Berakhir';
            default:
                return '-';
        }
    }

    public function getDiskonFormatAttribute()
    {
        if ($this->tipe_diskon === 'persen') {
            return (float) $this->nilai_diskon . '%';
        }
        return 'Rp ' . number_format($this->nilai_diskon, 0, ',', '.');
    }
}
