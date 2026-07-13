@extends('layouts.app')
@section('title', 'Dashboard Karyawan')

@section('content')
    <h1 class="text-2xl font-bold text-gray-800 mb-2">Halo, {{ $karyawan->nama }} 👋</h1>
    <p class="text-gray-500 mb-6">{{ $karyawan->divisi->nama_divisi }} · {{ now()->translatedFormat('l, d F Y') }}</p>

    <x-flash-message />

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <x-card-stat label="Hadir Bulan Ini" :value="$rekapBulanIni['Hadir'] ?? 0" color="green" />
        <x-card-stat label="Izin Bulan Ini" :value="$rekapBulanIni['Izin'] ?? 0" color="yellow" />
        <x-card-stat label="Sakit Bulan Ini" :value="$rekapBulanIni['Sakit'] ?? 0" color="red" />
    </div>

    <div class="bg-white rounded-xl shadow border border-gray-200 p-6 mb-8">
        <h2 class="font-semibold text-gray-700 mb-4">Absensi Hari Ini</h2>

        @if(!$kehadiranHariIni)
            <form method="POST" action="{{ route('karyawan.check-in') }}" class="flex flex-col sm:flex-row gap-3 items-start sm:items-end">
                @csrf
                <div>
                    <label class="block mb-1 text-sm font-medium">Status Kehadiran</label>
                    <select name="status" required class="bg-gray-50 border border-gray-300 text-sm rounded-lg p-2.5">
                        <option value="Hadir">Hadir</option>
                        <option value="Izin">Izin</option>
                        <option value="Sakit">Sakit</option>
                    </select>
                </div>
                <button type="submit" class="px-5 py-2.5 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                    Check In Sekarang
                </button>
            </form>
        @else
            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                <div class="flex-1">
                    <p class="text-sm text-gray-500">Status: <span class="font-semibold text-gray-800">{{ $kehadiranHariIni->status }}</span></p>
                    <p class="text-sm text-gray-500">Jam Masuk: <span class="font-semibold text-gray-800">{{ $kehadiranHariIni->jam_masuk }}</span></p>
                    <p class="text-sm text-gray-500">Jam Keluar: <span class="font-semibold text-gray-800">{{ $kehadiranHariIni->jam_keluar ?? 'Belum Check Out' }}</span></p>
                </div>
                @if(!$kehadiranHariIni->jam_keluar)
                    <form method="POST" action="{{ route('karyawan.check-out') }}">
                        @csrf
                        <button type="submit" class="px-5 py-2.5 text-sm text-white bg-orange-600 rounded-lg hover:bg-orange-700">
                            Check Out Sekarang
                        </button>
                    </form>
                @else
                    <span class="px-4 py-2 text-sm rounded-lg bg-green-100 text-green-700">Absensi hari ini selesai ✓</span>
                @endif
            </div>
        @endif
    </div>

    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
        <div class="p-4 border-b border-gray-200 font-semibold text-gray-700">Riwayat Kehadiran Terbaru</div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Jam Masuk</th>
                        <th class="px-4 py-3">Jam Keluar</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayat as $r)
                        <tr class="border-b">
                            <td class="px-4 py-3">{{ $r->tanggal->format('d-m-Y') }}</td>
                            <td class="px-4 py-3">{{ $r->jam_masuk ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $r->jam_keluar ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs rounded
                                    {{ $r->status === 'Hadir' ? 'bg-green-100 text-green-700' : ($r->status === 'Izin' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                    {{ $r->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-6 text-center text-gray-400">Belum ada riwayat kehadiran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
