<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManualTrader extends Model
{
    protected $fillable = ['name', 'amount', 'location', 'image'];

    protected $casts = [
        'amount' => 'float',
    ];
}
