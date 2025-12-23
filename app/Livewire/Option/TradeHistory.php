<?php

namespace App\Livewire\Option;

use Livewire\Component;
use App\Models\Option;
use Illuminate\Support\Carbon;

class TradeHistory extends Component
{
    public $mode = 'preset'; // 'preset' or 'custom'
    public $preset = 'today';
    public $startDate;
    public $endDate;
    public $trades = [];

    public function mount()
    {
        $this->startDate = now()->format('Y-m-d');
        $this->endDate = now()->format('Y-m-d');
        $this->getTrades();
    }

    
    public function updatedMode()
    {
        $this->getTrades();
    }

    public function updatedPreset()
    {
        $this->getTrades();
    }

    public function updatedStartDate()
    {
        $this->mode = 'custom';
        $this->getTrades();
    }

    public function updatedEndDate()
    {
        $this->mode = 'custom';
        $this->getTrades();
    }

    public function getTrades()
    {
        $query = Option::query()->where('user_id', auth()->id());

        if ($this->mode === 'preset') {
            if ($this->preset === 'today') {
                $query->whereDate('created_at', today());
            } elseif ($this->preset === 'week') {
                $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
            } elseif ($this->preset === 'month') {
                $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year);
            }
        } else {
            $query->whereDate('created_at', '>=', $this->startDate)
                ->whereDate('created_at', '<=', $this->endDate);
        }

        $this->trades = $query->latest()->get();
    }


    public function render()
    {
        return view('livewire.option.trade-history');
    }
}
