<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\NilaiHafalan;
use App\Models\NilaiIqra;
use App\Models\Santri;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. BUAT AKUN PENGGUNA (1 Admin & 8 Guru + Profil gurus)
        User::firstOrCreate(
            ['email' => 'admin@tpqalishlah.com'],
            [
                'username' => 'admin_ishlah',
                'role' => 'Admin',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ]
        );

        $dataGuru = [
            ['nama' => 'Ust. Ahmad', 'jk' => 'L', 'tempat' => 'Tegal', 'tgl_lahir' => '1988-03-14', 'hp' => '081234567801', 'alamat' => 'Kedungsugih', 'mulai' => '2020-07-01', 'aktif' => true],
            ['nama' => 'Ustadzah Fatimah', 'jk' => 'P', 'tempat' => 'Tegal', 'tgl_lahir' => '1992-08-21', 'hp' => '081234567802', 'alamat' => 'Kedungsugih', 'mulai' => '2021-01-10', 'aktif' => true],
            ['nama' => 'Ust. Lukman', 'jk' => 'L', 'tempat' => 'Brebes', 'tgl_lahir' => '1986-11-05', 'hp' => '081234567803', 'alamat' => 'Kedungsugih', 'mulai' => '2019-07-15', 'aktif' => true],
            ['nama' => 'Ustadzah Aisyah', 'jk' => 'P', 'tempat' => 'Tegal', 'tgl_lahir' => '1995-04-19', 'hp' => '081234567804', 'alamat' => 'Kedungsugih', 'mulai' => '2022-07-01', 'aktif' => true],
            ['nama' => 'Ust. Ridwan', 'jk' => 'L', 'tempat' => 'Tegal', 'tgl_lahir' => '1990-12-02', 'hp' => '081234567805', 'alamat' => 'Kedungsugih', 'mulai' => '2021-08-01', 'aktif' => false],
            ['nama' => 'Ustadzah Aminah', 'jk' => 'P', 'tempat' => 'Slawi', 'tgl_lahir' => '1994-06-27', 'hp' => '081234567806', 'alamat' => 'Kedungsugih', 'mulai' => '2023-01-15', 'aktif' => true],
            ['nama' => 'Ust. Hanif', 'jk' => 'L', 'tempat' => 'Tegal', 'tgl_lahir' => '1991-09-11', 'hp' => '081234567807', 'alamat' => 'Kedungsugih', 'mulai' => '2022-02-01', 'aktif' => true],
            ['nama' => 'Ustadzah Khadijah', 'jk' => 'P', 'tempat' => 'Tegal', 'tgl_lahir' => '1993-01-30', 'hp' => '081234567808', 'alamat' => 'Kedungsugih', 'mulai' => '2020-09-01', 'aktif' => true],
        ];

        $guruUserList = [];
        foreach ($dataGuru as $item) {
            $username = strtolower(str_replace([' ', '.'], '', $item['nama']));

            $user = User::firstOrCreate(
                ['email' => $username . '@tpqalishlah.com'],
                [
                    'username' => $username,
                    'role' => 'Guru',
                    'password' => Hash::make('password123'),
                    'is_active' => $item['aktif'],
                ]
            );

            Guru::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nama_lengkap' => $item['nama'],
                    'jenis_kelamin' => $item['jk'],
                    'tempat_lahir' => $item['tempat'],
                    'tanggal_lahir' => $item['tgl_lahir'],
                    'no_hp' => $item['hp'],
                    'alamat' => $item['alamat'],
                    'tanggal_mulai_mengajar' => $item['mulai'],
                ]
            );

            if ($user->is_active) {
                $guruUserList[] = $user;
            }
        }

        // 2. BUAT DATA KELAS (sesuai rombel pada Daftar_Santri (1).xlsx)
        $namaKelasList = [
            'Kelas 1',
            'Kelas 2',
            'Kelas 3',
            'Kelas 4',
            'Kelas Majlis Taklim',
        ];

        $kelasMap = [];
        foreach ($namaKelasList as $namaKelas) {
            $kelasMap[$namaKelas] = Kelas::firstOrCreate(['nama_kelas' => $namaKelas]);
        }

        // 3. BUAT DATA SEMESTER
        $semesterAktif = Semester::firstOrCreate(
            ['tahun_ajaran' => '2025/2026', 'semester' => 'Ganjil'],
            ['is_aktif' => true]
        );

        // 4. BUAT DATA SANTRI CONTOH (menggunakan nis, tempat_lahir, tanggal_lahir)
        $daftarSantri = [
            [
                'nik' => '3328051205110001',
                'nis' => '075920180002',
                'nama_santri' => 'MUHAMAD USMAN EFENDI',
                'tempat_lahir' => 'TEGAL',
                'tanggal_lahir' => '2011-05-12',
                'jenis_kelamin' => 'L',
                'nama_orang_tua' => 'ABDUL KHOLIK',
                'tanggal_masuk' => '2025-07-01',
                'kelas_id' => $kelasMap['Kelas 4']->id,
                'alamat' => 'KEDUNGSUGIH',
                'status_aktif' => 'Aktif',
            ],
            [
                'nik' => '3328050604170002',
                'nis' => '075920210001',
                'nama_santri' => 'FATHUL MAJID',
                'tempat_lahir' => 'TEGAL',
                'tanggal_lahir' => '2017-04-06',
                'jenis_kelamin' => 'L',
                'nama_orang_tua' => 'AHMAD SUBHAN',
                'tanggal_masuk' => '2025-07-01',
                'kelas_id' => $kelasMap['Kelas 3']->id,
                'alamat' => 'KEDUNGSUGIH',
                'status_aktif' => 'Aktif',
            ],
            [
                'nik' => '3328057902030001',
                'nis' => '075920210003',
                'nama_santri' => 'RACHA BIMA PRATAMA',
                'tempat_lahir' => 'TEGAL',
                'tanggal_lahir' => '2017-09-17',
                'jenis_kelamin' => 'L',
                'nama_orang_tua' => 'ABDUL KHOLIK',
                'tanggal_masuk' => '2025-07-01',
                'kelas_id' => $kelasMap['Kelas 2']->id,
                'alamat' => 'Kedungsugih',
                'status_aktif' => 'Aktif',
            ],
            [
                'nik' => '3328056707160003',
                'nis' => '075920220004',
                'nama_santri' => 'RIFAATUL AZKIA',
                'tempat_lahir' => 'TEGAL',
                'tanggal_lahir' => '2016-07-27',
                'jenis_kelamin' => 'P',
                'nama_orang_tua' => 'ABDUL KHOLIK',
                'tanggal_masuk' => '2025-07-01',
                'kelas_id' => $kelasMap['Kelas 1']->id,
                'alamat' => 'KEDUNGSUGIH',
                'status_aktif' => 'Aktif',
            ],
            [
                'nik' => '3328051312150002',
                'nis' => '075920220010',
                'nama_santri' => 'MUHAMAD AL FATIH FIRDAUSI',
                'tempat_lahir' => 'TEGAL',
                'tanggal_lahir' => '2015-12-13',
                'jenis_kelamin' => 'L',
                'nama_orang_tua' => 'ABDUL KHOLIK',
                'tanggal_masuk' => '2025-07-01',
                'kelas_id' => $kelasMap['Kelas Majlis Taklim']->id,
                'alamat' => 'JL. KH. Nawawi RT.04 RW.01 KEDUNGSUGIH',
                'status_aktif' => 'Aktif',
            ],
        ];

        $santriObjects = [];
        foreach ($daftarSantri as $data) {
            $santriObjects[] = Santri::updateOrCreate(
                ['nik' => $data['nik']],
                $data
            );
        }

        // 5. BUAT REKAM DATA AKADEMIK HARIAN (Iqra, Hafalan, & Absensi)
        $surahPendek = ['An-Nas', 'Al-Falaq', 'Al-Ikhlas', 'Al-Lahab', 'An-Nasr', 'Al-Kafirun'];
        $predikat = ['Belum Lancar', 'Lancar', 'Mumtaz'];
        $statusAbsen = ['Hadir', 'Hadir', 'Hadir', 'Alpa', 'Alpa', 'Hadir'];

        foreach ($santriObjects as $santri) {
            $santriId = $santri->id_santri ?? $santri->id;

            for ($i = 4; $i >= 0; $i--) {
                $tanggal = now()->subDays($i)->toDateString();

                Absensi::firstOrCreate(
                    [
                        'santri_id' => $santriId,
                        'semester_id' => $semesterAktif->id,
                        'tanggal' => $tanggal,
                    ],
                    [
                        'status' => $statusAbsen[array_rand($statusAbsen)],
                    ]
                );

                NilaiIqra::firstOrCreate(
                    [
                        'santri_id' => $santriId,
                        'semester_id' => $semesterAktif->id,
                        'tanggal_input' => $tanggal,
                    ],
                    [
                        'user_id' => $guruUserList[array_rand($guruUserList)]->id,
                        'jilid' => 'Jilid ' . rand(1, 6),
                        'halaman' => 'Halaman ' . rand(1, 30),
                        'catatan_keterangan' => 'Kelancaran makhraj huruf sangat baik.',
                    ]
                );

                if ($i % 2 === 0) {
                    NilaiHafalan::firstOrCreate(
                        [
                            'santri_id' => $santriId,
                            'semester_id' => $semesterAktif->id,
                            'tanggal_setor' => $tanggal,
                        ],
                        [
                            'user_id' => $guruUserList[array_rand($guruUserList)]->id,
                            'nama_surah_atau_doa' => $surahPendek[array_rand($surahPendek)],
                            'status_hafalan' => $predikat[array_rand($predikat)],
                        ]
                    );
                }
            }
        }
    }
}