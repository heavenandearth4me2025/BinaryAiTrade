<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\Transaction;
use App\Models\ManualTrader;
use Carbon\Carbon;

class RecentWithdrawal extends Component
{
    public $traders = [];

    public function mount()
    {
        $this->loadTraders();
    }

    public function loadTraders()
    {
        $this->traders = [];

        // Recent withdrawals
        $withdrawals = Transaction::where('type', 'withdrawal')
            ->where('created_at', '>=', now()->subHours(6))
            ->with('user')
            ->get();

        foreach ($withdrawals as $withdrawal) {
            $this->traders[] = [
                'name' => $withdrawal->user->name ?? 'Anonymous',
                'amount' => $withdrawal->amount,
                'location' => $withdrawal->user->location ?? 'Unknown',
                'image' => $withdrawal->user->image ?? null,
                'added_at' => $withdrawal->created_at,
            ];
        }

        // Manual traders
        $manuals = ManualTrader::where('created_at', '>=', now()->subHours(6))->get();

        foreach ($manuals as $manual) {
            $this->traders[] = [
                'name' => $manual->name,
                'amount' => $manual->amount,
                'location' => $manual->location ?? 'Manual Entry',
                'image' => $manual->image,
                'added_at' => $manual->created_at,
            ];
        }
    }

    public function render()
    {
        // Auto-cleanup
        $this->traders = array_filter($this->traders, function ($trader) {
            return Carbon::parse($trader['added_at'])->gt(now()->subHours(6));
        });
        return view('livewire.dashboard.recent-withdrawal');
    }
}
