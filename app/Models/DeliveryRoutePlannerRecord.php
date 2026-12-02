<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryRoutePlannerRecord extends Model
{
    protected $table = 'b0128_record';

    protected $fillable = ['stop_name', 'route_code', 'window_start', 'ticket_no', 'allergy_flag', 'money_amount'];

    protected $casts = ['window_start' => 'datetime', 'allergy_flag' => 'boolean', 'money_amount' => 'decimal:2'];
}
