    @php
        $klinik = \App\Models\Pengaturan::current();
    @endphp
    <!-- ======= Footer ======= -->
    <footer id="footer">
        <div class="footer-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="footer-info">
                            <h3>{{ $klinik->namaPanjang() }}</h3>
                            <p>
                                @if ($klinik->badan_hukum)
                                    {{ $klinik->badan_hukum }}<br>
                                @endif
                                @if ($klinik->kopAlamatHtml())
                                    {!! $klinik->kopAlamatHtml() !!}<br><br>
                                @endif
                                @if ($klinik->telepon)
                                    <strong>Telepon:</strong> {{ $klinik->telepon }}<br>
                                @endif
                                @if ($klinik->whatsapp && $klinik->waUrl())
                                    <strong>WhatsApp:</strong> <a href="{{ $klinik->waUrl() }}" target="_blank" rel="noopener">{{ $klinik->whatsapp }}</a><br>
                                @endif
                                @if ($klinik->email)
                                    <strong>Email:</strong> {{ $klinik->email }}<br>
                                @endif
                                @if ($klinik->website && $klinik->websiteUrl())
                                    <strong>Website:</strong> <a href="{{ $klinik->websiteUrl() }}" target="_blank" rel="noopener">{{ $klinik->website }}</a><br>
                                @endif
                            </p>
                            @if ($klinik->waUrl())
                                <div class="social-links mt-3">
                                    <a href="{{ $klinik->waUrl() }}" target="_blank" rel="noopener" class="whatsapp" title="WhatsApp"><i
                                            class="bx bxl-whatsapp"></i></a>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 footer-links">
                        <h4>Tautan Cepat</h4>
                        <ul>
                            <li><i class="bx bx-chevron-right"></i> <a href="{{ route('landingpage') }}#hero">Beranda</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="{{ route('landingpage') }}#about">Profil Klinik</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="{{ route('landingpage') }}#jadwal">Jadwal Dokter</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="{{ route('landingpage') }}#persyaratan">Alur & Persyaratan</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="{{ route('daftarantrian') }}">Daftar Antrian Online</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="{{ route('displayantrian') }}">Display Antrian</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-6 footer-links">
                        <h4>Layanan Unggulan</h4>
                        <ul>
                            <li><i class="bx bx-chevron-right"></i> <a href="{{ route('landingpage') }}#departments">Instalasi Gawat Darurat (24 Jam)</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="{{ route('landingpage') }}#departments">Poliklinik Penyakit Dalam</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="{{ route('landingpage') }}#departments">Poliklinik Jantung & Pembuluh Darah</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="{{ route('landingpage') }}#departments">Rawat Inap & Kamar VIP</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="{{ route('landingpage') }}#services">Echocardiography, EKG & Laboratorium</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-6 footer-newsletter">
                        <h4>Layanan Pasien & BPJS</h4>
                        <p>
                            {{ $klinik->namaPanjang() }} melayani pasien Umum, BPJS Kesehatan (JKN-KIS), dan Asuransi/Perusahaan Rekanan dengan sistem rekam medis terintegrasi SATUSEHAT Kemenkes RI.
                        </p>
                        <div class="mt-3">
                            <img src="{{ asset('img/logo_bpjs_panjang.png') }}" alt="BPJS Kesehatan" class="img-fluid bg-white p-2 rounded" style="max-height: 48px;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="copyright">
                &copy; {{ date('Y') }} Copyright <strong><span>{{ $klinik->namaPanjang() }}</span></strong>. All Rights Reserved
            </div>
        </div>
    </footer><!-- End Footer -->
