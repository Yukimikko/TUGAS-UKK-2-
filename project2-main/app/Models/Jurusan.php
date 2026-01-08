<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jurusan extends Model
{
    protected $table = 'jurusan';
    
    protected $fillable = ['nama'];

    public function rombel(): HasMany
    {
        return $this->hasMany(Rombel::class);
    }
}
