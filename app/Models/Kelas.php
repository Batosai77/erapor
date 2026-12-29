<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    protected $table = 'kelases';
    protected $fillable = ['nama_kelas'];

    // Relasi: Satu Kelas memiliki banyak Santri
    public function santris(): HasMany
    {
        return $this->hasMany(Santri::class, 'kelas_id');
    }
}
