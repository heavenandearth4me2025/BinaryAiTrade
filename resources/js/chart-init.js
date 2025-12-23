// chart-init.js
import renderCandlestickChart from './components/CandlestickChart';

const token = 'tA2pyAlp6NYzHVc';
const ws = new WebSocket('wss://ws.derivws.com/websockets/v3?app_id=80174');

let candles = [];

ws.onopen = () => {
  console.log('✅ WebSocket connected');

  // Authorize user
  ws.send(JSON.stringify({ authorize: token }));

  // Request historical candles
  ws.send(JSON.stringify({
    ticks: 'frxUSDJPY',
    subscribe: 1
    }));
};

ws.onmessage = event => {
  const res = JSON.parse(event.data);

  if (res.tick) {
    const tick = {
      x: res.tick.epoch * 1000,
      c: res.tick.quote
    };

    candles.push(tick); // Still using the same array!

    // Keep only the last 100 points for smoother performance
    if (candles.length > 40) candles.shift();

    renderCandlestickChart('chart', candles);
  }

  if (res.authorize) {
    console.log('🔐 Authorized:', res.authorize.loginid);
  }

  if (res.error) {
    console.error('❌ API Error:', res.error.message);
  }
};


ws.onerror = error => {
  console.error('⚠️ WebSocket error:', error);
};

ws.onclose = () => {
  console.warn('🔌 WebSocket disconnected');
};
