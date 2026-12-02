<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryOrderTrackerSupply extends Model
{
    protected $table = 'b0088_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'next_delivery', 'preferred', 'contact_name', 'quality_ok'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
