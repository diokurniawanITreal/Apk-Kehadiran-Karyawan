<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Divisi;
use App\Models\Kehadiran;

class RekapController extends Controller
{
    public function index()
    {
        $dariTanggal = request('dari_tanggal', now()->startOfMonth()->toDateString());
        $sampaiTanggal = request('sampai_tanggal', now()->toDateString());

        $kehadirans = Kehadiran::with(['karyawan.divisi'])
            ->whereBetween('tanggal', [$dariTanggal, $sampaiTanggal])
            ->when(request('karyawan_id'), fn ($q) => $q->where('karyawan_id', request('karyawan_id')))
            ->when(request('divisi_id'), fn ($q) => $q->whereHas('karyawan', fn ($qq) =>
                $qq->where('divisi_id', request('divisi_id'))))
            ->when(request('cari'), fn ($q) => $q->whereHas('karyawan', fn ($qq) =>
                $qq->where('nama', 'like', '%' . request('cari') . '%')))
            ->orderByDesc('tanggal')
            ->paginate(15)
            ->withQueryString();

        $divisis = Divisi::orderBy('nama_divisi')->get();

        return view('admin.rekap.index', compact('kehadirans', 'divisis', 'dariTanggal', 'sampaiTanggal'));
    }
}
