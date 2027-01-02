<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SesiPertemuan extends Model
{
    protected $table = 'sesi_pertemuan';

    protected $fillable = [
        'dibuat_oleh',
        'nama_sesi',
        'tanggal_pertemuan',
        'jenis_pemeriksaan',
        'keterangan',
        'status_sesi',
    ];

    protected $casts = [
        'tanggal_pertemuan' => 'date',
    ];

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function pemeriksaanIbu(): HasMany
    {
        return $this->hasMany(
            PemeriksaanIbuHamil::class,
            'sesi_pertemuan_id'
        );
    }

    public function pemeriksaanBalita(): HasMany
    {
        return $this->hasMany(
            PemeriksaanBalita::class,
            'sesi_pertemuan_id'
        );
    }
}