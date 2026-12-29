<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Rapor Santri - TPQ Al-Ishlah</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
                    <a href="{{ url('/dashboard') }}" class="flex items-center px-4 py-2.5 text-sm font-medium text-emerald-100 hover:bg-emerald-700/50 rounded-lg transition">
                        Dashboard
                    </a>
                    <a href="{{ url('/santri') }}" class="flex items-center px-4 py-2.5 text-sm font-medium text-emerald-100 hover:bg-emerald-700/50 rounded-lg transition">
                        Data Santri
                    </a>
                        <!-- MENU GURU HANYA TAMPIL JIKALAU YG LOGIN ADALAH ADMIN -->
                    @if(Auth::user()->role === 'Admin')
                    <a href="{{ url('/guru') }}" class="flex items-center px-4 py-2.5 text-sm font-medium text-emerald-100 hover:bg-emerald-700/50 rounded-lg transition">
                        Data Guru
                    </a>
                    @endif
                    <a href="{{ url('/monitoring') }}" class="flex items-center px-4 py-2.5 text-sm font-medium text-emerald-100 hover:bg-emerald-700/50 rounded-lg transition">
                        Monitoring
                    </a>
                    <a href="{{ url('/rapor') }}" class="flex items-center px-4 py-2.5 text-sm font-medium bg-emerald-900 rounded-lg text-white">
                        Cetak Rapor
                    </a>
                </nav>
                <div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-sm font-medium text-red-300 hover:bg-red-900/30 rounded-lg transition">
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
                <div class="pb-5 border-b border-slate-200">
                    <h1 class="text-2xl font-bold text-slate-800">Cetak E-Rapor Santri</h1>
                    <p class="text-sm text-slate-500">Pilih data santri aktif untuk memproses pencetakan lembar penilaian hasil belajar harian</p>
                </div>

                <!-- Tabel Data Santri untuk Cetak -->
                <div class="mt-6 bg-white shadow-sm border border-slate-100 rounded-xl overflow-hidden">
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
                                            <span class="px-2 py-0.5 rounded text-xs font-medium {{ $s->jenis_kelamin === 'L' ? 'bg-blue-50 text-blue-700' : 'bg-rose-50 text-rose-700' }}">
                                                {{ $s->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-slate-600">{{ $s->nama_orang_tua }}</td>
                                        <td class="px-6 py-4 font-medium text-emerald-800">{{ $s->kelas->nama_kelas }}</td>
                                        <td class="px-6 py-4 text-center">
                                            <a href="{{ url('/rapor/' . $s->id_santri . '/cetak') }}" target="_blank" class="inline-flex items-center px-4 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                                                🖨️ Cetak Rapor
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-8 text-center text-slate-400">Belum ada data santri aktif untuk dicetak rapornya.</td>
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