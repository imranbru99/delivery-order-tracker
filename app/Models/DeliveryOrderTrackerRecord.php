<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryOrderTrackerRecord extends Model
{
    protected $table = 'b0088_record';

    protected $fillable = ['stop_name', 'route_code', 'window_start', 'pod_captured', 'allergy_flag', 'priority_band'];

    protected $casts = ['window_start' => 'datetime', 'pod_captured' => 'boolean', 'allergy_flag' => 'boolean'];
}
