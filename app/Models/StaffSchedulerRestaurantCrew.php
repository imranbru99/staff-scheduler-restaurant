<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffSchedulerRestaurantCrew extends Model
{
    protected $table = 'b0089_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'hired_on', 'hours_week', 'station_name', 'skill_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date'];
}
