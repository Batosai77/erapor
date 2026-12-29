<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TPQ Al-Ishlah</title>
    <!-- Pastikan Laptop Tersambung Internet agar baris CSS di bawah ini aktif -->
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
    <a href="{{ url('/dashboard') }}" class="flex items-center px-4 py-2.5 text-sm font-medium bg-emerald-900 rounded-lg text-white">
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
    <a href="{{ url('/absensi') }}" class="flex items-center px-4 py-2.5 text-sm font-medium text-emerald-100 hover:bg-emerald-700/50 rounded-lg transition">
        Absensi
    </a>
    <a href="{{ url('/monitoring') }}" class="flex items-center px-4 py-2.5 text-sm font-medium text-emerald-100 hover:bg-emerald-700/50 rounded-lg transition">
        Monitoring
    </a>
    <a href="{{ url('/rapor') }}" class="flex items-center px-4 py-2.5 text-sm font-medium text-emerald-100 hover:bg-emerald-700/50 rounded-lg transition">
        Cetak Rapor
    </a>
            </nav>

                <div>
                    <div class="p-4 bg-emerald-900/50 rounded-lg mb-4 text-xs text-emerald-200">
                        <p class="font-semibold text-white">Masuk sebagai:</p>
                        <p class="truncate">{{ Auth::user()->username }} ({{ Auth::user()->role }})</p>
                    </div>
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
                <!-- Header Atas -->
                <div class="flex justify-between items-center pb-5 border-b border-slate-200">
                    <h1 class="text-2xl font-semibold text-slate-800 font-bold">Dashboard Utama</h1>
                    <p class="text-sm text-slate-500">{{ date('d F Y') }}</p>
                </div>

                <!-- CARDS STATISTIK -->
                <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-100 p-5 flex items-center space-x-4">
                        <div class="p-3 bg-emerald-50 text-emerald-600 rounded-lg text-2xl">👥</div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Santri</p>
                            <p class="text-2xl font-bold text-slate-800">{{ $totalSantri }}</p>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-100 p-5 flex items-center space-x-4">
                        <div class="p-3 bg-blue-50 text-blue-600 rounded-lg text-2xl">👦</div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">Laki-Laki</p>
                            <p class="text-2xl font-bold text-slate-800">{{ $totalLaki }}</p>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-100 p-5 flex items-center space-x-4">
                        <div class="p-3 bg-rose-50 text-rose-600 rounded-lg text-2xl">👧</div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">Perempuan</p>
                            <p class="text-2xl font-bold text-slate-800">{{ $totalPerempuan }}</p>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-100 p-5 flex items-center space-x-4">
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
                            @foreach($kelasData as $kelas)
                                <div>
                                    <div class="flex justify-between text-xs font-medium text-slate-600 mb-1">
                                        <span>{{ $kelas->nama_kelas }}</span>
                                        <span>{{ $kelas->santris_count }} Santri</span>
                                    </div>
                                    <div class="w-full bg-slate-100 rounded-full h-2">
                                        <div class="bg-emerald-600 h-2 rounded-full" style="width: {{ $totalSantri > 0 ? ($kelas->santris_count / $totalSantri) * 100 : 0 }}%"></div>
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
                                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold 
                                                    {{ $setor->status_hafalan === 'Mumtaz' ? 'bg-emerald-50 text-emerald-700' : ($setor->status_hafalan === 'Lancar' ? 'bg-blue-50 text-blue-700' : 'bg-rose-50 text-rose-700') }}">
                                                    {{ $setor->status_hafalan }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-slate-400">{{ date('d/m/Y', strtotime($setor->tanggal_setor)) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-8 text-center text-slate-400">Belum ada aktivitas setoran hari ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</body>
</html>