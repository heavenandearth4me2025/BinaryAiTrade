<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\ManualTrader as MTrader;
use Livewire\WithFileUploads;

class ManualTrader extends Component
{
     use WithFileUploads;

    public $name, $amount, $location, $image;

    public function addTrader()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:256', // 1MB max
        ]);

        $imagePath = $this->image ? $this->image->store('traders', 'public') : null;

        MTrader::create([
            'name' => $this->name,
            'amount' => $this->amount,
            'location' => $this->location,
            'image' => $imagePath,
        ]);

        $this->reset(['name', 'amount', 'location', 'image']);
        session()->flash('message', 'Trader added successfully!');
    }

    public function render()
    {
        return view('livewire.admin.manual-trader');
    }
}
