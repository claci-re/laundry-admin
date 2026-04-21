<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    // Tambahkan baris ini
    protected $fillable = [
        'tanggal',
        'kategori',
        'nominal',
        'keterangan',
    ];
}
