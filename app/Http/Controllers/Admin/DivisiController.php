<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDivisiRequest;
use App\Http\Requests\UpdateDivisiRequest;
use App\Models\Divisi;

class DivisiController extends Controller
{
    public function index()
    {
        $divisis = Divisi::withCount('karyawans')
            ->when(request('cari'), fn ($q) => $q->where('nama_divisi', 'like', '%' . request('cari') . '%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.divisi.index', compact('divisis'));
    }

    public function store(StoreDivisiRequest $request)
    {
        Divisi::create($request->validated());

        return back()->with('success', 'Divisi berhasil ditambahkan.');
    }

    public function update(UpdateDivisiRequest $request, Divisi $divisi)
    {
        $divisi->update($request->validated());

        return back()->with('success', 'Divisi berhasil diperbarui.');
    }

    public function destroy(Divisi $divisi)
    {
        $divisi->delete();

        return back()->with('success', 'Divisi berhasil dihapus.');
    }
}
