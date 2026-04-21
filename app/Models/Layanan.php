<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $fillable = [
        'nama_layanan',
        'harga',
        'tipe_harga',
        'estimasi_type',
        'estimasi_value'
    ];
}
