<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan'; // Menentukan nama tabel
    protected $primaryKey = 'id_layanan'; // Menentukan primary key
    
    protected $fillable = [
        'nama_layanan',
        'deskripsi',
        'harga',
        'tipe_layanan'
    ];

    // Relasi
    public function pelanggan()
    {
        return $this->belongsToMany(Pelanggan::class, 'layanan_pelanggan', 'id_layanan', 'id_pelanggan');
    }
}
