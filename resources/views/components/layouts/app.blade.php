<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ ($title ?? '') ? $title.' · ' : '' }}{{ config('app.name', 'Edtech') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="h-full text-slate-900">
        <div class="min-h-screen">
            @include('partials.shell', [
                'active' => $active ?? null,
                'page' => $page ?? null,
            ])

            <main class="mx-auto max-w-6xl px-4 pb-24 pt-6 sm:px-6 lg:px-8">
                {{ $slot }}
            </main>

            @include('partials.bottom-nav', [
                'active' => $active ?? null,
            ])
        </div>
    </body>
</html>

