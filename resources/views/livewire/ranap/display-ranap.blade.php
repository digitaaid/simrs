@php
    $clinicTitle = config('adminlte.title') && config('adminlte.title') !== 'App Title'
        ? config('adminlte.title')
        : 'Klinik Kita Sehat';
    $logoPath = file_exists(public_path('kitasehat/logokitasehat-lingkar.png'))
        ? 'kitasehat/logokitasehat-lingkar.png'
        : config('adminlte.logo_img', 'vendor/adminlte/dist/img/AdminLTELogo.png');

    $totalBed = $beds->count();
    $tersediaBed = $beds->where('status', 0)->count();
    $terisiBed = $beds->where('status', 1)->count();
@endphp

<div class="display-wrapper" wire:poll.15s.visible>
    {{-- Top Header --}}
    <header class="display-header">
        <div class="header-brand">
            <img src="{{ asset($logoPath) }}" alt="Logo {{ $clinicTitle }}" class="brand-logo">
            <div>
                <h1 class="brand-title">{{ strtoupper($clinicTitle) }}</h1>
                <p class="brand-subtitle">Layanan Kesehatan Terpadu &bull; Display Ketersediaan Tempat Tidur Rawat Inap</p>
            </div>
        </div>

        <div class="header-stats d-none d-xl-flex">
            <div class="stat-pill">
                <span class="stat-label">Total Bed</span>
                <span class="stat-value">{{ $totalBed }}</span>
            </div>
            <div class="stat-pill">
                <span class="stat-label">Tersedia</span>
                <span class="stat-value">{{ $tersediaBed }}</span>
            </div>
            <div class="stat-pill">
                <span class="stat-label">Terisi</span>
                <span class="stat-value">{{ $terisiBed }}</span>
            </div>
            <div class="stat-pill connection-pill">
                <span class="status-dot online"></span>
                <span>Live</span>
            </div>
        </div>

        <div class="header-right">
            <div class="header-controls">
                <button type="button" id="btn-fullscreen" class="btn btn-sm btn-glass" title="Layar Penuh (Fullscreen)">
                    <i class="fas fa-expand" id="fullscreen-icon"></i>
                </button>
            </div>
            <div class="clock-box">
                <div class="clock-time" id="clock-time">{{ now()->format('H:i:s') }}</div>
                <div class="clock-date" id="clock-date">{{ now()->translatedFormat('l, d F Y') }}</div>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="display-main">
        <div class="row h-100">
            {{-- Kolom Kiri: Ringkasan & Tabel Ketersediaan Bed --}}
            <div class="col-xl-8 col-lg-7 mb-3 mb-lg-0 d-flex flex-column">
                <div class="row mb-3">
                    <div class="col-md-4 mb-2 mb-md-0">
                        <div class="queue-card">
                            <div class="queue-card-header bg-pendaftaran">
                                <i class="fas fa-bed mr-2"></i>TOTAL KAPASITAS BED
                            </div>
                            <div class="queue-card-body py-2">
                                <div class="queue-number text-pendaftaran" style="font-size: 2.8rem;">{{ $totalBed }}</div>
                                <div class="queue-meta">Seluruh Ruang Rawat Inap</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-2 mb-md-0">
                        <div class="queue-card">
                            <div class="queue-card-header bg-poli">
                                <i class="fas fa-check-circle mr-2"></i>BED TERSEDIA (KOSONG)
                            </div>
                            <div class="queue-card-body py-2">
                                <div class="queue-number text-poli" style="font-size: 2.8rem;">{{ $tersediaBed }}</div>
                                <div class="queue-meta">Siap Digunakan</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="queue-card">
                            <div class="queue-card-header bg-terisi">
                                <i class="fas fa-procedures mr-2"></i>BED TERISI
                            </div>
                            <div class="queue-card-body py-2">
                                <div class="queue-number text-terisi" style="font-size: 2.8rem;">{{ $terisiBed }}</div>
                                <div class="queue-meta">Sedang Digunakan Pasien</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="next-card flex-grow-1 d-flex flex-column">
                    <div class="next-card-header">
                        <span><i class="fas fa-hospital-alt mr-2 text-primary"></i>Monitoring Ketersediaan Kamar Rawat Inap</span>
                        <span class="badge badge-success badge-pill">{{ $kamars->count() }} Ruangan</span>
                    </div>
                    <div class="next-card-body flex-grow-1">
                        <table class="table table-hover mb-0 queue-table">
                            <thead>
                                <tr>
                                    <th>Ruangan / Kamar</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Kuota</th>
                                    <th class="text-center">Terisi</th>
                                    <th class="text-center">Tersedia</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kamars as $item)
                                    @php
                                        $kuota = $item->beds->count();
                                        $terisi = $item->beds->where('status', 1)->count();
                                        $tersedia = $item->beds->where('status', 0)->count();
                                    @endphp
                                    <tr>
                                        <td class="font-weight-bold text-dark">{{ $item->namaruang }}</td>
                                        <td class="text-center">
                                            @if ($kuota == 0)
                                                <span class="badge badge-secondary px-2 py-1">Belum Ada Bed</span>
                                            @elseif ($terisi == 0)
                                                <span class="badge badge-success px-2 py-1">Kosong</span>
                                            @elseif ($terisi < $kuota)
                                                <span class="badge badge-warning px-2 py-1">Tersedia</span>
                                            @else
                                                <span class="badge badge-danger px-2 py-1">Penuh</span>
                                            @endif
                                        </td>
                                        <td class="text-center font-weight-bold">{{ $kuota }}</td>
                                        <td class="text-center text-danger font-weight-bold">{{ $terisi }}</td>
                                        <td class="text-center text-success font-weight-bold">{{ $tersedia }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Belum ada data kamar rawat inap.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="bg-light font-weight-bold">
                                    <th colspan="2">Total Keseluruhan</th>
                                    <th class="text-center">{{ $totalBed }}</th>
                                    <th class="text-center text-danger">{{ $terisiBed }}</th>
                                    <th class="text-center text-success">{{ $tersediaBed }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="px-3 py-2 bg-light border-top text-muted small d-flex justify-content-between">
                        <span><i class="fas fa-sync-alt mr-1"></i>Pembaruan otomatis setiap 5 detik</span>
                        <span>Terakhir diperbarui: <strong>{{ now()->format('d-m-Y H:i:s') }}</strong></span>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Informasi & Media --}}
            <div class="col-xl-4 col-lg-5 d-flex flex-column">
                <div class="next-card flex-grow-1 d-flex flex-column">
                    <div class="next-card-header">
                        <span><i class="fas fa-info-circle mr-2 text-info"></i>Informasi Layanan &amp; BPJS</span>
                        <span class="badge badge-info badge-pill">Info</span>
                    </div>
                    <div class="next-card-body p-3 d-flex flex-column justify-content-between flex-grow-1">
                        <div id="carouselRanap" class="carousel slide rounded overflow-hidden shadow-sm mb-3" data-ride="carousel" wire:ignore>
                            <ol class="carousel-indicators">
                                <li data-target="#carouselRanap" data-slide-to="0" class="active"></li>
                                <li data-target="#carouselRanap" data-slide-to="1"></li>
                            </ol>
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img class="d-block w-100" style="max-height: 320px; object-fit: cover;"
                                        src="{{ asset('bpjs/wajibmjkn.jpg') }}" alt="Informasi Mobile JKN">
                                </div>
                                <div class="carousel-item">
                                    <img class="d-block w-100" style="max-height: 320px; object-fit: cover;"
                                        src="{{ asset('bpjs/caramjkn.jpg') }}" alt="Cara Menggunakan Mobile JKN">
                                </div>
                            </div>
                            <a class="carousel-control-prev" href="#carouselRanap" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#carouselRanap" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>

                        <div class="info-box-panel">
                            <h6 class="font-weight-bold text-dark mb-2">
                                <i class="fas fa-procedures mr-1 text-primary"></i> Panduan Rawat Inap
                            </h6>
                            <ul class="info-list">
                                <li>
                                    <i class="fas fa-id-card text-primary"></i>
                                    <div>
                                        <small>Administrasi Masuk</small>
                                        <strong>Siapkan KTP &amp; Kartu BPJS / Jaminan</strong>
                                    </div>
                                </li>
                                <li>
                                    <i class="fas fa-clock text-success"></i>
                                    <div>
                                        <small>Pembaruan Data Kamar</small>
                                        <strong>Real-time Sesuai Status Bed IGD/Ranap</strong>
                                    </div>
                                </li>
                                <li>
                                    <i class="fas fa-user-nurse text-info"></i>
                                    <div>
                                        <small>Bantuan Informasi</small>
                                        <strong>Hubungi Petugas Pendaftaran / Nurse Station</strong>
                                    </div>
                                </li>
                            </ul>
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
                <span>Informasi ketersediaan kamar dan tempat tidur rawat inap diperbarui secara otomatis.</span>
                <span>&bull;</span>
                <span>Untuk informasi pendaftaran rawat inap silakan menghubungi petugas di loket pendaftaran.</span>
                <span>&bull;</span>
                <span>Terima kasih atas kepercayaan Anda, semoga lekas sembuh.</span>
            </div>
        </div>
    </footer>
