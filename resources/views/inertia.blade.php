<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title inertia>{{ config('app.name', 'SIMRS') }}</title>
        @php
            $riltPengaturan = \App\Models\Pengaturan::current();
            $riltVars = $riltPengaturan->riltCssVariables();
            $riltFavicon = asset(\App\Models\Pengaturan::resolveLogoWebPath());
        @endphp
        <link rel="icon" href="{{ $riltFavicon }}">
        <link rel="shortcut icon" href="{{ $riltFavicon }}">
        <link rel="apple-touch-icon" href="{{ $riltFavicon }}">
        @viteReactRefresh
        @vite('resources/js/rilt.tsx')
        <style id="rilt-dynamic-theme">
            :root {
                @foreach ($riltVars as $varName => $varValue)
                    {{ $varName }}: {{ $varValue }};
                @endforeach
            }
        </style>
        @inertiaHead
    </head>
    <body class="bg-slate-50 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">
        @inertia
    </body>
</html>
