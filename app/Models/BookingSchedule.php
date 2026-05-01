<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingSchedule extends Model
{
    public function project()
    {
        return $this->belongsTo(HousingProject::class, 'housing_project_id');
    }

    public function houseType()
    {
        return $this->belongsTo(HouseType::class);
    }
}
