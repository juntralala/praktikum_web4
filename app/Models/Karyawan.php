<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;

#[Table('karyawan')]
#[Fillable('nama_karyawan', 'nomor_hp', 'alamat')]
#[WithoutTimestamps()]
class Karyawan extends Model
{
    public function barangMasuk()
    {
        return $this->hasMany(BarangMasuk::class);
    }
}
