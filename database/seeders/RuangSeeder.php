<?php

namespace Database\Seeders;

use App\Models\Ruang;
use Illuminate\Database\Seeder;

class RuangSeeder extends Seeder
{
    public function run(): void
    {
        Ruang::create(['nama_ruang' => 'Front Office']);
        Ruang::create(['nama_ruang' => 'Marketing']);
        Ruang::create(['nama_ruang' => 'Finance']);
    }
}
