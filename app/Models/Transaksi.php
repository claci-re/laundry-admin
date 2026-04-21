<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'kode_invoice',
        'pelanggan_id',
        'layanan_id',
        'qty',
        'total_harga',
        'tgl_masuk',
        'estimasi_selesai',
        'tgl_selesai_asli', // Kolom baru untuk mencatat waktu realita selesai
        'status_pembayaran',
        'status',
    ];

    protected $casts = [
        'tgl_masuk' => 'datetime',
        'estimasi_selesai' => 'datetime',
        'tgl_selesai_asli' => 'datetime', // Casting agar otomatis jadi object Carbon
    ];

    // Relasi ke Pelanggan
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    // Relasi ke Layanan
    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }
}
