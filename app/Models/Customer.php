<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'full_name',
        'contact_number',
        'address',
        'license_number',
        'valid_id',
        'notes',
    ];

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }
}