<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Santri extends Model
{
    protected $table = 'santris';
    protected $primaryKey = 'id_santri'; // Sesuai rancangan skripsi Anda

    protected $fillable = [
        'nik',
        'nis',
        'tempat_lahir',
        'tanggal_lahir',
        'nama_santri',
        'jenis_kelamin',
        'nama_orang_tua',
        'tanggal_masuk',
        'kelas_id',
        'alamat',
        'status_aktif'
    ];

    // Relasi: Santri berada di bawah 1 Kelas
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    // Relasi: Santri memiliki banyak nilai Iqra
    public function nilaiIqras(): HasMany
    {
        return $this->hasMany(NilaiIqra::class, 'santri_id', 'id_santri');
    }

    // Relasi: Santri memiliki banyak nilai Hafalan
    public function nilaiHafalans(): HasMany
    {
        return $this->hasMany(NilaiHafalan::class, 'santri_id', 'id_santri');
    }

    // Relasi: Santri memiliki banyak riwayat Absensi
    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class, 'santri_id', 'id_santri');
    }
}
