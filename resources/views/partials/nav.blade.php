<div class="topbar">
    <a class="brand-link" href="{{ url('/') }}">
        <div class="brand">
            <div class="brand-mark">SM</div>
            <div>
                <h1>SkyMetrics</h1>
                <p>Live weather intelligence for farms</p>
            </div>
        </div>
    </a>
    <div class="nav">
        <a class="chip" href="{{ route('modules') }}">Modules</a>
        <a class="chip" href="{{ route('dashboard') }}">Dashboard</a>
        <a class="chip" href="{{ route('reports') }}">Reports</a>
        <a class="chip" href="{{ route('sensors') }}">Sensors</a>
        <a class="chip" href="{{ route('activity') }}">Activity</a>
        <a class="button primary" href="/api/sensors" target="_blank" rel="noopener">Open API</a>

        @guest
            <a class="chip" href="{{ route('login') }}">Login</a>
        @else
            <span class="chip">{{ ucfirst(auth()->user()->role ?? 'farmer') }}</span>
            <a class="chip" href="{{ route('profile.edit') }}">Profile</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button class="chip" type="submit">Logout</button>
            </form>
        @endguest
    </div>
</div>