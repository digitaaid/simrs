<div class="row">
    @php
        $user = auth()->user();
        $canRajal = $user?->hasAnyPermission(['rajal-pendaftaran']) ?? false;
        $canRanap = $user?->hasAnyPermission(['ranap-pendaftaran']) ?? false;
        $canIgd = $user?->hasAnyPermission(['igd-pendaftaran']) ?? false;
    @endphp

    <div class="col-lg-3 col-6">
        <x-adminlte-small-box
            title="{{ number_format($summary['today_rajal']) }}"
            text="Rawat Jalan Hari Ini (30 Hr: {{ number_format($summary['30_rajal']) }})"
            icon="fas fa-clinic-medical"
            theme="primary"
            :url="$canRajal ? route('pendaftaran.rajal.index') : null"
            :url-text="$canRajal ? 'Lihat Pendaftaran Rajal' : null"
        />
    </div>

    <div class="col-lg-3 col-6">
        <x-adminlte-small-box
            title="{{ number_format($summary['ranap_aktif']) }}"
            text="Rawat Inap Aktif • Bed Kosong: {{ number_format($summary['bed_kosong']) }}/{{ number_format($summary['bed_total']) }}"
            icon="fas fa-procedures"
            theme="success"
            :url="$canRanap ? route('pendaftaran.ranap') : null"
            :url-text="$canRanap ? 'Lihat Pasien Ranap' : null"
        />
    </div>

    <div class="col-lg-3 col-6">
        <x-adminlte-small-box
            title="{{ number_format($summary['today_igd']) }}"
            text="IGD Hari Ini (Aktif: {{ number_format($summary['igd_aktif']) }} • 30 Hr: {{ number_format($summary['30_igd']) }})"
            icon="fas fa-ambulance"
            theme="danger"
            :url="$canIgd ? route('pendaftaran.igd') : null"
            :url-text="$canIgd ? 'Lihat Pasien IGD' : null"
        />
    </div>

    <div class="col-lg-3 col-6">
        <x-adminlte-small-box
            title="{{ number_format($summary['today_total']) }}"
            text="Total Kunjungan Hari Ini (30 Hr: {{ number_format($summary['30_total']) }})"
            icon="fas fa-chart-line"
            theme="info"
        />
    </div>
</div>
