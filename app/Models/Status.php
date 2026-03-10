<?php

namespace App\Models;

use App\Traits\HashidsTrait;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $fillable = ['status', 'untuk'];

    public function detail_barang()
    {
        return $this->hasMany(DetailBarang::class);
    }
}
