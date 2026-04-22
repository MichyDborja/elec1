<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleRule extends Model
{
    protected $fillable = [
        'vehicle_id',
        'rule_text',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}