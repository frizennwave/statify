<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Statify — {{ config('app.name', 'Statify') }}</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>

<body style="background-color: #0f1117;">
    <div class="min-vh-100 d-flex align-items-center justify-content-center py-4">
        <div class="w-100">

            {{-- Logo --}}
            <div class="text-center mb-4">
                <a href="{{ url('/') }}" class="text-decoration-none d-inline-flex align-items-center gap-2 justify-content-center">
                    <div class="stat-icon bg-primary bg-opacity-25">
                        <i class="bi bi-bar-chart-fill text-primary"></i>
                    </div>
                    <span class="fw-bold fs-4 text-white">Statify</span>
                </a>
            </div>

            @if (isset($status))
                <div class="alert alert-success mb-3">{{ $status }}</div>
            @endif

            {{ $slot }}

        </div>
    </div>
</body>

</html>
