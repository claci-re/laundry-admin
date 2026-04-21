<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $fillable = [
        'nama',
        'nomor_hp',
        'alamat',
        'layanan_id', // Tambahkan ini
        'total_kg',   // Tambahkan ini
        'total_transaksi', // Tambahkan ini
    ];

    // Relasi ke Model Layanan
    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}
