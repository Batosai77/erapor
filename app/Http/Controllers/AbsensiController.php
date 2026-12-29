<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Santri;
use App\Models\Semester;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->input('tanggal', now()->toDateString());

        $santris = Santri::with([
            'kelas',
            'absensis' => function ($query) use ($tanggal) {
                $query->whereDate('tanggal', $tanggal);
            },
        ])
            ->orderBy('nama_santri', 'asc')
            ->get();

        return view('absensi.index', compact('santris', 'tanggal'));
    }

    public function create(Request $request)
    {
        $tanggal = $request->input('tanggal', now()->toDateString());

        $santrisBelumAbsen = Santri::with('kelas')
            ->where('status_aktif', 'Aktif')
            ->whereDoesntHave('absensis', function ($query) use ($tanggal) {
                $query->whereDate('tanggal', $tanggal);
            })
            ->orderBy('nama_santri', 'asc')
            ->get();

        return view('absensi.create', compact('santrisBelumAbsen', 'tanggal'));
    }

    public function edit($id)
    {
        $absensi = Absensi::with('santri.kelas')->findOrFail($id);

        return view('absensi.edit', compact('absensi'));
    }

    public function store(Request $request)
    {
        // dd($request);
        $validated = $request->validate([
            'santri_id' => ['required', 'exists:santris,id_santri'],
            'tanggal' => ['required', 'date'],
            'status' => ['required', 'in:Hadir,Alpa'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);
        $semesterAktif = Semester::where('is_aktif', true)->first();
        // Cegah duplikasi absensi untuk santri & tanggal yang sama
        $sudahAda = Absensi::where('santri_id', $validated['santri_id'])
            ->whereDate('tanggal', $validated['tanggal'])
            ->exists();

        if (! $semesterAktif) {
            return back()
                ->withErrors('Belum ada semester aktif yang dikonfigurasi.');
        }
        if ($sudahAda) {
            return back()
                ->withInput()
                ->withErrors([
                    'santri_id' => 'Santri tersebut sudah memiliki data absensi pada tanggal ini.',
                ]);
        }

        Absensi::create([
            ...$validated,
            'semester_id' => $semesterAktif->id,
        ]);

        return redirect('/absensi?tanggal='.$validated['tanggal'])
            ->with('success', 'Data absensi berhasil disimpan.');
    }

    public function update(Request $request, $id)
    {
        $absensi = Absensi::findOrFail($id);

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'status' => ['required', 'in:Hadir,Alpa'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        // Cegah bentrok jika tanggal diubah ke tanggal yang sudah ada absensinya
        $bentrok = Absensi::where('santri_id', $absensi->santri_id)
            ->whereDate('tanggal', $validated['tanggal'])
            ->where('id', '!=', $absensi->id)
            ->exists();

        if ($bentrok) {
            return back()
                ->withInput()
                ->withErrors([
                    'tanggal' => 'Santri ini sudah memiliki absensi pada tanggal tujuan.',
                ]);
        }

        $absensi->update($validated);

        return redirect('/absensi?tanggal='.$validated['tanggal'])
            ->with('success', 'Data absensi berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $absensi = Absensi::findOrFail($id);
        $tanggal = $request->input('tanggal', Carbon::parse($absensi->tanggal)->toDateString());

        $absensi->delete();

        return redirect('/absensi?tanggal='.$tanggal)
            ->with('success', 'Data absensi berhasil dihapus.');
    }
}
