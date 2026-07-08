<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;

#[Table('barang_masuk')]
#[Fillable('tanggal', 'sumber_dana', 'pemasok_id', 'karyawan_id')]
#[WithoutTimestamps()]
class BarangMasuk extends Model
{
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function pemasok()
    {
        return $this->belongsTo(Pemasok::class);
    }
}
