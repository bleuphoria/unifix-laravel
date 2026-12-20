<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — UniFix</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/theme.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div class="app-wrapper">
        @include('partials.sidebar')

        <div class="app-main">
            @include('partials.topbar')

            <main class="page-container">
                @include('partials.flash')
                @yield('content')
            </main>

            <footer class="mt-auto py-3 px-4 border-top bg-white text-muted small d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span>UniFix — University Facility Issue Reporting System</span>
                <span class="font-mono">Laravel {{ app()->version() }}</span>
            </footer>
        </div>
    </div>

    @include('partials.lightbox')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
