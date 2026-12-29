<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Guru - TPQ Al-Ishlah</title>
    <!-- Menggunakan CDN Tailwind CSS yang stabil -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    
    <!-- Pembungkus Utama Form (Rata tengah fleksibel) -->
    <div class="max-w-lg w-full bg-white p-8 rounded-2xl shadow-md border border-slate-200/80">
        
        <!-- Header Form -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-emerald-100 text-emerald-800 mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Registrasi Guru Baru</h2>
            <p class="text-slate-400 text-sm mt-1">Daftarkan akun login guru baru untuk pencatatan akademik</p>
        </div>

        <!-- Jika ada eror validasi dari sistem -->
        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded-r-lg">
                <span class="font-semibold">Pendaftaran Gagal:</span> Username atau email sudah digunakan oleh guru lain.
            </div>
        @endif

        <form action="{{ url('/guru') }}" method="POST" class="space-y-6">
            @csrf
            
            <!-- Input Username -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Username Guru</label>
                <input type="text" name="username" placeholder="Contoh: ustadzah_fatimah" required value="{{ old('username') }}"
                       class="block w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
            </div>

            <!-- Input Email -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Alamat Email</label>
                <input type="email" name="email" placeholder="Contoh: fatimah@alishlah.com" required value="{{ old('email') }}"
                       class="block w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
            </div>

            <!-- Input Password -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi Default</label>
                <input type="password" name="password" placeholder="Minimal 6 karakter" required 
                       class="block w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                <p class="text-xs text-slate-400 mt-1.5">Kata sandi ini akan diinfokan kepada guru yang bersangkutan untuk login awal.</p>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex items-center justify-end space-x-3 pt-6 border-t border-slate-100">
                <a href="{{ url('/guru') }}" 
                   class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-lg transition-all">
                    Batal
                </a>
                <button type="submit" 
                        class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all">
                    Daftarkan Guru
                </button>
            </div>
        </form>
    </div>
</body>
</html>