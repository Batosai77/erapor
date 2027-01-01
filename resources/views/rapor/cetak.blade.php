<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembar Rapor_{{ $santri->nama_santri }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Mengunci ukuran kertas saat diprint menggunakan standar A4 */
        @media print {
            body {
                background-color: #ffffff;
                color: #000000;
                font-size: 12pt;
            }

            .no-print {
                display: none !important;
            }

            .print-border {
                border: 1px solid #000000 !important;
            }

            @page {
                size: A4 portrait;
                margin: 1.5cm 1.5cm 1.5cm 1.5cm;
            }
        }
    </style>
</head>

<body class="bg-slate-100 py-10 px-4 min-h-screen">

    <!-- TOMBOL NAVIGASI PRINT (DISEMBUNYIKAN SAAT DICETAK) -->
    <div
        class="max-w-3xl mx-auto no-print mb-6 flex justify-between items-center bg-white p-4 rounded-xl shadow-sm border border-slate-200">
        <a href="{{ url('/rapor') }}"
            class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-lg transition">
            ⬅️ Kembali ke Daftar
        </a>
        <button onclick="window.print()"
            class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-lg shadow transition">
            🖨️ Cetak Lembar Rapor (A4)
        </button>
    </div>

    <!-- DOKUMEN UTAMA RAPOR (TAMPILAN FISIK KERTAS) -->
    <div
        class="max-w-2xl mx-auto bg-white p-12 shadow-md border border-slate-200 rounded-xl print:shadow-none print:border-none print:p-0">

        <!-- KOP SURAT TPQ AL-ISHLAH -->
        <div class="text-center border-b-4 border-double border-slate-800 pb-4 mb-6">
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-wide uppercase">TAMAN PENDIDIKAN AL-QUR'AN (TPQ)
            </h1>
            <h2 class="text-3xl font-black text-emerald-800 tracking-wider">AL-ISHLAH</h2>
            <p class="text-xs text-slate-500 mt-1 italic">Alamat: Kedungsugih, Pagerbarang, Tegal, Jawa Tengah 52462</p>
        </div>

        <div class="text-center mb-6">
            <h3 class="text-lg font-bold uppercase tracking-widest text-slate-800">LAPORAN HASIL BELAJAR SANTRI (RAPOR)
            </h3>
            <p class="text-sm font-medium text-slate-600">Semester {{ $semesterAktif->semester }} - Tahun Ajaran
                {{ $semesterAktif->tahun_ajaran }}</p>
        </div>

        <!-- IDENTITAS SANTRI -->
        <div class="grid grid-cols-2 gap-4 text-xs mb-8">
            <div class="space-y-1.5">
                <table class="w-full">
                    <tr>
                        <td class="w-24 font-semibold text-slate-500">Nama Santri</td>
                        <td class="w-4 text-center">:</td>
                        <td class="font-bold text-slate-800">{{ $santri->nama_santri }}</td>
                    </tr>
                    <tr>
                        <td class="font-semibold text-slate-500">NIS / NISN</td>
                        <td class="text-center">:</td>
                        <td class="font-medium text-slate-800">{{ $santri->nisn ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="font-semibold text-slate-500">Jenis Kelamin</td>
                        <td class="text-center">:</td>
                        <td>{{ $santri->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    </tr>
                </table>
            </div>
            <div class="space-y-1.5">
                <table class="w-full">
                    <tr>
                        <td class="w-24 font-semibold text-slate-500">Nama Kelas</td>
                        <td class="w-4 text-center">:</td>
                        <td class="font-bold text-slate-800">{{ $santri->kelas->nama_kelas }}</td>
                    </tr>
                    <tr>
                        <td class="font-semibold text-slate-500">Orang Tua/Wali</td>
                        <td class="text-center">:</td>
                        <td>{{ $santri->nama_orang_tua }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- ASPEK PENILAIAN UTAMA -->
        <div class="mb-8">
            <h4 class="text-sm font-bold text-emerald-900 uppercase border-b border-emerald-800 pb-1 mb-3">I. Capaian
                Membaca Buku Jilid (Iqra / Al-Qur'an)</h4>
            <table class="min-w-full divide-y divide-slate-300 border border-slate-300 text-xs">
                <thead class="bg-slate-50 text-slate-700 font-bold">
                    <tr>
                        <th class="px-4 py-2 border-r border-slate-300 text-center w-12">No</th>
                        <th class="px-4 py-2 border-r border-slate-300">Aspek Pembelajaran</th>
                        <th class="px-4 py-2 text-center w-48">Hasil / Capaian Jilid</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <tr>
                        <td class="px-4 py-3 border-r border-slate-300 text-center">1</td>
                        <td class="px-4 py-3 border-r border-slate-300 font-medium text-slate-800">Capaian Halaman Iqra
                            Terakhir</td>
                        <td class="px-4 py-3 text-center font-bold text-emerald-800">
                            {{ $iqraTerakhir ? $iqraTerakhir->jilid . ' ( ' . $iqraTerakhir->halaman . ' )' : 'Belum Ada Capaian' }}
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 border-r border-slate-300 text-center">2</td>
                        <td class="px-4 py-3 border-r border-slate-300 font-medium text-slate-800">Catatan/Evaluasi Guru
                            Pengampu</td>
                        <td class="px-4 py-3 text-center italic text-slate-500">
                            "{{ $iqraTerakhir ? $iqraTerakhir->catatan_keterangan : 'Pertahankan semangat belajar setoran mengaji harian.' }}"
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- ASPEK SETORAN HAFALAN -->
        <div class="mb-8">
            <h4 class="text-sm font-bold text-emerald-900 uppercase border-b border-emerald-800 pb-1 mb-3">II. Riwayat
                Capaian Setoran Hafalan (Surah Pendek / Doa)</h4>
            <table class="min-w-full divide-y divide-slate-300 border border-slate-300 text-xs">
                <thead class="bg-slate-50 text-slate-700 font-bold">
                    <tr>
                        <th class="px-4 py-2 border-r border-slate-300 text-center w-12">No</th>
                        <th class="px-4 py-2 border-r border-slate-300">Materi Hafalan</th>
                        <th class="px-4 py-2 text-center w-48">Kualitas Kelancaran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($hafalanList->take(5) as $index => $h)
                        <tr>
                            <td class="px-4 py-2.5 border-r border-slate-300 text-center">{{ $index + 1 }}</td>
                            <td class="px-4 py-2.5 border-r border-slate-300 font-medium text-slate-800">
                                {{ $h->nama_surah_atau_doa }}</td>
                            <td class="px-4 py-2.5 text-center font-bold text-slate-700">{{ $h->status_hafalan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-6 text-center text-slate-400">Belum ada catatan setoran
                                hafalan di semester ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- ASPEK PRESENSI KEHADIRAN -->
        <div class="mb-10">
            <h4 class="text-sm font-bold text-emerald-900 uppercase border-b border-emerald-800 pb-1 mb-3">III.
                Rekapitulasi Presensi Kehadiran Santri</h4>
            <div class="grid grid-cols-4 gap-4 text-center text-xs">
                <div class="border border-slate-200 p-2.5 rounded-lg">
                    <p class="text-slate-500">Hadir</p>
                    <p class="text-lg font-bold text-emerald-700">{{ $hadir }} Hari</p>
                </div>
                {{-- <div class="border border-slate-200 p-2.5 rounded-lg">
                    <p class="text-slate-500">Sakit</p>
                    <p class="text-lg font-bold text-blue-700">{{ $sakit }} Hari</p>
                </div>
                <div class="border border-slate-200 p-2.5 rounded-lg">
                    <p class="text-slate-500">Izin</p>
                    <p class="text-lg font-bold text-amber-700">{{ $izin }} Hari</p>
                </div> --}}
                <div class="border border-slate-200 p-2.5 rounded-lg">
                    <p class="text-slate-500">Tidak Hadir (Alpa)</p>
                    <p class="text-lg font-bold text-red-700">{{ $alfa }} Hari</p>
                </div>
            </div>
            <div class="mt-3 text-right text-xs font-bold text-slate-700">
                Tingkat Kehadiran Kelas Harian: <span
                    class="text-emerald-700 text-sm font-black">{{ $persentaseKehadiran }}%</span>
            </div>
        </div>

        <!-- LEMBAR TANDATANGAN RESMI (FOOTER) -->
        <div class="grid grid-cols-2 gap-8 text-xs text-center mt-12">
            <div class="flex flex-col items-center">
                <p class="text-slate-500">Mengetahui,</p>
                <p class="font-bold text-slate-800">Orang Tua / Wali Santri</p>
                <div class="h-16"></div>
                <div class="w-36 border-b border-dashed border-slate-500"></div>
                <p class="text-slate-400 mt-1 italic">(Tandatangan &amp; Nama Jelas)</p>
            </div>
            <div class="flex flex-col items-center">
                <p class="text-slate-500">Tegal, {{ date('d F Y') }}</p>
                <p class="font-bold text-slate-800">Kepala TPQ Al-Ishlah</p>
                <div class="h-12"></div>
                <p class="w-48 tracking-widest text-slate-600 leading-none">....................</p>
                <div class="w-48 border-b border-slate-800 mt-1"></div>
                <p class="font-bold text-slate-900 mt-1">
                    {{ $namaKepalaTpq ?? '' }}
                </p>
            </div>
        </div>

    </div>
</body>

</html>
