<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Berlangganan extends Model
{
    protected $table = 'berlangganan';
    protected $primaryKey = 'id_langganan';
    
    protected $fillable = [
        'id_pelanggan',
        'nama_pelanggan',
        'email',
        'no_telepon',
        'nama_langganan',
        'membership_type',
        'start_date',
        'end_date',
        'is_active',
        'price',
        'payment_status'
    ];

    protected $dates = [
        'start_date',
        'end_date'
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function isActive()
    {
        return $this->is_active && Carbon::now()->between($this->start_date, $this->end_date);
    }

    public function daysLeft()
    {
        if (!$this->isActive()) {
            return 0;
        }
        return Carbon::now()->diffInDays($this->end_date, false);
    }

    public static function getMembershipTypes()
    {
        return [
            'Basic' => [
                'price' => 200000,
                'duration' => 30,
                'benefits' => [
                    'Akses alat gym standar',
                    'Loker pribadi',
                ]
            ],
            'Premium' => [
                'price' => 500000,
                'duration' => 30,
                'benefits' => [
                    'Semua benefit Basic',
                    'Akses kelas fitness',
                    'Konsultasi trainer',
                ]
            ],
            'VIP' => [
                'price' => 1000000,
                'duration' => 30,
                'benefits' => [
                    'Semua benefit Premium',
                    'Personal trainer dedicated',
                    'Nutrisi konsultasi',
                    'Akses spa'
                ]
            ]
        ];
    }
}