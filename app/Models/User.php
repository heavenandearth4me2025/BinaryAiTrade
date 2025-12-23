<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use App\Models\LoanActivation;
use App\Models\LoanReferral;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'lastName',
        'email',
        'password',
        'country',
        'firstName',
        'upass',
        'terms',
        'referral_code',
        'referrer_id',
        'role',
     ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected $casts = [
        'terms' => 'boolean',
    ];
    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->map(fn (string $name) => Str::of($name)->substr(0, 1))
            ->implode('');
    }

    public function account(){
        return $this->hasOne(Account::class);
    }

    public function bots(){
        return $this->hasMany(Bot::class);
    }

    public function opts(){
        return $this->hasMany(Option::class, 'user_id', 'id');
    }
    
    public function bnb(){
        return $this->hasOne(BnbWallet::class);
    }

    public function referralAccount(){
        return $this->hasOne(ReferralAccount::class);
    }

    public function kyc(){
        return $this->hasOne(Kyc::class);
    }

    public function loans() {
    return $this->hasMany(Loan::class);
    }

    public function loanActivation() {
        return $this->hasMany(LoanActivation::class);
    }

    public function referralsGiven() {
        return $this->hasMany(LoanReferral::class, 'referrer_id');
    }

    public function referralsReceived() {
        return $this->hasMany(LoanReferral::class, 'referred_id');
    }

    public function getLoanEligibleAttribute()
    {
        $activation = $this->loanActivation;
        $referredCount = $this->referralsGiven()->where('payment_completed', true)->count();

        return $activation && $activation->paid_activation_fee && $referredCount >= 10;
    }

    public function LoanReferred(){
        return $this->hasOne(LoanRef::class, 'referred_id');
    }
    
}

