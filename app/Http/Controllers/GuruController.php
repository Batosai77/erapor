<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    private function pastikanAdmin(): void
    {
        if (Auth::user()->role !== 'Admin') {
            abort(403, 'Akses ditolak! Halaman ini hanya untuk Administrator.');
        }
    }

    public function index()
    {
        $this->pastikanAdmin();

        $gurus = Guru::with('user')
            ->orderBy('nama_lengkap')
            ->get();

        return view('guru.index', compact('gurus'));
    }

    public function create()
    {
        $this->pastikanAdmin();

        return view('guru.create');
    }

    public function store(Request $request)
    {
        $this->pastikanAdmin();

        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'is_active' => ['required', 'boolean'],
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'jenis_kelamin' => ['nullable', Rule::in(['L', 'P'])],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date', 'before_or_equal:today'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'tanggal_mulai_mengajar' => ['nullable', 'date', 'before_or_equal:today'],
        ]);

        DB::transaction(function () use ($validated): void {
            $user = User::create([
                'username' => trim($validated['username']),
                'email' => trim($validated['email']),
                'role' => 'Guru',
                'password' => Hash::make($validated['password']),
                'is_active' => (bool) $validated['is_active'],
            ]);

            Guru::create([
                'user_id' => $user->id,
                'nama_lengkap' => $validated['nama_lengkap'],
                'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                'tempat_lahir' => $validated['tempat_lahir'] ?? null,
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'no_hp' => $validated['no_hp'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
                'tanggal_mulai_mengajar' => $validated['tanggal_mulai_mengajar'] ?? now()->toDateString(),
            ]);
        });

        return redirect('/guru')->with('success', 'Data Guru baru berhasil didaftarkan!');
    }

    public function edit($id)
    {
        $this->pastikanAdmin();

        $guru = Guru::with('user')->findOrFail($id);

        return view('guru.edit', compact('guru'));
    }

    public function update(Request $request, $id)
    {
        $this->pastikanAdmin();

        $guru = Guru::with('user')->findOrFail($id);
        $user = $guru->user;

        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6'],
            'is_active' => ['required', 'boolean'],
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'jenis_kelamin' => ['nullable', Rule::in(['L', 'P'])],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date', 'before_or_equal:today'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'tanggal_mulai_mengajar' => ['nullable', 'date', 'before_or_equal:today'],
        ]);

        DB::transaction(function () use ($validated, $guru, $user): void {
            $userData = [
                'username' => trim($validated['username']),
                'email' => trim($validated['email']),
                'is_active' => (bool) $validated['is_active'],
            ];

            if (! empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $user->update($userData);

            $guru->update([
                'nama_lengkap' => $validated['nama_lengkap'],
                'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                'tempat_lahir' => $validated['tempat_lahir'] ?? null,
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'no_hp' => $validated['no_hp'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
                'tanggal_mulai_mengajar' => $validated['tanggal_mulai_mengajar'] ?? null,
            ]);
        });

        return redirect('/guru')->with('success', 'Data Guru berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $this->pastikanAdmin();

        $guru = Guru::with('user')->findOrFail($id);

        DB::transaction(function () use ($guru): void {
            $user = $guru->user;
            $guru->delete();
            $user?->delete();
        });

        return redirect('/guru')->with('success', 'Akun Guru berhasil dihapus.');
    }
}