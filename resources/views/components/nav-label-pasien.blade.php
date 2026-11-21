@props([
    'pasien' => null,
    'antrian' => null,
    'kunjungan' => null,
])

@php
    $pasienData = $pasien ?? $kunjungan?->pasien ?? $antrian?->pasien;
    $nama = $pasienData?->nama ?? $kunjungan?->nama ?? $antrian?->nama;
    $tglLahir = $pasienData?->tgl_lahir ?? $kunjungan?->tgl_lahir;
    $norm = $pasienData?->norm ?? $kunjungan?->norm ?? $antrian?->norm;
    $alamat = $pasienData?->alamat;
    $wilayah = array_filter([
        $pasienData?->desa_id,
        $pasienData?->kecamatan_id,
        $pasienData?->kabupaten_id,
        $pasienData?->provinsi_id,
    ], fn ($item) => filled($item));
@endphp

<x-adminlte-card theme="primary" theme-mode="outline" class="mb-2" body-class="p-2">
    @if ($nama || $norm)
        <div class="font-weight-bold text-uppercase">{{ $nama ?? '-' }}</div>
        <div class="text-sm">
            @if ($tglLahir)
                {{ \Carbon\Carbon::parse($tglLahir)->locale('id')->translatedFormat('j F Y') }}
                ({{ \Carbon\Carbon::parse($tglLahir)->age }} th)
            @else
                -
            @endif
        </div>
        <div class="text-sm font-weight-bold">{{ $norm ?? '-' }}</div>
        <div class="text-xs text-muted mt-1 font-weight-bold">
            {{ $alamat ?: '-' }}
            @if (!empty($wilayah))
                <br>{{ implode(', ', $wilayah) }}
            @endif
        </div>
    @else
        <div class="text-sm text-muted font-weight-bold">Pasien Belum Dipilih / Didaftarkan</div>
    @endif
</x-adminlte-card>
