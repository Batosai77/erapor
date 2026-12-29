<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class GuruController extends Controller
{
    // Fungsi pembantu untuk memastikan hanya Admin yang bisa mengakses
    private function pastikanAdmin()
    {
        if (Auth::user()->role !== 'Admin') {
            abort(403, 'Akses ditolak! Halaman ini hanya untuk Administrator.');
        }
    }

    // 1. Menampilkan Daftar Guru (Read)
    public function index()
    {
        $this->pastikanAdmin();
        $gurus = User::where('role', 'Guru')->orderBy('username', 'asc')->get();
        return view('guru.index', compact('gurus'));
    }

    // 2. Form Tambah Guru (Create)
    public function create()
    {
        $this->pastikanAdmin();
        return view('guru.create');
    }

    // 3. Simpan Guru Baru (Store)
    public function store(Request $request)
    {
        $this->pastikanAdmin();

        $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'role' => 'Guru',
            'password' => Hash::make($request->password),
        ]);

        return redirect('/guru')->with('success', 'Data Guru baru berhasil didaftarkan!');
    }

    // 4. Form Edit Guru (Edit)
    public function edit($id)
    {
        $this->pastikanAdmin();
        $guru = User::findOrFail($id);
        return view('guru.edit', compact('guru'));
    }

    // 5. Perbarui Data Guru (Update)
    public function update(Request $request, $id)
    {
        $this->pastikanAdmin();
        $guru = User::findOrFail($id);

        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6',
        ]);

        $data = [
            'username' => $request->username,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $guru->update($data);

        return redirect('/guru')->with('success', 'Data Guru berhasil diperbarui!');
    }

    // 6. Hapus Data Guru (Delete)
    public function destroy($id)
    {
        $this->pastikanAdmin();
        $guru = User::findOrFail($id);
        $guru->delete();

        return redirect('/guru')->with('success', 'Akun Guru berhasil dihapus.');
    }
}