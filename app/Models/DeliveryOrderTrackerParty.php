<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryOrderTrackerParty extends Model
{
    protected $table = 'b0088_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'house_account', 'account_note', 'source_name'];

    protected $casts = ['house_account' => 'boolean'];
}
