<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'nama_kategori',
    'deskripsi',
    'gambar',
])]
class Category extends Model
{
    public $timestamps = false;

    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }
}

