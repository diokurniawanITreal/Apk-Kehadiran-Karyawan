<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use Illuminate\Database\Seeder;

class KaryawanSeeder extends Seeder
{
    public function run(): void
    {
        Karyawan::factory()
            ->count(20)
            ->sequence(fn ($sequence) => [
                'user_id' => \App\Models\User::create([
                    'name' => 'Karyawan ' . ($sequence->index + 1),
                    'email' => 'karyawan' . ($sequence->index + 1) . '@gmail.com',
                    'password' => \Illuminate\Support\Facades\Hash::make('password'),
                    'role' => 'karyawan',
                ])->id,
                'nama' => 'Karyawan ' . ($sequence->index + 1),
            ])
            ->create();
    }
}
