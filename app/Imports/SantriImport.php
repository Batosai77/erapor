<?php

namespace App\Imports;

use App\Models\Kelas;
use App\Models\Santri;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class SantriImport extends DefaultValueBinder implements SkipsEmptyRows, ToCollection, WithCalculatedFormulas, WithCustomValueBinder, WithHeadingRow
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
        foreach ($rows as $index => $row) {
            $namaSantri = trim((string) ($row['nama_lengkap'] ?? ''));
            if ($namaSantri === '') {
                continue;
            }

            $nik = $this->cleanDigits($row['nik'] ?? null);

            // File Excel memakai header "nisn"; fallback ke "nis" jika sudah diganti
            $rawNis = $row['nis'] ?? $row['nisn'] ?? null;
            $nis = $this->resolveNis($rawNis, $row['no'] ?? ($index + 1));

            $tempatLahir = trim((string) ($row['tempat_lahir'] ?? '')) ?: null;
            $tanggalLahir = $this->normalizeDate($row['tanggal_lahir'] ?? null);

            // Jika kolom tanggal_masuk tidak ada / kosong di Excel, default ke hari ini
            $rawTanggalMasuk = $row['tanggal_masuk'] ?? $row['tgl_masuk'] ?? null;
            $tanggalMasuk = $this->normalizeDate($rawTanggalMasuk) ?? now()->toDateString();

            $namaKelas = $this->normalizeKelas($row['rombel'] ?? null);
            $kelas = Kelas::firstOrCreate(['nama_kelas' => $namaKelas]);

            $data = [
                'nik' => $nik,
                'nis' => $nis,
                'nama_santri' => $namaSantri,
                'tempat_lahir' => $tempatLahir,
                'tanggal_lahir' => $tanggalLahir,
                'jenis_kelamin' => $this->normalizeGender($row['jenis_kelamin'] ?? null),
                'nama_orang_tua' => trim((string) ($row['nama_ortu'] ?? '')) ?: '-',
                'tanggal_masuk' => $tanggalMasuk,
                'kelas_id' => $kelas->id,
                'alamat' => trim((string) ($row['alamat'] ?? '')) ?: '-',
                'status_aktif' => $this->normalizeStatus($row['status_keaktifan'] ?? null),
            ];

            $uniqueKey = match (true) {
                $nik !== null => ['nik' => $nik],
                $nis !== null => ['nis' => $nis],
                default => ['nama_santri' => $namaSantri, 'nama_orang_tua' => $data['nama_orang_tua']],
            };

            Santri::updateOrCreate($uniqueKey, $data);
        }
    }

    private function resolveNis(mixed $value, mixed $noUrut): ?string
    {
        if ($value === null) {
            return null;
        }

        $text = trim((string) $value);
        if ($text === '') {
            return null;
        }

        if (str_starts_with($text, '=')) {
            $seq = (int) preg_replace('/\D+/', '', (string) $noUrut);

            return $seq > 0 ? sprintf('07592022%04d', $seq) : null;
        }

        return $this->cleanDigits($text);
    }

    private function cleanDigits(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $cleaned = preg_replace('/\D+/', '', (string) $value);

        return $cleaned !== '' ? $cleaned : null;
    }

    private function normalizeDate(mixed $value): ?string
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        if (is_numeric($value)) {
            return Carbon::instance(ExcelDate::excelToDateTimeObject((float) $value))->toDateString();
        }

        $raw = trim((string) $value);

        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y', 'Y/m/d'] as $format) {
            try {
                $parsed = Carbon::createFromFormat($format, $raw);
                if ($parsed !== false && $parsed->format($format) === $raw) {
                    return $parsed->toDateString();
                }
            } catch (\Throwable) {
                // Lanjut ke format berikutnya
            }
        }

        try {
            return Carbon::parse($raw)->toDateString();
        } catch (\Throwable) {
            return null;
        }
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
