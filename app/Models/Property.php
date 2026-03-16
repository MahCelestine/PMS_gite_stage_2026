<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    /** @use HasFactory<\Database\Factories\PropertyFactory> */
    use HasFactory;

    public function channels() 
    {
        return $this->hasMany(Channel::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
