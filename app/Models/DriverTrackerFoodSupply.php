<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverTrackerFoodSupply extends Model
{
    protected $table = 'b0129_supply';

    protected $fillable = ['supplier_name', 'lead_days', 'contact_name', 'contract_until', 'warehouse_name', 'supply_note'];

    protected $casts = ['contract_until' => 'date'];
}
