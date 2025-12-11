<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatPemesanan extends Model
{
    protected $table = 'riwayat_pemesanan';
    protected $primaryKey = 'id_pemesanan';
    
    protected $fillable = [
        'id_layanan',
        'id_pelanggan',
        'tanggal_pemesanan',
        'status_pemesanan'
    ];

    // Relasi
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'id_layanan');
    }
}
