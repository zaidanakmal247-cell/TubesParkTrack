<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title inertia>{{ config('app.name', 'ParkTrack') }}</title>
        <link rel="icon" href="/img/logo/Logo_new_crop.png" type="image/png">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
        <script>
            (function () {
                try {
                    if (localStorage.getItem('parktrack_theme') === 'dark') {
                        document.documentElement.classList.add('dark');
                    }
                } catch (e) {}
            })();
        </script>
        @php
            $pageFile = str_contains($page['component'], '::')
                ? 'Modules/'.str_replace('::', '/resources/js/pages/', $page['component']).'.vue'
                : "resources/js/pages/{$page['component']}.vue";
        @endphp
        @vite(['resources/css/app.css', 'resources/js/app.js', $pageFile])
        @inertiaHead
    </head>
    <body class="font-sans antialiased bg-canvas text-ink">
        @inertia
    </body>
</html>
