<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ibu extends Model
{
    protected $table = 'ibu';

    protected $fillable = [
        'user_id',
        'nama',
        'nik',
        'tanggal_lahir',
        'alamat',
        'no_hp',
        'tanggal_hpht',
        'status_kehamilan',
    ];

    public function pemeriksaan()
    {
        return $this->hasMany(PemeriksaanIbuHamil::class, 'ibu_id');
    }

    public function balitas(): HasMany
    {
        return $this->hasMany(Balita::class, 'ibu_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
fitur-pemeriksaan
}

}
main
