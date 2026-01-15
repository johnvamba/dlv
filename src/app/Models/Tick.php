<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tick extends Model
{
    protected $guarded = [];

    protected $casts = [
        'price' => 'float',
        'bid' => 'float',
        'ask' => 'float',
        'volume' => 'float',
        'size' => 'float',
        'rfq_volume' => 'float',
        'diff_ask_bid' => 'float',
        'diff_ask_price' => 'float',
        'diff_bid_price' => 'float',
        'time' => 'datetime',
    ];
}
