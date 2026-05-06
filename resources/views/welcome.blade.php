<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Statify — Analytics Dashboard</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>

<body class="d-flex flex-column min-vh-100" style="background-color: #0f1117;">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg py-3" style="border-bottom: 1px solid rgba(255,255,255,0.06);">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="{{ url('/') }}">
                <div class="stat-icon bg-primary bg-opacity-25">
                    <i class="bi bi-bar-chart-fill text-primary"></i>
                </div>
                <span class="fw-bold fs-5 text-white">Statify</span>
            </a>
            <div class="d-flex gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-grid me-1"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm"
                        style="border: 1px solid rgba(255,255,255,0.12); color: #f1f5f9;">Sign in</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-primary">Get started</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">

        {{-- Hero --}}
        <div class="container py-5 mt-3 text-center">
            <div class="col-lg-7 mx-auto">
                <span class="badge mb-3 px-3 py-2"
                    style="background: rgba(99,102,241,0.15); color: #a5b4fc; border: 1px solid rgba(99,102,241,0.3); border-radius: 2rem; font-size: 0.8rem;">
                    <i class="bi bi-stars me-1"></i> Analytics made simple
                </span>
                <h1 class="display-5 fw-bold text-white mb-3">
                    Track everything that <span style="color: #6366f1;">matters</span>
                </h1>
                <p class="lead mb-4" style="color: #94a3b8;">
                    Statify gives you real-time insights into your traffic, revenue, and user behavior — all in one beautiful dashboard.
                </p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="{{ route('register') }}" class="btn btn-primary px-4 py-2">
                        <i class="bi bi-rocket me-2"></i>Get Started Free
                    </a>
                    <a href="{{ route('login') }}" class="btn px-4 py-2"
                        style="border: 1px solid rgba(255,255,255,0.12); color: #f1f5f9;">
                        Sign In
                    </a>
                </div>
            </div>
        </div>

        {{-- Features --}}
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-white mb-2">Everything you need</h2>
                <p style="color: #64748b;">Powerful analytics tools built for modern teams.</p>
            </div>
            <div class="row g-4 row-cols-1 row-cols-md-3">
                @php
                $features = [
                    ['icon' => 'bi-graph-up-arrow', 'color' => 'primary', 'title' => 'Real-time Analytics', 'desc' => 'Monitor your traffic and user activity as it happens, with live updates.'],
                    ['icon' => 'bi-shield-check', 'color' => 'success', 'title' => 'Privacy First', 'desc' => 'No cookies, no personal data tracking. Fully GDPR compliant out of the box.'],
                    ['icon' => 'bi-lightning-charge', 'color' => 'warning', 'title' => 'Blazing Fast', 'desc' => 'Lightweight script with zero impact on your site performance.'],
                    ['icon' => 'bi-pie-chart', 'color' => 'info', 'title' => 'Deep Insights', 'desc' => 'Understand your audience with detailed breakdowns by source, device, and location.'],
                    ['icon' => 'bi-bell', 'color' => 'danger', 'title' => 'Smart Alerts', 'desc' => 'Get notified when traffic spikes, goals are met, or anomalies are detected.'],
                    ['icon' => 'bi-people', 'color' => 'primary', 'title' => 'Team Collaboration', 'desc' => 'Invite your team and share dashboards with customizable access levels.'],
                ];
                @endphp
                @foreach($features as $f)
                <div class="col">
                    <div class="card h-100 p-4">
                        <div class="stat-icon bg-{{ $f['color'] }} bg-opacity-10 mb-3">
                            <i class="bi {{ $f['icon'] }} text-{{ $f['color'] }}"></i>
                        </div>
                        <h5 class="fw-semibold text-white mb-2">{{ $f['title'] }}</h5>
                        <p class="mb-0" style="color: #64748b; font-size: 0.9rem;">{{ $f['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- CTA --}}
        <div class="container py-5">
            <div class="card p-5 text-center" style="background: rgba(99,102,241,0.08); border: 1px solid rgba(99,102,241,0.2);">
                <h2 class="fw-bold text-white mb-2">Ready to get started?</h2>
                <p class="mb-4" style="color: #94a3b8;">Join thousands of teams already using Statify.</p>
                <div>
                    <a href="{{ route('register') }}" class="btn btn-primary px-5 py-2">
                        <i class="bi bi-rocket me-2"></i>Start for free
                    </a>
                </div>
            </div>
        </div>

    </main>

    {{-- Footer --}}
    <footer class="py-4" style="border-top: 1px solid rgba(255,255,255,0.06);">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-bar-chart-fill text-primary"></i>
                <span class="fw-semibold text-white small">Statify</span>
            </div>
            <span style="color: #475569; font-size: 0.8rem;">&copy; {{ date('Y') }} Statify. All rights reserved.</span>
        </div>
    </footer>

</body>
</html>
