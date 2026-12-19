@php
    $theme = \App\Models\Pengaturan::current()->anjunganTheme();
@endphp
@extends('adminlte::master')
@section('title', 'Anjungan Antrian - ' . \App\Models\Pengaturan::current()->namaSingkat())
@section('body')
    <div class="anjungan-shell">
        {{ $slot }}
    </div>
@stop

@section('adminlte_css')
    <style>
        :root {
            --ks-green-dark: {{ $theme['primary_dark'] }};
            --ks-green: {{ $theme['primary'] }};
            --ks-teal: {{ $theme['mid'] }};
            --ks-blue: {{ $theme['accent'] }};
            --ks-blue-dark: {{ $theme['accent_dark'] }};
            --ks-accent-light: {{ $theme['accent_light'] }};
            --ks-bg: {{ $theme['bg_start'] }};
            --ks-bg-end: {{ $theme['bg_end'] }};
            --ks-soft: {{ $theme['soft'] }};
            --ks-surface: #ffffff;
            --ks-border: {{ $theme['border'] }};
            --ks-border-blue: {{ $theme['border_accent'] }};
            --ks-shadow-rgb: {{ $theme['shadow_rgb'] }};
            --ks-accent-shadow-rgb: {{ $theme['accent_shadow_rgb'] }};
            --ks-text: #0f172a;
            --ks-muted: #64748b;
        }

        html, body {
            min-height: 100%;
            margin: 0;
            background: radial-gradient(circle at top right, var(--ks-bg) 0%, var(--ks-bg-end) 50%, #f8fafc 100%);
            font-family: 'Source Sans Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--ks-text);
            overflow-x: hidden;
            -webkit-tap-highlight-color: transparent;
        }

        .anjungan-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding: 16px 20px;
            max-width: 1440px;
            margin: 0 auto;
        }

        .anjungan-header-card {
            background: linear-gradient(135deg, var(--ks-green-dark) 0%, var(--ks-teal) 48%, var(--ks-blue) 100%);
            color: #ffffff;
            border-radius: 18px;
            padding: 16px 24px;
            box-shadow: 0 10px 28px rgba(var(--ks-shadow-rgb), 0.22);
            margin-bottom: 18px;
        }

        .anjungan-logo-wrap {
            background: #ffffff;
            border-radius: 14px;
            padding: 6px 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .anjungan-logo-wrap img {
            height: 60px;
            width: auto;
            object-fit: contain;
        }

        .anjungan-clock-box {
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 12px;
            padding: 8px 16px;
            text-align: right;
            backdrop-filter: blur(6px);
        }

        .anjungan-clock-time {
            font-size: 1.55rem;
            font-weight: 800;
            letter-spacing: 0.5px;
            font-variant-numeric: tabular-nums;
            line-height: 1.1;
        }

        .anjungan-clock-date {
            font-size: 0.85rem;
            opacity: 0.94;
            margin-top: 2px;
        }

        .kiosk-panel {
            background: var(--ks-surface);
            border: 1px solid var(--ks-border-blue);
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(var(--ks-accent-shadow-rgb), 0.08);
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .kiosk-panel-header {
            background: linear-gradient(135deg, var(--ks-green-dark) 0%, var(--ks-blue) 100%);
            color: #ffffff;
            padding: 14px 20px;
            font-weight: 700;
            font-size: 1.08rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .kiosk-panel-body {
            padding: 20px;
            flex: 1 1 auto;
        }

        .kiosk-panel-footer {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 12px 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            justify-content: space-between;
        }

        .kiosk-action-btn {
            display: flex;
            align-items: center;
            gap: 18px;
            width: 100%;
            padding: 20px 24px;
            border-radius: 16px;
            color: #ffffff !important;
            text-decoration: none !important;
            transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
            box-shadow: 0 8px 20px rgba(var(--ks-accent-shadow-rgb), 0.18);
            margin-bottom: 14px;
            border: none;
            cursor: pointer;
        }

        .kiosk-action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(var(--ks-shadow-rgb), 0.24);
            filter: brightness(1.04);
        }

        .kiosk-action-btn:active {
            transform: scale(0.985);
        }

        .kiosk-action-mandiri {
            background: linear-gradient(135deg, var(--ks-green-dark) 0%, var(--ks-teal) 100%);
        }

        .kiosk-action-bpjs {
            background: linear-gradient(135deg, var(--ks-green) 0%, var(--ks-blue) 100%);
        }

        .kiosk-action-umum {
            background: linear-gradient(135deg, var(--ks-blue-dark) 0%, var(--ks-accent-light) 100%);
        }

        .kiosk-action-icon {
            width: 64px;
            height: 64px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.85rem;
            flex-shrink: 0;
        }

        .kiosk-action-title {
            font-size: 1.45rem;
            font-weight: 800;
            letter-spacing: 0.4px;
            margin: 0;
            line-height: 1.15;
        }

        .kiosk-action-desc {
            font-size: 0.92rem;
            opacity: 0.92;
            margin: 4px 0 0;
        }

        .kiosk-action-arrow {
            margin-left: auto;
            font-size: 1.35rem;
            opacity: 0.85;
        }

        .kiosk-step-list {
            list-style: none;
            padding: 0;
            margin: 14px 0 0;
            text-align: left;
        }

        .kiosk-step-list li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 8px 12px;
            border-radius: 10px;
            background: var(--ks-soft);
            border: 1px solid var(--ks-border);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .kiosk-step-num {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--ks-green), var(--ks-blue));
            color: #ffffff;
            font-weight: 800;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .kiosk-util-btn {
            border-radius: 10px;
            font-weight: 700;
            padding: 9px 16px;
        }

        .btn-anjungan-primary {
            background: linear-gradient(135deg, var(--ks-green-dark), var(--ks-green));
            border-color: var(--ks-green-dark);
            color: #ffffff !important;
        }

        .btn-anjungan-primary:hover {
            filter: brightness(1.06);
            color: #ffffff !important;
        }

        .btn-anjungan-outline {
            border: 1.5px solid var(--ks-blue);
            color: var(--ks-blue-dark) !important;
            background: #ffffff;
        }

        .btn-anjungan-outline:hover {
            background: var(--ks-blue);
            color: #ffffff !important;
        }

        .kiosk-jadwal-card {
            border-radius: 14px;
            border: 1.5px solid var(--ks-border-blue);
            background: #ffffff;
            padding: 16px;
            transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
            cursor: pointer;
            height: 100%;
            box-shadow: 0 4px 12px rgba(var(--ks-accent-shadow-rgb), 0.06);
        }

        .kiosk-jadwal-card:hover {
            transform: translateY(-2px);
            border-color: var(--ks-green);
            box-shadow: 0 10px 20px rgba(var(--ks-shadow-rgb), 0.15);
        }

        .kiosk-jadwal-card.is-libur {
            border-color: #fecaca;
            background: #fef2f2;
            cursor: not-allowed;
            opacity: 0.82;
        }

        .kiosk-keypad-btn {
            min-width: 54px;
            min-height: 52px;
            font-size: 1.25rem;
            font-weight: 800;
            border-radius: 12px !important;
        }

        @media (max-width: 767.98px) {
            .anjungan-shell {
                padding: 10px 12px;
            }
            .anjungan-clock-box {
                text-align: left;
                margin-top: 10px;
            }
            .kiosk-action-btn {
                padding: 16px;
            }
            .kiosk-action-title {
                font-size: 1.2rem;
            }
        }
    </style>
@stop

@section('adminlte_js')
    <script src="{{ asset('vendor/moment/moment.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/gasparesganga-jquery-loading-overlay@2.1.7/dist/loadingoverlay.min.js"></script>
    <script src="{{ asset('onscan.js/onscan.min.js') }}"></script>
    <script src="{{ asset('vendor/sweetalert/sweetalert.all.js') }}"></script>
    <script src="{{ asset('vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <script>
        (function() {
            const hariList = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const bulanList = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];

            function updateAnjunganClock() {
                const elTime = document.getElementById('anjungan-clock-time');
                const elDate = document.getElementById('anjungan-clock-date');
                if (!elTime || !elDate) return;
                const now = new Date();
                const hh = String(now.getHours()).padStart(2, '0');
                const mm = String(now.getMinutes()).padStart(2, '0');
                const ss = String(now.getSeconds()).padStart(2, '0');
                elTime.textContent = hh + ':' + mm + ':' + ss + ' WIB';
                elDate.textContent = hariList[now.getDay()] + ', ' + now.getDate() + ' ' + bulanList[now.getMonth()] + ' ' + now.getFullYear();
            }

            updateAnjunganClock();
            setInterval(updateAnjunganClock, 1000);
            document.addEventListener('livewire:navigated', updateAnjunganClock);
        })();
    </script>
    <script>
        $(function() {
            if (typeof onScan !== 'undefined') {
                try {
                    onScan.attachTo(document, {
                        onScan: function(sCode) {
                            if ($.LoadingOverlay) {
                                $.LoadingOverlay("show", {
                                    text: "Mencari kodebooking " + sCode + "..."
                                });
                            }
                            window.location.href = "{{ route('anjunganantrian.checkin') }}?kodebooking=" + encodeURIComponent(sCode);
                        }
                    });
                } catch (e) {}
            }

            $(document).on('click', '#btn_checkin', function() {
                var kodebooking = ($('#kodebooking').val() || '').trim();
                if (!kodebooking) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Kode Booking Kosong',
                            text: 'Silakan masukkan atau scan kode booking antrian terlebih dahulu.'
                        });
                    }
                    return;
                }
                if ($.LoadingOverlay) {
                    $.LoadingOverlay("show", {
                        text: "Mencari kodebooking " + kodebooking + "..."
                    });
                }
                window.location.href = "{{ route('anjunganantrian.checkin') }}?kodebooking=" + encodeURIComponent(kodebooking);
            });

            $(document).on('click', '.withLoad', function() {
                if ($.LoadingOverlay) {
                    $.LoadingOverlay("show");
                }
            });
        });
    </script>
@stop
@section('plugins.Datatables', true)
