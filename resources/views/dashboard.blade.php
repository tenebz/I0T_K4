<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>AquaSense Water Quality </title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v={{ filemtime(public_path('favicon.svg')) }}">
    <meta name="theme-color" content="#0284C7">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Onest:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v={{ filemtime(public_path('css/dashboard.css')) }}">
    <script id="data-awal" type="application/json">@json($awal)</script>
    <script src="{{ asset('js/dashboard.js') }}?v={{ filemtime(public_path('js/dashboard.js')) }}"></script>
    <script defer src="{{ asset('js/fluid.js') }}?v={{ filemtime(public_path('js/fluid.js')) }}"></script>
    <script defer src="{{ asset('js/vendor/alpine.min.js') }}"></script>
</head>
<body>
{{-- ============ FLUID BACKGROUND (WebGL) ============ --}}
<canvas id="fluid-canvas" class="fluid-canvas" aria-hidden="true"></canvas>
<div class="scrim scrim-intro" aria-hidden="true"></div>
<div class="scrim scrim-dash" aria-hidden="true"></div>

<div x-data="dashboard" x-cloak class="root" :class="{ 'is-entered': entered, 'is-intro-leaving': introLeaving }" x-effect="document.documentElement.classList.toggle('is-dashboard', entered)">

    @include('dashboard.intro')

    @include('dashboard.dialog-input-detected')

    <div class="app" :class="{ 'is-in': entered, 'is-out': dashLeaving }" :inert="!entered" :aria-hidden="(!entered).toString()">
    @include('dashboard.topbar')

    <div class="layout">

        @include('dashboard.sidebar')

        {{-- ============ CONTENT ============ --}}
        <main class="content">

            @include('dashboard.page-head')

            @include('dashboard.views.dashboard')

            @include('dashboard.views.grafik')

            @include('dashboard.views.riwayat')

            @include('dashboard.views.sinkron')

            @include('dashboard.views.evaluasi')
        </main>
    </div>

    @include('dashboard.dock')

    @include('dashboard.settings')
    </div>

    @include('dashboard.toasts')

    @include('dashboard.dialog-detail')

    @include('dashboard.dialog-delete-trial')

    @include('dashboard.dialog-trial-detail')
</div>
</body>
</html>
