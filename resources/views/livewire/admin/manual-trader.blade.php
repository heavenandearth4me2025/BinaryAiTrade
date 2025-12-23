<div class="max-w-md mx-auto bg-white dark:bg-gray-900 rounded-lg shadow-md p-6">
    <form wire:submit.prevent="addTrader" enctype="multipart/form-data" class="space-y-4">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-white">Add Trader</h2>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Name</label>
            <input type="text" wire:model="name" placeholder="Name"
                class="w-full mt-1 px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Amount</label>
            <input type="number" wire:model="amount" placeholder="Amount"
                class="w-full mt-1 px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Location</label>
            <input type="text" wire:model="location" placeholder="Location"
                class="w-full mt-1 px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Image</label>
            <input type="file" wire:model="image" accept="image/*"
                class="w-full mt-1 px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500">
            @error('image')
                <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror
        </div>

        @if ($image)
            <div class="mt-4">
                <strong class="text-sm text-gray-700 dark:text-gray-300">Preview:</strong>
                <img src="{{ $image->temporaryUrl() }}" class="mt-2 w-20 h-20 rounded-full object-cover border border-gray-300 dark:border-gray-700">
            </div>
        @endif

        <button type="submit"
            class="w-full py-2 px-4 bg-orange-500 hover:bg-orange-600 text-white font-semibold rounded-md transition duration-200">
            Add Trader
        </button>
    </form>
</div>
