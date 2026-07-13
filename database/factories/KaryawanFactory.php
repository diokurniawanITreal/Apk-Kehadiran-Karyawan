<?php

namespace Database\Factories;

use App\Models\Divisi;
use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class KaryawanFactory extends Factory
{
    protected $model = Karyawan::class;

    public function definition(): array
    {
        $nama = fake()->name();

        return [
            'user_id' => User::factory()->state([
                'name' => $nama,
                'role' => 'karyawan',
                'password' => Hash::make('password'),
            ]),
            'divisi_id' => Divisi::inRandomOrder()->first()?->id ?? Divisi::factory(),
            'nik' => fake()->unique()->numerify('35##########'),
            'nama' => $nama,
            'no_hp' => fake()->numerify('08##########'),
            'alamat' => fake()->address(),
            'status' => true,
        ];
    }
}
