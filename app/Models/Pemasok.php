<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;

#[Table('pemasok')]
#[Fillable('nama_pemasok', 'nama_kontak', 'nomor_hp', 'alamat')]
#[WithoutTimestamps()]
class Pemasok extends Model
{
    public function barangMasuk()
    {
        return $this->hasMany(BarangMasuk::class);
    }
}
