<x-layouts.app title="Dashboard - TPQ Al-Ishlah">
    <!-- Header Atas -->
    <div class="flex justify-between items-center pb-5 border-b border-slate-200">
        <h1 class="text-2xl font-semibold text-slate-800 font-bold">Dashboard Utama</h1>
        <p class="text-sm text-slate-500">{{ date('d F Y') }}</p>
    </div>

    <!-- CARDS STATISTIK -->
    <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div
            class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-100 p-5 flex items-center space-x-4">
            <div class="p-3 bg-emerald-50 text-emerald-600 rounded-lg text-2xl">👥</div>
            <div>
                <p class="text-sm font-medium text-slate-500">Total Santri</p>
                <p class="text-2xl font-bold text-slate-800">{{ $totalSantri }}</p>
            </div>
        </div>

        <div
            class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-100 p-5 flex items-center space-x-4">
            <div class="p-3 bg-blue-50 text-blue-600 rounded-lg text-2xl">👦</div>
            <div>
                <p class="text-sm font-medium text-slate-500">Laki-Laki</p>
                <p class="text-2xl font-bold text-slate-800">{{ $totalLaki }}</p>
            </div>
        </div>

        <div
            class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-100 p-5 flex items-center space-x-4">
            <div class="p-3 bg-rose-50 text-rose-600 rounded-lg text-2xl">👧</div>
            <div>
                <p class="text-sm font-medium text-slate-500">Perempuan</p>
                <p class="text-2xl font-bold text-slate-800">{{ $totalPerempuan }}</p>
            </div>
        </div>

        <div
            class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-100 p-5 flex items-center space-x-4">
            <div class="p-3 bg-amber-50 text-amber-600 rounded-lg text-2xl">📖</div>
            <div>
                <p class="text-sm font-medium text-slate-500">Hafalan Baru Hari Ini</p>
                <p class="text-2xl font-bold text-slate-800">{{ $hafalanHariIni }}</p>
            </div>
        </div>
    </div>

    <!-- PANEL BAWAH: GRAFIK & RIWAYAT -->
    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="bg-white shadow-sm border border-slate-100 rounded-xl p-5 lg:col-span-1">
            <h3 class="text-base font-semibold text-slate-800 mb-4">Grafik Distribusi Kelas</h3>
            <div class="space-y-4">
                @foreach ($kelasData as $kelas)
                    <div>
                        <div class="flex justify-between text-xs font-medium text-slate-600 mb-1">
                            <span>{{ $kelas->nama_kelas }}</span>
                            <span>{{ $kelas->santris_count }} Santri</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2">
                            <div class="bg-emerald-600 h-2 rounded-full"
                                style="width: {{ $totalSantri > 0 ? ($kelas->santris_count / $totalSantri) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white shadow-sm border border-slate-100 rounded-xl p-5 lg:col-span-2">
            <h3 class="text-base font-semibold text-slate-800 mb-4">Riwayat Setoran Terbaru (Hari Ini)</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm text-left">
                    <thead class="bg-slate-50 text-slate-500 text-xs font-semibold uppercase">
                        <tr>
                            <th class="px-4 py-3">Nama Santri</th>
                            <th class="px-4 py-3">Surah/Doa</th>
                            <th class="px-4 py-3">Predikat</th>
                            <th class="px-4 py-3">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($riwayatSetor as $setor)
                            <tr class="hover:bg-slate-50/50">
                                <td class="px-4 py-3 font-medium text-slate-800">{{ $setor->santri->nama_santri }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $setor->nama_surah_atau_doa }}</td>
                                <td class="px-4 py-3">
                                    <span
                                        class="px-2.5 py-0.5 rounded-full text-xs font-semibold 
                                                    {{ $setor->status_hafalan === 'Mumtaz' ? 'bg-emerald-50 text-emerald-700' : ($setor->status_hafalan === 'Lancar' ? 'bg-blue-50 text-blue-700' : 'bg-rose-50 text-rose-700') }}">
                                        {{ $setor->status_hafalan }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-slate-400">
                                    {{ date('d/m/Y', strtotime($setor->tanggal_setor)) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-slate-400">Belum ada aktivitas
                                    setoran hari ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
