<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'nop', 'flight', 'starting_location', 'destination',
        'date', 'time', 'trip_type','comments', 'return_date', 'return_time', 'estimated_waiting_time'
    ];
}
