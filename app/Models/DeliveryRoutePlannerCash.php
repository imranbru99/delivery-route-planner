<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryRoutePlannerCash extends Model
{
    protected $table = 'b0128_cash';

    protected $fillable = ['money_title', 'net_amount', 'method_name', 'money_state', 'chase_on', 'receipt_sent'];

    protected $casts = ['net_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean'];
}
