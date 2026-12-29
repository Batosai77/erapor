<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\Kelas;
use Illuminate\Http\Request;

class SantriController extends Controller
{
    // 1. Menampilkan Daftar Santri (Read)
    public function index()
    {
        $santris = Santri::with('kelas')->orderBy('nama_santri', 'asc')->get();
        return view('santri.index', compact('santris'));
    }

    // 2. Menampilkan Form Tambah Santri (Create)
    public function create()
    {
        $kelases = Kelas::all();
        return view('santri.create', compact('kelases'));
    }

    // 3. Menyimpan Data Santri Baru (Store)
    public function store(Request $request)
    {
        $request->validate([
            'nama_santri' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'nama_orang_tua' => 'required|string|max:255',
            'tanggal_masuk' => 'required|date',
            'kelas_id' => 'required|exists:kelases,id',
            'alamat' => 'required|string',
            'status_aktif' => 'required|in:Aktif,Lulus,Keluar',
        ]);

        Santri::create($request->all());

        return redirect('/santri')->with('success', 'Data santri berhasil ditambahkan!');
    }

    // 4. Menampilkan Form Edit Santri (Edit)
    public function edit($id)
    {
        $santri = Santri::findOrFail($id);
        $kelases = Kelas::all();
        return view('santri.edit', compact('santri', 'kelases'));
    }

    // 5. Memperbarui Data Santri (Update)
    public function update(Request $request, $id)
    {
        $santri = Santri::findOrFail($id);

        $request->validate([
            'nama_santri' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'nama_orang_tua' => 'required|string|max:255',
            'tanggal_masuk' => 'required|date',
            'kelas_id' => 'required|exists:kelases,id',
            'alamat' => 'required|string',
            'status_aktif' => 'required|in:Aktif,Lulus,Keluar',
        ]);

        $santri->update($request->all());

        return redirect('/santri')->with('success', 'Data santri berhasil diperbarui!');
    }

    // 6. Menghapus Data Santri (Delete)
    public function destroy($id)
    {
        $santri = Santri::findOrFail($id);
        $santri->delete();

        return redirect('/santri')->with('success', 'Data santri berhasil dihapus!');
    }
}