<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $karyawan = Auth::user()->karyawan;

        $kehadiranHariIni = $karyawan->kehadiranHariIni();

        $riwayat = $karyawan->kehadirans()
            ->orderByDesc('tanggal')
            ->take(10)
            ->get();

        $rekapBulanIni = $karyawan->kehadirans()
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->selectRaw('status, count(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        return view('karyawan.dashboard', compact('karyawan', 'kehadiranHariIni', 'riwayat', 'rekapBulanIni'));
    }
}
