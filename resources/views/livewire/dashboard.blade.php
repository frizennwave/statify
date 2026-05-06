<x-slot:sidebar>
    <x-layouts.sidebar />
</x-slot:sidebar>

<div class="container-fluid">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-semibold text-white mb-0">Overview</h4>
            <p class="text-secondary small mb-0">Welcome back, {{ auth()->user()->name }}</p>
        </div>
        <div class="d-flex gap-2">
            <div class="dropdown">
                <button class="btn btn-sm dropdown-toggle"
                    style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.08); color: #f1f5f9; font-size: 0.8rem;"
                    type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-calendar3 me-1"></i> This month
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#"><i class="bi bi-calendar-day me-2"></i>Today</a></li>
                    <li><a class="dropdown-item" href="#"><i class="bi bi-calendar-week me-2"></i>This week</a></li>
                    <li><a class="dropdown-item" href="#"><i class="bi bi-calendar-month me-2"></i>This month</a></li>
                    <li><a class="dropdown-item" href="#"><i class="bi bi-calendar3 me-2"></i>This year</a></li>
                </ul>
            </div>
            <button class="btn btn-sm btn-primary" style="font-size: 0.8rem;">
                <i class="bi bi-download me-1"></i> Export
            </button>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="row g-3 mb-4">
        @php
        $stats = [
            ['label' => 'Total Visitors', 'value' => '48.2K', 'change' => '+15.2%', 'up' => true, 'icon' => 'bi-globe', 'color' => 'primary'],
            ['label' => 'Page Views', 'value' => '124.5K', 'change' => '+8.1%', 'up' => true, 'icon' => 'bi-eye', 'color' => 'info'],
            ['label' => 'Revenue', 'value' => '$32.5K', 'change' => '-2.1%', 'up' => false, 'icon' => 'bi-currency-dollar', 'color' => 'success'],
            ['label' => 'Bounce Rate', 'value' => '24.8%', 'change' => '-3.4%', 'up' => true, 'icon' => 'bi-arrow-return-left', 'color' => 'warning'],
        ];
        @endphp

        @foreach($stats as $stat)
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <span class="text-secondary small">{{ $stat['label'] }}</span>
                        <div class="stat-icon bg-{{ $stat['color'] }} bg-opacity-10">
                            <i class="bi {{ $stat['icon'] }} text-{{ $stat['color'] }}"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-white mb-1">{{ $stat['value'] }}</h3>
                    <p class="mb-0 small {{ $stat['up'] ? 'text-success' : 'text-danger' }}">
                        <i class="bi bi-arrow-{{ $stat['up'] ? 'up' : 'down' }} me-1"></i>{{ $stat['change'] }}
                        <span class="text-secondary ms-1">vs last month</span>
                    </p>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Chart + Top Pages --}}
    <div class="row g-3 mb-4">
        {{-- Traffic Chart --}}
        <div class="col-12 col-lg-8">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between py-3 px-4">
                    <h6 class="mb-0 fw-semibold text-white">Traffic Overview</h6>
                    <div class="d-flex gap-3">
                        <span class="small"><span class="d-inline-block rounded-circle bg-primary me-1" style="width:8px;height:8px"></span>Visitors</span>
                        <span class="small text-secondary"><span class="d-inline-block rounded-circle me-1" style="width:8px;height:8px;background:#22d3ee"></span>Page Views</span>
                    </div>
                </div>
                <div class="card-body px-4 pb-4">
                    <canvas id="trafficChart" height="100"></canvas>
                </div>
            </div>
        </div>

        {{-- Top Sources --}}
        <div class="col-12 col-lg-4">
            <div class="card h-100">
                <div class="card-header py-3 px-4">
                    <h6 class="mb-0 fw-semibold text-white">Top Sources</h6>
                </div>
                <div class="card-body px-4">
                    @php
                    $sources = [
                        ['name' => 'Google', 'icon' => 'bi-google', 'pct' => 42, 'color' => 'primary'],
                        ['name' => 'Direct', 'icon' => 'bi-cursor', 'pct' => 28, 'color' => 'info'],
                        ['name' => 'Twitter', 'icon' => 'bi-twitter-x', 'pct' => 16, 'color' => 'warning'],
                        ['name' => 'LinkedIn', 'icon' => 'bi-linkedin', 'pct' => 9, 'color' => 'success'],
                        ['name' => 'Others', 'icon' => 'bi-three-dots', 'pct' => 5, 'color' => 'secondary'],
                    ];
                    @endphp
                    <div class="d-flex flex-column gap-3">
                        @foreach($sources as $src)
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small d-flex align-items-center gap-2">
                                    <i class="bi {{ $src['icon'] }} text-{{ $src['color'] }}"></i>
                                    {{ $src['name'] }}
                                </span>
                                <span class="small text-secondary">{{ $src['pct'] }}%</span>
                            </div>
                            <div class="progress" style="height: 4px; background: rgba(255,255,255,0.06);">
                                <div class="progress-bar bg-{{ $src['color'] }}" style="width: {{ $src['pct'] }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Activity + Quick Actions --}}
    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between py-3 px-4">
                    <h6 class="mb-0 fw-semibold text-white">Recent Events</h6>
                    <button class="btn btn-sm" style="font-size:0.75rem; color:#6366f1;">View All</button>
                </div>
                <div class="card-body p-0">
                    @php
                    $events = [
                        ['icon' => 'bi-person-plus', 'color' => 'primary', 'title' => 'New user registered', 'desc' => 'john.doe@example.com signed up', 'time' => '2 min ago'],
                        ['icon' => 'bi-currency-dollar', 'color' => 'success', 'title' => 'Payment received', 'desc' => '$149 from Acme Corp — Pro Plan', 'time' => '18 min ago'],
                        ['icon' => 'bi-exclamation-triangle', 'color' => 'warning', 'title' => 'High bounce rate detected', 'desc' => '/landing-page exceeded 70% threshold', 'time' => '1 hr ago'],
                        ['icon' => 'bi-arrow-up-right-circle', 'color' => 'info', 'title' => 'Traffic spike', 'desc' => 'Visitors up 340% from referral', 'time' => '3 hr ago'],
                        ['icon' => 'bi-x-circle', 'color' => 'danger', 'title' => 'Subscription cancelled', 'desc' => 'user@startup.io cancelled Basic Plan', 'time' => '5 hr ago'],
                    ];
                    @endphp
                    @foreach($events as $event)
                    <div class="px-4 py-3 d-flex align-items-center gap-3"
                        style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                        <div class="stat-icon bg-{{ $event['color'] }} bg-opacity-10 flex-shrink-0">
                            <i class="bi {{ $event['icon'] }} text-{{ $event['color'] }}"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <span class="small fw-medium text-white">{{ $event['title'] }}</span>
                                <span class="small text-secondary">{{ $event['time'] }}</span>
                            </div>
                            <p class="small text-secondary mb-0">{{ $event['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card">
                <div class="card-header py-3 px-4">
                    <h6 class="mb-0 fw-semibold text-white">Quick Actions</h6>
                </div>
                <div class="card-body d-grid gap-2">
                    @php
                    $actions = [
                        ['icon' => 'bi-file-earmark-bar-graph', 'label' => 'Generate Report'],
                        ['icon' => 'bi-share', 'label' => 'Share Dashboard'],
                        ['icon' => 'bi-bell', 'label' => 'Set Up Alerts'],
                        ['icon' => 'bi-people', 'label' => 'Invite Team'],
                    ];
                    @endphp
                    @foreach($actions as $action)
                    <button class="btn d-flex align-items-center justify-content-between px-3 py-2"
                        style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.07); color: #f1f5f9; font-size: 0.85rem; border-radius: 0.5rem;">
                        <span><i class="bi {{ $action['icon'] }} me-2 text-primary"></i>{{ $action['label'] }}</span>
                        <i class="bi bi-chevron-right text-secondary small"></i>
                    </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('trafficChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [
                {
                    label: 'Visitors',
                    data: [3200, 4100, 3800, 5200, 4800, 6100, 5800, 7200, 6800, 8100, 7600, 9200],
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99,102,241,0.08)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 0,
                    pointHoverRadius: 4,
                },
                {
                    label: 'Page Views',
                    data: [8100, 10200, 9500, 13000, 12000, 15200, 14500, 18000, 17000, 20200, 19000, 23000],
                    borderColor: '#22d3ee',
                    backgroundColor: 'rgba(34,211,238,0.05)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 0,
                    pointHoverRadius: 4,
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1a1d2e',
                    borderColor: 'rgba(255,255,255,0.08)',
                    borderWidth: 1,
                    titleColor: '#f1f5f9',
                    bodyColor: '#94a3b8',
                }
            },
            scales: {
                x: {
                    grid: { color: 'rgba(255,255,255,0.04)' },
                    ticks: { color: '#64748b', font: { size: 11 } }
                },
                y: {
                    grid: { color: 'rgba(255,255,255,0.04)' },
                    ticks: { color: '#64748b', font: { size: 11 } }
                }
            }
        }
    });
</script>
@endpush
