@extends('adminlte::auth.auth-page', ['auth_type' => 'login'])

@section('auth_header', __('adminlte::adminlte.verify_message'))

@section('auth_body')

    @if(session('resent'))
        <div class="alert alert-success" role="alert">
            <div>{{ __('adminlte::adminlte.verify_email_sent') }}</div>
            <small class="d-block mt-1">Silakan tunggu 1 menit berikutnya lalu periksa kotak masuk atau folder Spam email Anda.</small>
        </div>
    @endif

    {{ __('adminlte::adminlte.verify_check_your_email') }}
    {{ __('adminlte::adminlte.verify_if_not_recieved') }},

    <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
        @csrf
        <button type="submit" class="btn btn-link p-0 m-0 align-baseline">
            {{ __('adminlte::adminlte.verify_request_another') }}
        </button>.
    </form>

    <div class="mt-3">
        <a href="https://mail.google.com" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-block">
            <i class="fas fa-envelope mr-1"></i>
            Buka Gmail
        </a>
    </div>

@stop

@section('auth_footer')
    @php( $logout_url = View::getSection('logout_url') ?? config('adminlte.logout_url', 'logout') )
    @if (config('adminlte.use_route_url', false))
        @php( $logout_url = $logout_url ? route($logout_url) : '' )
    @else
        @php( $logout_url = $logout_url ? url($logout_url) : '' )
    @endif

    <form method="POST" action="{{ $logout_url }}">
        @if(config('adminlte.logout_method'))
            {{ method_field(config('adminlte.logout_method')) }}
        @endif
        @csrf
        <button type="submit" class="btn btn-outline-danger btn-block">
            <i class="fas fa-sign-out-alt mr-1"></i>
            {{ __('adminlte::adminlte.log_out') }}
        </button>
    </form>
@stop
