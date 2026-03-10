<?php

namespace App\Models;

use App\Traits\HashidsTrait;
use Illuminate\Database\Eloquent\Model;

class SubKategori extends Model
{
    protected $fillable = [
        'id_kategori',
        'sub_kategori',
    ];

    public function kategori(){
        return $this->belongsTo(Kategori::class);
    }

    public function barang(){
        return $this->hasMany(Barang::class);
    }
    
} 
