@extends('layouts.app')
@section('title', 'Data Karyawan')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Data Karyawan</h1>
        <button data-modal-target="modal-tambah" data-modal-toggle="modal-tambah"
                class="text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-lg text-sm px-4 py-2.5">
            + Tambah Karyawan
        </button>
    </div>

    <x-flash-message />

    <form method="GET" class="mb-4 flex flex-col sm:flex-row gap-2">
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama / NIK..."
               class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5 w-full sm:w-72">
        <select name="divisi_id" class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5">
            <option value="">Semua Divisi</option>
            @foreach($divisis as $d)
                <option value="{{ $d->id }}" @selected(request('divisi_id') == $d->id)>{{ $d->nama_divisi }}</option>
            @endforeach
        </select>
        <button class="px-4 py-2.5 text-sm rounded-lg border bg-white">Filter</button>
    </form>

    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-4 py-3">NIK</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Divisi</th>
                        <th class="px-4 py-3">No. HP</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($karyawans as $karyawan)
                        <tr class="border-b">
                            <td class="px-4 py-3">{{ $karyawan->nik }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $karyawan->nama }}</td>
                            <td class="px-4 py-3">{{ $karyawan->user->email }}</td>
                            <td class="px-4 py-3">{{ $karyawan->divisi->nama_divisi }}</td>
                            <td class="px-4 py-3">{{ $karyawan->no_hp ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs rounded {{ $karyawan->status ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                                    {{ $karyawan->status ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <button data-modal-target="modal-edit-{{ $karyawan->id }}" data-modal-toggle="modal-edit-{{ $karyawan->id }}"
                                        class="text-blue-600 hover:underline">Edit</button>
                                <button data-modal-target="modal-hapus-{{ $karyawan->id }}" data-modal-toggle="modal-hapus-{{ $karyawan->id }}"
                                        class="text-red-600 hover:underline">Hapus</button>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div id="modal-edit-{{ $karyawan->id }}" tabindex="-1" class="hidden fixed inset-0 z-50 w-full h-full flex items-center justify-center bg-black/50">
                            <div class="relative w-full max-w-lg bg-white rounded-lg shadow p-6 max-h-[90vh] overflow-y-auto">
                                <h3 class="text-lg font-semibold mb-4">Edit Karyawan</h3>
                                <form method="POST" action="{{ route('admin.karyawan.update', $karyawan) }}" class="space-y-4">
                                    @csrf @method('PUT')
                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <label class="block mb-1 text-sm font-medium">NIK</label>
                                            <input type="text" name="nik" value="{{ $karyawan->nik }}" required class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5 w-full">
                                        </div>
                                        <div>
                                            <label class="block mb-1 text-sm font-medium">Nama</label>
                                            <input type="text" name="nama" value="{{ $karyawan->nama }}" required class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5 w-full">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block mb-1 text-sm font-medium">Email</label>
                                        <input type="email" name="email" value="{{ $karyawan->user->email }}" required class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5 w-full">
                                    </div>
                                    <div>
                                        <label class="block mb-1 text-sm font-medium">Password (kosongkan jika tidak diubah)</label>
                                        <input type="password" name="password" class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5 w-full">
                                    </div>
                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <label class="block mb-1 text-sm font-medium">Divisi</label>
                                            <select name="divisi_id" class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5 w-full">
                                                @foreach($divisis as $d)
                                                    <option value="{{ $d->id }}" @selected($karyawan->divisi_id == $d->id)>{{ $d->nama_divisi }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block mb-1 text-sm font-medium">No. HP</label>
                                            <input type="text" name="no_hp" value="{{ $karyawan->no_hp }}" class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5 w-full">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block mb-1 text-sm font-medium">Alamat</label>
                                        <textarea name="alamat" class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5 w-full">{{ $karyawan->alamat }}</textarea>
                                    </div>
                                    <div class="flex items-center">
                                        <input type="checkbox" name="status" value="1" @checked($karyawan->status) class="w-4 h-4 border-gray-300 rounded">
                                        <label class="ms-2 text-sm">Aktif</label>
                                    </div>
                                    <div class="flex justify-end gap-2">
                                        <button type="button" data-modal-toggle="modal-edit-{{ $karyawan->id }}" class="px-4 py-2 text-sm rounded-lg border">Batal</button>
                                        <button type="submit" class="px-4 py-2 text-sm text-white bg-blue-600 rounded-lg">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Modal Hapus -->
                        <div id="modal-hapus-{{ $karyawan->id }}" tabindex="-1" class="hidden fixed inset-0 z-50 w-full h-full flex items-center justify-center bg-black/50">
                            <div class="relative w-full max-w-sm bg-white rounded-lg shadow p-6 text-center">
                                <p class="mb-4 text-gray-700">Yakin ingin menghapus karyawan <strong>{{ $karyawan->nama }}</strong>?</p>
                                <div class="flex justify-center gap-2">
                                    <button type="button" data-modal-toggle="modal-hapus-{{ $karyawan->id }}" class="px-4 py-2 text-sm rounded-lg border">Batal</button>
                                    <form method="POST" action="{{ route('admin.karyawan.destroy', $karyawan) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-4 py-2 text-sm text-white bg-red-600 rounded-lg">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr><td colspan="7" class="px-4 py-6 text-center text-gray-400">Belum ada data karyawan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $karyawans->links() }}</div>
    </div>

    <!-- Modal Tambah -->
    <div id="modal-tambah" tabindex="-1" class="hidden fixed inset-0 z-50 w-full h-full flex items-center justify-center bg-black/50">
        <div class="relative w-full max-w-lg bg-white rounded-lg shadow p-6 max-h-[90vh] overflow-y-auto">
            <h3 class="text-lg font-semibold mb-4">Tambah Karyawan</h3>
            <form method="POST" action="{{ route('admin.karyawan.store') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block mb-1 text-sm font-medium">NIK</label>
                        <input type="text" name="nik" required class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5 w-full">
                    </div>
                    <div>
                        <label class="block mb-1 text-sm font-medium">Nama</label>
                        <input type="text" name="nama" required class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5 w-full">
                    </div>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium">Email</label>
                    <input type="email" name="email" required class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5 w-full" autocomplete="off">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium">Password</label>
                    <input type="password" name="password" required class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5 w-full" autocomplete="new-password">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block mb-1 text-sm font-medium">Divisi</label>
                        <select name="divisi_id" required class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5 w-full">
                            <option value="">Pilih Divisi</option>
                            @foreach($divisis as $d)
                                <option value="{{ $d->id }}">{{ $d->nama_divisi }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-1 text-sm font-medium">No. HP</label>
                        <input type="text" name="no_hp" class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5 w-full">
                    </div>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium">Alamat</label>
                    <textarea name="alamat" class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5 w-full"></textarea>
                </div>
                <div class="flex items-center">
                    <input type="checkbox" name="status" value="1" checked class="w-4 h-4 border-gray-300 rounded">
                    <label class="ms-2 text-sm">Aktif</label>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" data-modal-toggle="modal-tambah" class="px-4 py-2 text-sm rounded-lg border">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm text-white bg-blue-600 rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
