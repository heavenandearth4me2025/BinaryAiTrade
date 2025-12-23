<div id="signals-modal"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60"
    >
    <div class="bg-white dark:bg-slate-900 rounded-lg shadow-lg w-11/12 sm:w-3/4 md:w-1/2 max-h-[90vh] overflow-auto p-6">
        <h2 class="text-xl font-semibold mb-4 text-center text-blue-500">📊 Signal Indicators</h2>

        <div class="space-y-3">
            <!-- Replace with dynamic content -->
            <div class="bg-slate-100 dark:bg-slate-800 p-4 rounded">
                <div id="signals" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 mt-8 max-w-4xl mx-auto"></div>
                <!-- Add more indicators as needed -->
            </div>
        </div>

        <div class="mt-6 text-center">
            <button
                onclick="hideSignals()"
                class="bg-red-500 text-white py-2 px-4 rounded hover:bg-red-600 transition-all"
            >
                Back
            </button>
        </div>
    </div>
</div>