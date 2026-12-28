<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Konsultasi extends Model
{
    protected $table = 'konsultasi';

    protected $fillable = [
        'pemeriksaan_ibu_id',
        'pemeriksaan_balita_id',
        'bidan_id',
        'tanggal_konsultasi',
        'keluhan',
        'hasil_konsultasi',
        'arahan',
        'tindak_lanjut',
    ];

    protected $casts = [
        'tanggal_konsultasi' => 'date',
    ];

    public function pemeriksaanIbu()
    {
        return $this->belongsTo(PemeriksaanIbuHamil::class, 'pemeriksaan_ibu_id');
    }

    public function pemeriksaanBalita()
    {
        return $this->belongsTo(PemeriksaanBalita::class, 'pemeriksaan_balita_id');
    }

    public function bidan()
    {
        return $this->belongsTo(User::class, 'bidan_id');
    }
}
