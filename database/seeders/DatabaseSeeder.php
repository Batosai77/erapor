<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kelas;
use App\Models\Semester;
use App\Models\Santri;
use App\Models\NilaiIqra;
use App\Models\NilaiHafalan;
use App\Models\Absensi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. BUAT AKUN PENGGUNA (1 Admin & 8 Guru sesuai skripsi Anda)
        // Akun Admin
        User::create([
            'username' => 'admin_ishlah',
            'email' => 'admin@tpqalishlah.com',
            'role' => 'Admin',
            'password' => Hash::make('password123'),
        ]);

        // 8 Akun Guru Pengampu
        $namaGuru = [
            'Ust. Ahmad', 'Ustadzah Fatimah', 'Ust. Lukman', 'Ustadzah Aisyah',
            'Ust. Ridwan', 'Ustadzah Aminah', 'Ust. Hanif', 'Ustadzah Khadijah'
        ];

        $guruList = [];
        foreach ($namaGuru as $index => $nama) {
            $username = strtolower(str_replace([' ', '.'], '', $nama));
            $guruList[] = User::create([
                'username' => $username,
                'email' => $username . '@tpqalishlah.com',
                'role' => 'Guru',
                'password' => Hash::make('password123'),
            ]);
        }

        // 2. BUAT DATA KELAS (3 Tingkatan Kelas Utama)
        $kelasA = Kelas::create(['nama_kelas' => 'Kelas Pemula (Jilid 1-2)']);
        $kelasB = Kelas::create(['nama_kelas' => 'Kelas Menengah (Jilid 3-4)']);
        $kelasC = Kelas::create(['nama_kelas' => 'Kelas Lanjutan (Jilid 5-AlQuran)']);

        // 3. BUAT DATA SEMESTER
        $semesterAktif = Semester::create([
            'tahun_ajaran' => '2025/2026',
            'semester' => 'Ganjil',
            'is_aktif' => true
        ]);

        // 4. BUAT DATA SANTRI CONTOH (15 Santri menyebar di 3 kelas)
        $daftarSantri = [
            // Kelas Pemula
            ['nama' => 'Muhammad Al-Fatih', 'gender' => 'L', 'ortu' => 'Budi Santoso', 'kelas' => $kelasA->id],
            ['nama' => 'Aisyah Humaira', 'gender' => 'P', 'ortu' => 'Hendra Wijaya', 'kelas' => $kelasA->id],
            ['nama' => 'Rizky Ramadhan', 'gender' => 'L', 'ortu' => 'Agus Susanto', 'kelas' => $kelasA->id],
            ['nama' => 'Siti Aminah', 'gender' => 'P', 'ortu' => 'Rahmat Hidayat', 'kelas' => $kelasA->id],
            ['nama' => 'Yusuf Habibi', 'gender' => 'L', 'ortu' => 'Ahmad Fauzi', 'kelas' => $kelasA->id],
            
            // Kelas Menengah
            ['nama' => 'Zahra Salsabila', 'gender' => 'P', 'ortu' => 'Dedi Kurniawan', 'kelas' => $kelasB->id],
            ['nama' => 'Farhan Al-Ghifari', 'gender' => 'L', 'ortu' => 'Mulyadi', 'kelas' => $kelasB->id],
            ['nama' => 'Khansa Nabila', 'gender' => 'P', 'ortu' => 'Tri Cahyo', 'kelas' => $kelasB->id],
            ['nama' => 'Ibrahim Ali', 'gender' => 'L', 'ortu' => 'Ferry Setiawan', 'kelas' => $kelasB->id],
            ['nama' => 'Najwa Shihab', 'gender' => 'P', 'ortu' => 'Syamsul Bahri', 'kelas' => $kelasB->id],

            // Kelas Lanjutan
            ['nama' => 'Salman Al-Farisi', 'gender' => 'L', 'ortu' => 'Ali Sastro', 'kelas' => $kelasC->id],
            ['nama' => 'Fatimah Az-Zahra', 'gender' => 'P', 'ortu' => 'Hasan Basri', 'kelas' => $kelasC->id],
            ['nama' => 'Ali Zainal Abidin', 'gender' => 'L', 'ortu' => 'Ridwan Kamil', 'kelas' => $kelasC->id],
            ['nama' => 'Safira Maharani', 'gender' => 'P', 'ortu' => 'Eko Prasetyo', 'kelas' => $kelasC->id],
            ['nama' => 'Bilal bin Rabah', 'gender' => 'L', 'ortu' => 'Umar Bakri', 'kelas' => $kelasC->id],
        ];

        $santriObjects = [];
        foreach ($daftarSantri as $data) {
            $santriObjects[] = Santri::create([
                'nama_santri' => $data['nama'],
                'jenis_kelamin' => $data['gender'],
                'nama_orang_tua' => $data['ortu'],
                'tanggal_masuk' => '2025-07-01',
                'kelas_id' => $data['kelas'],
                'alamat' => 'Kedungsugih, RT 02 / RW 03, Purwokerto',
                'status_aktif' => 'Aktif'
            ]);
        }

        // 5. BUAT REKAM DATA AKADEMIK HARIAN (Iqra, Hafalan, & Absensi)
        $surahPendek = ['An-Nas', 'Al-Falaq', 'Al-Ikhlas', 'Al-Lahab', 'An-Nasr', 'Al-Kafirun'];
        $predikat = ['Belum Lancar', 'Lancar', 'Mumtaz'];
        $statusAbsen = ['Hadir', 'Hadir', 'Hadir', 'Sakit', 'Izin', 'Hadir'];

        foreach ($santriObjects as $santri) {
            // Log 5 Hari Terakhir
            for ($i = 4; $i >= 0; $i--) {
                $tanggal = date('Y-m-d', strtotime("-$i days"));
                
                // Input Absensi Harian
                Absensi::create([
                    'santri_id' => $santri->id_santri,
                    'semester_id' => $semesterAktif->id,
                    'tanggal' => $tanggal,
                    'status' => $statusAbsen[array_rand($statusAbsen)]
                ]);

                // Input Catatan Iqra Harian
                NilaiIqra::create([
                    'santri_id' => $santri->id_santri,
                    'user_id' => $guruList[array_rand($guruList)]->id,
                    'semester_id' => $semesterAktif->id,
                    'jilid' => 'Jilid ' . rand(1, 6),
                    'halaman' => 'Halaman ' . rand(1, 30),
                    'catatan_keterangan' => 'Kelancaran makhraj huruf sangat baik.',
                    'tanggal_input' => $tanggal
                ]);

                // Input Setoran Hafalan (Acak 2 hari sekali)
                if ($i % 2 == 0) {
                    NilaiHafalan::create([
                        'santri_id' => $santri->id_santri,
                        'user_id' => $guruList[array_rand($guruList)]->id,
                        'semester_id' => $semesterAktif->id,
                        'nama_surah_atau_doa' => $surahPendek[array_rand($surahPendek)],
                        'status_hafalan' => $predikat[array_rand($predikat)],
                        'tanggal_setor' => $tanggal
                    ]);
                }
            }
        }
    }
}