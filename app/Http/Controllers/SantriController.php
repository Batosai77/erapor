<?php

namespace App\Http\Controllers;

use App\Imports\SantriImport;
use App\Models\Kelas;
use App\Models\Santri;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class SantriController extends Controller
{
    // 1. Menampilkan Daftar Santri (Read)
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $santris = Santri::with('kelas')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_santri', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%")
                        ->orWhere('nisn', 'like', "%{$search}%")
                        ->orWhere('nama_orang_tua', 'like', "%{$search}%")
                        ->orWhereHas('kelas', function ($kelasQuery) use ($search) {
                            $kelasQuery->where('nama_kelas', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('nama_santri', 'asc')
            ->get();

        return view('santri.index', compact('santris'));
    }

    // 2. Menampilkan Form Tambah Santri (Create)
    public function create()
    {
        $kelases = Kelas::all();

        return view('santri.create', compact('kelases'));
    }

    // 3. Menyimpan Data Santri Baru (Store)
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_santri' => ['required', 'string', 'max:255'],
            'nik' => ['nullable', 'string', 'digits:16', Rule::unique('santris', 'nik')],
            'nisn' => ['nullable', 'string', 'regex:/^\d+$/', 'max:20', Rule::unique('santris', 'nisn')],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'nama_orang_tua' => ['required', 'string', 'max:255'],
            'tanggal_masuk' => ['required', 'date'],
            'kelas_id' => ['required', 'exists:kelases,id'],
            'alamat' => ['required', 'string'],
            'status_aktif' => ['required', Rule::in(['Aktif', 'Lulus', 'Keluar'])],
        ]);

        Santri::create($validated);

        return redirect('/santri')->with('success', 'Data santri berhasil ditambahkan!');
    }

    // 4. Menampilkan Form Edit Santri (Edit)
    public function edit($id)
    {
        $santri = Santri::where('id_santri', $id)->firstOrFail();
        $kelases = Kelas::all();

        return view('santri.edit', compact('santri', 'kelases'));
    }

    // 5. Memperbarui Data Santri (Update)
    public function update(Request $request, $id): RedirectResponse
    {
        $santri = Santri::where('id_santri', $id)->firstOrFail();

        $validated = $request->validate([
            'nik' => [
                'nullable',
                'string',
                'digits:16',
                Rule::unique('santris', 'nik')->ignore($santri->id_santri, 'id_santri'),
            ],
            'nisn' => [
                'nullable',
                'string',
                'regex:/^\d+$/',
                'max:20',
                Rule::unique('santris', 'nisn')->ignore($santri->id_santri, 'id_santri'),
            ],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'nama_orang_tua' => ['required', 'string', 'max:255'],
            'tanggal_masuk' => ['required', 'date'],
            'kelas_id' => ['required', 'exists:kelases,id'],
            'alamat' => ['required', 'string'],
            'status_aktif' => ['required', Rule::in(['Aktif', 'Lulus', 'Keluar'])],
        ]);

        $santri->update($validated);

        return redirect('/santri')->with('success', 'Data santri berhasil diperbarui!');
    }

    // 6. Menghapus Data Santri (Delete)
    public function destroy($id): RedirectResponse
    {
        $santri = Santri::where('id_santri', $id)->firstOrFail();
        $santri->delete();

        return redirect('/santri')->with('success', 'Data santri berhasil dihapus!');
    }

    // 7. Import Data Santri dari Excel
    public function import(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'file_excel' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
            'tahun_masuk' => ['nullable', 'digits:4'],
        ]);

        $tahunMasuk = $validated['tahun_masuk'] ?? '2022';

        try {
            Excel::import(new SantriImport($tahunMasuk), $request->file('file_excel'));

            return back()->with('success', 'Data santri (termasuk NIK & NISN) berhasil diimpor!');
        } catch (Throwable $e) {
            return back()->with('error', 'Gagal mengimpor data santri: '.$e->getMessage());
        }
    }
}
