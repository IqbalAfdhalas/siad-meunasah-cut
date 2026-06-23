<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 text-gray-900 antialiased">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-12">
        <a href="{{ url('/') }}" class="mb-6 flex items-center gap-2 text-xl font-semibold text-emerald-700">
            <span class="inline-block h-9 w-9 rounded-lg bg-emerald-600"></span>
            {{ config('app.name') }}
        </a>

        <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-sm sm:p-8">
            @yield('content')
        </div>
    </div>
</body>
</html>
