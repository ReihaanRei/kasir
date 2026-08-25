<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestStokHistory extends Model
{
    use HasFactory;

    protected $table = 'request_stok_histories';

    protected $fillable = [
        'request_stok_id',
        'user_id',
        'aksi',
        'keterangan',
    ];

    public function requestStok()
    {
        return $this->belongsTo(RequestStok::class, 'request_stok_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
