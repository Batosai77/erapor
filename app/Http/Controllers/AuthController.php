<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses form login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $attemptCredentials = [
            'username' => trim($credentials['username']),
            'password' => $credentials['password'],
            'is_active' => true,
        ];

        if (Auth::attempt($attemptCredentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended('dashboard');
        }

        // Cek apakah username & password benar tetapi akun sedang nonaktif
        if (Auth::validate([
            'username' => $attemptCredentials['username'],
            'password' => $attemptCredentials['password'],
        ])) {
            return back()
                ->withErrors([
                    'username' => 'Akun Anda sedang nonaktif. Hubungi Admin TPQ.',
                ])
                ->onlyInput('username', 'remember');
        }

        return back()
            ->withErrors([
                'username' => 'Username atau password yang Anda masukkan salah.',
            ])
            ->onlyInput('username', 'remember');
    }

    // Mengeluarkan pengguna (Log out)
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}