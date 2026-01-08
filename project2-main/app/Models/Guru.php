<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guru extends Model
{
    protected $table = 'guru';
    
    protected $fillable = ['nip', 'nama', 'email', 'user_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function rombel(): HasMany
    {
        return $this->hasMany(Rombel::class);
    }

    public function ekskul(): HasMany
    {
        return $this->hasMany(Ekskul::class);
    }
}
