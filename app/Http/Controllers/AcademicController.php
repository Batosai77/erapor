<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\NilaiIqra;
use App\Models\NilaiHafalan;
use App\Models\Semester;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AcademicController extends Controller
{
    // Menampilkan Jurnal Monitoring Akademik
    public function index()
    {
        $semesterAktif = Semester::where('is_aktif', true)->first();
        
        $iqraRecords = NilaiIqra::with(['santri', 'guru'])
            ->where('semester_id', $semesterAktif->id)
            ->orderBy('tanggal_input', 'desc')
            ->get();

        $hafalanRecords = NilaiHafalan::with(['santri', 'guru'])
            ->where('semester_id', $semesterAktif->id)
            ->orderBy('tanggal_setor', 'desc')
            ->get();

        return view('academic.index', compact('iqraRecords', 'hafalanRecords'));
    }

    // Menampilkan Form Entri Nilai Baru
    public function create()
    {
        $santris = Santri::where('status_aktif', 'Aktif')->orderBy('nama_santri', 'asc')->get();
        return view('academic.create', compact('santris'));
    }

    // Menyimpan Setoran Baru (Bisa Iqra atau Hafalan)
    public function store(Request $request)
    {
        $semesterAktif = Semester::where('is_aktif', true)->first();
        $tipeLog = $request->input('tipe_log');

        if ($tipeLog === 'iqra') {
            $request->validate([
                'santri_id' => 'required|exists:santris,id_santri',
                'jilid' => 'required|string',
                'halaman' => 'required|string',
                'catatan_keterangan' => 'nullable|string',
                'tanggal' => 'required|date',
            ]);

            NilaiIqra::create([
                'santri_id' => $request->santri_id,
                'user_id' => Auth::id(),
                'semester_id' => $semesterAktif->id,
                'jilid' => $request->jilid,
                'halaman' => $request->halaman,
                'catatan_keterangan' => $request->catatan_keterangan ?? 'Sangat baik',
                'tanggal_input' => $request->tanggal,
            ]);

            return redirect()->route('monitoring.index')->with('success', 'Catatan membaca Iqra berhasil disimpan!');
        } else {
            $request->validate([
                'santri_id' => 'required|exists:santris,id_santri',
                'nama_surah_atau_doa' => 'required|string|max:255',
                'status_hafalan' => 'required|in:Belum Lancar,Lancar,Mumtaz',
                'tanggal' => 'required|date',
            ]);

            NilaiHafalan::create([
                'santri_id' => $request->santri_id,
                'user_id' => Auth::id(),
                'semester_id' => $semesterAktif->id,
                'nama_surah_atau_doa' => $request->nama_surah_atau_doa,
                'status_hafalan' => $request->status_hafalan,
                'tanggal_setor' => $request->tanggal,
            ]);

            return redirect()->route('monitoring.index')->with('success', 'Catatan setoran hafalan berhasil disimpan!');
        }
    }

    // Menghapus Riwayat Hafalan
    public function destroyHafalan($id)
    {
        NilaiHafalan::destroy($id);
        return redirect()->route('monitoring.index')->with('success', 'Riwayat hafalan telah dihapus.');
    }

    // Menghapus Riwayat Iqra
    public function destroyIqra($id)
    {
        NilaiIqra::destroy($id);
        return redirect()->route('monitoring.index')->with('success', 'Riwayat membaca Iqra telah dihapus.');
    }
}