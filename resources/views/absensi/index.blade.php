<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Santri - TPQ Al-Ishlah</title>
    <!-- Menggunakan CDN Link CSS agar lebih stabil ter-render -->
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
</head>

<body class="h-screen bg-slate-50 flex overflow-hidden">
    <!-- PANEL SIDEBAR KIRI -->
    <div class="hidden md:flex md:flex-shrink-0">
        <div class="flex flex-col w-64 bg-emerald-800 text-white">
            <div class="flex items-center h-16 px-6 bg-emerald-900">
                <span class="text-xl font-bold tracking-wider">TPQ AL-ISHLAH</span>
            </div>
            <div class="flex-1 flex flex-col justify-between overflow-y-auto p-4">
                <nav class="space-y-1">
                    <a href="{{ url('/dashboard') }}"
                        class="flex items-center px-4 py-2.5 text-sm font-medium text-emerald-100 hover:bg-emerald-700/50 rounded-lg transition">
                        Dashboard
                    </a>
                    <a href="{{ url('/santri') }}"
                        class="flex items-center px-4 py-2.5 text-sm font-medium text-emerald-100 hover:bg-emerald-700/50 rounded-lg transition">
                        Data Santri
                    </a>
                    <!-- MENU GURU HANYA TAMPIL JIKALAU YG LOGIN ADALAH ADMIN -->
                    @if (Auth::check() && Auth::user()->role === 'Admin')
                        <a href="{{ url('/guru') }}"
                            class="flex items-center px-4 py-2.5 text-sm font-medium text-emerald-100 hover:bg-emerald-700/50 rounded-lg transition">
                            Data Guru
                        </a>
                    @endif
                    <a href="{{ url('/absensi') }}"
                        class="flex items-center px-4 py-2.5 text-sm font-medium bg-emerald-900 rounded-lg text-white">
                        Absensi
                    </a>
                    <a href="{{ url('/monitoring') }}"
                        class="flex items-center px-4 py-2.5 text-sm font-medium text-emerald-100 hover:bg-emerald-700/50 rounded-lg transition">
                        Monitoring
                    </a>
                    <a href="{{ url('/rapor') }}"
                        class="flex items-center px-4 py-2.5 text-sm font-medium text-emerald-100 hover:bg-emerald-700/50 rounded-lg transition">
                        Cetak Rapor
                    </a>
                </nav>
                <div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-full text-left px-4 py-2 text-sm font-medium text-red-300 hover:bg-red-900/30 rounded-lg transition">
                            Log Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- AREA UTAMA KANAN -->
    <div class="flex flex-col w-0 flex-1 overflow-hidden">
        <main class="flex-1 relative z-0 overflow-y-auto focus:outline-none py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
                <!-- Header -->
                <div class="flex justify-between items-center pb-5 border-b border-slate-200">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800">Absensi Santri</h1>
                        <p class="text-sm text-slate-500">Rekap absensi santri TPQ Al-Ishlah per tanggal</p>
                    </div>
                    <a href="{{ url('/absensi/create') }}"
                        class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg shadow-sm transition">
                        + Input Absensi
                    </a>
                </div>

                <!-- Filter Tanggal (Default Hari Ini) -->
                @php
                    $tanggalFilter = $tanggal ?? request('tanggal', now()->toDateString());
                @endphp
                <form action="{{ url('/absensi') }}" method="GET"
                    class="mt-5 flex flex-wrap items-end gap-3 bg-white p-4 rounded-xl border border-slate-100 shadow-sm">
                    <div>
                        <label for="tanggal" class="block text-xs font-semibold uppercase text-slate-500 mb-1">
                            Tanggal Absensi
                        </label>
                        <input type="date" id="tanggal" name="tanggal" value="{{ $tanggalFilter }}"
                            class="px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-slate-700">
                    </div>
                    <button type="submit"
                        class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition">
                        Filter
                    </button>
                    <a href="{{ url('/absensi') }}"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-lg transition">
                        Hari Ini
                    </a>
                </form>

                <!-- Notifikasi Sukses -->
                @if (session('success'))
                    <div
                        class="mt-4 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 text-sm rounded-r-lg">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Tabel Data Santri & Status Absensi -->
                <div class="mt-6 bg-white shadow-sm border border-slate-100 rounded-xl overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm text-left">
                            <thead class="bg-slate-50 text-slate-500 text-xs font-semibold uppercase">
                                <tr>
                                    <th class="px-6 py-3">Nama Santri</th>
                                    <th class="px-6 py-3">Gender</th>
                                    <th class="px-6 py-3">Kelas</th>
                                    <th class="px-6 py-3">Status</th>
                                    <th class="px-6 py-3">Keterangan</th>
                                    <th class="px-6 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                @forelse($santris as $santri)
                                    @php
                                        $absensiHariIni = $santri->absensis->first();
                                        $statusAbsen = $absensiHariIni?->status ?? 'Belum Absen';

                                        $badgeClass = match ($statusAbsen) {
                                            'Hadir' => 'bg-emerald-50 text-emerald-700',
                                            'Alpa', 'Alpa' => 'bg-red-50 text-red-700',
                                            default => 'bg-slate-100 text-slate-600',
                                        };
                                    @endphp
                                    <tr class="hover:bg-slate-50/50">
                                        <td class="px-6 py-4 font-semibold text-slate-800">{{ $santri->nama_santri }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2 py-0.5 rounded text-xs font-medium {{ $santri->jenis_kelamin === 'L' ? 'bg-blue-50 text-blue-700' : 'bg-rose-50 text-rose-700' }}">
                                                {{ $santri->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-slate-600">{{ $santri->kelas?->nama_kelas ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                                {{ $statusAbsen }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if ($absensiHariIni)
                                                {{ $absensiHariIni->keterangan ?? '-'}}
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-center space-x-3 whitespace-nowrap">
                                            @if ($absensiHariIni)
                                                <a href="{{ url('/absensi/' . $absensiHariIni->id . '/edit') }}"
                                                    class="text-amber-600 hover:text-amber-800 font-semibold">
                                                    Edit
                                                </a>
                                                <form action="{{ url('/absensi/' . $absensiHariIni->id) }}"
                                                    method="POST" class="inline-block"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus absensi santri ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="tanggal" value="{{ $tanggalFilter }}">
                                                    <button type="submit"
                                                        class="text-red-600 hover:text-red-800 font-semibold">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @else
                                                <a href="{{ url('/absensi/create?tanggal=' . $tanggalFilter . '&santri_id=' . $santri->id_santri) }}"
                                                    class="text-emerald-600 hover:text-emerald-800 font-semibold">
                                                    Absen
                                                </a>
                                                <button type="button" disabled
                                                    class="text-slate-300 font-semibold cursor-not-allowed"
                                                    title="Santri belum absen pada tanggal ini">
                                                    Hapus
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-8 text-center text-slate-400">Belum ada data
                                            santri aktif.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>
    </div>
</body>

</html>
