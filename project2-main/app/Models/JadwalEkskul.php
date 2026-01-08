<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalEkskul extends Model
{
    protected $table = 'jadwal_ekskul';
    
    protected $fillable = ['ekskul_id', 'hari'];

    public function ekskul(): BelongsTo
    {
        return $this->belongsTo(Ekskul::class);
    }
}
