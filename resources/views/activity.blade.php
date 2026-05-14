<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Activity — SkyMetrics</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.styles')
</head>
<body>
    <div class="wrap">
        @include('partials.nav')

        <div class="center-card">
            <h2>Recent Activity — SkyMetrics</h2>
            <p>Timeline of alerts, acknowledgements, and reports. This view will show live activity from the SkyMetrics API.</p>
        </div>

        <section class="section" style="margin-top:18px">
            <div class="card">
                <h3>Activity stream</h3>
                <div class="activity" style="margin-top:12px">
                    <div class="event">
                        <div class="row"><strong>Example event</strong><time>just now</time></div>
                        <p>Events will appear here once the frontend is connected to the API.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>
</html>