@extends('layouts.app')
@section('title', 'Rekap Kehadiran')

@section('content')
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Rekap Kehadiran</h1>

    <x-flash-message />

    <form method="GET" class="mb-4 grid grid-cols-1 sm:grid-cols-5 gap-2">
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama karyawan..."
               class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5 sm:col-span-2">
        <select name="divisi_id" class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5">
            <option value="">Semua Divisi</option>
            @foreach($divisis as $d)
                <option value="{{ $d->id }}" @selected(request('divisi_id') == $d->id)>{{ $d->nama_divisi }}</option>
            @endforeach
        </select>
        <input type="date" name="dari_tanggal" value="{{ $dariTanggal }}" class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5">
        <input type="date" name="sampai_tanggal" value="{{ $sampaiTanggal }}" class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5">
        <button class="sm:col-span-5 px-4 py-2.5 text-sm rounded-lg border bg-white w-full sm:w-fit">Terapkan Filter</button>
    </form>

    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-4 py-3">Nama Karyawan</th>
                        <th class="px-4 py-3">Divisi</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Jam Masuk</th>
                        <th class="px-4 py-3">Jam Keluar</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kehadirans as $k)
                        <tr class="border-b">
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $k->karyawan->nama }}</td>
                            <td class="px-4 py-3">{{ $k->karyawan->divisi->nama_divisi }}</td>
                            <td class="px-4 py-3">{{ $k->tanggal->format('d-m-Y') }}</td>
                            <td class="px-4 py-3">{{ $k->jam_masuk ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $k->jam_keluar ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs rounded
                                    {{ $k->status === 'Hadir' ? 'bg-green-100 text-green-700' : ($k->status === 'Izin' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                    {{ $k->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-6 text-center text-gray-400">Tidak ada data pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $kehadirans->links() }}</div>
    </div>
@endsection
