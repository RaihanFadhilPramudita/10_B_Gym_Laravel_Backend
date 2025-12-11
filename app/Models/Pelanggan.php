<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';
    protected $primaryKey = 'id_pelanggan';
    
    protected $fillable = [
        'nama_pelanggan',
        'email',
        'password',
        'profile_picture',
        'no_telepon',
        'alamat',
        'gender',
        'date_of_birth'
    ];

    protected $hidden = [
        'password',
        'created_at',
        'updated_at'
    ];
}