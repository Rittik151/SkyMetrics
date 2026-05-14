<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Print Report — SkyMetrics</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: Inter, sans-serif; margin: 28px; color: #111827; }
    h1, h2, h3 { margin: 0 0 10px; }
    .muted { color: #4b5563; }
    .row { display:grid; grid-template-columns: repeat(4, 1fr); gap:12px; margin: 18px 0; }
    .card { border:1px solid #e5e7eb; border-radius:12px; padding:14px; }
    table { width:100%; border-collapse: collapse; margin-top: 14px; }
    th, td { border-bottom:1px solid #e5e7eb; padding:8px 10px; text-align:left; font-size: 12px; }
    th { text-transform: uppercase; letter-spacing: .04em; font-size: 11px; }
    @media print { body { margin: 12mm; } .no-print { display:none; } }
  </style>
</head>
<body>
  <div class="no-print" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
    <div>
      <strong>SkyMetrics</strong>
      <div class="muted">Printable analytics report</div>
    </div>
    <button onclick="window.print()">Print / Save as PDF</button>
  </div>

  <h1>Data Analytics & Reports</h1>
  <p class="muted">Daily reports, weekly climate trends, PDF export, CSV download, average temperature, rain prediction, and pollution analysis.</p>

  <div class="row">
    <div class="card"><div class="muted">Average Temp</div><div id="avgTemp">—</div></div>
    <div class="card"><div class="muted">Average Humidity</div><div id="avgHum">—</div></div>
    <div class="card"><div class="muted">Rainfall Total</div><div id="rainTotal">—</div></div>
    <div class="card"><div class="muted">Average AQI</div><div id="avgAq">—</div></div>
  </div>

  <div class="card">
    <h2>Insights</h2>
    <p><strong>Temperature trend:</strong> <span id="trend">—</span></p>
    <p><strong>Rain prediction:</strong> <span id="rain">—</span></p>
    <p><strong>Pollution analysis:</strong> <span id="pollution">—</span></p>
  </div>

  <h2 style="margin-top:18px">Daily Summary</h2>
  <table>
    <thead>
      <tr>
        <th>Date</th><th>Temp</th><th>Humidity</th><th>Rain</th><th>AQI</th><th>Wind</th><th>Soil</th><th>Pressure</th>
      </tr>
    </thead>
    <tbody id="rows"><tr><td colspan="8">Loading...</td></tr></tbody>
  </table>

  <script>
    async function load() {
      const res = await fetch('/api/reports/analytics?days=30');
      const data = await res.json();
      const summary = data.summary || {};
      document.getElementById('avgTemp').textContent = summary.average_temperature ?? '—';
      document.getElementById('avgHum').textContent = summary.average_humidity ?? '—';
      document.getElementById('rainTotal').textContent = summary.total_rainfall ?? '—';
      document.getElementById('avgAq').textContent = summary.average_air_quality ?? '—';
      document.getElementById('trend').textContent = (data.trend && data.trend.message) || '—';
      document.getElementById('rain').textContent = (data.rain_prediction && data.rain_prediction.message) || '—';
      document.getElementById('pollution').textContent = (data.pollution_analysis && data.pollution_analysis.message) || '—';

      const rows = data.daily || [];
      document.getElementById('rows').innerHTML = rows.length ? rows.map((row) => `
        <tr>
          <td>${row.date}</td>
          <td>${row.temperature}</td>
          <td>${row.humidity}</td>
          <td>${row.rainfall}</td>
          <td>${row.air_quality}</td>
          <td>${row.wind_speed}</td>
          <td>${row.soil_moisture}</td>
          <td>${row.pressure}</td>
        </tr>
      `).join('') : '<tr><td colspan="8">No data available.</td></tr>';

      setTimeout(() => window.print(), 400);
    }

    document.addEventListener('DOMContentLoaded', load);
  </script>
</body>
</html>