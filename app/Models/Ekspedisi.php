<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ekspedisi extends Model
{
    protected $table = 'ekspedisi';

    public $timestamps = false;

    protected $fillable = ['kode', 'nama', 'layanan', 'zona', 'estimasi', 'biaya', 'status'];
}