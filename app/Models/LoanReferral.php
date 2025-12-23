<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanReferral extends Model
{
    protected $fillable = [
        'referred_id', 'referrer_id', 'payment_completed',
    ];

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referrer_id');
    }

    public function referred()
    {
        return $this->belongsTo(User::class, 'referred_id');
    }
}
