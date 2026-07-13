<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use App\Models\Kehadiran;
use Illuminate\Database\Seeder;

class KehadiranSeeder extends Seeder
{
    public function run(): void
    {
        $karyawans = Karyawan::all();
        $statuses = ['Hadir', 'Hadir', 'Hadir', 'Hadir', 'Hadir', 'Izin', 'Sakit'];

        foreach ($karyawans as $karyawan) {
            for ($i = 29; $i >= 0; $i--) {
                $tanggal = now()->subDays($i);

                // Lewati akhir pekan
                if ($tanggal->isWeekend()) {
                    continue;
                }

                $status = $statuses[array_rand($statuses)];

                Kehadiran::create([
                    'karyawan_id' => $karyawan->id,
                    'tanggal' => $tanggal->toDateString(),
                    'jam_masuk' => $status === 'Hadir' ? '08:0' . rand(0, 5) . ':00' : null,
                    'jam_keluar' => $status === 'Hadir' ? '17:0' . rand(0, 5) . ':00' : null,
                    'status' => $status,
                ]);
            }
        }
    }
}
