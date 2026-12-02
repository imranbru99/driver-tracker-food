<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverTrackerFoodRecord extends Model
{
    protected $table = 'b0129_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'handler_name', 'condition_note', 'sequence_no'];

    protected $casts = [];
}
