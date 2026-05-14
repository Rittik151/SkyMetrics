<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Reports — SkyMetrics</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600;700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
  @include('partials.styles')
  <style>
    .reports-grid { display:grid; grid-template-columns: 1.3fr 0.7fr; gap:18px; align-items:start; }
    .stat-grid { display:grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap:12px; }
    .stat-card { padding:16px; border-radius:14px; background: rgba(255,255,255,0.02); border:1px solid rgba(255,255,255,0.04); }
    .stat-card .label { color: var(--muted); font-size:.84rem; margin-bottom:6px; }
    .stat-card .value { font-size:1.5rem; font-weight:800; }
    .panel { padding:18px; border-radius:16px; background: rgba(255,255,255,0.02); border:1px solid rgba(255,255,255,0.04); }
    .mini { color: var(--muted); line-height:1.6; }
    .trend-up { color:#fdba74; }
    .trend-down { color:#86efac; }
    .trend-stable { color:#93c5fd; }
    .daily-table { width:100%; border-collapse: collapse; }
    .daily-table th, .daily-table td { padding:10px 12px; border-bottom:1px solid rgba(255,255,255,0.06); text-align:left; }
    .daily-table th { font-size:.82rem; color:#c7d2fe; text-transform:uppercase; letter-spacing:.06em; }
    canvas { width:100% !important; height:260px !important; }
    .toolbar { display:flex; gap:10px; flex-wrap:wrap; }
    .toolbar .button, .toolbar .chip { cursor:pointer; }
    @media (max-width: 1100px){ .reports-grid, .stat-grid { grid-template-columns: 1fr; } }
  </style>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <div class="wrap">
    @include('partials.nav')

    <div style="margin-top:18px;display:flex;justify-content:space-between;gap:12px;align-items:flex-end;flex-wrap:wrap">
      <div>
        <h2 style="margin:0 0 6px">Data Analytics & Reports</h2>
        <p style="margin:0;color:var(--muted)">Daily reports, weekly climate trends, PDF export, CSV download, average temperature, rain prediction, and pollution analysis.</p>
      </div>
      <div class="toolbar">
        <a id="csvBtn" class="button" href="#">Download CSV</a>
        <a class="button primary" href="{{ route('reports.print') }}" target="_blank" rel="noopener">Export PDF</a>
      </div>
    </div>

    <div class="reports-grid" style="margin-top:18px">
      <div>
        <div class="stat-grid" id="stat-grid">
          <div class="stat-card"><div class="label">Average Temperature</div><div class="value" id="avg-temp">—</div></div>
          <div class="stat-card"><div class="label">Average Humidity</div><div class="value" id="avg-hum">—</div></div>
          <div class="stat-card"><div class="label">Total Rainfall</div><div class="value" id="total-rain">—</div></div>
          <div class="stat-card"><div class="label">Average Air Quality</div><div class="value" id="avg-aq">—</div></div>
        </div>

        <div class="panel" style="margin-top:12px">
          <h3 style="margin:0 0 10px">Daily Climate Reports</h3>
          <canvas id="dailyChart"></canvas>
        </div>

        <div class="panel" style="margin-top:12px">
          <h3 style="margin:0 0 10px">Weekly Climate Trends</h3>
          <canvas id="weeklyChart"></canvas>
        </div>

        <div class="panel" style="margin-top:12px">
          <h3 style="margin:0 0 10px">Daily Summary</h3>
          <div style="overflow:auto">
            <table class="daily-table">
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Temp</th>
                  <th>Humidity</th>
                  <th>Rain</th>
                  <th>AQI</th>
                  <th>Wind</th>
                  <th>Soil</th>
                  <th>Pressure</th>
                </tr>
              </thead>
              <tbody id="dailyRows">
                <tr><td colspan="8" style="color:var(--muted)">Loading reports...</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div>
        <div class="panel">
          <h3 style="margin:0 0 10px">Insights</h3>
          <div style="display:grid;gap:10px">
            <div>
              <div style="color:var(--muted);font-size:.85rem;margin-bottom:4px">Temperature Trend</div>
              <div id="temp-trend" class="mini">—</div>
            </div>
            <div>
              <div style="color:var(--muted);font-size:.85rem;margin-bottom:4px">Rain Prediction</div>
              <div id="rain-prediction" class="mini">—</div>
            </div>
            <div>
              <div style="color:var(--muted);font-size:.85rem;margin-bottom:4px">Pollution Analysis</div>
              <div id="pollution" class="mini">—</div>
            </div>
          </div>
        </div>

        <div class="panel" style="margin-top:12px">
          <h3 style="margin:0 0 10px">Report Types</h3>
          <div class="mini">
            <p style="margin-top:0">Daily reports</p>
            <p>Weekly climate trends</p>
            <p>PDF export and CSV download</p>
            <p>Average temperature, rain prediction, and pollution analysis</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    const apiUrl = '/api/reports/analytics?days=30';
    let currentPayload = null;

    function buildCsv(payload) {
      const rows = ['date,temperature,humidity,rainfall,air_quality,wind_speed,soil_moisture,pressure'];
      payload.daily.forEach((item) => {
        rows.push([item.date, item.temperature, item.humidity, item.rainfall, item.air_quality, item.wind_speed, item.soil_moisture, item.pressure].join(','));
      });
      return rows.join('\n');
    }

    function renderTable(rows) {
      const tbody = document.getElementById('dailyRows');
      if (!rows.length) {
        tbody.innerHTML = '<tr><td colspan="8" style="color:var(--muted)">No climate data found for the selected range.</td></tr>';
        return;
      }

      tbody.innerHTML = rows.map((row) => `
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
      `).join('');
    }

    function renderCharts(payload) {
      const daily = payload.daily || [];
      const weekly = payload.weekly || [];
      const dailyLabels = daily.map((row) => row.date);
      const weeklyLabels = weekly.map((row) => row.week_start);

      const dailyCtx = document.getElementById('dailyChart').getContext('2d');
      if (window.__dailyChart) window.__dailyChart.destroy();
      window.__dailyChart = new Chart(dailyCtx, {
        type: 'line',
        data: {
          labels: dailyLabels,
          datasets: [
            { label: 'Temperature', data: daily.map((row) => row.temperature), borderColor: 'rgba(249,115,22,0.95)', tension: 0.25 },
            { label: 'Humidity', data: daily.map((row) => row.humidity), borderColor: 'rgba(34,211,238,0.95)', tension: 0.25 },
            { label: 'Air Quality', data: daily.map((row) => row.air_quality), borderColor: 'rgba(96,165,250,0.95)', tension: 0.25 }
          ]
        },
        options: { responsive: true, plugins: { legend: { position: 'top' } } }
      });

      const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
      if (window.__weeklyChart) window.__weeklyChart.destroy();
      window.__weeklyChart = new Chart(weeklyCtx, {
        type: 'bar',
        data: {
          labels: weeklyLabels,
          datasets: [
            { label: 'Avg Temp', data: weekly.map((row) => row.temperature), backgroundColor: 'rgba(249,115,22,0.8)' },
            { label: 'Avg AQ', data: weekly.map((row) => row.air_quality), backgroundColor: 'rgba(96,165,250,0.8)' }
          ]
        },
        options: { responsive: true, plugins: { legend: { position: 'top' } } }
      });
    }

    function renderInsights(payload) {
      document.getElementById('avg-temp').textContent = payload.summary.average_temperature ?? '—';
      document.getElementById('avg-hum').textContent = payload.summary.average_humidity ?? '—';
      document.getElementById('total-rain').textContent = payload.summary.total_rainfall ?? '—';
      document.getElementById('avg-aq').textContent = payload.summary.average_air_quality ?? '—';

      const trend = payload.trend || {};
      const trendClass = trend.direction === 'rising' ? 'trend-up' : trend.direction === 'falling' ? 'trend-down' : 'trend-stable';
      document.getElementById('temp-trend').innerHTML = `<span class="${trendClass}">${trend.message || '—'}</span> <span style="color:var(--muted)">(${trend.delta ?? 0})</span>`;

      const rain = payload.rain_prediction || {};
      document.getElementById('rain-prediction').textContent = `${rain.message || '—'} Recent average rainfall: ${rain.recent_average_rainfall ?? '—'}`;

      const pollution = payload.pollution_analysis || {};
      document.getElementById('pollution').textContent = `${pollution.message || '—'} Average AQI: ${pollution.average_air_quality ?? '—'}`;
    }

    async function loadReports() {
      const res = await fetch(apiUrl);
      const payload = await res.json();
      currentPayload = payload;
      renderInsights(payload);
      renderCharts(payload);
      renderTable(payload.daily || []);
      document.getElementById('csvBtn').onclick = () => {
        const blob = new Blob([buildCsv(payload)], { type: 'text/csv' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'skymetrics-climate-reports.csv';
        a.click();
        URL.revokeObjectURL(url);
      };
    }

    document.addEventListener('DOMContentLoaded', loadReports);
  </script>
</body>
</html>