<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') - @yield('title') | {{ config('app.name', 'SIMRS') }}</title>

    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700">

    <style>
        body.error-page-wrapper {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%);
            font-family: 'Source Sans Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            padding: 1.5rem;
        }
        .error-card {
            width: 100%;
            max-width: 520px;
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            background: #ffffff;
        }
        .error-card-top {
            height: 6px;
        }
        .error-icon-circle {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 2.25rem;
            margin-bottom: 1rem;
        }
        .error-code {
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1;
            letter-spacing: -0.02em;
            margin-bottom: 0.5rem;
        }
        .error-title {
            font-size: 1.35rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }
        .error-message {
            color: #64748b;
            font-size: 0.98rem;
            line-height: 1.5;
            margin-bottom: 1.75rem;
        }
        .error-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.65rem;
            justify-content: center;
        }
        .error-actions .btn {
            border-radius: 0.5rem;
            padding: 0.55rem 1.15rem;
            font-weight: 600;
        }
        .error-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            color: #475569;
            font-weight: 600;
            font-size: 1rem;
        }
        .error-brand img {
            height: 32px;
            width: auto;
        }
    </style>
</head>
<body class="error-page-wrapper">
    @php
        $accent = trim($__env->yieldContent('accent', 'primary'));
        $bgSoftMap = [
            'danger' => 'rgba(220, 53, 69, 0.12)',
            'warning' => 'rgba(255, 193, 7, 0.16)',
            'info' => 'rgba(23, 162, 184, 0.12)',
            'secondary' => 'rgba(108, 117, 125, 0.12)',
            'primary' => 'rgba(0, 123, 255, 0.12)',
        ];
        $iconBg = $bgSoftMap[$accent] ?? $bgSoftMap['primary'];

        $isAuthenticated = false;
        $logoutUrl = url(config('adminlte.logout_url', 'logout'));
        try {
            $isAuthenticated = auth()->check();
            if (config('adminlte.use_route_url', false) && config('adminlte.logout_url')) {
                $logoutUrl = route(config('adminlte.logout_url'));
            }
        } catch (\Throwable $e) {
            $isAuthenticated = false;
        }

        $homeUrl = url('/');
        try {
            $dash = config('adminlte.dashboard_url', 'home');
            $homeUrl = config('adminlte.use_route_url', false) && $dash ? route($dash) : ($dash ? url($dash) : url('/'));
        } catch (\Throwable $e) {
            $homeUrl = url('/');
        }
    @endphp

    <div class="error-card">
        <div class="error-card-top bg-{{ $accent }}"></div>
        <div class="card-body p-4 p-md-5 text-center">
            <div class="error-brand">
                @if (config('adminlte.logo_img'))
                    <img src="{{ asset(config('adminlte.logo_img')) }}" alt="{{ config('adminlte.logo_img_alt', 'Logo') }}">
                @endif
                <span>{!! strip_tags(config('adminlte.logo', config('app.name', 'SIMRS'))) !!}</span>
            </div>

            <div class="error-icon-circle text-{{ $accent }}" style="background-color: {{ $iconBg }};">
                <i class="@yield('icon', 'fas fa-exclamation-triangle')"></i>
            </div>

            <div class="error-code text-{{ $accent }}">@yield('code')</div>
            <h1 class="error-title">@yield('title')</h1>
            <p class="error-message">@yield('message')</p>

            <div class="error-actions">
                <button type="button" class="btn btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href = '{{ $homeUrl }}'; }">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </button>

                <a href="{{ $homeUrl }}" class="btn btn-primary">
                    <i class="fas fa-home mr-1"></i> Beranda
                </a>

                @yield('extra_actions')

                @if ($isAuthenticated)
                    <form method="POST" action="{{ $logoutUrl }}" class="d-inline">
                        @if (config('adminlte.logout_method'))
                            {{ method_field(config('adminlte.logout_method')) }}
                        @endif
                        @csrf
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="fas fa-sign-out-alt mr-1"></i> Logout
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
