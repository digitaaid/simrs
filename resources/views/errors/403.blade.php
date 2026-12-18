@extends('errors.layout')

@section('code', '403')
@section('title', 'Akses Ditolak')
@section('accent', 'danger')
@section('icon', 'fas fa-ban')
@section('message', ($exception->getMessage() ?: 'Tindakan ini tidak sah.') . ' Anda tidak memiliki izin untuk mengakses halaman atau melakukan tindakan ini.')
