<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru - TPQ Al-Ishlah</title>
    <!-- Menggunakan CDN Tailwind CSS yang stabil -->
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
                    <!-- Menu khusus Admin -->
                    @if(Auth::user()->role === 'Admin')
                    <a href="{{ url('/guru') }}" class="flex items-center px-4 py-2.5 text-sm font-medium bg-emerald-900 rounded-lg text-white">
                        Data Guru
                    </a>
                    @endif
                    <a href="{{ url('/monitoring') }}" class="flex items-center px-4 py-2.5 text-sm font-medium text-emerald-100 hover:bg-emerald-700/50 rounded-lg transition">
                        Monitoring
                    </a>
                    <a href="{{ url('/rapor') }}" class="flex items-center px-4 py-2.5 text-sm font-medium text-emerald-100 hover:bg-emerald-700/50 rounded-lg transition">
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
                <!-- Header Halaman -->
                <div class="flex justify-between items-center pb-5 border-b border-slate-200">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800">Data Master Guru</h1>
                        <p class="text-sm text-slate-500">Kelola informasi akun akses untuk ustadz/ustadzah pembimbing TPQ Al-Ishlah</p>
                    </div>
                    <!-- Tombol Tambah Guru -->
                    <a href="{{ url('/guru/create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg shadow-sm transition">
                        + Tambah Guru Baru
                    </a>
                </div>

                <!-- Notifikasi Pesan Sukses -->
                @if(session('success'))
                    <div class="mt-4 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 text-sm rounded-r-lg">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Tabel Data Guru -->
                <div class="mt-6 bg-white shadow-sm border border-slate-100 rounded-xl overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm text-left">
                            <thead class="bg-slate-50 text-slate-500 text-xs font-semibold uppercase">
                                <tr>
                                    <th class="px-6 py-3">Nama Pengguna (Username)</th>
                                    <th class="px-6 py-3">Alamat Email</th>
                                    <th class="px-6 py-3">Hak Akses / Peran</th>
                                    <th class="px-6 py-3 text-center">Aksi Tindakan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                @forelse($gurus as $guru)
                                    <tr class="hover:bg-slate-50/50">
                                        <!-- Nama Guru -->
                                        <td class="px-6 py-4 font-semibold text-slate-800">{{ $guru->username }}</td>
                                        <!-- Email -->
                                        <td class="px-6 py-4 text-slate-600">{{ $guru->email }}</td>
                                        <!-- Peran -->
                                        <td class="px-6 py-4">
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                                {{ $guru->role }}
                                            </span>
                                        </td>
                                        <!-- Tombol Aksi (Ubah & Hapus) -->
                                        <td class="px-6 py-4 text-center space-x-3">
                                            <a href="{{ url('/guru/' . $guru->id . '/edit') }}" class="text-amber-600 hover:text-amber-800 font-semibold transition">
                                                Ubah
                                            </a>
                                            
                                            <!-- Tombol Hapus dengan Konfirmasi Amannya -->
                                            <form action="{{ url('/guru/' . $guru->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun guru ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-8 text-center text-slate-400">Belum ada data ustadz/ustadzah yang terdaftar.</td>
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