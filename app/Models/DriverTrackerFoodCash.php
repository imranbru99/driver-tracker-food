<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverTrackerFoodCash extends Model
{
    protected $table = 'b0129_cash';

    protected $fillable = ['money_title', 'net_amount', 'method_name', 'reference_code', 'chase_on', 'late_fee'];

    protected $casts = ['net_amount' => 'decimal:2', 'chase_on' => 'date', 'late_fee' => 'decimal:2'];
}
