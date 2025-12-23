<div 
    class="px-4 py-6 max-w-2xl mx-auto space-y-6" 
    x-data="{ mode: @entangle('mode'), preset: @entangle('preset') }"
    wire:loading.class="opacity-50 pointer-events-none"
>
    <!-- ⏳ Loading Indicator -->
    <div wire:loading.delay>
        <div class="text-sm text-blue-500 text-center animate-pulse font-medium">
            Loading trades...
        </div>
    </div>

    <!-- Filter Mode Tabs -->
    <div class="flex flex-wrap gap-2 justify-center mb-4">
        <button wire:click="$set('mode', 'preset')" class="px-4 py-2 rounded-lg font-medium"
            :class="mode === 'preset' ? 'bg-blue-600 text-white' : 'bg-gray-200'">Quick View</button>
        <button wire:click="$set('mode', 'custom')" class="px-4 py-2 rounded-lg font-medium"
            :class="mode === 'custom' ? 'bg-blue-600 text-white' : 'bg-gray-200'">Custom Range</button>
        <a href="{{route('option')}}" class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700">Back</a>
    </div>

    <!-- Preset Buttons -->
    <template x-if="mode === 'preset'">
        <div class="flex flex-wrap justify-between gap-2 text-sm font-medium">
            <button wire:click="$set('preset', 'today')" class="px-4 py-2 rounded-lg"
                :class="preset === 'today' ? 'bg-blue-500 text-white' : 'bg-gray-100'">Today</button>
            <button wire:click="$set('preset', 'week')" class="px-4 py-2 rounded-lg"
                :class="preset === 'week' ? 'bg-blue-500 text-white' : 'bg-gray-100'">This Week</button>
            <button wire:click="$set('preset', 'month')" class="px-4 py-2 rounded-lg"
                :class="preset === 'month' ? 'bg-blue-500 text-white' : 'bg-gray-100'">This Month</button>
        </div>
    </template>

    <template x-if="mode === 'custom'">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="text-sm">Start Date</label>
                <input type="date" wire:model.lazy="startDate" class="w-full px-3 py-2 rounded-lg border border-gray-300" />
            </div>
            <div>
                <label class="text-sm">End Date</label>
                <input type="date" wire:model.lazy="endDate" class="w-full px-3 py-2 rounded-lg border border-gray-300" />
            </div>
        </div>
    </template>

    <!-- Trade Table -->
    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-md">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left">Contract</th>
                    <th class="px-4 py-2 text-left">Status</th>
                    <th class="px-4 py-2 text-right">Amount</th>
                    <th class="px-4 py-2 text-right">Profit</th>
                    <th class="px-4 py-2 text-left">Type</th>
                    <th class="px-4 py-2 text-left">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($trades as $trade)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $trade->contract_id }}</td>
                        <td class="px-4 py-2 capitalize">{{ $trade->status }}</td>
                        <td class="px-4 py-2 text-right text-blue-600 font-semibold">${{ number_format($trade->amount, 2) }}</td>
                        <td class="px-4 py-2 text-right text-green-500 font-semibold">${{ number_format($trade->profit, 2) }}</td>
                        <td class="px-4 py-2 uppercase">{{ $trade->type }}</td>
                        <td class="px-4 py-2">{{ \Carbon\Carbon::parse($trade->created_at)->format('d M, H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-6 text-gray-500">No trades found for selected range.</td>
                    </tr>
                @endforelse

                <!-- 📊 Totals Row -->
                @if (count($trades))
                    <tr class="border-t font-semibold bg-gray-50">
                        <td colspan="2" class="px-4 py-2 text-right">Total</td>

                        <!-- Profit: amount where profit > 0 -->
                        <td class="px-4 py-2 text-blue-600 text-right">
                            <!-- ${{ number_format($trades->where('profit', '>=', 0)->sum('amount'), 2) }} -->
                        </td>

                        <!-- Profit Value: actual profit where profit > 0 -->
                        <td class="px-4 py-2 text-green-500 text-right">
                            ${{ number_format($trades->where('profit', '>', 0)->sum('profit'), 2) + number_format($trades->where('profit', '>', 0)->sum('amount'), 2) }}
                        </td>

                        <!-- Loss: amount where profit == 0 -->
                        <td class="px-4 py-2 text-red-500 text-right">
                            ${{ number_format($trades->where('profit', 0)->sum('amount'), 2) }}
                        </td>

                        <td></td>
                    </tr>
                @endif

            </tbody>
        </table>
    </div>
</div>
