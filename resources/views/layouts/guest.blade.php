<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SBHQ Admin Database') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="min-vh-100 d-flex align-items-center">
            <div class="container">
                <div class="row justify-content-center mb-4">
                    <div class="col-auto">
                        <a href="/" class="text-decoration-none">
                            <h2 class="text-primary mb-0">🏛️ SBHQ</h2>
                            <small class="text-muted d-block text-center">Admin Database</small>
                        </a>
                    </div>
                </div>
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
