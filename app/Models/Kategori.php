<?php

namespace App\Models;

use App\Traits\HashidsTrait;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $fillable = [
        'kode_kategori',
        'kategori',
    ];

    public function sub_Kategori(){
        return $this->hasMany(SubKategori::class);
    }
}
