<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PemeriksaanIbuHamil extends Model
{
    protected $table = 'pemeriksaan_ibu_hamil';

    protected $fillable = [
        'ibu_id',
        'sesi_pertemuan_id',
        'kader_id',
        'tanggal_pemeriksaan',
        'usia_kehamilan',
        'berat_badan',
        'lila',
        'tekanan_darah',
        'hb',
        'catatan',
        'status_review',
    ];

    protected $casts = [
        'tanggal_pemeriksaan' => 'date',
    ];

    public function ibu(): BelongsTo
    {
        return $this->belongsTo(Ibu::class, 'ibu_id');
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