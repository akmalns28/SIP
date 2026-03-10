<?php

namespace App\Models;

use App\Traits\HashidsTrait;
use Illuminate\Database\Eloquent\Model;
use ReturnTypeWillChange;

class DetailBarang extends Model
{
    protected $fillable = ['id_barang', 'id_user', 'id_kondisi', 'id_status', 'merek', 'slug', 'kode_barang', 'foto'];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function kondisi()
    {
        return $this->belongsTo(Kondisi::class, 'id_kondisi');
    }

    public function status(){
        return $this->belongsTo(Status::class,'id_status');
    }
}
