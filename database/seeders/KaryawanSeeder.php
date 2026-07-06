<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use Illuminate\Database\Seeder;

class KaryawanSeeder extends Seeder
{
    public function run(): void
    {
        Karyawan::create([
            'nama_karyawan' => 'Palui',
            'nomor_hp' => '08123',
            'alamat' => 'Martapura',
        ]);
        Karyawan::create([
            'nama_karyawan' => 'Garbus',
            'nomor_hp' => '08321',
            'alamat' => 'Rantau',
        ]);
    }
}
