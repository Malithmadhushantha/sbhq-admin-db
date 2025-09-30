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

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Page-specific styles -->
        @stack('styles')
    </head>
    <body class="bg-light" x-data="sbhqApp()">
        <div id="app">
            <!-- Fixed Header -->
            @include('layouts.header')

            <!-- Fixed Sidebar -->
            @include('layouts.sidebar')

            <!-- Mobile Overlay -->
            <div class="mobile-overlay d-md-none"
                 :class="sidebarOpen ? 'show' : ''"
                 @click="sidebarOpen = false"></div>

            <!-- Main Content Area -->
            <main class="main-content" :class="sidebarOpen ? '' : 'sidebar-collapsed'">
                <!-- Page Heading -->
                @isset($header)
                    <div class="content-header">
                        {{ $header }}
                    </div>
                @endisset

                <!-- Page Content -->
                <div class="content-body">
                    {{ $slot }}
                </div>
            </main>

            <!-- Fixed Footer -->
            @include('layouts.footer')
        </div>
        @stack('scripts')
    </body>
</html>
