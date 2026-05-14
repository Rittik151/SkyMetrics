<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyMetrics — Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.styles')
</head>
<body>
    <div class="wrap">
        @include('partials.nav')

        <div style="position:relative;">
            <div class="hero-blobs" aria-hidden="true">
                <svg viewBox="0 0 600 600" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
                    <defs>
                        <radialGradient id="g1" cx="30%" cy="20%">
                            <stop offset="0%" stop-color="#22d3ee" stop-opacity="0.28" />
                            <stop offset="100%" stop-color="#22d3ee" stop-opacity="0" />
                        </radialGradient>
                        <radialGradient id="g2" cx="80%" cy="80%">
                            <stop offset="0%" stop-color="#f97316" stop-opacity="0.26" />
                            <stop offset="100%" stop-color="#f97316" stop-opacity="0" />
                        </radialGradient>
                    </defs>
                    <circle cx="160" cy="160" r="160" fill="url(#g1)" />
                    <circle cx="420" cy="380" r="200" fill="url(#g2)" />
                </svg>
            </div>

            <div class="center-card" style="position:relative; z-index:2;">
                <h2>SkyMetrics</h2>
                <p>A lightweight platform for collecting and monitoring environmental sensor data. Explore modules, inspect the sensor network, and review recent activity.</p>
                <div class="hero-cta">
                    <a class="cta primary" href="{{ route('modules') }}">Explore Modules</a>
                    <a class="cta ghost" href="{{ route('sensors') }}">View Sensors</a>
                </div>

                <div class="module-teasers">
                    <div class="teaser">
                        <h4>Sensor Management</h4>
                        <p>Register and organize devices with locations and metadata.</p>
                    </div>
                    <div class="teaser">
                        <h4>Real-time Readings</h4>
                        <p>Stream temperature, humidity, rainfall and soil metrics in one place.</p>
                    </div>
                    <div class="teaser">
                        <h4>Alerts & Reports</h4>
                        <p>Receive warnings, acknowledge events, and generate scheduled reports.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
