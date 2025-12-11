<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonalTrainer extends Model
{
    protected $table = 'personal_trainer';
    protected $primaryKey = 'id_trainer';
    
    protected $fillable = [
        'nama_trainer',
        'pengalaman',
        'rating'
    ];
}