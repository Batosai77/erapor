<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\NilaiHafalan;
use App\Models\Kelas;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung statistik harian sesuai rancangan Dashboard di Gambar 3.6
        $totalSantri = Santri::count();
        $totalLaki = Santri::where('jenis_kelamin', 'L')->count();
        $totalPerempuan = Santri::where('jenis_kelamin', 'P')->count();
        
        // Total hafalan baru hari ini
        $hafalanHariIni = NilaiHafalan::whereDate('tanggal_setor', date('Y-m-d'))->count();

        // Data untuk Grafik Distribusi Kelas
        $kelasData = Kelas::withCount('santris')->get();

        // Riwayat setoran hafalan terakhir untuk ditampilkan di tabel
        $riwayatSetor = NilaiHafalan::with('santri')
            ->orderBy('tanggal_setor', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalSantri', 
            'totalLaki', 
            'totalPerempuan', 
            'hafalanHariIni', 
            'kelasData', 
            'riwayatSetor'
        ));
    }
}
