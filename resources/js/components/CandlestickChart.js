import Chart from 'chart.js/auto';
import 'chartjs-adapter-luxon';

let chartInstance;

export default function renderCandlestickChart(canvasId, candles) {
  const ctx = document.getElementById(canvasId).getContext('2d');
  if (chartInstance) chartInstance.destroy();

  const lineData = candles.map(c => ({
    x: c.x, // timestamp
    y: c.c  // close price
  }));

  chartInstance = new Chart(ctx, {
    type: 'line',
    data: {
      datasets: [{
        label: 'Close Price',
        data: lineData,
        borderColor: '#2563eb',
        backgroundColor: 'rgba(37,99,235,0.1)',
        fill: true,
        tension: 0,
        pointRadius: 0
      }]
    },
    options: {
      responsive: true,
      scales: {
        x: {
          type: 'time',
          time: { unit: 'minute' },
          title: { display: true, text: 'Time' }
        },
        y: {
          title: { display: true, text: 'Price' },
          beginAtZero: false
        }
      },
      plugins: {
        legend: { display: true },
        tooltip: { mode: 'index', intersect: false }
      }
    }
  });
}
