<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruang extends Model
{
    protected $fillable = [
        'nama_ruang',
        'lokasi',
    ];

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class);
    }
}
