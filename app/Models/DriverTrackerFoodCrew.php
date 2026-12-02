<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverTrackerFoodCrew extends Model
{
    protected $table = 'b0129_crew';

    protected $fillable = ['crew_name', 'hired_on', 'hours_week', 'station_name', 'skill_name', 'review_on'];

    protected $casts = ['hired_on' => 'date', 'review_on' => 'date'];
}
