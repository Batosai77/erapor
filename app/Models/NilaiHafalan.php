<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NilaiHafalan extends Model
{
    protected $table = 'nilai_hafalan';
    protected $primaryKey = 'id_hafalan';

    protected $fillable = [
        'santri_id',
        'user_id',
        'semester_id',
        'nama_surah_atau_doa',
        'status_hafalan',
        'tanggal_setor'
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
