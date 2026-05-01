<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingSurvey extends Model
{
    protected $fillable = [
        'booking_code',
        'housing_project_id',
        'house_type_id',
        'visitor_name',
        'visitor_phone',
        'visitor_email',
        'schedule_date',
        'schedule_time',
        'notes',
        'status'
    ];

    public function housingProject()
    {
        return $this->belongsTo(HousingProject::class);
    }

    public function houseType()
    {
        return $this->belongsTo(HouseType::class);
    }
}
