<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Balita extends Model
{
    protected $table = 'balita';

    protected $fillable = [
        'ibu_id',
        'nama',
        'nik',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
    ];

    public function pemeriksaan()
    {
        return $this->hasMany(PemeriksaanBalita::class, 'balita_id');
    }

    public function ibu(): BelongsTo
    {
        return $this->belongsTo(Ibu::class, 'ibu_id');
    }
}
