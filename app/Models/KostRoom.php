<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KostRoom extends Model
{
    protected $table = 'kost_rooms';

    protected $fillable = [
        'room_code',
        'room_name',
        'facilities',
        'price_per_month',
        'status',
        'photo'
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'room_id');
    }

}
