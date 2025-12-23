<footer class="bg-gray-900 text-gray-300 pt-10 pb-6 px-4 sm:px-6 lg:px-20">
  <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10">

    <!-- Brand & Social -->
    <div class="space-y-4">
      <h2 class="text-2xl font-bold text-white">BinaryAiTrade</h2>
      <p class="text-sm">
        Your gateway to financial freedom through currency, crypto, and futures trading.<br>
        From funding aspiring traders to building elite strategies, our prop firm model sets the standard.
      </p>

      <!-- Chat Buttons -->
      <div class="flex flex-wrap gap-3 mt-4">
        <a href="https://wa.me/17815340714" target="_blank">
          <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-full w-full sm:w-auto text-sm">
            💬 WhatsApp Support
          </button>
        </a>
        <a href="https://t.me/+EWKfYyAH8WMyY2E5" target="_blank">
          <button class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-full w-full sm:w-auto text-sm">
            📣 Telegram Group
          </button>
        </a>
      </div>
    </div>

    <!-- Explore Section -->
    <div>
      <h3 class="text-lg font-semibold text-white mb-3">Explore</h3>
      <ul class="space-y-2 text-sm">
        <li><a href="#" class="hover:text-white transition">📊 Options Trading</a></li>
        <li><a href="#" class="hover:text-white transition">🤖 Crypto Bots</a></li>
        <li><a href="#" class="hover:text-white transition">🏆 Monthly Challenge</a></li>
        <li><a href="#" class="hover:text-white transition">⚙️ BOT Trading</a></li>
      </ul>
    </div>

    <!-- Subscription Section -->
    <div>
      <h3 class="text-lg font-semibold text-white mb-3">Subscribe</h3>
      <p class="text-sm mb-3">Get weekly insights on market trends & bot strategies.</p>
      <form onsubmit="subscribe(); return false;" class="space-y-3">
        <input type="email" id="email" placeholder="Your email" required
               class="w-full px-3 py-2 rounded border border-gray-600 bg-gray-800 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500">
        <button type="submit"
                class="w-full bg-green-500 hover:bg-green-600 text-white font-semibold py-2 rounded">
          ✅ Subscribe
        </button>
        <p id="msg" class="text-sm text-green-400"></p>
      </form>
    </div>
  </div>

  <!-- Divider -->
  <hr class="my-6 border-gray-700">

  <!-- Bottom Footer -->
  <div class="text-center text-sm text-gray-400">
    &copy; <span id="year"></span> TradeSmarter. Built for visionaries in trading.
  </div>
</footer>

<script>
  // Auto update footer year
  document.getElementById("year").textContent = new Date().getFullYear();
</script>
