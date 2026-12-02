<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverTrackerFoodDiary extends Model
{
    protected $table = 'b0129_diary';

    protected $fillable = ['entry_title', 'closed_flag', 'severity', 'attachment_ref', 'next_step', 'diary_note'];

    protected $casts = ['closed_flag' => 'boolean'];
}
