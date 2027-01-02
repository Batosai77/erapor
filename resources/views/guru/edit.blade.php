<x-layouts.app title="Edit Data Guru - TPQ AL-Ishlah">
    @php
        $user = $guru->user ?? $guru;
        $tanggalLahir =
            $guru->tanggal_lahir instanceof \Carbon\CarbonInterface
                ? $guru->tanggal_lahir->format('Y-m-d')
                : \Illuminate\Support\Str::substr((string) ($guru->tanggal_lahir ?? ''), 0, 10);

        $tanggalMulaiMengajar =
            $guru->tanggal_mulai_mengajar instanceof \Carbon\CarbonInterface
                ? $guru->tanggal_mulai_mengajar->format('Y-m-d')
                : \Illuminate\Support\Str::substr((string) ($guru->tanggal_mulai_mengajar ?? ''), 0, 10);
    @endphp

    <div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
        <!-- Header Form -->
        <div class="text-center mb-8">
            <div
                class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-emerald-100 text-emerald-800 mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                    </path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Edit Data Guru</h2>
            <p class="text-slate-400 text-sm mt-1">Perbarui akun login dan profil guru untuk pencatatan akademik</p>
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

            <div class="space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Akun Login</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="username" class="block text-sm font-semibold text-slate-700 mb-1">Username
                            Guru</label>
                        <input id="username" type="text" name="username" placeholder="Contoh: ustadzah_fatimah"
                            required value="{{ old('username', $user->username ?? '') }}" autocomplete="off"
                            class="block w-full px-3.5 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Alamat
                            Email</label>
                        <input id="email" type="email" name="email" placeholder="Contoh: fatimah@alishlah.com"
                            required value="{{ old('email', $user->email ?? '') }}" autocomplete="off"
                            class="block w-full px-3.5 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi
                            Baru</label>
                        <input id="password" type="password" name="password"
                            placeholder="Kosongkan jika tidak ingin mengubah" autocomplete="new-password"
                            class="block w-full px-3.5 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                        <p class="text-xs text-slate-400 mt-1.5">Minimal 6 karakter. Kosongkan jika tetap memakai kata
                            sandi lama.</p>
                    </div>

                    <div>
                        <label for="is_active" class="block text-sm font-semibold text-slate-700 mb-1">Status
                            Akun</label>
                        <select id="is_active" name="is_active" required
                            class="block w-full px-3.5 py-2.5 border border-slate-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                            <option value="1" @selected((string) old('is_active', (int) ($user->is_active ?? 1)) === '1')>Aktif (Bisa Login)</option>
                            <option value="0" @selected((string) old('is_active', (int) ($user->is_active ?? 1)) === '0')>Nonaktif (Diblokir)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="space-y-4 pt-4 border-t border-slate-100">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Identitas &amp; Profil Guru</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nama_lengkap" class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap
                            Guru</label>
                        <input id="nama_lengkap" type="text" name="nama_lengkap"
                            placeholder="Contoh: Ustadzah Fatimah, S.Pd." required
                            value="{{ old('nama_lengkap', $guru->nama_lengkap ?? '') }}"
                            class="block w-full px-3.5 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    </div>

                    <div>
                        <label for="jenis_kelamin" class="block text-sm font-semibold text-slate-700 mb-1">Jenis
                            Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin"
                            class="block w-full px-3.5 py-2.5 border border-slate-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L" @selected(old('jenis_kelamin', $guru->jenis_kelamin ?? '') === 'L')>Laki-laki</option>
                            <option value="P" @selected(old('jenis_kelamin', $guru->jenis_kelamin ?? '') === 'P')>Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tempat_lahir" class="block text-sm font-semibold text-slate-700 mb-1">Tempat
                            Lahir</label>
                        <input id="tempat_lahir" type="text" name="tempat_lahir" placeholder="Contoh: Purbalingga"
                            maxlength="100" value="{{ old('tempat_lahir', $guru->tempat_lahir ?? '') }}"
                            class="block w-full px-3.5 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    </div>

                    <div>
                        <label for="tanggal_lahir" class="block text-sm font-semibold text-slate-700 mb-1">Tanggal
                            Lahir</label>
                        <input id="tanggal_lahir" type="date" name="tanggal_lahir"
                            value="{{ old('tanggal_lahir', $tanggalLahir) }}" max="{{ now()->toDateString() }}"
                            class="block w-full px-3.5 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="no_hp" class="block text-sm font-semibold text-slate-700 mb-1">No. HP /
                            WhatsApp</label>
                        <input id="no_hp" type="text" name="no_hp" placeholder="Contoh: 081234567890"
                            maxlength="20" inputmode="tel" value="{{ old('no_hp', $guru->no_hp ?? '') }}"
                            oninput="this.value = this.value.replace(/[^0-9+]/g, '').slice(0, 20)"
                            class="block w-full px-3.5 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    </div>

                    <div>
                        <label for="tanggal_mulai_mengajar"
                            class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Mulai Mengajar</label>
                        <input id="tanggal_mulai_mengajar" type="date" name="tanggal_mulai_mengajar"
                            value="{{ old('tanggal_mulai_mengajar', $tanggalMulaiMengajar) }}"
                            max="{{ now()->toDateString() }}"
                            class="block w-full px-3.5 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    </div>
                </div>

                <div>
                    <label for="alamat" class="block text-sm font-semibold text-slate-700 mb-1">Alamat
                        Lengkap</label>
                    <textarea id="alamat" name="alamat" rows="3" placeholder="Alamat domisili guru..."
                        class="block w-full px-3.5 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">{{ old('alamat', $guru->alamat ?? '') }}</textarea>
                </div>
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
    </div>
</x-layouts.app>