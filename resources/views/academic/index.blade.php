<x-layouts.app title="Monitoring Akademik - TPQ AL-Ishlah">
    <!-- Header -->
    <div class="flex justify-between items-center pb-5 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Monitoring & Pencatatan Akademik</h1>
            <p class="text-sm text-slate-500">Rekam capaian setoran membaca Iqra/Al-Qur'an & hafalan harian santri</p>
        </div>
        <a href="{{ url('/monitoring/create') }}"
            class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg shadow-sm transition">
            + Catat Setoran Harian
        </a>
    </div>

    <!-- Notifikasi Sukses -->
    @if (session('success'))
        <div class="mt-4 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 text-sm rounded-r-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-6 grid grid-cols-1 gap-8 lg:grid-cols-2">
        <!-- Tabel 1: Jurnal Membaca Iqra (Tabel 3.6) -->
        <div class="bg-white shadow-sm border border-slate-100 rounded-xl p-5">
            <h3 class="text-lg font-bold text-slate-800 mb-3 flex items-center">📖 Jurnal Capaian Jilid Iqra</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm text-left">
                    <thead class="bg-slate-50 text-slate-500 text-xs font-semibold uppercase">
                        <tr>
                            <th class="px-3 py-2.5">Nama Santri</th>
                            <th class="px-3 py-2.5">Capaian</th>
                            <th class="px-3 py-2.5">Keterangan</th>
                            <th class="px-3 py-2.5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($iqraRecords as $rec)
                            <tr class="hover:bg-slate-50/20 text-xs">
                                <td class="px-3 py-3 font-semibold text-slate-800">{{ $rec->santri->nama_santri }}</td>
                                <td class="px-3 py-3">
                                    <span class="font-medium text-emerald-700">{{ $rec->jilid }}</span>,
                                    {{ $rec->halaman }}
                                </td>
                                <td class="px-3 py-3 text-slate-500 italic">"{{ $rec->catatan_keterangan }}"</td>
                                <td class="px-3 py-3 text-center">
                                    <form action="{{ url('/monitoring/iqra/' . $rec->id_iqra) }}" method="POST"
                                        class="inline-block" onsubmit="return confirm('Hapus catatan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-red-500 hover:text-red-700 font-bold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-6 text-center text-slate-400">Belum ada catatan
                                    membaca hari ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tabel 2: Jurnal Setoran Hafalan (Tabel 3.7) -->
        <div class="bg-white shadow-sm border border-slate-100 rounded-xl p-5">
            <h3 class="text-lg font-bold text-slate-800 mb-3 flex items-center">🕌 Jurnal Setoran Hafalan</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm text-left">
                    <thead class="bg-slate-50 text-slate-500 text-xs font-semibold uppercase">
                        <tr>
                            <th class="px-3 py-2.5">Nama Santri</th>
                            <th class="px-3 py-2.5">Surah / Doa</th>
                            <th class="px-3 py-2.5">Kualitas</th>
                            <th class="px-3 py-2.5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($hafalanRecords as $rec)
                            <tr class="hover:bg-slate-50/20 text-xs">
                                <td class="px-3 py-3 font-semibold text-slate-800">{{ $rec->santri->nama_santri }}</td>
                                <td class="px-3 py-3 text-slate-600 font-medium">{{ $rec->nama_surah_atau_doa }}</td>
                                <td class="px-3 py-3">
                                    <span
                                        class="px-2 py-0.5 rounded-full text-xs font-semibold 
                                                    {{ $rec->status_hafalan === 'Mumtaz' ? 'bg-emerald-50 text-emerald-700' : ($rec->status_hafalan === 'Lancar' ? 'bg-blue-50 text-blue-700' : 'bg-rose-50 text-rose-700') }}">
                                        {{ $rec->status_hafalan }}
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-center">
                                    <form action="{{ url('/monitoring/hafalan/' . $rec->id_hafalan) }}" method="POST"
                                        class="inline-block" onsubmit="return confirm('Hapus catatan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-red-500 hover:text-red-700 font-bold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-6 text-center text-slate-400">Belum ada catatan
                                    hafalan hari ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
