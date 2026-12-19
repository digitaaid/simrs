@extends('errors.layout')

@section('code', '500')
@section('title', 'Kesalahan Server')
@section('accent', 'danger')
@section('icon', 'fas fa-server')
@section('message', 'Terjadi kesalahan pada server saat memproses permintaan Anda. Silakan coba beberapa saat lagi atau hubungi administrator.')

@section('extra_actions')
    <button type="button" class="btn btn-outline-primary" onclick="window.location.reload();">
        <i class="fas fa-sync-alt mr-1"></i> Muat Ulang
    </button>
@endsection
