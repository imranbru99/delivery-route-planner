<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryRoutePlannerSupply extends Model
{
    protected $table = 'b0128_supply';

    protected $fillable = ['supplier_name', 'lead_days', 'contact_name', 'min_order', 'contract_until', 'supply_note'];

    protected $casts = ['contract_until' => 'date'];
}
