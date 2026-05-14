<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sensors — SkyMetrics</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.styles')
</head>
<body>
    <div class="wrap">
        @include('partials.nav')

        <div class="center-card">
            <h2>Sensor Network — SkyMetrics</h2>
            <p>Overview of registered sensors and their latest readings. This page will be wired to the SkyMetrics API to list and manage sensors.</p>
        </div>

        <section class="section" style="margin-top:18px">
            <div class="card">
                <h3>Sensor list</h3>
                <div class="table-wrap" style="margin-top:12px">
                    <table>
                        <thead>
                            <tr>
                                <th>Sensor</th>
                                <th>Type</th>
                                <th>Location</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="sensor-table-body">
                            <tr><td colspan="4" style="color:var(--muted)">No data — connect API to populate this table.</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</body>
</html>