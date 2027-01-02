<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Absensi Santri - TPQ Al-Ishlah</title>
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
            <div class="max-w-4xl mx-auto px-4 sm:px-6 md:px-8">
                @php
                    $tanggalDipilih = $tanggal ?? request('tanggal', now()->toDateString());
                @endphp

                <!-- Header -->
                <div class="flex justify-between items-center pb-5 border-b border-slate-200">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800">Tambah Data Absensi</h1>
                        <p class="text-sm text-slate-500">Hanya santri yang belum tercatat di Monitoring pada tanggal
                            terpilih yang bisa diinput</p>
                    </div>
                    <a href="{{ url('/absensi?tanggal=' . $tanggalDipilih) }}"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-lg transition">
                        Kembali
                    </a>
                </div>

                <!-- Filter Tanggal (Reload daftar santri yang belum absen) -->
                <form action="{{ url('/absensi/create') }}" method="GET"
                    class="mt-5 flex flex-wrap items-end gap-3 bg-white p-4 rounded-xl border border-slate-100 shadow-sm">
                    <div>
                        <label for="filter_tanggal" class="block text-xs font-semibold uppercase text-slate-500 mb-1">
                            Pilih Tanggal
                        </label>
                        <input type="date" id="filter_tanggal" name="tanggal" value="{{ $tanggalDipilih }}"
                            onchange="this.form.submit()"
                            class="px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 text-slate-700">
                    </div>
                    <span class="text-xs text-slate-500 pb-2">
                        Menampilkan: <strong>{{ $santrisBelumAbsen->count() }}</strong> santri belum absen
                    </span>
                </form>

                <!-- Error Validasi -->
                @if ($errors->any())
                    <div class="mt-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded-r-lg">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form Simpan Absensi -->
                <form action="{{ url('/absensi') }}" method="POST"
                    class="mt-6 bg-white shadow-sm border border-slate-100 rounded-xl p-6 space-y-5">
                    @csrf
                    <input type="hidden" name="tanggal" value="{{ $tanggalDipilih }}">

                    <div>
                        <label for="santri_id" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Santri (Belum Absen)
                        </label>
                        @php
                            $selectedSantriId = (string) old('santri_id', request('santri_id', ''));
                        @endphp

                        <select id="santri_id" name="santri_id" required
                            {{ $santrisBelumAbsen->isEmpty() ? 'disabled' : '' }}
                            class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 disabled:bg-slate-100 text-slate-700">
                            <option value="">-- Pilih Santri --</option>
                            @foreach ($santrisBelumAbsen as $santri)
                                @php
                                    $santriId = (string) ($santri->id_santri ?? $santri->id);
                                @endphp
                                <option value="{{ $santriId }}" @selected($selectedSantriId === $santriId)>
                                    {{ $santri->nama_santri }} — {{ $santri->kelas?->nama_kelas ?? '-' }}
                                </option>
                            @endforeach
                        </select>
                        @if ($santrisBelumAbsen->isEmpty())
                            <p class="mt-2 text-xs text-amber-700 bg-amber-50 px-3 py-2 rounded-lg">
                                Semua santri aktif sudah memiliki catatan absensi pada tanggal
                                {{ \Carbon\Carbon::parse($tanggalDipilih)->format('d/m/Y') }}.
                            </p>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="status" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Status Kehadiran
                            </label>
                            <select id="status" name="status" required
                                class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 text-slate-700">
                                @foreach (['Hadir', 'Alpa'] as $statusOpt)
                                    <option value="{{ $statusOpt }}"
                                        {{ old('status', 'Hadir') === $statusOpt ? 'selected' : '' }}>
                                        {{ $statusOpt }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="keterangan" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Keterangan (Pilih jika Santri tidak Hadir)
                            </label>
                            <select id="keterangan" name="keterangan" required
                                class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 text-slate-700">
                                @foreach (['-', 'Izin', 'Sakit'] as $keterangan)
                                    <option value="{{ $keterangan }}"
                                        {{ old('Keterangan', '-') === $keterangan ? 'selected' : '' }}>
                                        {{ $keterangan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-3 border-t border-slate-100">
                        <a href="{{ url('/absensi?tanggal=' . $tanggalDipilih) }}"
                            class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-lg transition">
                            Batal
                        </a>
                        <button type="submit" {{ $santrisBelumAbsen->isEmpty() ? 'disabled' : '' }}
                            class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 disabled:bg-slate-300 text-white text-sm font-medium rounded-lg shadow-sm transition">
                            Simpan Absensi
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>

</html>
