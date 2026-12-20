@extends('adminlte::auth.auth-page', ['auth_type' => 'login'])

@section('adminlte_css_pre')
    <link rel="stylesheet" href="{{ asset('vendor/icheck-bootstrap/icheck-bootstrap.min.css') }}">
@stop

@php($login_url = View::getSection('login_url') ?? config('adminlte.login_url', 'login'))
@php($password_reset_url = View::getSection('password_reset_url') ?? config('adminlte.password_reset_url', 'password/reset'))

@if (config('adminlte.use_route_url', false))
    @php($login_url = $login_url ? route($login_url) : '')
    @php($password_reset_url = $password_reset_url ? route($password_reset_url) : '')
@else
    @php($login_url = $login_url ? url($login_url) : '')
    @php($password_reset_url = $password_reset_url ? url($password_reset_url) : '')
@endif

@section('auth_header', __('adminlte::adminlte.login_message'))

@section('auth_body')
    <form action="{{ $login_url }}" method="post" autocomplete="on">
        @csrf
        <x-honeypot />

        <div class="input-group mb-2">
            <input type="text" name="email" value="{{ old('email') }}"
                class="form-control @error('email') is-invalid @enderror"
                placeholder="Username atau email" autocomplete="username" maxlength="255"
                autocapitalize="none" spellcheck="false" required autofocus>
            <div class="input-group-append"><div class="input-group-text"><span class="fas fa-user"></span></div></div>
            @error('email')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>

        <div class="input-group mb-2">
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                placeholder="{{ __('adminlte::adminlte.password') }}" autocomplete="current-password" maxlength="255" required>
            <div class="input-group-append"><div class="input-group-text"><span class="fas fa-lock"></span></div></div>
            @error('password')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>

        <div class="input-group mb-2">
            <input type="text" name="captcha" class="form-control @error('captcha') is-invalid @enderror"
                placeholder="Captcha" autocomplete="off" maxlength="20" required>
            <div class="input-group-append"><div class="input-group-text"><span class="fas fa-image"></span></div></div>
            @error('captcha')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>
        <div class="captcha mb-2">
            <span>{!! captcha_img() !!}</span>
            <button type="button" class="btn btn-secondary btn-refresh" aria-label="Muat ulang CAPTCHA">
                <i class="fas fa-sync" aria-hidden="true"></i>
            </button>
        </div>

        <div class="row">
            <div class="col-7">
                <div class="icheck-primary" title="{{ __('adminlte::adminlte.remember_me_hint') }}">
                    <input type="checkbox" name="remember" id="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember">{{ __('adminlte::adminlte.remember_me') }}</label>
                </div>
            </div>
            <div class="col-5">
                <button type="submit" class="btn btn-block {{ config('adminlte.classes_auth_btn', 'btn-flat btn-primary') }}">
                    <span class="fas fa-sign-in-alt"></span> {{ __('adminlte::adminlte.sign_in') }}
                </button>
            </div>
        </div>
    </form>
@stop

@section('auth_footer')
    @if ($password_reset_url)
        <p class="my-0"><a href="{{ $password_reset_url }}">{{ __('adminlte::adminlte.i_forgot_my_password') }}</a></p>
    @endif
    @if ($register_url = (View::getSection('register_url') ?? config('adminlte.register_url', 'register')))
        @php($register_url = config('adminlte.use_route_url', false) ? route($register_url) : url($register_url))
        <p class="my-0"><a href="{{ $register_url }}">{{ __('adminlte::adminlte.register_a_new_membership') }}</a></p>
    @endif
@stop
