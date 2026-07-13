@extends('layouts.app')
@section('title', 'Data Divisi')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Data Divisi</h1>
        <button data-modal-target="modal-tambah" data-modal-toggle="modal-tambah"
                class="text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-lg text-sm px-4 py-2.5">
            + Tambah Divisi
        </button>
    </div>

    <x-flash-message />

    <form method="GET" class="mb-4">
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama divisi..."
               class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5 w-full sm:w-80">
    </form>

    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-4 py-3">Nama Divisi</th>
                        <th class="px-4 py-3">Deskripsi</th>
                        <th class="px-4 py-3">Jumlah Karyawan</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($divisis as $divisi)
                        <tr class="border-b">
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $divisi->nama_divisi }}</td>
                            <td class="px-4 py-3">{{ $divisi->deskripsi ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $divisi->karyawans_count }}</td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <button data-modal-target="modal-edit-{{ $divisi->id }}" data-modal-toggle="modal-edit-{{ $divisi->id }}"
                                        class="text-blue-600 hover:underline">Edit</button>
                                <button data-modal-target="modal-hapus-{{ $divisi->id }}" data-modal-toggle="modal-hapus-{{ $divisi->id }}"
                                        class="text-red-600 hover:underline">Hapus</button>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div id="modal-edit-{{ $divisi->id }}" tabindex="-1" class="hidden fixed inset-0 z-50 w-full h-full flex items-center justify-center bg-black/50">
                            <div class="relative w-full max-w-md bg-white rounded-lg shadow p-6">
                                <h3 class="text-lg font-semibold mb-4">Edit Divisi</h3>
                                <form method="POST" action="{{ route('admin.divisi.update', $divisi) }}" class="space-y-4">
                                    @csrf @method('PUT')
                                    <div>
                                        <label class="block mb-1 text-sm font-medium">Nama Divisi</label>
                                        <input type="text" name="nama_divisi" value="{{ $divisi->nama_divisi }}" required class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5 w-full">
                                    </div>
                                    <div>
                                        <label class="block mb-1 text-sm font-medium">Deskripsi</label>
                                        <textarea name="deskripsi" class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5 w-full">{{ $divisi->deskripsi }}</textarea>
                                    </div>
                                    <div class="flex justify-end gap-2">
                                        <button type="button" data-modal-toggle="modal-edit-{{ $divisi->id }}" class="px-4 py-2 text-sm rounded-lg border">Batal</button>
                                        <button type="submit" class="px-4 py-2 text-sm text-white bg-blue-600 rounded-lg">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Modal Hapus -->
                        <div id="modal-hapus-{{ $divisi->id }}" tabindex="-1" class="hidden fixed inset-0 z-50 w-full h-full flex items-center justify-center bg-black/50">
                            <div class="relative w-full max-w-sm bg-white rounded-lg shadow p-6 text-center">
                                <p class="mb-4 text-gray-700">Yakin ingin menghapus divisi <strong>{{ $divisi->nama_divisi }}</strong>?</p>
                                <div class="flex justify-center gap-2">
                                    <button type="button" data-modal-toggle="modal-hapus-{{ $divisi->id }}" class="px-4 py-2 text-sm rounded-lg border">Batal</button>
                                    <form method="POST" action="{{ route('admin.divisi.destroy', $divisi) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-4 py-2 text-sm text-white bg-red-600 rounded-lg">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr><td colspan="4" class="px-4 py-6 text-center text-gray-400">Belum ada data divisi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $divisis->links() }}</div>
    </div>

    <!-- Modal Tambah -->
    <div id="modal-tambah" tabindex="-1" class="hidden fixed inset-0 z-50 w-full h-full flex items-center justify-center bg-black/50">
        <div class="relative w-full max-w-md bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Tambah Divisi</h3>
            <form method="POST" action="{{ route('admin.divisi.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block mb-1 text-sm font-medium">Nama Divisi</label>
                    <input type="text" name="nama_divisi" required class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5 w-full">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium">Deskripsi</label>
                    <textarea name="deskripsi" class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5 w-full"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" data-modal-toggle="modal-tambah" class="px-4 py-2 text-sm rounded-lg border">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm text-white bg-blue-600 rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
