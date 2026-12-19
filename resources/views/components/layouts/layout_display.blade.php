@extends('adminlte::master')
@php
    $klinik = \App\Models\Pengaturan::current();
    $clinicTitle = $klinik->namaSingkat();
    $logoPath = \App\Models\Pengaturan::resolveLogoWebPath();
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
