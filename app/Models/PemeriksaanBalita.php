<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PemeriksaanBalita extends Model
{
    protected $table = 'pemeriksaan_balita';

 fitur-pemeriksaan
    protected $fillable = [
        'balita_id',
        'sesi_pertemuan_id',
        'kader_id',
        'tanggal_pemeriksaan',
        'berat_badan',
        'tinggi_badan',
        'lingkar_lengan',
        'lingkar_kepala',
        'cara_pengukuran',
        'z_score_tb_u',
        'status_stunting',
        'catatan',
        'status_review',
    ];

    protected $casts = [
        'tanggal_pemeriksaan' => 'date',
    ];

    public function balita(): BelongsTo
    {
        return $this->belongsTo(Balita::class, 'balita_id');
    }

    public function sesi(): BelongsTo
    {
        return $this->belongsTo(SesiPertemuan::class, 'sesi_pertemuan_id');
    }

    public function kader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kader_id');
    }
}
public function balita()
{
    return $this->belongsTo(Balita::class);
}

public function konsultasi()
{
    return $this->hasMany(Konsultasi::class, 'pemeriksaan_balita_id');
}
}
 main
