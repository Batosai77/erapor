<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Akademik - TPQ Al-Ishlah</title>
    <!-- Menggunakan CDN Link CSS agar lebih stabil ter-render -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-slate-50 py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
        <h2 class="text-2xl font-bold text-slate-800 mb-2">Pencatatan Rekap Harian</h2>
        <p class="text-slate-400 text-sm mb-6">Input capaian membaca atau setoran hafalan harian santri aktif</p>

        <form action="{{ url('/monitoring') }}" method="POST" class="space-y-5">
            @csrf
            
            <!-- 1. Pilih Jenis Catatan (Iqra / Hafalan) -->
            <div>
                <label class="block text-sm font-medium text-slate-700">Tipe Pembelajaran</label>
                <select name="tipe_log" id="tipe_log" onchange="switchTipe()" class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm font-semibold text-emerald-800">
                    <option value="iqra">📖 Capaian Membaca (Iqra / Al-Qur'an)</option>
                    <option value="hafalan">🕌 Setoran Hafalan Surah Pendek / Doa</option>
                </select>
            </div>

            <!-- 2. Pilih Nama Santri -->
            <div>
                <label class="block text-sm font-medium text-slate-700">Nama Lengkap Santri</label>
                <select name="santri_id" required class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    @foreach($santris as $s)
                        <option value="{{ $s->id_santri }}">{{ $s->nama_santri }} - ({{ $s->kelas->nama_kelas }})</option>
                    @endforeach
                </select>
            </div>

            <!-- 3. Tanggal Input -->
            <div>
                <label class="block text-sm font-medium text-slate-700">Tanggal Setor</label>
                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm">
            </div>

            <!-- BLOK FORM MEMBACA IQRA (Aktif secara default) -->
            <div id="form_iqra" class="space-y-5">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Jilid Buku</label>
                        <select name="jilid" class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                            <option value="Jilid 1">Jilid 1</option>
                            <option value="Jilid 2">Jilid 2</option>
                            <option value="Jilid 3">Jilid 3</option>
                            <option value="Jilid 4">Jilid 4</option>
                            <option value="Jilid 5">Jilid 5</option>
                            <option value="Jilid 6">Jilid 6</option>
                            <option value="Al-Quran">Al-Qur'an</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Halaman</label>
                        <input type="text" name="halaman" placeholder="Contoh: Hal. 15" class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Catatan Evaluasi / Kelancaran</label>
                    <textarea name="catatan_keterangan" rows="2" placeholder="Contoh: Makhraj huruf hijaiyah sudah lancar, lanjutkan." class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm"></textarea>
                </div>
            </div>

            <!-- BLOK FORM SETORAN HAFALAN (Tersembunyi secara default) -->
            <div id="form_hafalan" class="space-y-5 hidden">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Materi Hafalan (Surah / Doa)</label>
                    <input type="text" id="nama_surah_atau_doa" name="nama_surah_atau_doa" placeholder="Contoh: Surah Al-Ma'un atau Doa Masuk Masjid" class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Predikat Kelancaran (Tabel 3.7)</label>
                    <select name="status_hafalan" class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                        <option value="Belum Lancar">❌ Belum Lancar</option>
                        <option value="Lancar">✔️ Lancar</option>
                        <option value="Mumtaz">⭐️ Mumtaz</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t border-slate-100">
                <a href="{{ url('/monitoring') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-lg transition font-semibold">Batal</a>
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-slate-700 text-sm font-medium rounded-lg transition font-semibold">Simpan Catatan</button>
            </div>
        </form>
    </div>

    <!-- LOGIKA JAVASCRIPT DINAMIS -->
    <script>
        function switchTipe() {
            const tipe = document.getElementById('tipe_log').value;
            const formIqra = document.getElementById('form_iqra');
            const formHafalan = document.getElementById('form_hafalan');
            const inputSurah = document.getElementById('nama_surah_atau_doa');

            if (tipe === 'iqra') {
                formIqra.classList.remove('hidden');
                formHafalan.classList.add('hidden');
                inputSurah.required = false;
            } else {
                formIqra.classList.add('hidden');
                formHafalan.classList.remove('hidden');
                inputSurah.required = true;
            }
        }
    </script>
</body>
</html>
