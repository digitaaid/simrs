@extends('adminlte::master')
@php
    $clinicTitle = config('adminlte.title') && config('adminlte.title') !== 'App Title'
        ? config('adminlte.title')
        : 'Klinik Kita Sehat';
    $logoPath = file_exists(public_path('kitasehat/logokitasehat-lingkar.png'))
        ? 'kitasehat/logokitasehat-lingkar.png'
        : config('adminlte.logo_img', 'vendor/adminlte/dist/img/AdminLTELogo.png');
@endphp
@section('title', ($title ?? 'Display Rawat Inap') . ' - ' . $clinicTitle)
@section('body')
    <link rel="shortcut icon" href="{{ asset($logoPath) }}" />
    {{ $slot }}
@stop

@section('adminlte_css')
    @stack('css')
@stop

@section('adminlte_js')
    @stack('js')
@stop
