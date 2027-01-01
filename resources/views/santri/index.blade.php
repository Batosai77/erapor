<x-layouts.app title="Data Santri - TPQ Al-Ishlah">
    @php
        $isAdmin = Auth::check() && Auth::user()->role === 'Admin';
        $search = request('search', '');
    @endphp

    <!-- Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between pb-5 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Data Master Santri</h1>
            <p class="text-sm text-slate-500">Kelola informasi identitas aktif santri TPQ Al-Ishlah</p>
        </div>

        @if ($isAdmin)
            <div class="flex flex-wrap items-center gap-3">
                <form action="{{ route('santri.import') }}" method="POST" enctype="multipart/form-data"
                    class="flex flex-wrap items-center gap-2 bg-white px-3 py-1.5 border border-slate-200 rounded-lg shadow-sm">
                    @csrf
                    <input type="file" name="file_excel" accept=".xlsx,.xls,.csv" required
                        class="block w-48 sm:w-56 text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                    <button type="submit"
                        class="inline-flex items-center px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-medium rounded-md transition">
                        Import Excel
                    </button>
                </form>

                <a href="{{ url('/santri/create') }}"
                    class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg shadow-sm transition">
                    + Tambah Data Santri
                </a>
            </div>
        @endif
    </div>

    <!-- Bar Pencarian -->
    <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form action="{{ url('/santri') }}" method="GET" class="flex flex-1 max-w-md items-center gap-2">
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ $search }}"
                    placeholder="Cari nama, NIK, NISN, wali, atau kelas..."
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
                <a href="{{ url('/santri') }}"
                    class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-lg transition">
                    Reset
                </a>
            @endif
        </form>

        @if ($search !== '')
            <p class="text-xs text-slate-500">
                Hasil pencarian untuk <span class="font-semibold text-slate-700">"{{ $search }}"</span>
                ({{ $santris->count() }} data)
            </p>
        @endif
    </div>

    <!-- Notifikasi Sukses / Error -->
    @if (session('success'))
        <div class="mt-4 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 text-sm rounded-r-lg">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mt-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded-r-lg">
            {{ session('error') }}
        </div>
    @endif

    @error('file_excel')
        <div class="mt-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded-r-lg">
            {{ $message }}
        </div>
    @enderror

    <!-- Tabel Data Santri -->
    <div class="mt-4 bg-white shadow-sm border border-slate-100 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 text-xs font-semibold uppercase">
                    <tr>
                        <th class="px-6 py-3">Nama Santri</th>
                        <th class="px-6 py-3">NIK / NISN</th>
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
                            <td class="px-6 py-4 whitespace-nowrap text-xs">
                                <div><span class="text-slate-400">NIK:</span> {{ $santri->nik ?? '-' }}</div>
                                <div><span class="text-slate-400">NISN:</span> {{ $santri->nisn ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2 py-0.5 rounded text-xs font-medium {{ $santri->jenis_kelamin === 'L' ? 'bg-blue-50 text-blue-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $santri->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">{{ $santri->nama_orang_tua }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $santri->kelas->nama_kelas ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $santri->status_aktif === 'Aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                    {{ $santri->status_aktif }}
                                </span>
                            </td>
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
                            <td colspan="7" class="px-6 py-8 text-center text-slate-400">
                                @if ($search !== '')
                                    Tidak ada data santri yang cocok dengan "{{ $search }}".
                                @else
                                    Belum ada data santri aktif.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>