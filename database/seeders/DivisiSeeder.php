<?php

namespace Database\Seeders;

use App\Models\Divisi;
use Illuminate\Database\Seeder;

class DivisiSeeder extends Seeder
{
    public function run(): void
    {
        $divisis = [
            ['nama_divisi' => 'Human Resources', 'deskripsi' => 'Mengelola SDM dan administrasi karyawan.'],
            ['nama_divisi' => 'Finance', 'deskripsi' => 'Mengelola keuangan dan akuntansi perusahaan.'],
            ['nama_divisi' => 'Information Technology', 'deskripsi' => 'Mengelola sistem dan infrastruktur IT.'],
            ['nama_divisi' => 'Marketing', 'deskripsi' => 'Mengelola pemasaran dan promosi produk.'],
            ['nama_divisi' => 'Operations', 'deskripsi' => 'Mengelola operasional harian perusahaan.'],
        ];

        foreach ($divisis as $divisi) {
            Divisi::create($divisi);
        }
    }
}
