<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemeriksaanIbuHamil extends Model
{
    protected $table = 'pemeriksaan_ibu_hamil';

public function ibu()
{
    return $this->belongsTo(Ibu::class);
}

public function konsultasi()
{
    return $this->hasMany(Konsultasi::class, 'pemeriksaan_ibu_id');
}
}
