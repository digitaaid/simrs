    @php
        $klinik = \App\Models\Pengaturan::current();
    @endphp
    <!-- ======= Top Bar ======= -->
    <div id="topbar" class="d-flex align-items-center fixed-top">
        <div class="container d-flex align-items-center justify-content-center justify-content-md-between">
            <div class="align-items-center d-none d-md-flex">
                <a class="scrollto text-white text-decoration-none" href="{{ route('landingpage') }}#jadwal">
                    <i class="bi bi-clock"></i> {{ $klinik->taglineText() }}
                </a>
            </div>
            <div class="d-flex align-items-center gap-3">
                @if ($klinik->telepon)
                    <a href="tel:{{ preg_replace('/\D+/', '', $klinik->telepon) }}" class="text-white text-decoration-none d-none d-sm-inline me-3">
                        <i class="bi bi-telephone"></i> {{ $klinik->telepon }}
                    </a>
                @endif
                @if ($klinik->whatsapp && $klinik->waUrl())
                    <a href="{{ $klinik->waUrl() }}" class="text-white text-decoration-none" target="_blank" rel="noopener">
                        <i class="bi bi-whatsapp"></i> WhatsApp: {{ $klinik->whatsapp }}
                    </a>
                @endif
            </div>
        </div>
    </div>
    <!-- ======= Header ======= -->
    <header id="header" class="fixed-top">
        <div class="container d-flex align-items-center">
            <a href="{{ route('landingpage') }}" class="logo me-auto">
                <img src="{{ asset(\App\Models\Pengaturan::resolveLogoKarcisWebPath()) }}" alt="{{ $klinik->namaPanjang() }}">
            </a>
            <nav id="navbar" class="navbar order-last order-lg-0">
                <ul>
                    <li><a class="nav-link scrollto" href="{{ route('landingpage') }}#hero">Beranda</a></li>
                    <li><a class="nav-link scrollto" href="{{ route('landingpage') }}#about">Profil</a></li>
                    <li><a class="nav-link scrollto" href="{{ route('landingpage') }}#services">Layanan</a></li>
                    <li><a class="nav-link scrollto" href="{{ route('landingpage') }}#departments">Poliklinik & Unit</a></li>
                    <li><a class="nav-link scrollto" href="{{ route('landingpage') }}#jadwal">Jadwal Dokter</a></li>
                    <li><a class="nav-link scrollto" href="{{ route('landingpage') }}#persyaratan">Persyaratan</a></li>
                    <li><a class="nav-link scrollto" href="{{ route('landingpage') }}#doctors">Dokter</a></li>
                    <li><a class="nav-link scrollto" href="{{ route('landingpage') }}#gallery">Galeri</a></li>
                    <li><a class="nav-link scrollto" href="{{ route('landingpage') }}#contact">Kontak</a></li>
                    @auth
                        <li><a class="nav-link scrollto" href="{{ route('home') }}">Dashboard</a></li>
                    @else
                        <li><a class="nav-link scrollto" href="{{ route('login') }}">Login</a></li>
                    @endauth
                </ul>
                <i class="bi bi-list mobile-nav-toggle"></i>
            </nav><!-- .navbar -->
            <a href="{{ route('daftarantrian') }}" class="appointment-btn scrollto">
                <span class="d-none d-md-inline">Daftar </span>Antrian Online
            </a>
        </div>
    </header><!-- End Header -->
