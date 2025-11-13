<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Poli;

class PoliSeeder extends Seeder
{
    public function run(): void
    {
        Poli::firstOrCreate(['nama_poli' => 'Umum'], ['keterangan' => 'Poli Umum']);
        Poli::firstOrCreate(['nama_poli' => 'Gigi'], ['keterangan' => 'Poli Gigi']);
    }
}
