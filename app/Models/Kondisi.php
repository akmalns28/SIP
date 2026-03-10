<?php

namespace App\Models;

use App\Traits\HashidsTrait;
use Illuminate\Database\Eloquent\Model;

class Kondisi extends Model
{
    protected $fillable = [
        'kondisi'
    ];

    public function detail_barang(){
        return $this->hasMany(DetailBarang::class);
    }
}
