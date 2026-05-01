<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = [
        'name',
        'destination',
        'price',
        'duration',
        'description',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
