<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cabang extends Model
{
    protected $fillable = ['nama', 'alamat'];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
