@extends('print.pdf_layout')
@section('title', (!empty($hanyaResepDokter) ? 'Resep Obat Dokter ' : 'Resep Obat Farmasi ') . ($kunjungan->nama ?? ''))

@section('content')
    @include('print.partials.lembar_resep_obat')
    <style>
        @page {
            size: "A4";
            /* Misalnya ukuran A4 */
        }
    </style>
@endsection
