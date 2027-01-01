<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\NilaiHafalan;
use App\Models\NilaiIqra;
use App\Models\Santri;
use App\Models\Semester;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AcademicController extends Controller
{
    // Menampilkan Jurnal Monitoring Akademik
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $semesterAktif = Semester::where('is_aktif', true)->first();

        if (! $semesterAktif) {
            return view('academic.index', [
                'iqraRecords' => collect(),
                'hafalanRecords' => collect(),
                'semesterAktif' => null,
            ]);
        }

        $iqraRecords = NilaiIqra::with(['santri', 'guru'])
            ->where('semester_id', $semesterAktif->id)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('jilid', 'like', "%{$search}%")
                        ->orWhere('halaman', 'like', "%{$search}%")
                        ->orWhere('catatan_keterangan', 'like', "%{$search}%")
                        ->orWhereHas('santri', function ($santriQuery) use ($search) {
                            $santriQuery->where('nama_santri', 'like', "%{$search}%");
                        })
                        ->orWhereHas('guru', function ($guruQuery) use ($search) {
                            $guruQuery->where('username', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('tanggal_input', 'desc')
            ->get();

        $hafalanRecords = NilaiHafalan::with(['santri', 'guru'])
            ->where('semester_id', $semesterAktif->id)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_surah_atau_doa', 'like', "%{$search}%")
                        ->orWhere('status_hafalan', 'like', "%{$search}%")
                        ->orWhereHas('santri', function ($santriQuery) use ($search) {
                            $santriQuery->where('nama_santri', 'like', "%{$search}%");
                        })
                        ->orWhereHas('guru', function ($guruQuery) use ($search) {
                            $guruQuery->where('username', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('tanggal_setor', 'desc')
            ->get();

        return view('academic.index', compact('iqraRecords', 'hafalanRecords', 'semesterAktif'));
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

        if (! $semesterAktif) {
            return back()
                ->withInput()
                ->with('error', 'Tidak ada semester aktif yang ditemukan.');
        }

        $baseRules = [
            'tipe_log' => ['required', Rule::in(['iqra', 'hafalan'])],
            'santri_id' => ['required', 'exists:santris,id_santri'],
            'tanggal' => ['required', 'date'],
        ];

        $specificRules = $request->input('tipe_log') === 'iqra'
            ? [
                'jilid' => ['required', 'string'],
                'halaman' => ['required', 'string'],
                'catatan_keterangan' => ['nullable', 'string'],
            ]
            : [
                'nama_surah_atau_doa' => ['required', 'string', 'max:255'],
                'status_hafalan' => ['required', Rule::in(['Belum Lancar', 'Lancar', 'Mumtaz'])],
            ];

        $validated = $request->validate(array_merge($baseRules, $specificRules));

        $userId = Auth::id();
        $semesterId = $semesterAktif->id;

        DB::transaction(function () use ($validated, $userId, $semesterId): void {
            if ($validated['tipe_log'] === 'iqra') {
                NilaiIqra::create([
                    'santri_id' => $validated['santri_id'],
                    'user_id' => $userId,
                    'semester_id' => $semesterId,
                    'jilid' => $validated['jilid'],
                    'halaman' => $validated['halaman'],
                    'catatan_keterangan' => $validated['catatan_keterangan'] ?? 'Sangat baik',
                    'tanggal_input' => $validated['tanggal'],
                ]);
            } else {
                NilaiHafalan::create([
                    'santri_id' => $validated['santri_id'],
                    'user_id' => $userId,
                    'semester_id' => $semesterId,
                    'nama_surah_atau_doa' => $validated['nama_surah_atau_doa'],
                    'status_hafalan' => $validated['status_hafalan'],
                    'tanggal_setor' => $validated['tanggal'],
                ]);
            }

            Absensi::firstOrCreate(
                [
                    'santri_id' => $validated['santri_id'],
                    'tanggal' => $validated['tanggal'],
                    'semester_id' => $semesterId,
                ],
                [
                    'status' => 'Hadir',
                    'keterangan' => '-',
                ]
            );
        });

        $message = $validated['tipe_log'] === 'iqra'
            ? 'Catatan membaca Iqra berhasil disimpan!'
            : 'Catatan setoran hafalan berhasil disimpan!';

        return redirect()
            ->route('monitoring.index')
            ->with('success', $message);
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