</div>

@push('css')
    <style>
        :root {
            --ks-green-dark: #047857;
            --ks-green: #059669;
            --ks-teal: #0d9488;
            --ks-blue: #0284c7;
            --ks-blue-dark: #0369a1;
            --ks-bg: #f0f9ff;
            --pendaftaran-color: #0284c7;
            --poli-color: #059669;
            --terisi-color: #d97706;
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
            background: linear-gradient(180deg, #f0f9ff 0%, #f8fafc 50%, #ecfdf5 100%);
        }

        .display-header {
            background: linear-gradient(135deg, var(--ks-green-dark) 0%, var(--ks-teal) 45%, var(--ks-blue) 100%);
            color: #ffffff;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            box-shadow: 0 4px 14px rgba(4, 120, 87, 0.25);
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

        .stat-label { opacity: 0.88; }
        .stat-value { font-weight: 800; font-size: 1.05rem; font-variant-numeric: tabular-nums; }

        .status-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            display: inline-block;
        }

        .status-dot.online {
            background: #4ade80;
            box-shadow: 0 0 8px #4ade80;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 14px;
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

        .display-main {
            flex: 1 1 auto;
            padding: 16px 20px;
        }

        .queue-card {
            background: #ffffff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(2, 132, 199, 0.08);
            border: 2px solid #e2e8f0;
        }

        .queue-card-header {
            padding: 10px 16px;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 0.4px;
        }

        .bg-pendaftaran { background: linear-gradient(135deg, #0369a1, #0284c7); }
        .bg-poli { background: linear-gradient(135deg, #047857, #059669); }
        .bg-terisi { background: linear-gradient(135deg, #b45309, #d97706); }

        .text-pendaftaran { color: var(--pendaftaran-color); }
        .text-poli { color: var(--poli-color); }
        .text-terisi { color: var(--terisi-color); }

        .queue-card-body {
            padding: 14px;
            text-align: center;
            background: #ffffff;
        }

        .queue-number {
            font-weight: 900;
            line-height: 1.05;
            font-variant-numeric: tabular-nums;
            margin: 4px 0 6px;
        }

        .queue-meta {
            font-size: 0.82rem;
            color: #475569;
            padding-top: 6px;
            border-top: 1px dashed #cbd5e1;
        }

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
            font-size: 0.95rem;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .next-card-body {
            overflow-y: auto;
        }

        .queue-table th {
            background: #f8fafc;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #475569;
        }

        .queue-table td {
            font-size: 0.95rem;
            vertical-align: middle;
        }

        .info-box-panel {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 14px;
        }

        .info-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .info-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 7px 0;
            border-bottom: 1px dashed #e2e8f0;
        }

        .info-list li:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .info-list li i {
            font-size: 1.1rem;
            width: 22px;
            text-align: center;
        }

        .info-list li small {
            display: block;
            color: #64748b;
            font-size: 0.75rem;
        }

        .info-list li strong {
            font-size: 0.86rem;
            color: #0f172a;
        }

        /* Footer Ticker */
        .display-footer {
            background: linear-gradient(90deg, #064e3b 0%, #0f766e 50%, #0369a1 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            height: 40px;
            overflow: hidden;
            font-size: 0.9rem;
        }

        .ticker-label {
            background: #022c22;
            padding: 0 18px;
            height: 100%;
            display: flex;
            align-items: center;
            font-weight: 800;
            letter-spacing: 0.5px;
            white-space: nowrap;
            z-index: 2;
        }

        .ticker-wrap {
            flex: 1;
            overflow: hidden;
            white-space: nowrap;
        }

        .ticker-move {
            display: inline-block;
            padding-left: 100%;
            animation: tickerScroll 32s linear infinite;
        }

        .ticker-move span {
            margin-right: 28px;
        }

        @keyframes tickerScroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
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

        #carouselRanap img {
            max-height: clamp(140px, 32vh, 280px) !important;
        }
    </style>
@endpush

@push('js')
    <script>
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
            setTimeout(function() {
                window.location.reload();
            }, 1000 * 60 * 3);
        })();
    </script>
    <script>
        (function() {
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

            function updateClock() {
                const now = new Date();
                const timeEl = document.getElementById('clock-time');
                const dateEl = document.getElementById('clock-date');
                if (timeEl) {
                    timeEl.textContent = now.toLocaleTimeString('id-ID', { hour12: false });
                }
                if (dateEl) {
                    dateEl.textContent = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
                }
            }

            updateClock();
            setInterval(updateClock, 1000);

            const fsBtn = document.getElementById('btn-fullscreen');
            const fsIcon = document.getElementById('fullscreen-icon');
            if (fsBtn) {
                fsBtn.addEventListener('click', function() {
                    if (!document.fullscreenElement) {
                        document.documentElement.requestFullscreen?.();
                    } else {
                        document.exitFullscreen?.();
                    }
                });
                document.addEventListener('fullscreenchange', function() {
                    if (fsIcon) {
                        fsIcon.className = document.fullscreenElement ? 'fas fa-compress' : 'fas fa-expand';
                    }
                });
            }
        })();
    </script>
@endpush
