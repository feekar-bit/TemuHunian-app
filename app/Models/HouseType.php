<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HouseType extends Model
{
    protected $fillable = [
        'housing_project_id',
        'name',
        'price',
        'bedroom',
        'bathroom',
        'building_area',
        'land_area',
        'image',
        'description'
    ];

    public function housing()
    {
        return $this->belongsTo(HousingProject::class,'housing_project_id');
    }
    public function project()
    {
        return $this->belongsTo(HousingProject::class, 'housing_project_id');
    }
}
