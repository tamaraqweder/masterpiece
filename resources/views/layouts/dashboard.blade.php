<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | Smart Queue</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&family=Noto+Sans+Arabic:wght@400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/smart-queue/design-tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/smart-queue/typography.css') }}">
    <link rel="stylesheet" href="{{ asset('css/smart-queue/components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/smart-queue/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/smart-queue/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/smart-queue/utilities.css') }}">
    <link rel="stylesheet" href="{{ asset('css/smart-queue/responsive.css') }}">

    @include('layouts.dashboard.partials.app-compat-styles')
    @include('layouts.dashboard.partials.shell-styles')

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>

    @stack('styles')
</head>

<body class="nx-shell-body">

    <div class="nx-dashboard" id="nxDashboard" data-role="admin">

        @include('layouts.dashboard.sidebars.admin')

        <div class="nx-dashboard__content">

            @include('layouts.dashboard.header')

            <main class="nx-dashboard__main" id="nx-main">
                @yield('content')
            </main>

        </div>
    </div>

    @include('layouts.dashboard.partials.shell-script')

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.6.2/dist/chart.umd.min.js"></script>

    @stack('scripts')

</body>
</html>