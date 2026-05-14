<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modules — SkyMetrics</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.styles')
</head>
<body>
    <div class="wrap">
        @include('partials.nav')

        <div class="center-card">
            <h2>Operational Modules — SkyMetrics</h2>
            <p>Manage and explore SkyMetrics' functional modules: Sensor management, Climate readings, Alert response, and Reporting.</p>
        </div>

        <section class="section" style="margin-top:18px">
            <div class="card">
                <h3>Modules</h3>
                <div class="module-grid" style="margin-top:12px">
                    <div class="module">
                        <div class="icon">01</div>
                        <h4>Sensor management</h4>
                        <p>Register devices, assign locations, and track active or maintenance states.</p>
                    </div>
                    <div class="module">
                        <div class="icon">02</div>
                        <h4>Climate readings</h4>
                        <p>Capture temperature, humidity, rainfall, pressure, soil moisture, and air-quality measurements.</p>
                    </div>
                    <div class="module">
                        <div class="icon">03</div>
                        <h4>Alert response</h4>
                        <p>Raise warnings when thresholds break, then acknowledge or resolve them with a workflow.</p>
                    </div>
                    <div class="module">
                        <div class="icon">04</div>
                        <h4>Reporting</h4>
                        <p>Generate daily, weekly, monthly, and custom reports for decision-making and record keeping.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>
</html>