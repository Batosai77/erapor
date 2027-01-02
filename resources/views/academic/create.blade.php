<x-layouts.app title="Monitoring Akademik TPQ AL-Ishlah">
    @php
        $daftarDoa = [
            'Doa Sebelum Tidur',
            'Doa Bangun Tidur',
            'Doa Sebelum Makan',
            'Doa Sesudah Makan',
            'Doa Masuk Rumah',
            'Doa Keluar Rumah',
            'Doa untuk Orang Tua',
            'Doa Kebaikan Dunia Akhirat',
            'Doa Masuk Kamar Mandi',
            'Doa Keluar Kamar Mandi',
            'Doa Bercermin',
            'Doa Memakai Pakaian',
            'Doa Melepas Pakaian',
            'Doa Ketika Terkena Musibah',
            'Doa Ketika Lupa',
            'Doa Selamat dari Api Neraka',
            'Doa Naik Kendaraan',
            'Doa Mendengar Petir',
            'Doa Melihat Kilat',
            'Doa Ketika Turun Hujan',
            'Doa Ketika Hujan Lebat',
        ];

        $daftarSuratPendek = [
            'An-Nas (114) — 6 ayat',
            'Al-Falaq (113) — 5 ayat',
            'Al-Ikhlas (112) — 4 ayat',
            'Al-Lahab / Al-Masad (111) — 5 ayat',
            'An-Nasr (110) — 3 ayat',
            'Al-Kafirun (109) — 6 ayat',
            'Al-Kautsar (108) — 3 ayat',
            "Al-Ma'un (107) — 7 ayat",
            'Quraisy (106) — 4 ayat',
            'Al-Fil (105) — 5 ayat',
            'Al-Humazah (104) — 9 ayat',
            "Al-'Asr (103) — 3 ayat",
            'At-Takasur (102) — 8 ayat',
            "Al-Qari'ah (101) — 11 ayat",
            "Al-'Adiyat (100) — 11 ayat",
            'Az-Zalzalah (99) — 8 ayat',
            'Al-Bayyinah (98) — 8 ayat',
            'Al-Qadr (97) — 5 ayat',
            "Al-'Alaq (96) — 19 ayat",
            'At-Tin (95) — 8 ayat',
            'Asy-Syarh / Al-Insyirah (94) — 8 ayat',
            'Ad-Duha (93) — 11 ayat',
            'Al-Layl (92) — 21 ayat',
            'Asy-Syams (91) — 15 ayat',
            'Al-Balad (90) — 20 ayat',
        ];

        $oldNilaiHafalan = old('nama_surah_atau_doa', '');

        if (in_array($oldNilaiHafalan, $daftarDoa, true)) {
            $defaultKategori = 'Doa-Doa';
        } elseif (in_array($oldNilaiHafalan, $daftarSuratPendek, true)) {
            $defaultKategori = 'Surat Pendek';
        } elseif ($oldNilaiHafalan !== '') {
            $defaultKategori = 'Lainnya';
        } else {
            $defaultKategori = 'Surat Pendek';
        }
    @endphp

    <div class="max-w-xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
        <h2 class="text-2xl font-bold text-slate-800 mb-2">Pencatatan Rekap Harian</h2>
        <p class="text-slate-400 text-sm mb-6">Input capaian membaca atau setoran hafalan harian santri aktif</p>

        @if ($errors->any())
            <div class="mb-5 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded-r-lg">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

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
                        <label for="jilid" class="block text-sm font-medium text-slate-700">Jilid / Tahap Bacaan</label>
                        <select id="jilid" name="jilid" required
                            class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm bg-white">
                            <option value="" disabled>Pilih Jilid</option>
                            <option value="pra_jilid" @selected(old('jilid') === 'pra_jilid')>Pra Jilid</option>
                            <option value="jilid_1" @selected(old('jilid') === 'jilid_1')>Jilid 1</option>
                            <option value="jilid_2" @selected(old('jilid') === 'jilid_2')>Jilid 2</option>
                            <option value="jilid_3" @selected(old('jilid') === 'jilid_3')>Jilid 3</option>
                            <option value="jilid_4" @selected(old('jilid') === 'jilid_4')>Jilid 4</option>
                            <option value="ghorib" @selected(old('jilid') === 'ghorib')>Ghorib</option>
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
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="kategori_hafalan" class="block text-sm font-medium text-slate-700">Kategori Hafalan</label>
                        <select id="kategori_hafalan"
                            class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm bg-white">
                            <option value="Surat Pendek" @selected($defaultKategori === 'Surat Pendek')>Surat Pendek</option>
                            <option value="Doa-Doa" @selected($defaultKategori === 'Doa-Doa')>Doa-Doa</option>
                            <option value="Lainnya" @selected($defaultKategori === 'Lainnya')>Lainnya (Input Manual)</option>
                        </select>
                    </div>

                    <div>
                        <label for="pilihan_hafalan" class="block text-sm font-medium text-slate-700">Pilihan Isi Materi</label>
                        <select id="pilihan_hafalan"
                            class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm bg-white">
                        </select>
                    </div>
                </div>

                <div id="wrapper_hafalan_manual" class="{{ $defaultKategori === 'Lainnya' ? '' : 'hidden' }}">
                    <label for="nama_surah_atau_doa_manual" class="block text-sm font-medium text-slate-700">
                        Materi Hafalan Manual (Surah / Doa)
                    </label>
                    <input type="text" id="nama_surah_atau_doa_manual"
                        value="{{ $defaultKategori === 'Lainnya' ? $oldNilaiHafalan : '' }}"
                        placeholder="Contoh: Doa Qunut atau Surah Yasin ayat 1-10"
                        class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                </div>

                {{-- Satu-satunya field yang dikirim ke controller untuk nama_surah_atau_doa --}}
                <input type="hidden" id="nama_surah_atau_doa" name="nama_surah_atau_doa" value="{{ $oldNilaiHafalan }}">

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

    <script>
        const dataHafalan = {
            'Surat Pendek': @json($daftarSuratPendek),
            'Doa-Doa': @json($daftarDoa),
        };

        function syncHafalanField() {
            const kategoriEl = document.getElementById('kategori_hafalan');
            const pilihanEl = document.getElementById('pilihan_hafalan');
            const manualWrapperEl = document.getElementById('wrapper_hafalan_manual');
            const manualInputEl = document.getElementById('nama_surah_atau_doa_manual');
            const hiddenInputEl = document.getElementById('nama_surah_atau_doa');

            if (kategoriEl.value === 'Lainnya') {
                pilihanEl.disabled = true;
                pilihanEl.classList.add('bg-slate-100', 'text-slate-400');
                manualWrapperEl.classList.remove('hidden');
                hiddenInputEl.value = manualInputEl.value.trim();
            } else {
                pilihanEl.disabled = false;
                pilihanEl.classList.remove('bg-slate-100', 'text-slate-400');
                manualWrapperEl.classList.add('hidden');
                hiddenInputEl.value = pilihanEl.value;
            }
        }

        function renderPilihanHafalan(selectedValue = '') {
            const kategoriEl = document.getElementById('kategori_hafalan');
            const pilihanEl = document.getElementById('pilihan_hafalan');
            const kategori = kategoriEl.value;

            pilihanEl.innerHTML = '';

            if (kategori === 'Lainnya') {
                syncHafalanField();
                return;
            }

            const items = dataHafalan[kategori] || [];
            items.forEach((item, idx) => {
                const option = document.createElement('option');
                option.value = item;
                option.textContent = item;
                if (selectedValue ? item === selectedValue : idx === 0) {
                    option.selected = true;
                }
                pilihanEl.appendChild(option);
            });

            syncHafalanField();
        }

        function switchTipe() {
            const tipe = document.getElementById('tipe_log').value;
            const formIqra = document.getElementById('form_iqra');
            const formHafalan = document.getElementById('form_hafalan');
            const jilidSelect = document.getElementById('jilid');
            const halamanSelect = document.getElementById('halaman');
            const catatanSelect = document.querySelector('#form_iqra select[name="catatan_keterangan"]');
            const hiddenHafalan = document.getElementById('nama_surah_atau_doa');
            const statusHafalan = document.querySelector('#form_hafalan select[name="status_hafalan"]');

            if (tipe === 'iqra') {
                formIqra.classList.remove('hidden');
                formHafalan.classList.add('hidden');

                jilidSelect.disabled = false;
                halamanSelect.disabled = false;
                catatanSelect.disabled = false;
                jilidSelect.required = true;
                halamanSelect.required = true;

                hiddenHafalan.disabled = true;
                statusHafalan.disabled = true;
            } else {
                formIqra.classList.add('hidden');
                formHafalan.classList.remove('hidden');

                jilidSelect.disabled = true;
                halamanSelect.disabled = true;
                catatanSelect.disabled = true;
                jilidSelect.required = false;
                halamanSelect.required = false;

                hiddenHafalan.disabled = false;
                statusHafalan.disabled = false;
                syncHafalanField();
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

            const kategoriEl = document.getElementById('kategori_hafalan');
            const pilihanEl = document.getElementById('pilihan_hafalan');
            const manualInputEl = document.getElementById('nama_surah_atau_doa_manual');
            const hiddenInputEl = document.getElementById('nama_surah_atau_doa');

            renderPilihanHafalan(hiddenInputEl.value);

            kategoriEl.addEventListener('change', () => renderPilihanHafalan(''));
            pilihanEl.addEventListener('change', syncHafalanField);
            manualInputEl.addEventListener('input', syncHafalanField);

            switchTipe();
        })();
    </script>
</x-layouts.app>