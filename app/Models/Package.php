<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'nama_paket',
    'deskripsi',
    'harga',
    'gambar',
])]
class Package extends Model
{
    public $timestamps = false;
}

