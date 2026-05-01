<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HousingProject extends Model
{
    protected $fillable = [
        'name',
        'address',
        'district',
        'city',
        'province',
        'description',
        'price_start',
        'price_end',
        'developer',
        'status',
        'image',
        'latitude',
        'longitude',
    ];
    public function houseTypes()
    {
        return $this->hasMany(HouseType::class);
    }

    public function bookings()
    {
        return $this->hasMany(BookingSchedule::class);
    }
}
