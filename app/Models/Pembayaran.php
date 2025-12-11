<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    
    protected $fillable = [
        'id_pemesanan',
        'metode_pembayaran',
        'tanggal_pembayaran',
        'jumlah',
        'status_pembayaran'
    ];

    // Relasi
    public function riwayatPemesanan()
    {
        return $this->belongsTo(RiwayatPemesanan::class, 'id_pemesanan');
    }
}

