<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckInRequest;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    public function checkIn(CheckInRequest $request)
    {
        $karyawan = Auth::user()->karyawan;

        if ($karyawan->kehadiranHariIni()) {
            return back()->with('error', 'Anda sudah melakukan Check In hari ini.');
        }

        $karyawan->kehadirans()->create([
            'tanggal' => today(),
            'jam_masuk' => now()->format('H:i:s'),
            'status' => $request->status,
        ]);

        return back()->with('success', 'Check In berhasil dicatat.');
    }

    public function checkOut()
    {
        $karyawan = Auth::user()->karyawan;
        $kehadiran = $karyawan->kehadiranHariIni();

        if (! $kehadiran) {
            return back()->with('error', 'Anda belum melakukan Check In hari ini.');
        }

        if ($kehadiran->jam_keluar) {
            return back()->with('error', 'Anda sudah melakukan Check Out hari ini.');
        }

        $kehadiran->update([
            'jam_keluar' => now()->format('H:i:s'),
        ]);

        return back()->with('success', 'Check Out berhasil dicatat.');
    }
}
