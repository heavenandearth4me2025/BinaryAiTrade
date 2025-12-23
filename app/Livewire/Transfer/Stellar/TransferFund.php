<?php

namespace App\Livewire\Transfer\Stellar;

use App\Models\Stellar;
use Livewire\Component;
use App\Models\Transaction;
use App\Models\CompanyAccount;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class TransferFund extends Component
{
    public array $wallets;
    public $amount;
    public $showModal = false;
    public $email;
    public $success;
    public $error;
    public $address;
    public $pin;


    // public function transfer()
    // {
    //     $wal = Stellar::first();
    //     $senderWallet = $wal->secret_key;
    //     $recipient = $wal->public_key;

    //     $payload = [
    //         'fromSecret' => $senderWallet,
    //         'toPublic' => $recipient,
    //         'amount' => $this->amount,
    //         'memo' => $this->email,
    //     ];

    //     //dd($payload);

    //     try {
    //         $response = Http::post('http://localhost:3000/api/internal-transfer', $payload);
    //         //dd($response);
    //         if ($response->successful()) {
    //             $this->success = 'Transfer completed!';
    //             $this->email = '';
    //             $this->amount = '';
    //         } 
    //     } catch (\Throwable $th) {
    //         dd($th->getMessage());
    //     }
    // }

    public function updatedPin()
    {
        
        $this->pin = preg_replace('/[^0-9.]/', '', $this->pin);

        if (strlen($this->pin)  > 4) {
                $this->addError('pin', 'Pin length must be 4 digits.');
            } else {
                $this->resetErrorBag('pin');
            }
    }

    public function mount()
    {
        $this->account = auth()->user()->account;
        $this->wallets = [
            'main' => $this->account,
        ];
    }

    public function updatedAmount($value){
        // Only validate when all required fields are present
        if (isset($this->wallets['main']) && is_numeric($value)) {
            $balance = $this->wallets['main']->balance ?? 0;

            if ((float) $value  > $balance) {
                $this->addError('amount', 'Insufficient balance in the selected wallet.');
            } else {
                $this->resetErrorBag('amount');
            }
        }
    }

    public function sendTransfer()
    {
        $this->validate([
            'address' => [
                'required',
                'regex:/^0x[a-fA-F0-9]{40}$/'
            ],
            'amount' => 'required|numeric|between:0,20000', 
            'pin' => ['required', 'digits:4'],
        ]);

        if(((float) $this->amount + 0.3) > auth()->user()->account->balance ){
            return back()->with('error', 'Insufficient funds');
        }

        if(!Hash::check((int) $this->pin, auth()->user()->account->pin->pin)){
            return back()->with('error', 'Incorrect pin');
        }

        auth()->user()->account->decrement('balance', ((float) $this->amount + 0.3));
        CompanyAccount::where('email', 'nigakool@gmail.com')->first()->increment('balance', 0.3);
        try {
        $response = Http::post('http://localhost:3000/api/transfer', [
            'address' => $this->address,
            'amount' => $this->amount,
            //'privateKey' => auth()->user()->bnb->privateKey,
            'privateKey' => env('WALLET_PRIVATE_KEY'),
        ]);
            //dd($response);
        if ($response->successful()) {
            Transaction::create([
                'account_id' => auth()->user()->account->id,
                'type' => 'withdrawal',
                'receiver' => $this->address,
                'amount' => $this->amount, 
                'profit' => 0.3,
                'meta_data' => [
                    'txHash' => $response->json()['txHash'],
                ],
            ]);
            session()->flash('message', 'Transfer completed successfully');
            }
        } catch (\Throwable $th) {
            dd($th->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.transfer.stellar.transfer-fund');
    }
}
