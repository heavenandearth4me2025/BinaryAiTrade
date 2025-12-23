<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>📊 BinaryAiTrade Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@1.1.0"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns"></script>
  <style>
    body { background-color: #0f172a; font-family: 'Segoe UI', Tahoma; color: #fff; padding: 1rem; }
    button, input[type="number"] { font-size: 1rem; padding: 0.75rem; border-radius: 0.5rem; }
    button:hover { transform: scale(1.05); filter: brightness(1.1); transition: all 0.2s ease-in-out; }
    .canvas-wrapper { position: relative; width: 100%; height: 320px; }
    .trade-buttons { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
    .text-blue-400 { color: #60a5fa; } .text-yellow-400 { color: #fbbf24; } .text-center { text-align: center; }
    input[type="number"] { border: none; background-color: #1e293b; color: #fff; width: 100%; max-width: 300px; text-align: center; }
    @media (max-width: 640px) { .canvas-wrapper { height: 260px; } input[type="number"] { max-width: 90%; } }
  </style>
</head>
<body>

<h1 class="text-2xl mb-4 text-blue-400 text-center">📊 BinaryAiTrade</h1>

<div class="flex gap-2 justify-center mb-6">
  <button onclick="switchPair('R_25')" class="px-4 py-2 bg-slate-700 text-blue-400">BAT_25</button>
  <button onclick="switchPair('R_50')" class="px-4 py-2 bg-slate-700 text-blue-400">BAT_50</button>
  <button onclick="switchPair('R_75')" class="px-4 py-2 bg-slate-700 text-blue-400">BAT_75</button>
  <button onclick="switchPair('R_100')" class="px-4 py-2 bg-slate-700 text-blue-400">BAT_100</button>  
</div>

<div class="bg-gray-800 rounded-lg shadow p-4 max-w-4xl mx-auto">
  <div class="canvas-wrapper"><canvas id="chart"></canvas></div>
  <p id="current-price" class="text-center text-lg mt-4">Current Price: --</p>
  <p id="trade-signal" class="text-center text-lg mt-2 text-yellow-400">Market Signal: Evaluating...</p>
</div>

<div id="signals" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 mt-8 max-w-4xl mx-auto"></div>

<div class="flex flex-col items-center mt-6 space-y-4">
  <input id="trade-amount" type="number" min="1" placeholder="Enter amount" />
  <div class="trade-buttons">
    <button onclick="placeTrade('buy')" class="px-4 py-2 bg-green-600 text-white">Buy</button>
    <button onclick="placeTrade('sell')" class="px-4 py-2 bg-red-600 text-white">Sell</button>
  </div>
</div>

<script>
Chart.register(window['chartjs-plugin-annotation']);

const token = "tA2pyAlp6NYzHVc";
let ws = new WebSocket("wss://ws.derivws.com/websockets/v3?app_id=80174");
let currentPair = "R_25", dataPoints = [], openContractId = null;
let awaitingProposal = false, awaitingBuy = false;

const ctx = document.getElementById("chart").getContext("2d");
const chart = new Chart(ctx, {
  type: "line",
  data: { datasets: [{ label: "Live Price", data: dataPoints, parsing: { xAxisKey: "x", yAxisKey: "y" }, borderColor: "#3B82F6", fill: true, tension: 0.3, borderWidth: 2 }] },
  options: {
    plugins: {
      annotation: {
        annotations: { priceLine: { type: 'line', scaleID: 'y', value: 0, borderColor: 'red', borderWidth: 2, label: { enabled: true, content: 'Live Price', backgroundColor: 'rgba(255,0,0,0.2)', color: '#fff' } } }
      }, legend: { display: false },
      tooltip: { callbacks: { label: ctx => `Price: ${ctx.raw.y.toFixed(5)}` } }
    },
    responsive: true,
    scales: {
      x: { type: "time", time: { unit: "second" }, grid: { color: "#334155" }, ticks: { color: "#ccc" } },
      y: { grid: { color: "#334155" }, ticks: { color: "#ccc", callback: v => v.toFixed(5) } }
    }
  }
});


ws.onopen = () => {
  ws.send(JSON.stringify({ authorize: token }));
};

let tickId = null;

ws.onmessage = msg => {
  let data;

  try {
    data = JSON.parse(msg.data);
  } catch (err) {
    console.error("Failed to parse WebSocket message:", err);
    return;
  }

  if (data.error) {
    console.error("Deriv Error:", data.error);
    awaitingProposal = false;
    awaitingBuy = false;
    return;
  }

  if (data.msg_type === "authorize") {
    ws.send(JSON.stringify({ ticks: currentPair, subscribe: 1 }));
  }

  if (data.msg_type === "tick") {
    // ✅ Track tick subscription ID for clean switching
    tickId = data.subscription?.id || tickId;

    const tick = data.tick;
    const point = { x: tick.epoch * 1000, y: tick.quote };
    dataPoints.push(point);
    if (dataPoints.length > 100) dataPoints.shift();

    chart.data.datasets[0].data = dataPoints;
    chart.options.plugins.annotation.annotations.priceLine.value = tick.quote;
    chart.update();

    document.getElementById("current-price").innerText = `Current Price: ${tick.quote.toFixed(5)}`;
    updateSignalPanel(dataPoints);

    console.log(`🔄 Subscribed to ${currentPair}`);
  }

  if (awaitingProposal && data.msg_type === "proposal") {
    awaitingProposal = false;

    if (!data.proposal?.id) {
      console.warn("Missing or invalid proposal data:", data);
      return;
    }

    const amount = parseFloat(document.getElementById("trade-amount").value);
    ws.send(JSON.stringify({ buy: data.proposal.id, price: amount }));
    awaitingBuy = true;
    console.log(`🛒 Trade executed at price: $${amount}`);
  }

  if (awaitingBuy && data.msg_type === "buy") {
    awaitingBuy = false;

    if (!data.buy?.contract_id) {
      console.warn("Missing contract ID in buy response:", data);
      return;
    }

    openContractId = data.buy.contract_id;
    console.log(`✅ Contract opened: ID ${openContractId}`);

    ws.send(JSON.stringify({
      proposal_open_contract: 1,
      contract_id: openContractId,
      subscribe: 1
    }));
  }

  if (data.msg_type === "contract_update" && data.contract_update?.is_sold) {
    const profit = data.contract_update.profit;
    alert(profit > 0
      ? `✅ Trade PROFIT: +$${profit.toFixed(2)}`
      : `❌ Trade LOSS: $${profit.toFixed(2)}`
    );
    openContractId = null;
  }
};


function switchPair(pair) {
  if (tickId) {
    ws.send(JSON.stringify({ forget: tickId }));
    tickId = null;
  }

  currentPair = pair;
  dataPoints = [];
  chart.data.datasets[0].data = [];
  chart.update();

  ws.send(JSON.stringify({ ticks: pair, subscribe: 1 }));
}



function placeTrade(direction) {
  const amount = parseFloat(document.getElementById("trade-amount").value);
  if (isNaN(amount) || amount <= 0) return alert("Enter a valid trade amount.");
  const contractType = direction === "buy" ? "CALL" : "PUT";
  awaitingProposal = true;
  ws.send(JSON.stringify({ proposal: 1, amount, basis: "payout", contract_type: contractType, currency: "USD", duration: 60, duration_unit: "s", symbol: currentPair }));
  console.log(`📩 Proposal requested: ${contractType} $${amount}`);
}

function getMarketBias() {
  const signalText = document.getElementById("trade-signal").innerText;
  if (signalText.includes("Buy")) return "Buy";
  if (signalText.includes("Sell")) return "Sell";
  return "Neutral";
}


function updateSignalPanel(data) {
  const signalsEl = document.getElementById("signals");
  const signalDisplay = document.getElementById("trade-signal");

  if (!data || data.length < 20) {
    signalsEl.innerHTML = `<div class="col-span-4 text-center text-yellow-400">
      Waiting for price ticks... (${data.length || 0}/20)
    </div>`;
    signalDisplay.innerText = "Market Signal: Loading...";
    signalDisplay.style.color = "#fbbf24";
    return;
  }

  const last = data.at(-1).y;
  const avg = data.reduce((sum, p) => sum + p.y, 0) / data.length;
  const rsi = calculateRSI(data);
  const ema = calculateEMA(14, data);
  const sma = calculateSMA(14, data);
  const wma = calculateWMA(14, data);
  const atr = calculateATR(data);
  const ad = calculateAD(data);

  const indicators = [
    {
      name: "RSI",
      value: rsi.toFixed(2),
      signal: rsi > 70 ? "Sell" : rsi < 30 ? "Buy" : "Neutral"
    },
    {
      name: "EMA",
      value: ema.toFixed(5),
      signal: last > ema ? "Buy" : "Sell"
    },
    {
      name: "SMA",
      value: sma.toFixed(5),
      signal: last > sma ? "Buy" : "Sell"
    },
    {
      name: "WMA",
      value: wma.toFixed(5),
      signal: last > wma ? "Buy" : "Sell"
    },
    {
      name: "ATR",
      value: atr.toFixed(5),
      signal: atr > 0.01 ? "Volatile" : "Stable"
    },
    {
      name: "A/D Line",
      value: ad.toFixed(5),
      signal: ad > 0 ? "Buy" : "Sell"
    }
  ];

  signalsEl.innerHTML = indicators.map(ind => `
    <div class="bg-slate-800 p-4 rounded shadow">
      <h2 class="text-lg text-blue-400">${ind.name}</h2>
      <p class="font-bold text-xl">${ind.signal}</p>
      <p class="text-sm text-gray-300">Value: ${ind.value}</p>
    </div>
  `).join("");

  const counts = indicators.reduce((acc, i) => {
    acc[i.signal] = (acc[i.signal] || 0) + 1;
    return acc;
  }, {});

  let bias = "Neutral";
  if ((counts["Buy"] || 0) >= 4) bias = "Buy";
  else if ((counts["Sell"] || 0) >= 4) bias = "Sell";

  signalDisplay.innerText = `Market Signal: ${bias}`;
  signalDisplay.style.color = bias === "Buy" ? "#10b981" : bias === "Sell" ? "#ef4444" : "#fbbf24";
}


// Indicator functions
function calculateRSI(data, period = 14) {
  let gains = 0, losses = 0;
  for (let i = data.length - period; i < data.length - 1; i++) {
    const change = data[i + 1].y - data[i].y;
    if (change >= 0) gains += change;
    else losses -= change;
  }
  const avgGain = gains / period;
  const avgLoss = losses / period;
  const rs = avgLoss === 0 ? 100 : avgGain / avgLoss;
  return 100 - (100 / (1 + rs));
}

function calculateEMA(period, data) {
  const k = 2 / (period + 1);
  let ema = data[data.length - period].y;
  for (let i = data.length - period + 1; i < data.length; i++) {
    ema = data[i].y * k + ema * (1 - k);
  }
  return ema;
}

function calculateSMA(period, data) {
  const values = data.slice(-period).map(p => p.y);
  return values.reduce((sum, v) => sum + v, 0) / period;
}

function calculateWMA(period, data) {
  const values = data.slice(-period).map(p => p.y);
  const weights = Array.from({ length: period }, (_, i) => i + 1);
  const weightedSum = values.reduce((sum, v, i) => sum + v * weights[i], 0);
  return weightedSum / weights.reduce((a, b) => a + b);
}

function calculateATR(data, period = 14) {
  let trSum = 0;
  for (let i = data.length - period; i < data.length; i++) {
    const high = data[i].y;
    const low = i > 0 ? data[i - 1].y : data[i].y;
    trSum += Math.abs(high - low);
  }
  return trSum / period;
}

function calculateAD(data) {
  return data.reduce((sum, p, i, arr) => {
    const change = i > 0 ? p.y - arr[i - 1].y : 0;
    return sum + change;
  }, 0);
}
</script>
</body>
</html>
