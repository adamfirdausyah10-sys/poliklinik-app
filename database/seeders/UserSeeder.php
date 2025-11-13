<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama'     => 'Admin Poliklinik',
            'email'    => 'admin@poliklinik.test',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'nama'     => 'Dokter Satu',
            'email'    => 'dokter@poliklinik.test',
            'password' => Hash::make('password'),
            'role'     => 'dokter',
        ]);

        User::create([
            'nama'     => 'Pasien Satu',
            'email'    => 'pasien@poliklinik.test',
            'password' => Hash::make('password'),
            'role'     => 'pasien',
        ]);
    }
}
