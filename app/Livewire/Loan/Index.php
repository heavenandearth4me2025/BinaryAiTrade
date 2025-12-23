<?php

namespace App\Livewire\Loan;

use App\Models\Loan;
use App\Models\LoanRef;
use Livewire\Component;
use Illuminate\Support\Str;
use App\Models\LoanReferral;
use App\Models\LoanActivation;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
     public $activation;
    public $referralCount = 0;
    public $eligible = false;
    public $referralLink;
    public $loanAmount = 0;
    public $timeLeft = 0;
    public $amount;
    public $loan; 
    public $loanReferrer;
    
    public function render()
    {
        $user = Auth::user();
        if(auth()->user()->loanActivation->where('status', 'paid')->first()){
            $lact = $user->loanActivation->where('status', 'paid')->first();
            $this->loanAmount = $user->loans->where('status', 'pending')->first();
            $this->timeLeft = '3 days remaining';
            $this->referralLink = url('/register?loanRef=' .$lact->affiliate_code);
        }
        
        $this->loanReferrer = LoanRef::where('referred_id', $user->id)->first();

        $loan = auth()->user()->loans->where('status', 'pending')->first();
        if($loan){
            $this->loan = $loan->amount;
       
        // Refresh data every render (enables polling)
        $this->activation = LoanActivation::where('user_id', $user->id)->where('status', 'paid')->first();
        $this->referralCount = LoanReferral::where('referrer_id', $user->id)
            ->where('payment_completed', true)
            ->count();
            //dd($this->referralCount);
            if($loan->amount == 15 && $this->referralCount >= 3 || $loan->amount >= 100 && $this->referralCount >= 10){
                $this->eligible = true;
            }
            
        }
        //$this->eligible = $this->activation && $this->activation->paid_activation_fee && $this->referralCount >= 10;
        return view('livewire.loan.index');
    }

    public function activateLoan()
    {
        $acc = auth()->user()->account;
        if($acc->balance < (float) 15){
            return redirect()->back()->with('error', "Insufficient funds. Please fund your main wallet.");
        }
        
        $affiliate_code = strtoupper(Str::random(7));
        $loanShark = LoanActivation::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'paid_activation_fee' => true,
                'affiliate_code' => $affiliate_code,
                'status' => 'paid',
            ]);

            $loan = Loan::create([
                'user_id' => Auth::id(),
                'amount' => $this->amount == 'trial' ? (float) 15 : (float) $this->amount,
                'status' => 'pending'
            ]);

            if($this->loanReferrer){
                LoanReferral::create([
                    'referred_id' => $this->loanReferrer->referred_id,
                    'referrer_id' => $this->loanReferrer->referrer_id,
                    'payment_completed' => true,
                ]);
            }

            if(!$loanShark){ 
                return redirect()->back()->with('error', "Something went wrong. Please try again after 5 minutes");
            }
            if($this->amount != 'trial'){
                $acc->decrement('balance', (float) 15);
            }
        session()->flash('activated', 'Loan activation successful!');
    }

    public function applyForLoan()
    {
        $loan = auth()->user()->loans->where('status', 'pending')->first();
        if($loan){
            if($loan->amount == 15 && $this->referralCount < 3){
                return redirect()->back()->with('error', "Refer 3 users to enable transfer");
            }
        }elseif($loan->amount == 100 && $this->referralCount < 10 || $loan->amount == 250 && $this->referralCount < 10 ){
            return redirect()->back()->with('error', "Refer 10 users to enable transfer");
        }

        if ($this->eligible) {
            
            // $loan = Loan::where('user_id', auth()->user()->id )->where('status', 'pending')->first();
            
            if($loan->amount == 15){
                auth()->user()->account->increment('balance', (float) $loan->amount );
            }

            if($loan->amount == 100){
                auth()->user()->account->increment('balance', (float) 75 );
            }

            if($loan->amount == 250){
                auth()->user()->account->increment('balance', (float) 170 );
            }
    
            $loan = auth()->user()->loans->where('status', 'pending')->first();
            
            $loan->update(['status' => 'approved']);

            auth()->user()->loanActivation->where('status', 'paid')->first()
            ->update(['status' => 'cleared']);

            auth()->user()->referralsGiven()->update([
                'payment_completed' => false,
            ]);

            session()->flash('loan_applied', 'Loan request submitted!');
        } else {
            session()->flash('error', 'Eligibility not met yet.');
        }
    }

}
