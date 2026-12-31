<?php

namespace App\Imports;

use App\Models\Kelas;
use App\Models\Santri;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;

class SantriImport extends DefaultValueBinder implements
    ToCollection,
    WithHeadingRow,
    SkipsEmptyRows,
    WithCustomValueBinder
{
    public function bindValue(Cell $cell, $value): bool
    {
        if (in_array($cell->getColumn(), ['C', 'D'], true) && $value !== null && $value !== '') {
            $cell->setValueExplicit(trim((string) $value), DataType::TYPE_STRING);

            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            $namaSantri = trim((string) ($row['nama_lengkap'] ?? ''));
            if ($namaSantri === '') {
                continue;
            }

            $nik = $this->cleanDigits($row['nik'] ?? null);
            $nisn = $this->cleanDigits($row['nisn'] ?? null);

            $namaKelas = $this->normalizeKelas($row['rombel'] ?? null);
            $kelas = Kelas::firstOrCreate(['nama_kelas' => $namaKelas]); 
            $data = [
                'nik' => $nik,
                'nisn' => $nisn,
                'nama_santri' => $namaSantri,
                'jenis_kelamin' => $this->normalizeGender($row['jenis_kelamin'] ?? null),
                'nama_orang_tua' => trim((string) ($row['nama_ortu'] ?? '')) ?: '-',
                'tanggal_masuk' => now()->toDateString(),
                'kelas_id' => $kelas->id, 
                'alamat' => trim((string) ($row['alamat'] ?? '')) ?: '-',
                'status_aktif' => $this->normalizeStatus($row['status_keaktifan'] ?? null),
            ];

            $uniqueKey = match (true) {
                $nik !== null => ['nik' => $nik],
                $nisn !== null => ['nisn' => $nisn],
                default => ['nama_santri' => $namaSantri, 'nama_orang_tua' => $data['nama_orang_tua']],
            };

            Santri::updateOrCreate($uniqueKey, $data);
        }
    }

    private function cleanDigits(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $cleaned = preg_replace('/\D+/', '', (string) $value);

        return $cleaned !== '' ? $cleaned : null;
    }

    private function normalizeGender(mixed $value): string
    {
        $gender = strtolower(trim((string) $value));

        return match ($gender) {
            'l', 'laki-laki', 'laki laki', 'lk' => 'L',
            'p', 'perempuan', 'pr' => 'P',
            default => 'L',
        };
    }

    private function normalizeKelas(mixed $value): string
    {
        $text = preg_replace('/\s+/', ' ', trim((string) $value));

        return $text !== '' ? ucwords(strtolower($text)) : 'Kelas 1';
    }

    private function normalizeStatus(mixed $value): string
    {
        $status = strtolower(trim((string) $value));

        return match ($status) {
            'aktif' => 'Aktif',
            'lulus' => 'Lulus',
            'keluar', 'nonaktif', 'tidak aktif' => 'Keluar',
            default => 'Aktif',
        };
    }
}