<?php

namespace App\Models;

use App\Traits\HashidsTrait;
use Illuminate\Database\Eloquent\Model;

class Satuan extends Model
{

    protected $fillable = ['kode_satuan', 'satuan'];

}
