<?php

namespace App\Models;

use App\Traits\HashidsTrait;
use Illuminate\Database\Eloquent\Model;
use Psy\Command\ListCommand\FunctionEnumerator;

class Barang extends Model
{
    protected $fillable = [
        'id_sub_kategori',
        'id_user',
        'slug',
        'nama_barang',
        'foto',
    ];

    public function detail_barang(){
        return $this->hasMany(DetailBarang::class);
    }

    public function user(){
        return $this->belongsTo(User::class, 'id_suser');
    }

    public function sub_kategori(){
        return $this->belongsTo(SubKategori::class,'id_sub_kategori');
    }
}
