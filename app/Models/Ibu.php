<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ibu extends Model
{
    protected $table = 'ibu';

    public function pemeriksaan()
    {
        return $this->hasMany(PemeriksaanIbuHamil::class, 'ibu_id');
    }
}
