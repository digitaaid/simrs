@extends('adminlte::auth.auth-page', ['auth_type' => 'login'])

@section('auth_header')
    <i class="fas fa-lock text-warning mr-1"></i> Layar Terkunci (Idle)
@endsection

@section('auth_body')
    <div class="text-center mb-3">
        <div class="font-weight-bold text-dark">{{ $user->name }}</div>
        <div class="text-muted text-xs">{{ $user->username ?? $user->email }}</div>
    </div>

    <p class="text-muted text-sm mb-3 text-center">
        Sesi Anda dikunci sementara karena tidak ada aktivitas. Masukkan password untuk melanjutkan pekerjaan.
    </p>

    <div class="alert alert-warning py-2 px-3 text-xs text-center mb-3" id="idle-lock-grace-banner">
        Logout otomatis penuh dalam <strong id="idle-lock-grace-countdown">--:--</strong>
    </div>

    <form action="{{ route('idle.unlock') }}" method="POST">
        @csrf
        <div class="input-group input-group-sm mb-3">
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                placeholder="Masukkan password Anda" autofocus autocomplete="current-password" required>
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-key"></span>
                </div>
            </div>
            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-sm">
            <i class="fas fa-unlock mr-1"></i> Buka Kunci
        </button>
    </form>
@endsection

@section('auth_footer')
    <form action="{{ route('logout') }}" method="POST" class="text-center">
        @csrf
        <button type="submit" class="btn btn-link btn-sm text-muted">
            <i class="fas fa-sign-out-alt mr-1"></i> Keluar / Ganti Akun
        </button>
    </form>
@endsection

@section('adminlte_js')
    <script>
        (function () {
            var remaining = {{ (int) $remainingSeconds }};
            var loginUrl = @json($loginUrl);
            var el = document.getElementById('idle-lock-grace-countdown');

            function formatMmSs(sec) {
                var s = Math.max(0, Math.floor(sec));
                var m = Math.floor(s / 60);
                var r = s % 60;
                return String(m).padStart(2, '0') + ':' + String(r).padStart(2, '0');
            }

            function tick() {
                if (el) {
                    el.textContent = formatMmSs(remaining);
                }
                if (remaining <= 0) {
                    window.location.href = loginUrl;
                    return;
                }
                remaining -= 1;
            }

            tick();
            setInterval(tick, 1000);
        })();
    </script>
@endsection
