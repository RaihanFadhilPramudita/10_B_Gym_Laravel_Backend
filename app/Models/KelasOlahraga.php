<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KelasOlahraga extends Model
{
    protected $table = 'kelas_olahraga';
    protected $primaryKey = 'id_kelas';
    
    protected $fillable = [
        'id_pelanggan',
        'id_trainer',
        'nama_kelas',
        'jadwal_kelas'
    ];

    protected $casts = [
        'jadwal_kelas' => 'datetime'
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function trainer()
    {
        return $this->belongsTo(PersonalTrainer::class, 'id_trainer');
    }
}
