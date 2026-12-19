@extends('adminlte::master')
@php
    $klinik = \App\Models\Pengaturan::current();
    $clinicTitle = $klinik->namaSingkat();
    $logoPath = \App\Models\Pengaturan::resolveLogoWebPath();
    $theme = $klinik->anjunganTheme();
@endphp
@section('title', 'Display Antrian - ' . $clinicTitle)
@section('meta_tags')
    <meta http-equiv="refresh" content="180">
@endsection
@section('body')
    <link rel="shortcut icon" href="{{ asset($logoPath) }}" />

    <div class="display-wrapper">
        {{-- Top Header --}}
        <header class="display-header">
            <div class="header-brand">
                <img src="{{ asset($logoPath) }}" alt="Logo {{ $clinicTitle }}" class="brand-logo">
                <div>
                    <h1 class="brand-title">{{ strtoupper($clinicTitle) }}</h1>
                    <p class="brand-subtitle">Layanan Kesehatan Terpadu &bull; Antrian Pendaftaran &amp; Poliklinik</p>
                </div>
            </div>

            <div class="header-stats d-none d-xl-flex">
                <div class="stat-pill">
                    <span class="stat-label">Total Antrian</span>
                    <span class="stat-value" id="stat-total">0</span>
                </div>
                <div class="stat-pill">
                    <span class="stat-label">Selesai</span>
                    <span class="stat-value" id="stat-selesai">0</span>
                </div>
                <div class="stat-pill connection-pill" id="connection-pill">
                    <span class="status-dot" id="status-dot"></span>
                    <span id="connection-text">Menghubungkan...</span>
                </div>
            </div>

            <div class="header-right">
                <div class="header-controls">
                    <button type="button" id="btn-sound" class="btn btn-sm btn-sound-off" title="Aktifkan/Matikan Suara Panggilan">
                        <i class="fas fa-volume-mute mr-1" id="sound-icon"></i>
                        <span id="sound-label">Aktifkan Suara</span>
                    </button>
                    <button type="button" id="btn-fullscreen" class="btn btn-sm btn-glass" title="Layar Penuh (Fullscreen)">
                        <i class="fas fa-expand" id="fullscreen-icon"></i>
                    </button>
                </div>
                <div class="clock-box">
                    <div class="clock-time" id="clock-time">--:--:--</div>
                    <div class="clock-date" id="clock-date">Memuat tanggal...</div>
                </div>
            </div>
        </header>

        {{-- Audio Permission Notice (auto-hides once unlocked) --}}
        <div class="audio-banner" id="audio-banner">
            <i class="fas fa-bell mr-2"></i>
            <span>Klik di mana saja atau tekan tombol <strong>Aktifkan Suara</strong> di pojok kanan atas agar suara panggilan antrian terdengar.</span>
        </div>

        {{-- Main Content --}}
        <main class="display-main">
            <div class="row g-3 h-100">
                {{-- Kolom 1: Pendaftaran --}}
                <div class="col-xl-3 col-lg-6 col-md-6 mb-3 mb-xl-0 d-flex flex-column">
                    <div class="queue-card queue-card-pendaftaran flex-shrink-0 mb-3" id="card-pendaftaran">
                        <div class="queue-card-header bg-pendaftaran">
                            <div class="d-flex align-items-center justify-content-between">
                                <span><i class="fas fa-concierge-bell mr-2"></i>LOKET PENDAFTARAN</span>
                                <span class="badge badge-light text-primary badge-calling" id="badge-pendaftaran">SEDANG DIPANGGIL</span>
                            </div>
                        </div>
                        <div class="queue-card-body">
                            <div class="queue-number-label">NOMOR ANTRIAN</div>
                            <div class="queue-number text-pendaftaran" id="pendaftaran-display">-</div>
                            <div class="queue-meta" id="pendaftaran-meta">
                                <span class="meta-item"><i class="fas fa-ticket-alt mr-1"></i>Kode: <strong id="pendaftaran-kode">-</strong></span>
                                <span class="meta-item"><i class="fas fa-clinic-medical mr-1"></i><span id="pendaftaran-poli">-</span></span>
                            </div>
                        </div>
                    </div>

                    <div class="next-card flex-grow-1 d-flex flex-column">
                        <div class="next-card-header">
                            <span><i class="fas fa-list-ol mr-2 text-primary"></i>Antrian Pendaftaran</span>
                            <span class="badge badge-primary badge-pill" id="pendaftaran-waiting-count">0 Menunggu</span>
                        </div>
                        <div class="next-card-body flex-grow-1">
                            <table class="table table-sm table-hover mb-0 queue-table">
                                <thead>
                                    <tr>
                                        <th>No. Antrian</th>
                                        <th class="text-right">Kode Booking</th>
                                    </tr>
                                </thead>
                                <tbody id="tablependaftaran">
                                    <tr>
                                        <td colspan="2" class="text-center text-muted py-4">Memuat data antrian...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Kolom 2: Poliklinik / Dokter --}}
                <div class="col-xl-3 col-lg-6 col-md-6 mb-3 mb-xl-0 d-flex flex-column">
                    <div class="queue-card queue-card-poli flex-shrink-0 mb-3" id="card-poliklinik">
                        <div class="queue-card-header bg-poli">
                            <div class="d-flex align-items-center justify-content-between">
                                <span><i class="fas fa-stethoscope mr-2"></i>POLIKLINIK / DOKTER</span>
                                <span class="badge badge-light text-success badge-calling" id="badge-poliklinik">SEDANG DIPANGGIL</span>
                            </div>
                        </div>
                        <div class="queue-card-body">
                            <div class="queue-number-label">NOMOR ANTRIAN</div>
                            <div class="queue-number text-poli" id="poliklinik-display">-</div>
                            <div class="queue-meta" id="poliklinik-meta">
                                <span class="meta-item"><i class="fas fa-user mr-1"></i><strong id="polikliniknama">-</strong></span>
                                <span class="meta-item"><i class="fas fa-clinic-medical mr-1"></i><span id="poliklinikpoli">-</span></span>
                            </div>
                        </div>
                    </div>

                    <div class="next-card flex-grow-1 d-flex flex-column">
                        <div class="next-card-header">
                            <span><i class="fas fa-list-ol mr-2 text-success"></i>Antrian Poliklinik</span>
                            <span class="badge badge-ks-green badge-pill" id="poliklinik-waiting-count">0 Menunggu</span>
                        </div>
                        <div class="next-card-body flex-grow-1">
                            <table class="table table-sm table-hover mb-0 queue-table">
                                <thead>
                                    <tr>
                                        <th>No. Antrian</th>
                                        <th>Pasien</th>
                                        <th class="text-right">Poli</th>
                                    </tr>
                                </thead>
                                <tbody id="tabledokter">
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">Memuat data antrian...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Kolom 3: Media & Informasi Klinik --}}
                <div class="col-xl-6 col-lg-12 d-flex flex-column">
                    <div class="row flex-grow-1">
                        {{-- Video Edukasi --}}
                        <div class="col-md-12 mb-3">
                            <div class="media-card">
                                <div class="media-card-header">
                                    <span><i class="fas fa-play-circle mr-2 text-primary"></i>Informasi &amp; Edukasi Kesehatan</span>
                                    <span class="text-muted small">{{ $clinicTitle }}</span>
                                </div>
                                <div class="embed-responsive embed-responsive-16by9 media-video-wrap">
                                    <video class="embed-responsive-item" autoplay muted loop playsinline controls>
                                        <source src="{{ asset('bpjs/Video Sosialisasi Program Rehab 30sec.mp4') }}" type="video/mp4">
                                    </video>
                                </div>
                            </div>
                        </div>

                        {{-- Carousel & Kontak Layanan --}}
                        <div class="col-md-7 mb-3 mb-md-0">
                            <div class="media-card h-100">
                                <div id="klinikCarousel" class="carousel slide h-100" data-ride="carousel" data-interval="5000">
                                    <ol class="carousel-indicators">
                                        <li data-target="#klinikCarousel" data-slide-to="0" class="active"></li>
                                        <li data-target="#klinikCarousel" data-slide-to="1"></li>
                                        <li data-target="#klinikCarousel" data-slide-to="2"></li>
                                        <li data-target="#klinikCarousel" data-slide-to="3"></li>
                                    </ol>
                                    @php
                                        $displayImg = \App\Models\Pengaturan::resolveImageUrl(\App\Models\Pengaturan::current()->anjungan_img_info, 'img/image-placeholder.jpg');
                                    @endphp
                                    <div class="carousel-inner h-100">
                                        <div class="carousel-item active h-100">
                                            <img class="d-block w-100 carousel-img" src="{{ $displayImg }}" alt="{{ $clinicTitle }}">
                                            <div class="carousel-caption-bar">
                                                <strong>{{ $clinicTitle }}</strong>
                                                <span>Pelayanan kesehatan ramah, cepat, dan terpercaya</span>
                                            </div>
                                        </div>
                                        <div class="carousel-item h-100">
                                            <img class="d-block w-100 carousel-img" src="{{ $displayImg }}" alt="Pendaftaran">
                                            <div class="carousel-caption-bar">
                                                <strong>Pendaftaran Mudah &amp; Tertib</strong>
                                                <span>Tersedia anjungan antrian mandiri &amp; Mobile JKN</span>
                                            </div>
                                        </div>
                                        <div class="carousel-item h-100">
                                            <img class="d-block w-100 carousel-img" src="{{ asset('bpjs/wajibmjkn.jpg') }}" alt="Mobile JKN">
                                            <div class="carousel-caption-bar">
                                                <strong>Peserta BPJS Kesehatan</strong>
                                                <span>Gunakan aplikasi Mobile JKN untuk antrian online</span>
                                            </div>
                                        </div>
                                        <div class="carousel-item h-100">
                                            <img class="d-block w-100 carousel-img" src="{{ $displayImg }}" alt="Ruang Dokter">
                                            <div class="carousel-caption-bar">
                                                <strong>Fasilitas Nyaman &amp; Bersih</strong>
                                                <span>Mengutamakan kenyamanan dan keselamatan pasien</span>
                                            </div>
                                        </div>
                                    </div>
                                    <a class="carousel-control-prev" href="#klinikCarousel" role="button" data-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="sr-only">Sebelumnya</span>
                                    </a>
                                    <a class="carousel-control-next" href="#klinikCarousel" role="button" data-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="sr-only">Berikutnya</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Info Panduan Singkat --}}
                        <div class="col-md-5">
                            <div class="info-card h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <h6 class="info-card-title">
                                        <i class="fas fa-info-circle mr-2 text-success"></i>Informasi Layanan
                                    </h6>
                                    <ul class="info-list">
                                        <li>
                                            <i class="fas fa-concierge-bell text-primary"></i>
                                            <div>
                                                <small>Loket Pendaftaran</small>
                                                <strong>Siapkan KTP / Kartu BPJS</strong>
                                            </div>
                                        </li>
                                        <li>
                                            <i class="fas fa-mobile-alt text-success"></i>
                                            <div>
                                                <small>Peserta BPJS Kesehatan</small>
                                                <strong>Gunakan Aplikasi Mobile JKN</strong>
                                            </div>
                                        </li>
                                        <li>
                                            <i class="fas fa-stethoscope text-info"></i>
                                            <div>
                                                <small>Pelayanan Poliklinik</small>
                                                <strong>Sesuai Jadwal Dokter</strong>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                                <div class="info-tip">
                                    <i class="fas fa-volume-up mr-1"></i>
                                    Mohon menunggu dengan tertib hingga nomor antrian Anda dipanggil.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        {{-- Bottom Running Text --}}
        <footer class="display-footer">
            <div class="ticker-label">
                <i class="fas fa-bullhorn mr-2"></i>INFO KLINIK
            </div>
            <div class="ticker-wrap">
                <div class="ticker-move">
                    <span>Selamat Datang di {{ $clinicTitle }}.</span>
                    <span>&bull;</span>
                    <span>Harap perhatikan nomor antrian Anda pada layar monitor dan dengarkan panggilan suara.</span>
                    <span>&bull;</span>
                    <span>Peserta BPJS Kesehatan dapat melakukan pendaftaran antrian melalui aplikasi Mobile JKN.</span>
                    <span>&bull;</span>
                    <span>Terima kasih atas kesabaran Anda, semoga lekas sembuh.</span>
                </div>
            </div>
        </footer>
    </div>

    {{-- Audio Elements --}}
    <audio id="suarabel" preload="auto" src="{{ asset('rekaman/Airport_Bell.mp3') }}"></audio>
    <audio id="panggilannomorantrian" preload="auto" src="{{ asset('rekaman/panggilannomorantrian.mp3') }}"></audio>
    <audio id="diloketpendaftaran" preload="auto" src="{{ asset('rekaman/diloketpendaftaran.mp3') }}"></audio>
    <audio id="dipoliklinik" preload="auto" src="{{ asset('rekaman/dipoliklinik.mp3') }}"></audio>
    <audio id="difarmasi" preload="auto" src="{{ asset('rekaman/difarmasi.mp3') }}"></audio>
    <audio id="belas" preload="auto" src="{{ asset('rekaman/belas.mp3') }}"></audio>
    <audio id="puluh" preload="auto" src="{{ asset('rekaman/puluh.mp3') }}"></audio>
    <audio id="seratus" preload="auto" src="{{ asset('rekaman/seratus.wav') }}"></audio>
    <audio id="ratus" preload="auto" src="{{ asset('rekaman/ratus.wav') }}"></audio>
    <audio id="sepuluh" preload="auto" src="{{ asset('rekaman/sepuluh.mp3') }}"></audio>
    <audio id="sebelas" preload="auto" src="{{ asset('rekaman/sebelas.mp3') }}"></audio>
    <audio id="nomor-player" preload="auto" src=""></audio>
