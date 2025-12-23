<div class="bg-gray-100 min-h-screen p-4 md:p-8">
  <div class="max-w-xl mx-auto bg-white rounded-lg shadow-md p-6 space-y-6">
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
      <!-- Loan Amount Card -->
      <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h3 class="text-sm text-blue-600 font-semibold">Loan Amount</h3>
        @if (auth()->user()->loanActivation->where('status', 'paid')->first())
          <p class="text-lg font-bold text-blue-800">{{ $loanAmount->amount }} USD</p>
          @else
          <p class="text-lg font-bold text-blue-800">0 USD</p>
        @endif
        
      </div>

      <!-- Referrals Card -->
      <div class="bg-green-50 border border-green-200 rounded-lg p-4">
        <h3 class="text-sm text-green-600 font-semibold">Referred Users</h3>
        @if ($loanAmount)
          <p wire:poll class="text-lg font-bold text-green-800">{{ $referralCount }} / {{$loanAmount->amount == 15 ? 3 : 10}}</p>
        @endif
      </div>

      <!-- Time Left Card -->
      <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <h3 class="text-sm text-yellow-600 font-semibold">Time Left</h3>
        <p class="text-sm font-bold text-yellow-800">{{ $timeLeft }}</p>
      </div>
    </div>

    @if (session('error'))
        <p>{{session('error')}}</p>
    @endif
    <!-- Loan Activation Card -->
    <div>
      <h2 class="text-lg font-semibold text-gray-800">Activate Loan</h2>
      @if(!$activation || !$activation->paid_activation_fee)
        <form wire:submit.prevent="activateLoan" class="mt-4">
          <!-- Responsive Select Button Replacement -->
          <div class="w-full">
            <label for="activationOption" class="block text-sm font-medium text-gray-700 mb-1">Select Activation Option</label>
            <select wire:model="amount" id="activationOption" name="activationOption"
                    class="w-full bg-blue-600 text-white font-medium py-2 px-3 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
              <option value="">Select tier to Activate</option>
              <option value="100">Pay $15 (🔥 Growth Spark)</option>
              <option value="250">Pay $30 (👑 Elite Bloom)</option>
              <option value="trial">Start with Free Trial(🌱 Starter Seed)</option>
            </select>
          </div>
          <button type="submit" class="w-full mt-3 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 rounded transition-colors duration-200"> Activate </button>
        </form>
      @else
        <p class="mt-2 text-green-600 font-semibold">✅ Activation Fee Paid</p>
      @endif
    </div>

    <!-- Referral Tracker -->
    <div>
      <h2 class="text-lg font-semibold text-gray-800">Referrals</h2>
      <p class="text-gray-600 text-sm mb-2">Share your referral link:</p>
      <div class="bg-gray-50 border rounded px-3 py-2 text-sm text-gray-700 mb-4">
        {{ isset($referralLink) ? $referralLink : 'Please choose a plan, pay to generate a referral code'}}
      </div>
      @if($loan == 15 && $referralCount < 3)
        <p class="text-sm text-red-500">You need {{ 3 - $referralCount }} more referred users to qualify.</p>
      @elseif($loan == 100 && $referralCount < 10 || $loan == 250 && $referralCount < 10)
        <p class="text-sm text-red-500">You need {{ 10 - $referralCount }} more referred users to qualify.</p>    
      @endif
    </div>
    @php
  
      if($loanBal = auth()->user()->loans->where('status', 'pending')->first()){
        if($loanBal->where('status', 'pending')->first()){
            $count = $loanBal->amount == 15 ? 3 : 10;
        }
      }
    @endphp
    <!-- Loan Application -->
    <div>
      @if($eligible)
        <form wire:submit.prevent="applyForLoan" class="mt-4">
          <input type="hidden" name="amount">
          <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-medium py-2 rounded transition-colors duration-200">
            Withdraw
          </button>
        </form>
      @elseif ($activation)
        <p class="mt-2 text-gray-500 text-sm">Refer {{$count - $referralCount}} users to enable this option.</p>
        @else
          <p class="mt-2 text-gray-500 text-sm">Activate loan and refer 10 users to enable this option.</p>
      @endif
    </div>

    <!-- Referral Loan Tiers -->
    <div class="bg-gray-50 rounded-lg p-4 md:p-6 space-y-6 border">
      <h2 class="text-xl font-bold text-gray-800">Referral Loan Tiers</h2>
      
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Starter Seed Tier -->
        <div class="bg-white rounded-lg shadow-md border p-4 space-y-2">
          <h3 class="text-lg font-semibold text-green-600">🌱 Starter Seed</h3>
          <ul class="text-sm text-gray-700 space-y-1">
            <li><strong>Deposit:</strong> $0</li>
            <li><strong>Downlines Required:</strong> 3</li>
            <li><strong>Each Downline Must Deposit:</strong> $15</li>
            <li><strong>Withdrawal Access:</strong> After 3 activations</li>
          </ul>
        </div>
        
        <!-- Growth Spark Tier -->
        <div class="bg-white rounded-lg shadow-md border p-4 space-y-2">
          <h3 class="text-lg font-semibold text-blue-600">🔥 Growth Spark</h3>
          <ul class="text-sm text-gray-700 space-y-1">
            <li><strong>Deposit:</strong> $15</li>
            <li><strong>Downlines Required:</strong> 10</li>
            <li><strong>Each Downline Must Deposit:</strong> $15</li>
            <li><strong>Withdrawal Access:</strong> After 10 activations</li>
          </ul>
        </div>
        
        <!-- Elite Bloom Tier -->
        <div class="bg-white rounded-lg shadow-md border p-4 space-y-2">
          <h3 class="text-lg font-semibold text-yellow-600">👑 Elite Bloom</h3>
          <ul class="text-sm text-gray-700 space-y-1">
            <li><strong>Deposit:</strong> $30</li>
            <li><strong>Downlines Required:</strong> 10</li>
            <li><strong>Each Downline Must Deposit:</strong> $30</li>
            <li><strong>Withdrawal Access:</strong> After 10 activations</li>
            <li><strong>Extras:</strong> Faster processing + premium perks</li>
          </ul>
        </div>

      </div>

      <p class="text-gray-600 text-xs mt-4 text-center">Choose your tier wisely. Each level opens unique loan privileges and opportunities. Ready to start growing?</p>
    </div>


  </div>
</div>
