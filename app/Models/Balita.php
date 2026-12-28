<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Balita extends Model
{
    protected $table = 'balita';

    public function pemeriksaan()
    {
        return $this->hasMany(PemeriksaanBalita::class, 'balita_id');
    }
}
