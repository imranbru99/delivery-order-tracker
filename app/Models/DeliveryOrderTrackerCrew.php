<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryOrderTrackerCrew extends Model
{
    protected $table = 'b0088_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'phone_no', 'overtime_ok', 'badge_code', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'overtime_ok' => 'boolean'];
}
