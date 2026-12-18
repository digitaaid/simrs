<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title inertia>{{ config('app.name', 'SIMRS') }}</title>
        @viteReactRefresh
        @vite('resources/js/rilt.tsx')
        @php
            $riltVars = \App\Models\Pengaturan::current()->riltCssVariables();
        @endphp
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
