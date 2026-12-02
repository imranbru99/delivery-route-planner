<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryRoutePlannerDiary extends Model
{
    protected $table = 'b0128_diary';

    protected $fillable = ['entry_title', 'closed_flag', 'severity', 'witness_name', 'minutes_spent', 'next_step'];

    protected $casts = ['closed_flag' => 'boolean'];
}
