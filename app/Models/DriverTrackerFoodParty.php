<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverTrackerFoodParty extends Model
{
    protected $table = 'b0129_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'account_name', 'credit_ok', 'location_name'];

    protected $casts = ['credit_ok' => 'boolean'];
}
