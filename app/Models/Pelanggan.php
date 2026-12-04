<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';
    protected $primaryKey = 'id_pelanggan';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'alamat',
        'no_hp',
    ];

    public function faktur()
    {
        return $this->hasMany(Faktur::class, 'id_pelanggan', 'id_pelanggan');
    }
}
