<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanRef extends Model
{
    protected $fillable = ['referred_id', 'referrer_id'];

    public function referred(){
        return $this->belongsTo(User::class, 'referred_id');
    }
}
