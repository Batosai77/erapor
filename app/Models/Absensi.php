<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    protected $table = 'absensis';
    protected $fillable = [
        'santri_id',
        'semester_id',
        'tanggal',
        'status',
        'keterangan'
    ];

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class, 'santri_id', 'id_santri');
    }
}
