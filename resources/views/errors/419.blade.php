@extends('errors.layout')

@section('code', '419')
@section('title', 'Sesi Kedaluwarsa')
@section('accent', 'warning')
@section('icon', 'fas fa-hourglass-end')
@section('message', 'Sesi halaman Anda telah kedaluwarsa karena terlalu lama tidak ada aktivitas. Silakan muat ulang halaman dan coba lagi.')

@section('extra_actions')
    <button type="button" class="btn btn-outline-primary" onclick="window.location.reload();">
        <i class="fas fa-sync-alt mr-1"></i> Muat Ulang
    </button>
@endsection
