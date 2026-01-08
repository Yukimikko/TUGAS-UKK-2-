<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ekskul extends Model
{
    protected $table = 'ekskul';
    
    protected $fillable = ['nama', 'nama_instruktur', 'jam_mulai', 'jam_selesai', 'guru_id'];

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function jadwalEkskul(): HasMany
    {
        return $this->hasMany(JadwalEkskul::class);
    }

    public function pilihEkskul(): HasMany
    {
        return $this->hasMany(PilihEkskul::class);
    }

    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }

    public function nilai(): HasMany
    {
        return $this->hasMany(Nilai::class);
    }
}
