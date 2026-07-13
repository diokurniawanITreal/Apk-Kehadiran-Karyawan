<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Divisi;
use App\Models\Karyawan;
use App\Models\Kehadiran;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKaryawan = Karyawan::count();
        $totalDivisi = Divisi::count();
        $hadirHariIni = Kehadiran::whereDate('tanggal', today())->where('status', 'Hadir')->count();
        $izinSakitHariIni = Kehadiran::whereDate('tanggal', today())->whereIn('status', ['Izin', 'Sakit'])->count();

        $kehadiranTerbaru = Kehadiran::with('karyawan.divisi')
            ->latest('tanggal')
            ->latest('jam_masuk')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalKaryawan', 'totalDivisi', 'hadirHariIni', 'izinSakitHariIni', 'kehadiranTerbaru'
        ));
    }
}
