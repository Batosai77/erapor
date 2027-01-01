<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\NilaiHafalan;
use App\Models\NilaiIqra;
use App\Models\Santri;
use App\Models\Semester;
use Illuminate\Http\Request;

class RaporController extends Controller
{
    // 1. Menampilkan Halaman Daftar Santri untuk Cetak Rapor
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        // Ambil data santri aktif dan relasi kelasnya + filter pencarian
        $santris = Santri::with('kelas')
            ->where('status_aktif', 'Aktif')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_santri', 'like', "%{$search}%")
                        ->orWhere('nama_orang_tua', 'like', "%{$search}%")
                        ->orWhereHas('kelas', function ($kelasQuery) use ($search) {
                            $kelasQuery->where('nama_kelas', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('nama_santri', 'asc')
            ->get();

        return view('rapor.index', compact('santris'));
    }

    // 2. Mengolah Data Penilaian Rapor Santri per Individu
    public function cetak($id)
    {
        $santri = Santri::with('kelas')->findOrFail($id);

        $semesterAktif = Semester::where('is_aktif', true)->first();

        if (! $semesterAktif) {
            return back()->withErrors('Belum ada semester aktif yang dikonfigurasi.');
        }

        $iqraTerakhir = NilaiIqra::where('santri_id', $id)
            ->where('semester_id', $semesterAktif->id)
            ->orderBy('tanggal_input', 'desc')
            ->first();

        $hafalanList = NilaiHafalan::where('santri_id', $id)
            ->where('semester_id', $semesterAktif->id)
            ->orderBy('tanggal_setor', 'desc')
            ->get();

        $totalPresensi = Absensi::where('santri_id', $id)
            ->where('semester_id', $semesterAktif->id)
            ->count();

        $hadir = Absensi::where('santri_id', $id)
            ->where('semester_id', $semesterAktif->id)
            ->where('status', 'Hadir')
            ->count();

        $alfa = Absensi::where('santri_id', $id)
            ->where('semester_id', $semesterAktif->id)
            ->where('status', 'Alpa')
            ->count();

        $persentaseKehadiran = $totalPresensi > 0 ? round(($hadir / $totalPresensi) * 100) : 0;

        return view('rapor.cetak', compact(
            'santri',
            'semesterAktif',
            'iqraTerakhir',
            'hafalanList',
            'hadir',
            'alfa',
            'persentaseKehadiran'
        ));
    }
}