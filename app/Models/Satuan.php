<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;

#[Table('satuan')]
#[Fillable('nama_satuan')]
#[WithoutTimestamps()]
class Satuan extends Model
{
    public function barang()
    {
        return $this->hasMany(Barang::class);
    }
}
