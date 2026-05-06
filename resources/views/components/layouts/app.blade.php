<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Statify — {{ config('app.name', 'Statify') }}</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>

<body class="min-vh-100" style="background-color: #0f1117;">
    <div class="d-flex min-vh-100">
        {{-- Sidebar Desktop --}}
        <div class="position-fixed h-100 d-none d-lg-block" style="width: 280px; z-index: 100;">
            {{ $sidebar ?? '' }}
        </div>

        {{-- Sidebar Mobile --}}
        <div class="sidebar-mobile position-fixed h-100 collapse d-lg-none"
            style="width: 280px; z-index: 1045" id="sidebar">
            {{ $sidebar ?? '' }}
        </div>

        {{-- Main Content --}}
        <div class="flex-grow-1 ps-lg-280px">
            {{-- Mobile Navbar --}}
            <nav class="navbar d-lg-none px-3 py-2">
                <button class="navbar-toggler border-0 p-1" type="button"
                    data-bs-toggle="collapse" data-bs-target="#sidebar">
                    <i class="bi bi-list fs-4 text-white"></i>
                </button>
                <span class="fw-bold text-white">Statify</span>
            </nav>

            <main class="container-fluid py-3 px-4">
                {{ $slot }}
            </main>
        </div>
    </div>
    @stack('scripts')
</body>

</html>
