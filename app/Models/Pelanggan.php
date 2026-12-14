<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'data_pelanggan_dan_alamat';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'jenis_kelamin',
        'alamat_pengiriman'
    ];
}