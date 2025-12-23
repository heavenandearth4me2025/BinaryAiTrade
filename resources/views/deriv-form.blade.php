<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>BinaryAiTrade Panel</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      font-family: sans-serif;
      background-color: #111827;
      color: white;
      padding: 20px;
    }
    .tabs button {
      margin: 0 8px;
      padding: 8px 16px;
      background-color: #1f2937;
      color: #3b82f6;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
    .trade-btn {
      margin: 10px 15px;
      padding: 10px 16px;
      font-weight: bold;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
    .buy { background-color: #059669; color: white; }
    .sell { background-color: #ef4444; color: white; }
  </style>
</head>
<body>
  <h2 class="text-xl mb-4">🔄 BinaryAiTrade Dashboard</h2>

  <div class="tabs mb-4">
    <button onclick="switchPair('frxEURUSD')">EUR/USD</button>
    <button onclick="switchPair('frxGBPUSD')">GBP/USD</button>
    <button onclick="switchPair('cryBTCUSD')">BTC/USDT</button>
  </div>

  <canvas id="priceChart" height="150"></canvas>

  <div class="trade-controls mt-6">
    <button class="trade-btn buy" onclick="placeTrade('buy')">Buy</button>
    <button class="trade-btn sell" onclick="placeTrade('sell')">Sell</button>
  </div>

  <script>
    const token = 'tA2pyAlp6NYzHVc';
    let ws;
    let dataPoints = [];

    const ctx = document.getElementById('priceChart').getContext('2d');
    const chart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: [],
        datasets: [{
          label: 'Price',
          data: [],
          borderColor: '#3b82f6',
          backgroundColor: 'rgba(59,130,246,0.2)',
        }]
      },
      options: {
        responsive: true,
        scales: {
          x: { display: false },
          y: { beginAtZero: false }
        }
      }
    });

    function switchPair(pair) {
      if (ws && ws.readyState === 1) ws.close();
      dataPoints = [];
      chart.data.labels = [];
      chart.data.datasets[0].data = [];
      chart.update();

      ws = new WebSocket("wss://ws.derivws.com/websockets/v3?app_id=80174");
      ws.onopen = () => {
        ws.send(JSON.stringify({ authorize: token }));
        ws.send(JSON.stringify({ ticks: pair, subscribe: 1 }));
      };
      ws.onmessage = (event) => {
        const data = JSON.parse(event.data);
        if (data.tick) {
          const price = parseFloat(data.tick.quote).toFixed(5);
          const time = new Date(data.tick.epoch * 1000).toLocaleTimeString();
          chart.data.labels.push(time);
          chart.data.datasets[0].data.push(price);
          chart.update();
        }
      };
    }

    function placeTrade(direction) {
      alert(`Trade triggered: ${direction.toUpperCase()}`);
      // Future integration: Submit to Deriv API
    }
  </script>
</body>
</html>
