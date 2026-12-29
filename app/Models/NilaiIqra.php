<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NilaiIqra extends Model
{
    protected $table = 'nilai_iqra';
    protected $primaryKey = 'id_iqra';

    protected $fillable = [
        'santri_id',
        'user_id',
        'semester_id',
        'jilid',
        'halaman',
        'catatan_keterangan',
        'tanggal_input'
    ];

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class, 'santri_id', 'id_santri');
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class, 'semester_id');
    }
}
