<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $fillable = [
        'mata_kuliah',
        'hari','jam',
        'ruang_id'
    ];

    public function ruang()
    {
        return $this->belongsTo(Ruang::class);
    }
}
