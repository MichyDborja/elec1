<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'vehicle_name',
        'brand',
        'model',
        'plate_number',
        'car_type_id',
        'color',
        'rental_price_per_day',
        'status',
        'image',
        'notes',
        'seats',
        'transmission',
        'fuel_type',
        'description',
        'min_rental_days',
        'max_rental_days',
    ];

    public function carType()
{
    return $this->belongsTo(CarType::class, 'car_type_id');
}

public function images()
{
    return $this->hasMany(VehicleImage::class);
}

public function features()
{
    return $this->hasMany(VehicleFeature::class);
}

public function rules()
{
    return $this->hasMany(VehicleRule::class);
}
public function rentals()
{
    return $this->hasMany(Rental::class);
}

}