<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryOrderTrackerDiary extends Model
{
    protected $table = 'b0088_diary';

    protected $fillable = ['entry_title', 'owner_name', 'entry_body', 'minutes_spent', 'public_flag', 'next_step'];

    protected $casts = ['public_flag' => 'boolean'];
}
