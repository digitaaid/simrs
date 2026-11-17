@extends('errors.layout')

@section('code', '401')
@section('title', 'Tidak Terotorisasi')
@section('accent', 'warning')
@section('icon', 'fas fa-user-lock')
@section('message', 'Anda belum login atau kredensial Anda tidak valid untuk mengakses halaman ini.')

@section('extra_actions')
    <a href="{{ url(config('adminlte.login_url', 'login')) }}" class="btn btn-outline-primary">
        <i class="fas fa-sign-in-alt mr-1"></i> Login
    </a>
@endsection
