<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKaryawanRequest;
use App\Http\Requests\UpdateKaryawanRequest;
use App\Models\Divisi;
use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawans = Karyawan::with(['user', 'divisi'])
            ->when(request('cari'), fn ($q) => $q->where(function ($qq) {
                $qq->where('nama', 'like', '%' . request('cari') . '%')
                    ->orWhere('nik', 'like', '%' . request('cari') . '%');
            }))
            ->when(request('divisi_id'), fn ($q) => $q->where('divisi_id', request('divisi_id')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $divisis = Divisi::orderBy('nama_divisi')->get();

        return view('admin.karyawan.index', compact('karyawans', 'divisis'));
    }

        public function store(StoreKaryawanRequest $request)
    {
        DB::beginTransaction();

        try {

            $user = User::create([
                'name' => $request->nama,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'karyawan',
            ]);

            Karyawan::create([
                'user_id' => $user->id,
                'divisi_id' => $request->divisi_id,
                'nik' => $request->nik,
                'nama' => $request->nama,
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
                'status' => $request->boolean('status'),
            ]);

            DB::commit();

            return redirect()
                ->route('admin.karyawan.index')
                ->with('success', 'Data karyawan berhasil ditambahkan.');

        } catch (\Throwable $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function update(UpdateKaryawanRequest $request, Karyawan $karyawan)
    {
        try {
            DB::transaction(function () use ($request, $karyawan) {
                $karyawan->user->update([
                    'name' => $request->nama,
                    'email' => $request->email,
                    'password' => $request->filled('password')
                        ? Hash::make($request->password)
                        : $karyawan->user->password,
                ]);

                $karyawan->update([
                    'divisi_id' => $request->divisi_id,
                    'nik' => $request->nik,
                    'nama' => $request->nama,
                    'no_hp' => $request->no_hp,
                    'alamat' => $request->alamat,
                    'status' => $request->boolean('status', true),
                ]);
            });
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Gagal memperbarui data karyawan: ' . $e->getMessage());
        }

        return back()->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(Karyawan $karyawan)
    {
        // Cascade delete akan menghapus user & kehadiran terkait
        $karyawan->user()->delete();

        return back()->with('success', 'Karyawan berhasil dihapus.');
    }
}
