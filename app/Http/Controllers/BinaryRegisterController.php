<?php

namespace App\Http\Controllers;

use App\Models\Pin;
use App\Models\User;
use App\Models\Account;
use App\Models\LoanRef;
use App\Models\BnbWallet;
use App\Models\EthWallet;
use App\Models\SolWallet;
use App\Models\BotAccount;
use Illuminate\Http\Request;
use App\Models\OptionAccount;
use App\Models\LoanActivation;
use App\Models\ReferralAccount;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class BinaryRegisterController extends Controller
{
    public $referrer_id;
    public $loan_referrer_id;

    public function showRegistrationForm()
    {
        return view('frontend.page.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'country' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'terms' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

    
        if ($request->ref) {
            $referrer = User::where('referral_code', $request->ref)->first();
             
           if ($referrer) {
               $this->referrer_id = $referrer->id;
               
            }
        }

        if ($request->loanRef) {
            $referrer = LoanActivation::where('affiliate_code', $request->loanRef)->first();
            //dd($referrer);
           if ($referrer) {
               $this->loan_referrer_id = $referrer->user_id;
               
            }
        }


        $user = User::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'upass' => $request->password,
            'firstName' => $request->firstName,
            'lastName' => $request->lastName,
            'terms' => $request->terms,
            'country' => $request->country,
            'referrer_id' => $this->referrer_id !== null ? $this->referrer_id : 1,
        ]);

        if($user){
            //account creation
            $acc = Account::create(['user_id' => $user->id]);
            OptionAccount::create(['account_id' => $acc->id]);
            BotAccount::create(['account_id' => $acc->id]);
            ReferralAccount::create(['user_id' => $user->id]);
            LoanRef::create([
                'referred_id' => $user->id,
                'referrer_id' => $this->loan_referrer_id,
            ]);
            if($acc){
                Pin::create([
                    'account_id' => $acc->id, 
                    'pin' => Hash::make(0000),
                ]);
            }

            //wallet creation
            //$sol = app()->call('App\\Services\\Wallets\\SolanaWallet@generateSolanaWallet');
            $bnb = app()->call('App\\Services\\Wallets\\BnbWallet@generateBnbWallet');
            //$eth = app()->call('App\\Services\\Wallets\\EtherWallet@generateEthereumWallet');

           // $sol['user_id'] = $user->id;
            $bnb['user_id'] = $user->id;
           // $eth['user_id'] = $user->id;

            BnbWallet::create($bnb);
            //EthWallet::create($eth);
            //SolWallet::create($sol);
        }


        return redirect()->route('login')->with('success', 'Registration successful!');
    }
}
