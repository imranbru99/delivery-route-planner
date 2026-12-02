<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryRoutePlannerCrew extends Model
{
    protected $table = 'b0128_crew';

    protected $fillable = ['crew_name', 'hired_on', 'hours_week', 'active_crew', 'skill_name', 'emergency_name'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean'];
}
