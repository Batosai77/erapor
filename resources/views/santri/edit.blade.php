<x-layouts.app title="Edit Santri - TPQ AL-ishlah">
    @php
        $tanggalMasuk =
            $santri->tanggal_masuk instanceof \Carbon\CarbonInterface
                ? $santri->tanggal_masuk->format('Y-m-d')
                : \Illuminate\Support\Str::substr((string) $santri->tanggal_masuk, 0, 10);

        $tanggalLahir =
            $santri->tanggal_lahir instanceof \Carbon\CarbonInterface
                ? $santri->tanggal_lahir->format('Y-m-d')
                : \Illuminate\Support\Str::substr((string) ($santri->tanggal_lahir ?? ''), 0, 10);
    @endphp

    <div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
        <h2 class="text-2xl font-bold text-slate-800 mb-6">Ubah Identitas Santri</h2>

        @if ($errors->any())
            <div class="mb-5 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded-r-lg">
                <p class="font-semibold mb-1">Periksa kembali isian formulir Anda:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/santri/' . $santri->id_santri) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-700">Nama Lengkap Santri</label>
                <input type="text" name="nama_santri" value="{{ old('nama_santri', $santri->nama_santri) }}" required
                    class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">NIK (16 Digit)</label>
                    <input type="text" name="nik" id="nik" value="{{ old('nik', $santri->nik ?? '') }}"
                        maxlength="16" minlength="16" inputmode="numeric" pattern="[0-9]{16}" autocomplete="off"
                        placeholder="Contoh: 3328051509170003"
                        oninput="this.value = this.value.replace(/\D+/g, '').slice(0, 16)"
                        onpaste="event.preventDefault(); const t = (event.clipboardData || window.clipboardData).getData('text').replace(/\D+/g, '').slice(0, 16); this.value = t;"
                        class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm"
                        required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">NIS (Opsional)</label>
                    <input type="text" name="nis" value="{{ old('nis', $santri->nis) }}" maxlength="20"
                        inputmode="numeric" placeholder="Contoh: 075920220037"
                        class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $santri->tempat_lahir ?? '') }}"
                        maxlength="100" placeholder="Contoh: Tegal"
                        class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $tanggalLahir) }}"
                        max="{{ now()->toDateString() }}"
                        class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Jenis Kelamin</label>
                    <select name="jenis_kelamin" required
                        class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                        <option value="L" @selected(old('jenis_kelamin', $santri->jenis_kelamin) === 'L')>Laki-laki</option>
                        <option value="P" @selected(old('jenis_kelamin', $santri->jenis_kelamin) === 'P')>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', $tanggalMasuk) }}"
                        required
                        class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Nama Orang Tua / Wali</label>
                <input type="text" name="nama_orang_tua" value="{{ old('nama_orang_tua', $santri->nama_orang_tua) }}"
                    required
                    class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Pembagian Kelas</label>
                    <select name="kelas_id" required
                        class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                        @foreach ($kelases as $kelas)
                            <option value="{{ $kelas->id }}" @selected((string) old('kelas_id', $santri->kelas_id) === (string) $kelas->id)>
                                {{ $kelas->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Status Aktif</label>
                    <select name="status_aktif" required
                        class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                        <option value="Aktif" @selected(old('status_aktif', $santri->status_aktif) === 'Aktif')>Aktif</option>
                        <option value="Lulus" @selected(old('status_aktif', $santri->status_aktif) === 'Lulus')>Lulus</option>
                        <option value="Keluar" @selected(old('status_aktif', $santri->status_aktif) === 'Keluar')>Keluar</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Alamat Rumah Lengkap</label>
                <textarea name="alamat" required rows="3"
                    class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm">{{ old('alamat', $santri->alamat) }}</textarea>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ url('/santri') }}"
                    class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-lg transition">Batal</a>
                <button type="submit"
                    class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg transition">Perbarui
                    Data</button>
            </div>
        </form>
    </div>
</x-layouts.app>