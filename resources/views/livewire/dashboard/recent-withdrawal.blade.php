<div>

    <div class="w-full px-4 py-2 bg-black">
        <h3 class="text-lg md:text-xl font-semibold text-orange-500 tracking-wide text-center uppercase">
            💸 Latest Withdrawals
        </h3>
        <p class="text-sm text-gray-400 text-center mt-1">
            Verified profit releases from BinaryAiTrade traders
        </p>
    </div>


    <div wire:poll.30s="loadTraders" class="profit-slider-container" style="overflow: hidden; white-space: nowrap; direction: rtl; padding: 10px; background-color: black;">
        <div class="profit-slider-track" style="display: flex; animation: slide 25s linear infinite;">
            @foreach ($traders as $trader)
                <div class="trader-card" style="min-width: 220px; background-color: #0d0d0d; color: white; border-radius: 10px; box-shadow: 0 0 5px rgba(255,255,255,0.2); padding: 10px; margin: 5px;">
                    
                    <div style="font-weight: bold;">{{ $trader['name'] }}</div>
                    <div style="color: #4caf50;">${{ number_format($trader['amount']) }}</div>
                    <div style="font-size: 14px; color: #ccc;">{{ ucfirst($trader['location']) }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>