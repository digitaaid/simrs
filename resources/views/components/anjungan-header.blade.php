@php
    $clinicTitle = config('adminlte.title') && config('adminlte.title') !== 'App Title'
        ? config('adminlte.title')
        : 'Klinik Kita Sehat';
    $logoPath = file_exists(public_path('kitasehat/logokitasehat-lingkar.png'))
        ? 'kitasehat/logokitasehat-lingkar.png'
        : config('adminlte.logo_img', 'vendor/adminlte/dist/img/AdminLTELogo.png');
@endphp
<header class="anjungan-header-card">
    <div class="row align-items-center">
        <div class="col-md-7 d-flex align-items-center" style="gap: 16px;">
            <div class="anjungan-logo-wrap">
                <img src="{{ asset($logoPath) }}" alt="Logo {{ $clinicTitle }}">
            </div>
            <div>
                <h2 class="mb-0 font-weight-bold" style="letter-spacing: 0.4px;">ANJUNGAN ANTRIAN MANDIRI</h2>
                <div style="font-size: 1rem; opacity: 0.94;">
                    {{ $clinicTitle }} &bull; Layanan Pendaftaran Terpadu
                </div>
            </div>
        </div>
        <div class="col-md-5 d-flex justify-content-md-end">
            <div class="anjungan-clock-box">
                <div class="anjungan-clock-time" id="anjungan-clock-time">--:--:-- WIB</div>
                <div class="anjungan-clock-date" id="anjungan-clock-date">
                    {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                </div>
            </div>
        </div>
    </div>
</header>