@stop

@section('adminlte_css')
    <style>
        :root {
            --ks-green-dark: {{ $theme['primary_dark'] }};
            --ks-green: {{ $theme['primary'] }};
            --ks-teal: {{ $theme['mid'] }};
            --ks-blue: {{ $theme['accent'] }};
            --ks-blue-dark: {{ $theme['accent_dark'] }};
            --ks-bg: {{ $theme['bg_start'] }};
            --ks-bg-end: {{ $theme['bg_end'] }};
            --ks-border: {{ $theme['border'] }};
            --ks-border-accent: {{ $theme['border_accent'] }};
            --ks-shadow-rgb: {{ $theme['shadow_rgb'] }};
            --ks-accent-shadow-rgb: {{ $theme['accent_shadow_rgb'] }};
            --pendaftaran-color: {{ $theme['accent'] }};
            --pendaftaran-soft: {{ $theme['accent_soft'] }};
            --poli-color: {{ $theme['primary'] }};
            --poli-soft: {{ $theme['soft'] }};
        }

        html, body {
            height: 100%;
            margin: 0;
            background-color: var(--ks-bg);
            font-family: 'Source Sans Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            overflow-x: hidden;
        }

        .display-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: linear-gradient(180deg, var(--ks-bg) 0%, #f8fafc 50%, var(--ks-bg-end) 100%);
        }

        /* Header */
        .display-header {
            background: linear-gradient(135deg, var(--ks-green-dark) 0%, var(--ks-teal) 45%, var(--ks-blue) 100%);
            color: #ffffff;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            box-shadow: 0 4px 14px rgba(var(--ks-shadow-rgb), 0.25);
            flex-wrap: wrap;
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-logo {
            height: 54px;
            width: auto;
            background: #ffffff;
            border-radius: 10px;
            padding: 4px 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

        .brand-title {
            font-size: 1.55rem;
            font-weight: 800;
            margin: 0;
            letter-spacing: 0.5px;
            line-height: 1.1;
        }

        .brand-subtitle {
            margin: 2px 0 0;
            font-size: 0.85rem;
            opacity: 0.92;
        }

        .header-stats {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .stat-pill {
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.26);
            border-radius: 10px;
            padding: 6px 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
        }

        .stat-label {
            opacity: 0.88;
        }

        .stat-value {
            font-weight: 800;
            font-size: 1.05rem;
            font-variant-numeric: tabular-nums;
        }

        .status-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #9ca3af;
            display: inline-block;
        }

        .status-dot.online {
            background: #4ade80;
            box-shadow: 0 0 8px #4ade80;
        }

        .status-dot.offline {
            background: #ef4444;
            box-shadow: 0 0 8px #ef4444;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .header-controls {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-glass {
            background: rgba(255, 255, 255, 0.18);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 8px;
            padding: 6px 10px;
        }

        .btn-glass:hover {
            background: rgba(255, 255, 255, 0.3);
            color: #fff;
        }

        .btn-sound-off {
            background: #f59e0b;
            color: #1f2937;
            font-weight: 700;
            border: none;
            border-radius: 8px;
            padding: 6px 12px;
        }

        .btn-sound-on {
            background: #ffffff;
            color: var(--ks-green-dark);
            font-weight: 700;
            border: none;
            border-radius: 8px;
            padding: 6px 12px;
        }

        .clock-box {
            text-align: right;
            line-height: 1.2;
            min-width: 155px;
        }

        .clock-time {
            font-size: 1.5rem;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
            letter-spacing: 0.5px;
        }

        .clock-date {
            font-size: 0.78rem;
            opacity: 0.92;
        }

        /* Audio Banner */
        .audio-banner {
            background: var(--pendaftaran-soft);
            color: var(--ks-blue-dark);
            border-bottom: 1px solid var(--ks-border-accent);
            padding: 6px 20px;
            font-size: 0.85rem;
            text-align: center;
            cursor: pointer;
        }

        /* Main Area */
        .display-main {
            flex: 1 1 auto;
            padding: 16px 20px;
        }

        /* Queue Hero Cards */
        .queue-card {
            background: #ffffff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(var(--ks-accent-shadow-rgb), 0.08);
            border: 2px solid #e2e8f0;
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .queue-card.is-calling {
            animation: pulseCall 1.1s ease-in-out 5;
        }

        .queue-card-pendaftaran.is-calling {
            border-color: var(--pendaftaran-color);
            box-shadow: 0 0 28px rgba(var(--ks-accent-shadow-rgb), 0.35);
        }

        .queue-card-poli.is-calling {
            border-color: var(--poli-color);
            box-shadow: 0 0 28px rgba(var(--ks-shadow-rgb), 0.35);
        }

        @keyframes pulseCall {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }

        .queue-card-header {
            padding: 10px 16px;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 0.4px;
        }

        .bg-pendaftaran {
            background: linear-gradient(135deg, var(--ks-blue-dark), var(--ks-blue));
        }

        .bg-poli {
            background: linear-gradient(135deg, var(--ks-green-dark), var(--ks-green));
        }

        .text-pendaftaran {
            color: var(--pendaftaran-color);
        }

        .text-poli {
            color: var(--poli-color);
        }

        .badge-ks-green {
            background-color: var(--poli-color);
            color: #ffffff;
        }

        .badge-calling {
            font-size: 0.68rem;
            font-weight: 800;
            padding: 4px 8px;
            border-radius: 6px;
            display: none;
        }

        .queue-card.is-calling .badge-calling {
            display: inline-block;
        }

        .queue-card-body {
            padding: 16px 14px 14px;
            text-align: center;
            background: #ffffff;
        }

        .queue-number-label {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #64748b;
            margin-bottom: 2px;
        }

        .queue-number {
            font-size: clamp(3.2rem, 4.4vw, 4.8rem);
            font-weight: 900;
            line-height: 1.05;
            font-variant-numeric: tabular-nums;
            margin: 4px 0 8px;
        }

        .queue-meta {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 6px 12px;
            font-size: 0.85rem;
            color: #475569;
            padding-top: 8px;
            border-top: 1px dashed #cbd5e1;
        }

        .meta-item {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
        }

        /* Next Queue List Card */
        .next-card {
            background: #ffffff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(2, 132, 199, 0.06);
            border: 1px solid #e2e8f0;
        }

        .next-card-header {
            padding: 10px 14px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 700;
            font-size: 0.92rem;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .next-card-body {
            padding: 0;
            overflow-y: auto;
        }

        .queue-table thead th {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #64748b;
            background: #f8fafc;
            border-top: none;
            padding: 8px 12px;
        }

        .queue-table tbody td {
            padding: 9px 12px;
            vertical-align: middle;
            font-size: 0.92rem;
            border-color: #f1f5f9;
        }

        .queue-badge {
            display: inline-block;
            font-weight: 800;
            font-size: 0.95rem;
            padding: 3px 10px;
            border-radius: 8px;
            background: var(--pendaftaran-soft);
            color: var(--pendaftaran-color);
        }

        .queue-badge-poli {
            background: var(--poli-soft);
            color: var(--poli-color);
        }

        /* Media & Info Cards */
        .media-card {
            background: #ffffff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(2, 132, 199, 0.06);
            border: 1px solid #e2e8f0;
        }

        .media-card-header {
            padding: 8px 14px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 700;
            font-size: 0.9rem;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .media-video-wrap {
            background: #0f172a;
            max-height: 300px;
        }

        .carousel-img {
            height: 230px;
            object-fit: cover;
        }

        .carousel-caption-bar {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            padding: 10px 14px;
            background: linear-gradient(to top, rgba(var(--ks-accent-shadow-rgb), 0.9), rgba(var(--ks-shadow-rgb), 0.25) 85%, transparent);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            font-size: 0.85rem;
        }

        .carousel-caption-bar strong {
            font-size: 0.95rem;
        }

        .info-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 14px 16px;
            box-shadow: 0 4px 16px rgba(2, 132, 199, 0.06);
            border: 1px solid #e2e8f0;
        }

        .info-card-title {
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px solid #e2e8f0;
        }

        .info-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .info-list li {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-list li i {
            font-size: 1.15rem;
            width: 24px;
            text-align: center;
        }

        .info-list li small {
            display: block;
            color: #64748b;
            font-size: 0.74rem;
            line-height: 1.1;
        }

        .info-list li strong {
            color: #0f172a;
            font-size: 0.88rem;
        }

        .info-tip {
            margin-top: 10px;
            background: var(--poli-soft);
            border: 1px solid var(--ks-border);
            color: var(--ks-green-dark);
            border-radius: 8px;
            padding: 8px 10px;
            font-size: 0.78rem;
            line-height: 1.35;
        }

        /* Footer Ticker */
        .display-footer {
            background: linear-gradient(135deg, var(--ks-green-dark) 0%, var(--ks-blue-dark) 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            height: 40px;
            overflow: hidden;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.12);
        }

        .ticker-label {
            background: #ffffff;
            color: var(--ks-green-dark);
            font-weight: 800;
            font-size: 0.82rem;
            padding: 0 16px;
            height: 100%;
            display: flex;
            align-items: center;
            white-space: nowrap;
            z-index: 2;
        }

        .ticker-wrap {
            flex: 1;
            overflow: hidden;
            white-space: nowrap;
        }

        .ticker-move {
            display: inline-flex;
            align-items: center;
            gap: 24px;
            padding-left: 100%;
            font-size: 0.92rem;
            animation: tickerScroll 32s linear infinite;
        }

        @keyframes tickerScroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }

        @media (max-width: 767.98px) {
            .queue-number {
                font-size: 3.2rem;
            }
            .clock-box {
                text-align: left;
            }
        }

        /* One-Page No-Scroll Rule */
        html, body {
            height: 100vh !important;
            max-height: 100vh !important;
            overflow: hidden !important;
        }

        .display-wrapper {
            height: 100vh !important;
            max-height: 100vh !important;
            min-height: 0 !important;
            overflow: hidden !important;
        }

        .display-header,
        .audio-banner,
        .display-footer {
            flex-shrink: 0;
        }

        .display-main {
            flex: 1 1 auto;
            min-height: 0;
            overflow: hidden;
            padding: 12px 18px;
        }

        .display-main > .row {
            height: 100%;
            min-height: 0;
        }

        .display-main > .row > [class*="col-"] {
            height: 100%;
            min-height: 0;
        }

        .next-card {
            min-height: 0;
        }

        .next-card-body {
            min-height: 0;
            overflow: hidden !important;
        }

        .media-video-wrap {
            max-height: clamp(160px, 34vh, 300px);
        }

        .carousel-img {
            height: clamp(140px, 26vh, 220px);
        }
    </style>
@endsection

@section('adminlte_js')
    {{-- Watchdog global: otomatis reload jika terjadi error JS apapun --}}
    <script type="text/javascript">
        (function() {
            var reloadScheduled = false;
            window.scheduleDisplayReload = function(delayMs) {
                if (reloadScheduled) return;
                reloadScheduled = true;
                setTimeout(function() {
                    window.location.reload();
                }, delayMs || 3000);
            };
            window.addEventListener('error', function() {
                window.scheduleDisplayReload(3000);
            });
            window.addEventListener('unhandledrejection', function() {
                window.scheduleDisplayReload(3000);
            });
        })();
    </script>

    <script type="text/javascript">
        (function() {
            const BASE_REKAMAN = "{{ asset('rekaman') }}";
            const URL_DISPLAY = "{{ route('displaynomor') }}";
            const URL_UPDATE = "{{ route('updatenomorantrean') }}";
            const SOUND_STORAGE_KEY = 'display_antrian_sound_simrs';
            const AUTO_RELOAD_MS = 1000 * 60 * 3;
            const MAX_CONSECUTIVE_ERRORS = 3;

            let soundEnabled = false;
            let audioQueue = [];
            let isSpeaking = false;
            let lastPendaftaranNumber = null;
            let lastPoliklinikNumber = null;
            let consecutiveErrors = 0;

            const hariList = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const bulanList = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];

            function updateClock() {
                const now = new Date();
                const hh = String(now.getHours()).padStart(2, '0');
                const mm = String(now.getMinutes()).padStart(2, '0');
                const ss = String(now.getSeconds()).padStart(2, '0');
                $('#clock-time').text(hh + ':' + mm + ':' + ss + ' WIB');
                $('#clock-date').text(hariList[now.getDay()] + ', ' + now.getDate() + ' ' + bulanList[now.getMonth()] + ' ' + now.getFullYear());
            }
            updateClock();
            setInterval(updateClock, 1000);

            function setSoundUI(enabled) {
                soundEnabled = enabled;
                try {
                    localStorage.setItem(SOUND_STORAGE_KEY, enabled ? '1' : '0');
                } catch (e) {}
                if (enabled) {
                    $('#btn-sound').removeClass('btn-sound-off').addClass('btn-sound-on');
                    $('#sound-icon').removeClass('fa-volume-mute').addClass('fa-volume-up');
                    $('#sound-label').text('Suara Aktif');
                    $('#audio-banner').slideUp(200);
                } else {
                    $('#btn-sound').removeClass('btn-sound-on').addClass('btn-sound-off');
                    $('#sound-icon').removeClass('fa-volume-up').addClass('fa-volume-mute');
                    $('#sound-label').text('Aktifkan Suara');
                }
            }

            function unlockAudio() {
                if (soundEnabled) return;
                const bell = document.getElementById('suarabel');
                if (bell) {
                    bell.muted = true;
                    const playPromise = bell.play();
                    if (playPromise !== undefined) {
                        playPromise.then(function() {
                            bell.pause();
                            bell.currentTime = 0;
                            bell.muted = false;
                            setSoundUI(true);
                        }).catch(function() {
                            bell.muted = false;
                        });
                    }
                } else {
                    setSoundUI(true);
                }
            }

            $('#btn-sound').on('click', function(e) {
                e.stopPropagation();
                if (!soundEnabled) {
                    unlockAudio();
                    setSoundUI(true);
                } else {
                    setSoundUI(false);
                }
            });

            $('#audio-banner').on('click', function() {
                unlockAudio();
            });

            $(document).one('click touchstart keydown', function() {
                unlockAudio();
            });

            $('#btn-fullscreen').on('click', function() {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen().catch(function() {});
                    $('#fullscreen-icon').removeClass('fa-expand').addClass('fa-compress');
                } else {
                    document.exitFullscreen().catch(function() {});
                    $('#fullscreen-icon').removeClass('fa-compress').addClass('fa-expand');
                }
            });

            try {
                if (localStorage.getItem(SOUND_STORAGE_KEY) === '1') {
                    const bell = document.getElementById('suarabel');
                    if (bell) {
                        bell.muted = true;
                        const p = bell.play();
                        if (p !== undefined) {
                            p.then(function() {
                                bell.pause();
                                bell.currentTime = 0;
                                bell.muted = false;
                                setSoundUI(true);
                            }).catch(function() {
                                bell.muted = false;
                            });
                        }
                    }
                }
            } catch (e) {}

            // --- Sequential Audio Queue Engine ---
            function buildNumberTracks(angka) {
                const tracks = [];
                const n = parseInt(angka, 10);
                if (isNaN(n) || n <= 0) return tracks;

                if (n < 10) {
                    tracks.push(BASE_REKAMAN + '/' + n + '.mp3');
                } else if (n === 10) {
                    tracks.push(BASE_REKAMAN + '/sepuluh.mp3');
                } else if (n === 11) {
                    tracks.push(BASE_REKAMAN + '/sebelas.mp3');
                } else if (n < 20) {
                    tracks.push(BASE_REKAMAN + '/' + (n - 10) + '.mp3');
                    tracks.push(BASE_REKAMAN + '/belas.mp3');
                } else if (n < 100) {
                    const puluh = Math.floor(n / 10);
                    const satuan = n % 10;
                    tracks.push(BASE_REKAMAN + '/' + puluh + '.mp3');
                    tracks.push(BASE_REKAMAN + '/puluh.mp3');
                    if (satuan > 0) tracks.push(BASE_REKAMAN + '/' + satuan + '.mp3');
                } else if (n === 100) {
                    tracks.push(BASE_REKAMAN + '/seratus.wav');
                } else if (n < 200) {
                    tracks.push(BASE_REKAMAN + '/seratus.wav');
                    tracks.push.apply(tracks, buildNumberTracks(n - 100));
                } else if (n < 1000) {
                    const ratus = Math.floor(n / 100);
                    const sisa = n % 100;
                    tracks.push(BASE_REKAMAN + '/' + ratus + '.mp3');
                    tracks.push(BASE_REKAMAN + '/ratus.wav');
                    if (sisa > 0) tracks.push.apply(tracks, buildNumberTracks(sisa));
                }
                return tracks;
            }

            function playNextTrack(tracks, idx, onDone) {
                if (idx >= tracks.length) {
                    onDone();
                    return;
                }
                const audio = new Audio(tracks[idx]);
                audio.onended = function() {
                    playNextTrack(tracks, idx + 1, onDone);
                };
                audio.onerror = function() {
                    playNextTrack(tracks, idx + 1, onDone);
                };
                audio.play().catch(function() {
                    onDone();
                });
            }

            function processAudioQueue() {
                if (isSpeaking || audioQueue.length === 0) return;
                if (!soundEnabled) {
                    audioQueue = [];
                    return;
                }
                isSpeaking = true;
                const item = audioQueue.shift();
                const tracks = [
                    BASE_REKAMAN + '/Airport_Bell.mp3',
                    BASE_REKAMAN + '/panggilannomorantrian.mp3'
                ];
                if (item.huruf && item.huruf !== '-') {
                    tracks.push(BASE_REKAMAN + '/huruf/' + item.huruf + '.mp3');
                }
                tracks.push.apply(tracks, buildNumberTracks(item.angka));
                if (item.tujuan === 'pendaftaran') {
                    tracks.push(BASE_REKAMAN + '/diloketpendaftaran.mp3');
                } else if (item.kodepoli && item.kodepoli !== '-') {
                    tracks.push(BASE_REKAMAN + '/poliklinik/' + item.kodepoli + '.mp3');
                } else {
                    tracks.push(BASE_REKAMAN + '/dipoliklinik.mp3');
                }

                playNextTrack(tracks, 0, function() {
                    isSpeaking = false;
                    setTimeout(processAudioQueue, 350);
                });
            }

            function enqueueCall(huruf, angka, tujuan, kodepoli) {
                if (!soundEnabled) return;
                audioQueue.push({
                    huruf: huruf,
                    angka: angka,
                    tujuan: tujuan,
                    kodepoli: kodepoli
                });
                processAudioQueue();
            }

            function triggerCardPulse(cardSelector) {
                const $card = $(cardSelector);
                $card.removeClass('is-calling');
                void $card[0].offsetWidth;
                $card.addClass('is-calling');
                setTimeout(function() {
                    $card.removeClass('is-calling');
                }, 6000);
            }

            function formatQueueDisplay(huruf, angka) {
                if (!angka || angka === '-') return '-';
                if (huruf && huruf !== '-') return huruf + angka;
                return angka;
            }

            function fetchDisplayData() {
                $.ajax({
                    url: URL_DISPLAY,
                    type: 'GET',
                    dataType: 'json',
                    timeout: 5000,
                    success: function(res) {
                        consecutiveErrors = 0;
                        $('#status-dot').removeClass('offline').addClass('online');
                        $('#connection-text').text('Terhubung');

                        const d = res.response || {};
                        const pendaftaranNum = formatQueueDisplay(d.pendaftaranhuruf, d.pendaftaran);
                        const poliklinikNum = formatQueueDisplay(d.poliklinikhuruf, d.poliklinik);

                        $('#pendaftaran-display').text(pendaftaranNum);
                        $('#pendaftaran-kode').text(d.pendaftarankodebooking || '-');
                        $('#pendaftaran-poli').text(d.pendaftaranpoli || '-');

                        $('#poliklinik-display').text(poliklinikNum);
                        $('#polikliniknama').text(d.polikliniknama || '-');
                        $('#poliklinikpoli').text(d.poliklinikpoli || '-');

                        $('#stat-total').text(d.totalantrian !== undefined ? d.totalantrian : 0);
                        $('#stat-selesai').text(d.selesaiantrian !== undefined ? d.selesaiantrian : 0);

                        const pMenunggu = d.pendaftaranmenunggu !== undefined ? d.pendaftaranmenunggu : 0;
                        const kMenunggu = d.poliklinikmenunggu !== undefined ? d.poliklinikmenunggu : 0;
                        $('#pendaftaran-waiting-count').text(pMenunggu + ' Menunggu');
                        $('#poliklinik-waiting-count').text(kMenunggu + ' Menunggu');

                        // Table Pendaftaran
                        const $tblPend = $('#tablependaftaran').empty();
                        const pList = d.pendaftaranselanjutnya || {};
                        const pKeys = Object.keys(pList);
                        if (pKeys.length === 0) {
                            $tblPend.append('<tr><td colspan="2" class="text-center text-muted py-3">Tidak ada antrian menunggu</td></tr>');
                        } else {
                            pKeys.slice(0, 6).forEach(function(noAntrian) {
                                $tblPend.append(
                                    '<tr>' +
                                    '<td><span class="queue-badge">' + noAntrian + '</span></td>' +
                                    '<td class="text-right font-weight-bold text-dark">' + pList[noAntrian] + '</td>' +
                                    '</tr>'
                                );
                            });
                        }

                        // Table Poliklinik
                        const $tblPoli = $('#tabledokter').empty();
                        const kList = Array.isArray(d.poliklinikselanjutnya) ? d.poliklinikselanjutnya : Object.values(d.poliklinikselanjutnya || {});
                        if (kList.length === 0) {
                            $tblPoli.append('<tr><td colspan="3" class="text-center text-muted py-3">Tidak ada antrian menunggu</td></tr>');
                        } else {
                            kList.slice(0, 6).forEach(function(item) {
                                $tblPoli.append(
                                    '<tr>' +
                                    '<td><span class="queue-badge queue-badge-poli">' + (item.nomorantrean || '-') + '</span></td>' +
                                    '<td class="font-weight-bold text-dark">' + (item.nama || '-') + '</td>' +
                                    '<td class="text-right text-muted">' + (item.namapoli || '-') + '</td>' +
                                    '</tr>'
                                );
                            });
                        }

                        // Trigger Pendaftaran Call
                        if (d.pendaftaranstatus == 0 && d.pendaftarankodebooking && d.pendaftarankodebooking !== '-') {
                            $.get(URL_UPDATE, { kodebooking: d.pendaftarankodebooking }, function() {
                                triggerCardPulse('#card-pendaftaran');
                                enqueueCall(d.pendaftaranhuruf, d.pendaftaran, 'pendaftaran', null);
                            });
                        } else if (lastPendaftaranNumber !== null && pendaftaranNum !== lastPendaftaranNumber && pendaftaranNum !== '-') {
                            triggerCardPulse('#card-pendaftaran');
                        }
                        lastPendaftaranNumber = pendaftaranNum;

                        // Trigger Poliklinik Call
                        if (d.poliklinikstatus == 0 && d.poliklinikkodebooking && d.poliklinikkodebooking !== '-') {
                            $.get(URL_UPDATE, { kodebooking: d.poliklinikkodebooking }, function() {
                                triggerCardPulse('#card-poliklinik');
                                enqueueCall(d.poliklinikhuruf, d.poliklinik, 'poliklinik', d.poliklinikkode);
                            });
                        } else if (lastPoliklinikNumber !== null && poliklinikNum !== lastPoliklinikNumber && poliklinikNum !== '-') {
                            triggerCardPulse('#card-poliklinik');
                        }
                        lastPoliklinikNumber = poliklinikNum;
                    },
                    error: function() {
                        consecutiveErrors++;
                        $('#status-dot').removeClass('online').addClass('offline');
                        $('#connection-text').text('Koneksi Terputus');
                        if (consecutiveErrors >= MAX_CONSECUTIVE_ERRORS) {
                            window.scheduleDisplayReload(2000);
                        }
                    }
                });
            }

            fetchDisplayData();
            setInterval(fetchDisplayData, 3000);
            setTimeout(function() {
                window.location.reload();
            }, AUTO_RELOAD_MS);
        })();
    </script>
@stop
