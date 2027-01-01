<x-layouts.app title="Edit Data Guru - TPQ AL-Ishlah">
    <!-- Header Form -->
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-emerald-100 text-emerald-800 mb-3">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                </path>
            </svg>
        </div>
        <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Edit Data Guru</h2>
        <p class="text-slate-400 text-sm mt-1">Perbarui informasi akun login guru untuk pencatatan akademik</p>
    </div>

    <!-- Jika ada eror validasi dari sistem -->
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded-r-lg">
            <span class="font-semibold">Pembaruan Gagal:</span>
            <ul class="mt-1 list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/guru/' . $guru->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Input Username -->
        <div>
            <label for="username" class="block text-sm font-semibold text-slate-700 mb-1">Username Guru</label>
            <input id="username" type="text" name="username" placeholder="Contoh: ustadzah_fatimah" required
                value="{{ old('username', $guru->username) }}"
                class="block w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
        </div>

        <!-- Input Email -->
        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Alamat Email</label>
            <input id="email" type="email" name="email" placeholder="Contoh: fatimah@alishlah.com" required
                value="{{ old('email', $guru->email) }}"
                class="block w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
        </div>

        <!-- Input Password (Opsional saat edit) -->
        <div>
            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi Baru</label>
            <input id="password" type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah"
                class="block w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
            <p class="text-xs text-slate-400 mt-1.5">Minimal 6 karakter. Biarkan kosong jika kata sandi saat ini tetap
                digunakan.</p>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex items-center justify-end space-x-3 pt-6 border-t border-slate-100">
            <a href="{{ url('/guru') }}"
                class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-lg transition-all">
                Batal
            </a>
            <button type="submit"
                class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all">
                Simpan Perubahan
            </button>
        </div>
    </form>
</x-layouts.app>