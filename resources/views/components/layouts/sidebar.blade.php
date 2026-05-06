<div class="d-flex flex-column h-100 sidebar">
    {{-- Logo --}}
    <div class="px-4 py-3" style="border-bottom: 1px solid rgba(255,255,255,0.06)">
        <a href="{{ route('home') }}" class="text-decoration-none d-flex align-items-center gap-2">
            <div class="stat-icon bg-primary bg-opacity-25">
                <i class="bi bi-bar-chart-fill text-primary"></i>
            </div>
            <span class="fw-bold fs-5 text-white">Statify</span>
        </a>
    </div>

    {{-- Navigation --}}
    <div class="p-3 flex-grow-1 overflow-auto">
        <ul class="nav flex-column gap-1">
            <li><span class="nav-label">Main</span></li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                    wire:navigate href="{{ route('dashboard') }}">
                    <i class="bi bi-grid-1x2 me-2"></i> Overview
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center" href="#">
                    <i class="bi bi-graph-up-arrow me-2"></i> Analytics
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center" href="#">
                    <i class="bi bi-people me-2"></i> Audience
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center" href="#">
                    <i class="bi bi-cursor me-2"></i> Traffic
                </a>
            </li>

            <li><span class="nav-label">Reports</span></li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center" href="#">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i> Reports
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center" href="#">
                    <i class="bi bi-currency-dollar me-2"></i> Revenue
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center" href="#">
                    <i class="bi bi-funnel me-2"></i> Conversions
                </a>
            </li>

            <li><span class="nav-label">System</span></li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center {{ request()->routeIs('settings.*') ? 'active' : '' }}"
                    wire:navigate href="{{ route('settings.profile') }}">
                    <i class="bi bi-gear me-2"></i> Settings
                </a>
            </li>
        </ul>
    </div>

    {{-- User dropdown --}}
    <div class="p-3" style="border-top: 1px solid rgba(255,255,255,0.06)">
        <div class="dropdown">
            <button class="btn d-flex align-items-center gap-2 w-100 text-start"
                style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); color: #f1f5f9;"
                type="button" data-bs-toggle="dropdown">
                <div class="rounded-circle d-flex align-items-center justify-content-center bg-primary bg-opacity-25"
                    style="width:32px; height:32px; flex-shrink:0">
                    <i class="bi bi-person-fill text-primary small"></i>
                </div>
                <div class="flex-grow-1 text-truncate" style="font-size: 0.85rem">{{ auth()->user()->name }}</div>
                <i class="bi bi-chevron-expand text-secondary small"></i>
            </button>
            <ul class="dropdown-menu w-100 shadow">
                <li>
                    <a class="dropdown-item d-flex align-items-center" href="{{ route('settings.profile') }}">
                        <i class="bi bi-person me-2"></i> Profile
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item d-flex align-items-center text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i> Log Out
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>
