<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanActivation extends Model
{
    protected $fillable = [
        'paid_activation_fee', 'user_id', 'affiliate_code', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
