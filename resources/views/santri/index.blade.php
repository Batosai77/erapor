<x-layouts.app title="Data Santri - TPQ Al-Ishlah">
    <!-- Header -->
    <div class="flex justify-between items-center pb-5 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Data Master Santri</h1>
            <p class="text-sm text-slate-500">Kelola informasi identitas aktif santri TPQ Al-Ishlah</p>
        </div>
        @if (Auth::check() && Auth::user()->role === 'Admin')
            <a href="{{ url('/santri/create') }}"
                class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg shadow-sm transition">
                + Tambah Data Santri
            </a>
        @endif
    </div>

    <!-- Notifikasi Sukses -->
    @if (session('success'))
        <div class="mt-4 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 text-sm rounded-r-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tabel Data Santri -->
    <div class="mt-6 bg-white shadow-sm border border-slate-100 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 text-xs font-semibold uppercase">
                    <tr>
                        <th class="px-6 py-3">Nama Santri</th>
                        <th class="px-6 py-3">Gender</th>
                        <th class="px-6 py-3">Wali / Orang Tua</th>
                        <th class="px-6 py-3">Kelas</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($santris as $santri)
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-6 py-4 font-semibold text-slate-800">{{ $santri->nama_santri }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2 py-0.5 rounded text-xs font-medium {{ $santri->jenis_kelamin === 'L' ? 'bg-blue-50 text-blue-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $santri->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">{{ $santri->nama_orang_tua }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $santri->kelas->nama_kelas }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $santri->status_aktif === 'Aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                    {{ $santri->status_aktif }}
                                </span>
                            </td>
                            @php
                                $isAdmin = Auth::check() && Auth::user()->role === 'Admin';
                            @endphp

                            <td class="px-6 py-4 text-center space-x-3 whitespace-nowrap">
                                @if ($isAdmin)
                                    <a href="{{ url('/santri/' . $santri->id_santri . '/edit') }}"
                                        class="text-amber-600 hover:text-amber-800 font-semibold">Edit</a>
                                    <form action="{{ url('/santri/' . $santri->id_santri) }}" method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus santri ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-red-600 hover:text-red-800 font-semibold">Hapus</button>
                                    </form>
                                @else
                                    <button type="button" disabled aria-disabled="true"
                                        class="text-slate-300 font-semibold cursor-not-allowed"
                                        title="Hanya Admin yang dapat mengedit data santri">Edit</button>
                                    <button type="button" disabled aria-disabled="true"
                                        class="text-slate-300 font-semibold cursor-not-allowed"
                                        title="Hanya Admin yang dapat menghapus data santri">Hapus</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-400">Belum ada data santri aktif.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
