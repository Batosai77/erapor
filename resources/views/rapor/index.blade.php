<x-layouts.app title="Cetak Rapor Santri TPQ AL-Ishlah">
    @php
        $search = request('search', '');
    @endphp

    <!-- Header -->
    <div class="pb-5 border-b border-slate-200">
        <h1 class="text-2xl font-bold text-slate-800">Cetak E-Rapor Santri</h1>
        <p class="text-sm text-slate-500">Pilih data santri aktif untuk memproses pencetakan lembar penilaian hasil
            belajar harian</p>
    </div>

    <!-- Bar Pencarian -->
    <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form action="{{ url('/rapor') }}" method="GET" class="flex flex-1 max-w-md items-center gap-2">
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ $search }}"
                    placeholder="Cari nama santri, wali, atau kelas..."
                    class="w-full pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-lg text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z"></path>
                </svg>
            </div>
            <button type="submit"
                class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition">
                Cari
            </button>
            @if ($search !== '')
                <a href="{{ url('/rapor') }}"
                    class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-lg transition">
                    Reset
                </a>
            @endif
        </form>

        @if ($search !== '')
            <p class="text-xs text-slate-500">
                Hasil pencarian: <span class="font-semibold text-slate-700">"{{ $search }}"</span>
                ({{ $santris->count() }} data)
            </p>
        @endif
    </div>

    <!-- Tabel Data Santri untuk Cetak -->
    <div class="mt-4 bg-white shadow-sm border border-slate-100 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 text-xs font-semibold uppercase">
                    <tr>
                        <th class="px-6 py-4">Nama Santri</th>
                        <th class="px-6 py-4">L/P</th>
                        <th class="px-6 py-4">Nama Wali / Orang Tua</th>
                        <th class="px-6 py-4">Kelas Pengampu</th>
                        <th class="px-6 py-4 text-center">Aksi Rapor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($santris as $s)
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-6 py-4 font-semibold text-slate-800">{{ $s->nama_santri }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2 py-0.5 rounded text-xs font-medium {{ $s->jenis_kelamin === 'L' ? 'bg-blue-50 text-blue-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $s->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $s->nama_orang_tua }}</td>
                            <td class="px-6 py-4 font-medium text-emerald-800">{{ $s->kelas->nama_kelas ?? '-' }}</td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ url('/rapor/' . $s->id_santri . '/cetak') }}" target="_blank"
                                    class="inline-flex items-center px-4 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                                    🖨️ Cetak Rapor
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-400">
                                @if ($search !== '')
                                    Tidak ada santri aktif yang cocok dengan "{{ $search }}".
                                @else
                                    Belum ada data santri aktif untuk dicetak rapornya.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>