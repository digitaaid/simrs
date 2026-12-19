@extends('vendor.medico.master')
@php
    $pengaturan = \App\Models\Pengaturan::current();
    $namaKlinik = $pengaturan->namaPanjang();
    $heroImg = \App\Models\Pengaturan::resolveImageUrl($pengaturan->anjungan_img_info, 'img/image-placeholder.jpg');
@endphp
@section('title', $namaKlinik)
@section('content')
    <!-- ======= Hero Section ======= -->
    <section id="hero">
        <div id="heroCarousel" data-bs-interval="5000" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <ol class="carousel-indicators" id="hero-carousel-indicators"></ol>
            <div class="carousel-inner" role="listbox">
                <div class="carousel-item active" style="background-image: url({{ $heroImg }})">
                    <div class="container">
                        <h2>Selamat Datang di {{ $namaKlinik }}</h2>
                        <p>{{ $pengaturan->taglineText() }}. Kami berkomitmen memberikan pelayanan kesehatan terbaik, aman, dan bermutu bagi Anda serta keluarga dengan dukungan tenaga medis profesional dan fasilitas terintegrasi.</p>
                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                            <a href="{{ route('daftarantrian') }}" class="btn-get-started scrollto">Daftar Antrian Online</a>
                            <a href="#jadwal" class="btn-get-started scrollto" style="background: #2c4964;">Lihat Jadwal Dokter</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- End Hero -->

    <!-- ======= Featured Services Section ======= -->
    <section id="services" class="services services">
        <div class="container" data-aos="fade-up">
            <div class="section-title">
                <h2>Layanan &amp; Unit Pelayanan</h2>
                <p>Unit pelayanan kesehatan yang tersedia di {{ $namaKlinik }}.</p>
            </div>
            <div class="row">
                @forelse ($units as $unit)
                    <div class="col-lg-4 col-md-6 icon-box" data-aos="zoom-in" data-aos-delay="100">
                        <div class="icon"><i class="fas fa-hospital-user"></i></div>
                        <h4 class="title"><a href="#jadwal">{{ $unit->nama }}</a></h4>
                        <p class="description">Kode Unit: {{ $unit->kode }}{{ $unit->kodejkn ? ' (JKN: ' . $unit->kodejkn . ')' : '' }}</p>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted">
                        <p>Data unit pelayanan belum tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section><!-- End Services Section -->

    <!-- ======= Jadwal Dokter Section ======= -->
    <section id="jadwal" class="departments section-bg">
        <div class="container" data-aos="fade-up">
            <div class="section-title">
                <h2>Jadwal Praktik Dokter</h2>
                <p>Jadwal praktik dokter di {{ $namaKlinik }}. Jadwal dapat berubah sewaktu-waktu sesuai kebijakan fasilitas kesehatan.</p>
            </div>
            <div class="table-responsive bg-white rounded shadow-sm p-3">
                <table class="table table-hover table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Hari</th>
                            <th>Poliklinik / Unit</th>
                            <th>Dokter</th>
                            <th>Jam Praktik</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jadwals as $jadwal)
                            <tr>
                                <td>{{ $jadwal->namahari ?? $jadwal->hari }}</td>
                                <td>{{ $jadwal->unit->nama ?? '-' }}</td>
                                <td>{{ $jadwal->dokter->nama ?? '-' }}</td>
                                <td>{{ $jadwal->jampraktek ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">Jadwal dokter belum tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section><!-- End Jadwal Section -->

    <!-- ======= Doctors Section ======= -->
    <section id="doctors" class="doctors">
        <div class="container" data-aos="fade-up">
            <div class="section-title">
                <h2>Tim Dokter</h2>
                <p>Dokter yang bertugas di {{ $namaKlinik }}.</p>
            </div>
            <div class="row">
                @forelse ($dokters as $dr)
                    <div class="col-lg-3 col-md-6 d-flex align-items-stretch">
                        <div class="member w-100" data-aos="fade-up" data-aos-delay="100">
                            <div class="member-img">
                                <img src="{{ asset('img/dr-male.jpg') }}" class="img-fluid" alt="{{ $dr->nama }}">
                            </div>
                            <div class="member-info">
                                <h4>{{ $dr->nama }}</h4>
                                <span>{{ $dr->title ?? 'Dokter ' . $pengaturan->namaSingkat() }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted">
                        <p>Data dokter belum tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section><!-- End Doctors Section -->

    <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact section-bg">
        <div class="container">
            <div class="section-title">
                <h2>Hubungi Kami</h2>
                <p>Informasi alamat dan kontak resmi {{ $namaKlinik }}.</p>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="info-box h-100">
                        <i class="bx bx-map"></i>
                        <h3>Alamat</h3>
                        <p>{!! $pengaturan->kopAlamatHtml() ?: e($pengaturan->kotaTtd()) !!}</p>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="info-box h-100">
                        <i class="bx bx-envelope"></i>
                        <h3>Email</h3>
                        <p>{{ $pengaturan->email ?: '-' }}</p>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="info-box h-100">
                        <i class="bx bx-phone-call"></i>
                        <h3>Telepon / WhatsApp</h3>
                        <p>
                            {{ $pengaturan->telepon ?: '-' }}
                            @if ($pengaturan->whatsapp)
                                <br>WA: {{ $pengaturan->whatsapp }}
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- End Contact Section -->
@endsection
