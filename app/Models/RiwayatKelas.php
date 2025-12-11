<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatKelas extends Model
{
    protected $table = 'riwayat_kelas';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'id_kelas',
        'id_pelanggan',
        'id_trainer',
        'nama_kelas',
        'tanggal_selesai'
    ];

    protected $dates = ['tanggal_selesai'];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function trainer()
    {
        return $this->belongsTo(PersonalTrainer::class, 'id_trainer');
    }
}