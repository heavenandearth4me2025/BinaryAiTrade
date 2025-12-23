document.addEventListener("DOMContentLoaded", () => {
  Chart.register(window['chartjs-plugin-annotation']);

 
  let currentSymbol = "R_100";
  let chartData = [];
  let lastTrade = {};
  let contractId = null;
  let countdown = null;
  let tradeInProgress = false;
  let derivConnected = false;

  // Chart Setup
  const ctx = document.getElementById("chart").getContext("2d");
  const chart = new Chart(ctx, {
    type: "line",
    data: {
      datasets: [{
        label: "Live Price",
        data: chartData,
        parsing: { xAxisKey: "x", yAxisKey: "y" },
        borderColor: "#3B82F6",
        fill: false,
        tension: 0.3,
        borderWidth: 2
      }]
    },
    options: {
      plugins: {
        annotation: {
          annotations: {
            priceLine: {
              type: 'line',
              scaleID: 'y',
              value: 0,
              borderColor: 'red',
              borderWidth: 2,
              label: {
                enabled: true,
                content: 'Live Price',
                backgroundColor: 'rgba(255,0,0,0.2)',
                color: '#fff'
              }
            }
          }
        },
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: ctx => `Price: ${ctx.raw.y.toFixed(5)}`
          }
        }
      },
      responsive: true,
      // scales: {
      //   x: {
      //     type: "time",
      //     time: { unit: "second" },
      //     grid: { color: "#334155" },
      //     ticks: { color: "#ccc" }
      //   },
      //   y: {
      //     grid: { color: "#334155" },
      //     ticks: {
      //       color: "#ccc",
      //       callback: v => v.toFixed(5)
      //     }
      //   }
      // }
      scales: {
        x: {
          type: "time",
          time: { unit: "second" },
          grid: { color: "#334155" },
          ticks: {
            color: "#000000", // time axis text color
            font: {
              size: 14,
              weight: 'bold'
            }
          }
        },
        y: {
          grid: { color: "#334155" },
          ticks: {
            color: "#ffcc00", // price axis text color
            callback: v => v.toFixed(5),
            font: {
              size: 14,
              style: 'italic'
            }
          }
        }
      }

    }
  });

  // Utility Functions
  const updateChart = (price) => {
    const now = new Date();
    if (chartData.length > 50) chartData.shift();
    chartData.push({ x: now, y: price });
    chart.data.datasets[0].data = chartData;
    chart.options.plugins.annotation.annotations.priceLine.value = price;
    chart.update();
    updateSignalPanel(chartData);
  };

  const showToast = (msg) => {
    const toast = document.getElementById("toast");
    toast.textContent = msg;
    toast.classList.remove("hidden", "opacity-0");
    toast.classList.add("opacity-100");
    setTimeout(() => toast.classList.add("opacity-0"), 3000);
  };

  const startCountdown = (expiry) => {
    clearInterval(countdown);
    countdown = setInterval(() => {
      const timeLeft = expiry - Math.floor(Date.now() / 1000);
      document.getElementById("countdown").textContent =
        timeLeft > 0 ? `⏳ Time Left: ${timeLeft}s` : "⌛ 0:00";
      if (timeLeft <= 0) clearInterval(countdown);
    }, 1000);
  };

  // WebSocket
  const statusEl = document.getElementById("derivStatus");
  const ws = new WebSocket("wss://ws.derivws.com/websockets/v3?app_id=80174");
  window.ws = ws;

  ws.onopen = () => {
    derivConnected = true;
    statusEl.textContent = "🟢 Connected";
    ws.send(JSON.stringify({ authorize: token }));
    ws.send(JSON.stringify({ ticks: currentSymbol }));
  };

  ws.onerror = () => {
    derivConnected = false;
    statusEl.textContent = "🔴 Connection error";
    showToast("❌ Connection failed.");
  };

  ws.onclose = () => {
    derivConnected = false;
    statusEl.textContent = "🔴 Disconnected";
    showToast("⚠️ Disconnected.");
  };

 ws.onmessage = (msg) => {
  const data = JSON.parse(msg.data);
  if (data.error) return showToast("❗ " + data.error.message);

  if (data.tick) {
    updateChart(data.tick.quote);
    document.getElementById("price").textContent = `Price: ${data.tick.quote}`;
  }

  if (data.buy) {
    contractId = data.buy.contract_id;
    if (window.Livewire) {
      Livewire.dispatch("createTrade", {
        contract_id: contractId,
        amount: lastTrade.amount,
        contractType: lastTrade.contractType
      });
    }
    document.getElementById("result").textContent = "💵 Result: Waiting...";
    ws.send(JSON.stringify({
      proposal_open_contract: 1,
      contract_id: contractId,
      subscribe: 1
    }));
  }

  if (data.proposal_open_contract) {
    const poc = data.proposal_open_contract;
    if (poc.date_expiry) startCountdown(poc.date_expiry);

    if (["won", "lost"].includes(poc.status)) {
      const profit = parseFloat(poc.profit);
      const resultText = poc.status === "won"
        ? `🎉 You WON! Profit: $${(((profit.toFixed(2) * 100) / parseFloat(86)) * 0.76).toFixed(2)}`
        : `😞 You LOST. -$${parseFloat(0).toFixed(2)}`;

      document.getElementById("result").textContent = resultText;
      showToast(resultText);

      if (window.Livewire) {
        Livewire.dispatch("finalizeTrade", {
          contractId,
          status: poc.status,
          profit
        });
      }

      document.getElementById("tradeBtn").disabled = false;
      tradeInProgress = false;
      clearInterval(countdown);
    }
  }
};

  document.getElementById("tradeForm").addEventListener("submit", async (e) => {
  e.preventDefault();

  if (!derivConnected) {
    showToast("⚠️ Can't trade: not connected.");
    return;
  }

  if (tradeInProgress) {
    showToast("⏳ Wait until the current trade finishes.");
    return;
  }

  const form = new FormData(e.target);
  const selectedSymbol = form.get("symbol") || "R_100";
  currentSymbol = selectedSymbol;

  document.getElementById("tradeBtn").disabled = true;
  tradeInProgress = true;
  
  try {
    const res = await fetch("/user/option/place-trade", {
      method: "POST",
      headers: {
        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
        Accept: "application/json"
      },
      body: form
    });

    const result = await res.json();
    if (!res.ok) throw result;

    lastTrade = result.trade;

    ws.send(JSON.stringify({ forget_all: "ticks" }));
    ws.send(JSON.stringify({ ticks: currentSymbol }));
    chartData = [];
    chart.update();

    const trade = {
      buy: 1,
      price: result.trade.amount,
      parameters: {
        amount: result.trade.amount,
        basis: "stake",
        contract_type: result.trade.contractType,
        currency: "USD",
        duration: 1,
        duration_unit: "m",
        symbol: currentSymbol
      }
    };

    ws.send(JSON.stringify(trade));
    showToast("✅ Trade placed!");
  } catch (err) {
    showToast(err.message || "❌ Insufficient funds. Please fund your wallet to continue");
    document.getElementById("tradeBtn").disabled = false;
    tradeInProgress = false;
  }
});


  // Market Signal Logic
  function updateSignalPanel(data) {
    const signalsEl = document.getElementById("signals");
    const signalDisplay = document.getElementById("trade-signal");

    if (!data || data.length < 20) {
      signalsEl.innerHTML = `<div class="text-yellow-400">Waiting for ticks...</div>`;
      signalDisplay.innerText = "Market Signal: Loading...";
      signalDisplay.style.color = "#fbbf24";
      return;
    }

    const last = data.at(-1).y;
    const rsi = calculateRSI(data);
    const ema = calculateEMA(14, data);
    const sma = calculateSMA(14, data);
    const wma = calculateWMA(14, data);
    const atr = calculateATR(data);
    const ad = calculateAD(data);

    const indicators = [
      { name: "RSI", value: rsi, signal: rsi > 70 ? "Sell" : rsi < 30 ? "Buy" : "Neutral" },
      { name: "EMA", value: ema, signal: last > ema ? "Buy" : "Sell" },
      { name: "SMA", value: sma, signal: last > sma ? "Buy" : "Sell" },
      { name: "WMA", value: wma, signal: last > wma ? "Buy" : "Sell" },
      { name: "ATR", value: atr, signal: atr > 0.01 ? "Volatile" : "Stable" },
      { name: "A/D Line", value: ad, signal: ad > 0 ? "Buy" : "Sell" }
    ];

    signalsEl.innerHTML = indicators.map(i => `
      <div>
        <strong>${i.name}</strong>: ${i.signal}<br>
        Value: ${i.value.toFixed(2)}
      </div>
    `).join("");

    const counts = indicators.reduce((acc, i) => {
      acc[i.signal] = (acc[i.signal] || 0) + 1;
      return acc;
    }, {});

    const bias = (counts["Buy"] || 0) >= 4 ? "Buy" :
                 (counts["Sell"] || 0) >= 4 ? "Sell" : "Neutral";

    signalDisplay.innerText = `Market Signal: ${bias}`;
    signalDisplay.style.color = bias === "Buy" ? "#10b981" : bias === "Sell" ? "#ef4444" : "#fbbf24";
  }

  // Indicator Calculations
  function calculateRSI(data, period = 14) {
    let gains = 0, losses = 0;
    for (let i = data.length - period; i < data.length - 1; i++) {
      const change = data[i + 1].y - data[i].y;
      if (change >= 0) gains += change;
      else losses -= change;
    }
    const rs = gains / (losses || 1);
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

    window.switchSymbol = function (symbol) {
    currentSymbol = symbol;
    chartData = [];
    chart.data.datasets[0].data = chartData;
    chart.update();
    if (derivConnected) {
      ws.send(JSON.stringify({ forget_all: "ticks" }));
      ws.send(JSON.stringify({ ticks: symbol }));
    }
  };


});
