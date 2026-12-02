<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryRoutePlannerParty extends Model
{
    protected $table = 'b0128_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'account_name', 'since_on', 'window_start'];

    protected $casts = ['since_on' => 'date', 'window_start' => 'datetime'];
}
