<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
protected $fillable = [
    'customer_id',
    'vehicle_id',
    'user_id',
    'start_date',
    'end_date',
    'rental_days',
    'price_per_day',
    'delivery_method',
    'driver_option',
    'driver_fee',
    'downpayment',
    'total_amount',
    'remaining_balance',
    'status',
    'remarks',
    'payment_method',
    'gcash_reference_number',
    'payment_verified_by',
    'mode_of_payment',
    'payment_verified_at',
];

public function customer()
{
    return $this->belongsTo(Customer::class);
}

public function vehicle()
{
    return $this->belongsTo(Vehicle::class);
}

public function user()
{
    return $this->belongsTo(User::class);
}
}