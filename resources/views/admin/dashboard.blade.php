@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Dashboard Admin HR</h1>

    <x-flash-message />

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <x-card-stat label="Total Karyawan" :value="$totalKaryawan" color="blue" />
        <x-card-stat label="Total Divisi" :value="$totalDivisi" color="indigo" />
        <x-card-stat label="Hadir Hari Ini" :value="$hadirHariIni" color="green" />
        <x-card-stat label="Izin/Sakit Hari Ini" :value="$izinSakitHariIni" color="yellow" />
    </div>

    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
        <div class="p-4 border-b border-gray-200 font-semibold text-gray-700">Kehadiran Terbaru</div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Divisi</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Jam Masuk</th>
                        <th class="px-4 py-3">Jam Keluar</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kehadiranTerbaru as $k)
                        <tr class="border-b">
                            <td class="px-4 py-3">{{ $k->karyawan->nama }}</td>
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
                        <tr><td colspan="6" class="px-4 py-6 text-center text-gray-400">Belum ada data kehadiran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
