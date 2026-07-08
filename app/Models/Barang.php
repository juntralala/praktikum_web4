<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;

#[Table('barang')]
#[Fillable('nama_barang', 'merk', 'tipe', 'satuan_id')]
#[WithoutTimestamps()]
class Barang extends Model
{
    protected $with = ['satuan'];

    public function satuan()
    {
        return $this->belongsTo(Satuan::class);
    }
}
