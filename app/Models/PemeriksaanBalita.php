<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemeriksaanBalita extends Model
{
    protected $table = 'pemeriksaan_balita';

public function balita()
{
    return $this->belongsTo(Balita::class);
}

public function konsultasi()
{
    return $this->hasMany(Konsultasi::class, 'pemeriksaan_balita_id');
}
}
