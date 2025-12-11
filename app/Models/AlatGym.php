<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlatGym extends Model
{
    protected $table = 'alat_gym';
    protected $primaryKey = 'id_alat';
    
    protected $fillable = [
        'nama_alat',
        'keterangan'
    ];
}