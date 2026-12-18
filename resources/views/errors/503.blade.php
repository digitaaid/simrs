@extends('errors.layout')

@section('code', '503')
@section('title', 'Layanan Tidak Tersedia')
@section('accent', 'secondary')
@section('icon', 'fas fa-tools')
@section('message', 'Sistem sedang dalam pemeliharaan atau mengalami beban tinggi. Silakan coba kembali beberapa saat lagi.')

@section('extra_actions')
    <button type="button" class="btn btn-outline-primary" onclick="window.location.reload();">
        <i class="fas fa-sync-alt mr-1"></i> Muat Ulang
    </button>
@endsection
