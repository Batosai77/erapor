<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\Semester;
use App\Models\NilaiIqra;
use App\Models\NilaiHafalan;
use App\Models\Absensi;
use Illuminate\Http\Request;

class RaporController extends Controller
{
    // 1. Menampilkan Halaman Daftar Santri untuk Cetak Rapor
    public function index()
    {
        // Ambil data santri aktif dan relasi kelasnya
        $santris = Santri::with('kelas')
            ->where('status_aktif', 'Aktif')
            ->orderBy('nama_santri', 'asc')
            ->get();

        return view('rapor.index', compact('santris'));
    }

    // 2. Mengolah Data Penilaian Rapor Santri per Individu
    public function cetak($id)
    {
        // Ambil data santri berdasarkan ID primary key-nya
        $santri = Santri::with('kelas')->findOrFail($id);
        
        // Ambil semester aktif
        $semesterAktif = Semester::where('is_aktif', true)->first();

        if (!$semesterAktif) {
            return back()->withErrors('Belum ada semester aktif yang dikonfigurasi.');
        }

        // Ambil Capaian Iqra Terakhir (Jilid & Halaman Tertinggi)
        $iqraTerakhir = NilaiIqra::where('santri_id', $id)
            ->where('semester_id', $semesterAktif->id)
            ->orderBy('tanggal_input', 'desc')
            ->first();

        // Ambil Daftar Setoran Hafalan Santri di Semester ini
        $hafalanList = NilaiHafalan::where('santri_id', $id)
            ->where('semester_id', $semesterAktif->id)
            ->orderBy('tanggal_setor', 'desc')
            ->get();

        // Hitung Statistik Presensi Kehadiran
        $totalPresensi = Absensi::where('santri_id', $id)
            ->where('semester_id', $semesterAktif->id)
            ->count();

        $hadir = Absensi::where('santri_id', $id)
            ->where('semester_id', $semesterAktif->id)
            ->where('status', 'Hadir')
            ->count();

        $sakit = Absensi::where('santri_id', $id)
            ->where('semester_id', $semesterAktif->id)
            ->where('status', 'Sakit')
            ->count();

        $izin = Absensi::where('santri_id', $id)
            ->where('semester_id', $semesterAktif->id)
            ->where('status', 'Izin')
            ->count();

        $alfa = Absensi::where('santri_id', $id)
            ->where('semester_id', $semesterAktif->id)
            ->where('status', 'Alfa')
            ->count();

        // Persentase Kehadiran
        $persentaseKehadiran = $totalPresensi > 0 ? round(($hadir / $totalPresensi) * 100) : 0;

        return view('rapor.cetak', compact(
            'santri',
            'semesterAktif',
            'iqraTerakhir',
            'hafalanList',
            'hadir',
            'sakit',
            'izin',
            'alfa',
            'persentaseKehadiran'
        ));
    }
}
