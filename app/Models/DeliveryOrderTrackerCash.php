<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryOrderTrackerCash extends Model
{
    protected $table = 'b0088_cash';

    protected $fillable = ['money_title', 'due_on', 'net_amount', 'tax_amount', 'reference_code', 'receipt_sent'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
