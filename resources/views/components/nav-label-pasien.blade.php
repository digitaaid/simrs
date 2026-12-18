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
    $gender = $pasienData?->gender ?? $kunjungan?->gender;
    $jenisKelamin = match (strtoupper((string) $gender)) {
        'L' => 'Laki-laki',
        'P' => 'Perempuan',
        default => $gender ?: '-',
    };
    $antrianData = $antrian ?? $kunjungan?->antrian;
    $kunjunganData = $kunjungan ?? $antrian?->kunjungan;
    $dokterDpjp = $kunjunganData?->dokters?->nama ?? $antrianData?->dokters?->nama ?? $antrianData?->namadokter;
    $taskIdLabel = match ((int) ($antrianData?->taskid ?? -1)) {
        0 => ['label' => '0. Belum Checkin', 'class' => 'badge-secondary'],
        1 => ['label' => '1. Tunggu Pendaftaran', 'class' => 'badge-warning'],
        2 => ['label' => '2. Proses Pendaftaran', 'class' => 'badge-primary'],
        3 => ['label' => '3. Tunggu Dokter', 'class' => 'badge-warning'],
        4 => ['label' => '4. Pelayanan Dokter', 'class' => 'badge-primary'],
        5 => ['label' => '5. Tunggu Farmasi', 'class' => 'badge-warning'],
        6 => ['label' => '6. Pelayanan Farmasi', 'class' => 'badge-primary'],
        7 => ['label' => '7. Selesai', 'class' => 'badge-success'],
        99 => ['label' => '99. Batal', 'class' => 'badge-danger'],
        default => null,
    };
    $statusKunjunganBadge = match ((string) ($kunjunganData?->status ?? '')) {
        '1' => ['label' => 'Aktif', 'class' => 'badge-warning'],
        '2' => ['label' => 'Selesai', 'class' => 'badge-success'],
        '99' => ['label' => 'Batal', 'class' => 'badge-danger'],
        '' => $antrianData ? ['label' => 'Belum Kunjungan', 'class' => 'badge-secondary'] : null,
        default => ['label' => (string) $kunjunganData->status, 'class' => 'badge-secondary'],
    };
    $rtrw = [];
    if (filled($pasienData?->rt)) {
        $rtrw[] = 'RT ' . $pasienData?->rt;
    }
    if (filled($pasienData?->rw)) {
        $rtrw[] = 'RW ' . $pasienData?->rw;
    }
    $rtrwStr = implode(' / ', $rtrw);
    $alamatArray = array_filter([
        $pasienData?->alamat,
        $rtrwStr,
    ], fn ($item) => filled($item));
    $alamat = !empty($alamatArray) ? implode(', ', $alamatArray) : null;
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
        <div class="text-sm">
            <span class="font-weight-bold">{{ $norm ?? '-' }}</span>
            <span class="text-muted mx-1">|</span>
            <span>{{ $jenisKelamin }}</span>
        </div>
        <div class="text-xs text-muted mt-1 font-weight-bold">
            {{ $alamat ?: '-' }}
            @if (!empty($wilayah))
                <br>{{ implode(', ', $wilayah) }}
            @endif
        </div>
        <div class="text-xs mt-1 pt-1 border-top">
            <span class="text-muted">DPJP:</span>
            <span class="font-weight-bold">{{ $dokterDpjp ?: '-' }}</span>
        </div>
        @if ($taskIdLabel || $statusKunjunganBadge)
            <div class="text-xs mt-1 pt-1 border-top d-flex flex-wrap align-items-center" style="gap: 4px;">
                @if ($taskIdLabel)
                    <span class="badge {{ $taskIdLabel['class'] }}">TaskID {{ $taskIdLabel['label'] }}</span>
                @elseif (!$antrianData && !$kunjunganData)
                    <span class="badge badge-secondary">Belum Daftar</span>
                @endif
                @if ($statusKunjunganBadge)
                    <span class="badge {{ $statusKunjunganBadge['class'] }}">Kunjungan: {{ $statusKunjunganBadge['label'] }}</span>
                @endif
            </div>
        @endif
    @else
        <div class="text-sm text-muted font-weight-bold">Pasien Belum Dipilih / Didaftarkan</div>
        @if ($taskIdLabel || $statusKunjunganBadge)
            <div class="text-xs mt-1 pt-1 border-top d-flex flex-wrap align-items-center" style="gap: 4px;">
                @if ($taskIdLabel)
                    <span class="badge {{ $taskIdLabel['class'] }}">TaskID {{ $taskIdLabel['label'] }}</span>
                @endif
                @if ($statusKunjunganBadge)
                    <span class="badge {{ $statusKunjunganBadge['class'] }}">Kunjungan: {{ $statusKunjunganBadge['label'] }}</span>
                @endif
            </div>
        @endif
    @endif
</x-adminlte-card>
