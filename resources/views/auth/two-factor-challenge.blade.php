@extends('adminlte::auth.auth-page', ['auth_type' => 'login'])

@section('auth_header', 'Verifikasi Dua Faktor (2FA)')

@section('auth_body')
    <p class="text-muted text-sm mb-3">
        Masukkan 6 digit kode dari aplikasi Authenticator (Google Authenticator / Authy) atau salah satu <em>Recovery Code</em> Anda.
    </p>

    <form action="{{ route('two-factor.verify') }}" method="POST">
        @csrf
        <div class="input-group input-group-sm mb-3">
            <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                placeholder="Kode 6 digit atau XXXX-XXXX" autofocus autocomplete="one-time-code" required>
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-shield-alt"></span>
                </div>
            </div>
            @error('code')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-sm">
            <i class="fas fa-check-circle mr-1"></i> Verifikasi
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
