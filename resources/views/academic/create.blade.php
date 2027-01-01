<x-layouts.app title="Monitoring Akademik TPQ AL-Ishlah">
    <div class="max-w-xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
        <h2 class="text-2xl font-bold text-slate-800 mb-2">Pencatatan Rekap Harian</h2>
        <p class="text-slate-400 text-sm mb-6">Input capaian membaca atau setoran hafalan harian santri aktif</p>

        <form action="{{ url('/monitoring') }}" method="POST" class="space-y-5">
            @csrf

            <!-- 1. Pilih Jenis Catatan (Iqra / Hafalan) -->
            <div>
                <label class="block text-sm font-medium text-slate-700">Tipe Pembelajaran</label>
                <select name="tipe_log" id="tipe_log" onchange="switchTipe()"
                    class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm font-semibold text-emerald-800">
                    <option value="iqra" @selected(old('tipe_log', 'iqra') === 'iqra')>📖 Capaian Membaca (Iqra / Al-Qur'an)</option>
                    <option value="hafalan" @selected(old('tipe_log') === 'hafalan')>🕌 Setoran Hafalan Surah Pendek / Doa</option>
                </select>
            </div>

            <!-- 2. Pilih Nama Santri -->
            <div>
                <label class="block text-sm font-medium text-slate-700">Nama Lengkap Santri</label>
                <select name="santri_id" required
                    class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    @foreach ($santris as $s)
                        <option value="{{ $s->id_santri }}" @selected((string) old('santri_id') === (string) $s->id_santri)>
                            {{ $s->nama_santri }} - ({{ $s->kelas->nama_kelas }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- 3. Tanggal Input -->
            <div>
                <label class="block text-sm font-medium text-slate-700">Tanggal Setor</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
                    class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm">
            </div>

            <!-- BLOK FORM MEMBACA IQRA (Aktif secara default) -->
            <div id="form_iqra" class="space-y-5">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="jilid" class="block text-sm font-medium text-slate-700">Jilid / Tahap
                            Bacaan</label>
                        <select id="jilid" name="jilid" required
                            class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm bg-white">
                            <option value="" disabled>Pilih Jilid</option>
                            <option value="pra_jilid" @selected(old('jilid') === 'pra_jilid')>Pra Jilid </option>
                            <option value="jilid_1" @selected(old('jilid') === 'jilid_1')>Jilid 1 </option>
                            <option value="jilid_2" @selected(old('jilid') === 'jilid_2')>Jilid 2 </option>
                            <option value="jilid_3" @selected(old('jilid') === 'jilid_3')>Jilid 3 </option>
                            <option value="jilid_4" @selected(old('jilid') === 'jilid_4')>Jilid 4 </option>
                            <option value="ghorib" @selected(old('jilid') === 'ghorib')>Ghorib </option>
                            <option value="alquran" @selected(old('jilid') === 'alquran')>Al-Qur'an (604 hal)</option>
                        </select>
                    </div>

                    <div>
                        <label for="halaman" class="block text-sm font-medium text-slate-700">Halaman</label>
                        <select id="halaman" name="halaman" required
                            class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm bg-white">
                            <option value="" disabled>Pilih Halaman</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Catatan Evaluasi / Kelancaran</label>
                    <select name="catatan_keterangan"
                        class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                        <option value="Belum Lancar" @selected(old('catatan_keterangan') === 'Belum Lancar')>❌ Belum Lancar</option>
                        <option value="Lancar" @selected(old('catatan_keterangan') === 'Lancar')>✔️ Lancar</option>
                        <option value="Mumtaz" @selected(old('catatan_keterangan') === 'Mumtaz')>⭐️ Mumtaz</option>
                    </select>
                </div>
            </div>

            <!-- BLOK FORM SETORAN HAFALAN (Tersembunyi secara default) -->
            <div id="form_hafalan" class="space-y-5 hidden">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Materi Hafalan (Surah / Doa)</label>
                    <input type="text" id="nama_surah_atau_doa" name="nama_surah_atau_doa"
                        value="{{ old('nama_surah_atau_doa') }}"
                        placeholder="Contoh: Surah Al-Ma'un atau Doa Masuk Masjid"
                        class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Predikat Kelancaran (Tabel 3.7)</label>
                    <select name="status_hafalan"
                        class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                        <option value="Belum Lancar" @selected(old('status_hafalan') === 'Belum Lancar')>❌ Belum Lancar</option>
                        <option value="Lancar" @selected(old('status_hafalan') === 'Lancar')>✔️ Lancar</option>
                        <option value="Mumtaz" @selected(old('status_hafalan') === 'Mumtaz')>⭐️ Mumtaz</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t border-slate-100">
                <a href="{{ url('/monitoring') }}"
                    class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-lg transition">Batal</a>
                <button type="submit"
                    class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg transition">Simpan
                    Catatan</button>
            </div>
        </form>
    </div>

    <!-- LOGIKA JAVASCRIPT DINAMIS -->
    <script>
        function switchTipe() {
            const tipe = document.getElementById('tipe_log').value;
            const formIqra = document.getElementById('form_iqra');
            const formHafalan = document.getElementById('form_hafalan');
            const jilidSelect = document.getElementById('jilid');
            const halamanSelect = document.getElementById('halaman');
            const inputSurah = document.getElementById('nama_surah_atau_doa');

            if (tipe === 'iqra') {
                formIqra.classList.remove('hidden');
                formHafalan.classList.add('hidden');
                jilidSelect.required = true;
                halamanSelect.required = true;
                inputSurah.required = false;
            } else {
                formIqra.classList.add('hidden');
                formHafalan.classList.remove('hidden');
                jilidSelect.required = false;
                halamanSelect.required = false;
                inputSurah.required = true;
            }
        }

        (() => {
            const maxHalamanMap = {
                'pra_jilid': 40,
                'jilid_1': 40,
                'jilid_2': 40,
                'jilid_3': 40,
                'jilid_4': 40,
                'ghorib': 40,
                'alquran': 604,
            };

            const jilidSelect = document.getElementById('jilid');
            const halamanSelect = document.getElementById('halaman');
            const oldHalaman = @json(old('halaman'));

            function renderHalaman(jilidValue, selectedValue = '') {
                const max = maxHalamanMap[jilidValue] || 0;
                halamanSelect.innerHTML = '<option value="">Pilih Halaman</option>';

                for (let i = 1; i <= max; i++) {
                    const option = document.createElement('option');
                    option.value = String(i);
                    option.textContent = `Halaman ${i}`;
                    if (String(selectedValue) === String(i)) {
                        option.selected = true;
                    }
                    halamanSelect.appendChild(option);
                }
            }

            jilidSelect.addEventListener('change', (e) => renderHalaman(e.target.value));

            if (jilidSelect.value) {
                renderHalaman(jilidSelect.value, oldHalaman);
            }

            switchTipe();
        })();
    </script>
</x-layouts.app>
