<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestStok extends Model
{
    use HasFactory;

    protected $table = 'request_stoks';

    protected $fillable = [
        'kode_request',
        'cabang_id',
        'user_id',
        'status',
        'catatan',
    ];

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'cabang_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function details()
    {
        return $this->hasMany(RequestStokDetail::class, 'request_stok_id');
    }

    public function histories()
    {
        return $this->hasMany(RequestStokHistory::class, 'request_stok_id')->latest();
    }
}
