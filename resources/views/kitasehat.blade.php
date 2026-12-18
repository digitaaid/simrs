@extends('vendor.medico.master')
@section('title', 'Klinik Utama Kita Sehat - Ciledug, Cirebon')
@section('content')
    <!-- ======= Hero Section ======= -->
    <section id="hero">
        <div id="heroCarousel" data-bs-interval="5000" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <ol class="carousel-indicators" id="hero-carousel-indicators"></ol>
            <div class="carousel-inner" role="listbox">
                <!-- Slide 1 -->
                <div class="carousel-item active" style="background-image: url({{ asset('kitasehat/depan.jpg') }})">
                    <div class="container">
                        <h2>Selamat Datang di Klinik Utama Kita Sehat</h2>
                        <p>Fasilitas Pelayanan Kesehatan Tingkat Lanjutan di Ciledug, Kabupaten Cirebon. Kami berkomitmen
                            memberikan pelayanan kesehatan terbaik, aman, dan bermutu bagi Anda serta keluarga dengan
                            dukungan dokter spesialis berpengalaman dan fasilitas medis modern.</p>
                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                            <a href="{{ route('daftarantrian') }}" class="btn-get-started scrollto">Daftar Antrian Online</a>
                            <a href="#jadwal" class="btn-get-started scrollto" style="background: #2c4964;">Lihat Jadwal Dokter</a>
                        </div>
                    </div>
                </div>
                <!-- Slide 2 -->
                <div class="carousel-item" style="background-image: url({{ asset('kitasehat/ruangdokter.jpg') }})">
                    <div class="container">
                        <h2>Poliklinik Spesialis & Rawat Jalan</h2>
                        <p>Tersedia layanan Poliklinik Spesialis Penyakit Dalam, Spesialis Jantung & Pembuluh Darah,
                            serta pemeriksaan penunjang diagnostik EKG, Echocardiography (USG Jantung), dan Laboratorium
                            Klinik yang terintegrasi.</p>
                        <a href="#departments" class="btn-get-started scrollto">Jelajahi Poliklinik</a>
                    </div>
                </div>
                <!-- Slide 3 -->
                <div class="carousel-item" style="background-image: url({{ asset('kitasehat/igd.jpg') }})">
                    <div class="container">
                        <h2>Instalasi Gawat Darurat (IGD) 24 Jam</h2>
                        <p>Siaga 24 jam sehari, 7 hari seminggu untuk penanganan kegawatdaruratan medis secara cepat,
                            tepat, dan terpadu oleh tim dokter serta perawat bersertifikasi.</p>
                        <a href="#contact" class="btn-get-started scrollto">Hubungi IGD</a>
                    </div>
                </div>
                <!-- Slide 4 -->
                <div class="carousel-item" style="background-image: url({{ asset('kitasehat/ranap1.jpg') }})">
                    <div class="container">
                        <h2>Pelayanan Rawat Inap Nyaman & Terpantau 24 Jam</h2>
                        <p>Dilengkapi ruang perawatan yang bersih, nyaman, hingga kamar kelas VIP dengan pengawasan intensif
                            24 jam oleh tim dokter spesialis, dokter jaga, dan perawat profesional.</p>
                        <a href="#gallery" class="btn-get-started scrollto">Lihat Fasilitas Kamar</a>
                    </div>
                </div>
            </div>
            <a class="carousel-control-prev" href="#heroCarousel" role="button" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
            </a>
            <a class="carousel-control-next" href="#heroCarousel" role="button" data-bs-slide="next">
                <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
            </a>
        </div>
    </section><!-- End Hero -->

    <!-- ======= Featured Services Section ======= -->
    <section id="featured-services" class="featured-services">
        <div class="container" data-aos="fade-up">
            <div class="row">
                <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0">
                    <div class="icon-box w-100" data-aos="fade-up" data-aos-delay="100">
                        <div class="icon"><i class="fas fa-ambulance"></i></div>
                        <h4 class="title"><a href="#departments">IGD 24 Jam</a></h4>
                        <p class="description">Penanganan gawat darurat medis cepat dan responsif selama 24 jam setiap hari.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0">
                    <div class="icon-box w-100" data-aos="fade-up" data-aos-delay="200">
                        <div class="icon"><i class="fas fa-user-md"></i></div>
                        <h4 class="title"><a href="#departments">Poliklinik Spesialis</a></h4>
                        <p class="description">Konsultasi dokter Spesialis Penyakit Dalam, Spesialis Jantung, dan Dokter Umum.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0">
                    <div class="icon-box w-100" data-aos="fade-up" data-aos-delay="300">
                        <div class="icon"><i class="fas fa-procedures"></i></div>
                        <h4 class="title"><a href="#departments">Rawat Inap & VIP</a></h4>
                        <p class="description">Kamar perawatan bersih dan nyaman dengan pemantauan medis intensif 24 jam.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0">
                    <div class="icon-box w-100" data-aos="fade-up" data-aos-delay="400">
                        <div class="icon"><i class="fas fa-heartbeat"></i></div>
                        <h4 class="title"><a href="#services">Penunjang & Lab</a></h4>
                        <p class="description">Pemeriksaan EKG, Echocardiography (USG Jantung), Laboratorium, & Instalasi Farmasi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- End Featured Services Section -->

    <!-- ======= Cta Section ======= -->
    <section id="cta" class="cta">
        <div class="container" data-aos="zoom-in">
            <div class="text-center">
                <h3>Butuh Bantuan Medis Darurat atau Ingin Daftar Poliklinik?</h3>
                <p>Tim Instalasi Gawat Darurat (IGD) Klinik Utama Kita Sehat Ciledug siap melayani 24 jam. Untuk kunjungan
                    rawat jalan (Pasien Umum maupun BPJS Kesehatan / JKN), Anda dapat mengambil nomor antrian secara online
                    tanpa harus mengantri lama di loket pendaftaran.</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap mt-3">
                    <a class="cta-btn scrollto" href="{{ route('daftarantrian') }}">
                        <i class="bi bi-calendar-check me-1"></i> Daftar Antrian Online
                    </a>
                    <a class="cta-btn" href="https://wa.me/6281220877566" target="_blank" rel="noopener">
                        <i class="bi bi-whatsapp me-1"></i> Hubungi WhatsApp (0812-2087-7566)
                    </a>
                </div>
            </div>
        </div>
    </section><!-- End Cta Section -->

    <!-- ======= About Us Section ======= -->
    <section id="about" class="about">
        <div class="container" data-aos="fade-up">
            <div class="section-title">
                <h2>Profil Klinik Utama Kita Sehat</h2>
                <p>Klinik Utama Kita Sehat mulai beroperasi sejak tahun 2023 di bawah naungan <strong>PT. Kita Sehat Mulia</strong>,
                    hadir untuk memenuhi kebutuhan layanan kesehatan spesialistik bagi masyarakat Cirebon Timur dan sekitarnya.</p>
            </div>

            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <img src="{{ asset('kitasehat/fotodepankitasehat.jpg') }}" class="img-fluid w-100 rounded shadow-sm"
                        alt="Gedung Klinik Utama Kita Sehat Ciledug Cirebon">
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0 content" data-aos="fade-left">
                    <h3>Mitra Kesehatan Terpercaya di Ciledug, Kabupaten Cirebon</h3>
                    <p class="fst-italic">
                        Berlokasi strategis di Jl. Raya Merdeka Utama Ciledug (dekat akses Pintu Tol Ciledug), Klinik Utama
                        Kita Sehat menghadirkan akses pelayanan kesehatan tingkat lanjutan yang cepat, ramah, dan terintegrasi.
                    </p>
                    <ul>
                        <li><i class="bi bi-check-circle"></i> <strong>Pelayanan Komprehensif:</strong> Meliputi Instalasi Gawat Darurat (IGD) 24 Jam, Poliklinik Rawat Jalan Spesialis, Rawat Inap, Farmasi, dan Laboratorium.</li>
                        <li><i class="bi bi-check-circle"></i> <strong>Didukung Dokter Spesialis & Fasilitas Diagnostik:</strong> Tersedia layanan Spesialis Penyakit Dalam dan Spesialis Jantung dengan fasilitas EKG serta Echocardiography.</li>
                        <li><i class="bi bi-check-circle"></i> <strong>Melayani Pasien BPJS Kesehatan (JKN) & Umum:</strong> Terintegrasi penuh dengan sistem Antrean Online Mobile JKN, VClaim BPJS Kesehatan, dan platform SATUSEHAT Kementerian Kesehatan RI.</li>
                    </ul>
                    <p>
                        Dengan mengutamakan keselamatan pasien (<em>patient safety</em>) serta kenyamanan keluarga, kami terus
                        berinovasi melalui sistem informasi manajemen klinik digital agar proses pendaftaran, pemeriksaan medis,
                        hingga pelayanan obat berjalan lebih cepat dan transparan.
                    </p>
                </div>
            </div>
        </div>
    </section><!-- End About Us Section -->

    <!-- ======= Counts Section ======= -->
    <section id="counts" class="counts">
        <div class="container" data-aos="fade-up">
            <div class="row no-gutters">
                <div class="col-lg-3 col-md-6 d-md-flex align-items-md-stretch">
                    <div class="count-box">
                        <i class="fas fa-user-md"></i>
                        <span data-purecounter-start="0" data-purecounter-end="{{ max($dokters->count(), 5) }}"
                            data-purecounter-duration="1" class="purecounter"></span>
                        <p><strong>Dokter & Spesialis</strong> siap melayani pemeriksaan medis secara profesional dan empati</p>
                        <a href="#doctors">Lihat Tim Dokter &raquo;</a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 d-md-flex align-items-md-stretch">
                    <div class="count-box">
                        <i class="far fa-hospital"></i>
                        <span data-purecounter-start="0" data-purecounter-end="{{ max($units->count(), 6) }}"
                            data-purecounter-duration="1" class="purecounter"></span>
                        <p><strong>Unit Pelayanan</strong> mencakup Poliklinik Spesialis, IGD, Rawat Inap, Lab, & Farmasi</p>
                        <a href="#departments">Lihat Poliklinik &raquo;</a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 d-md-flex align-items-md-stretch">
                    <div class="count-box">
                        <i class="fas fa-clock"></i>
                        <span data-purecounter-start="0" data-purecounter-end="24" data-purecounter-duration="1"
                            class="purecounter"></span>
                        <p><strong>Jam Layanan IGD & Ranap</strong> siaga setiap hari untuk penanganan darurat & perawatan</p>
                        <a href="#contact">Hubungi Kami &raquo;</a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 d-md-flex align-items-md-stretch">
                    <div class="count-box">
                        <i class="fas fa-id-card-alt"></i>
                        <span data-purecounter-start="0" data-purecounter-end="100" data-purecounter-duration="1"
                            class="purecounter"></span>
                        <p><strong>% Terintegrasi Digital</strong> Rekam Medis Elektronik (RME), BPJS Kesehatan, & SATUSEHAT</p>
                        <a href="{{ route('daftarantrian') }}">Daftar Online &raquo;</a>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- End Counts Section -->

    <!-- ======= Features Section ======= -->
    <section id="features" class="features">
        <div class="container" data-aos="fade-up">
            <div class="row">
                <div class="col-lg-6 order-2 order-lg-1" data-aos="fade-right">
                    <div class="icon-box mt-5 mt-lg-0">
                        <i class="bx bx-plus-medical"></i>
                        <h4>Mitra Resmi BPJS Kesehatan (JKN-KIS)</h4>
                        <p>Melayani peserta BPJS Kesehatan rujukan FKTP maupun kondisi gawat darurat sesuai prosedur dan ketentuan JKN yang berlaku.</p>
                    </div>
                    <div class="icon-box mt-5">
                        <i class="bx bx-pulse"></i>
                        <h4>Diagnostik Jantung & Penyakit Dalam Lengkap</h4>
                        <p>Dilengkapi perangkat Elektrokardiografi (EKG), Echocardiography (USG Jantung), dan laboratorium klinik untuk penegakan diagnosis yang akurat.</p>
                    </div>
                    <div class="icon-box mt-5">
                        <i class="bx bx-mobile-alt"></i>
                        <h4>Antrian Online & Anjungan Mandiri</h4>
                        <p>Kemudahan pendaftaran dari rumah melalui website atau Mobile JKN, serta fasilitas check-in cepat di anjungan mandiri klinik.</p>
                    </div>
                    <div class="icon-box mt-5">
                        <i class="bx bx-shield-quarter"></i>
                        <h4>Lokasi Strategis & Fasilitas Nyaman</h4>
                        <p>Terletak di jalur utama Ciledug, Cirebon Timur (dekat akses pintu tol Ciledug) dengan ruang tunggu ber-AC, parkir luas, dan kamar rawat inap bersih.</p>
                    </div>
                </div>
                <div class="image col-lg-6 order-1 order-lg-2 rounded"
                    style='background-image: url("{{ asset('kitasehat/pendaftaran.jpg') }}"); background-size: cover; background-position: center;'
                    data-aos="zoom-in">
                </div>
            </div>
        </div>
    </section><!-- End Features Section -->

    <!-- ======= Services Section ======= -->
    <section id="services" class="services">
        <div class="container" data-aos="fade-up">
            <div class="section-title">
                <h2>Layanan & Fasilitas Medis</h2>
                <p>Klinik Utama Kita Sehat menyediakan layanan kesehatan terpadu mulai dari penanganan gawat darurat,
                    konsultasi spesialistik, perawatan inap, hingga pemeriksaan penunjang diagnostik.</p>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6 icon-box" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon"><i class="fas fa-ambulance"></i></div>
                    <h4 class="title"><a href="#departments">Instalasi Gawat Darurat (IGD) 24 Jam</a></h4>
                    <p class="description">Pelayanan medis darurat 24 jam dengan ruang tindakan lengkap, observasi intensif,
                        triase cepat, serta penanganan kasus akut maupun trauma.</p>
                </div>
                <div class="col-lg-4 col-md-6 icon-box" data-aos="zoom-in" data-aos-delay="200">
                    <div class="icon"><i class="fas fa-stethoscope"></i></div>
                    <h4 class="title"><a href="#departments">Klinik Spesialis Penyakit Dalam</a></h4>
                    <p class="description">Konsultasi, pemeriksaan, dan tata laksana komprehensif untuk penyakit metabolik,
                        diabetes, hipertensi, gangguan pencernaan, infeksi, dan penyakit organ dalam lainnya.</p>
                </div>
                <div class="col-lg-4 col-md-6 icon-box" data-aos="zoom-in" data-aos-delay="300">
                    <div class="icon"><i class="fas fa-heartbeat"></i></div>
                    <h4 class="title"><a href="#departments">Klinik Spesialis Jantung & Pembuluh Darah</a></h4>
                    <p class="description">Pemeriksaan kesehatan jantung dan kardiovaskular yang didukung fasilitas
                        rekam jantung (EKG) serta Echocardiography (USG Jantung).</p>
                </div>
                <div class="col-lg-4 col-md-6 icon-box" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon"><i class="fas fa-procedures"></i></div>
                    <h4 class="title"><a href="#departments">Instalasi Rawat Inap & Kamar VIP</a></h4>
                    <p class="description">Layanan perawatan inap dengan pilihan kamar reguler hingga VIP yang bersih dan tenang,
                        didampingi visite dokter spesialis dan asuhan keperawatan 24 jam.</p>
                </div>
                <div class="col-lg-4 col-md-6 icon-box" data-aos="zoom-in" data-aos-delay="200">
                    <div class="icon"><i class="fas fa-vials"></i></div>
                    <h4 class="title"><a href="#departments">Laboratorium & Medical Check-Up (MCU)</a></h4>
                    <p class="description">Pemeriksaan darah rutin, kimia klinik, profil lipid, fungsi hati/ginjal, skrining
                        kesehatan berkala (MCU), serta layanan sentra vaksinasi.</p>
                </div>
                <div class="col-lg-4 col-md-6 icon-box" data-aos="zoom-in" data-aos-delay="300">
                    <div class="icon"><i class="fas fa-pills"></i></div>
                    <h4 class="title"><a href="#departments">Instalasi Farmasi & Apotek</a></h4>
                    <p class="description">Penyediaan obat-obatan lengkap dan terjamin keasliannya di bawah pengawasan
                        Apoteker profesional, melayani resep rawat jalan, IGD, rawat inap, dan PRB BPJS.</p>
                </div>
            </div>
        </div>
    </section><!-- End Services Section -->

    <!-- ======= Departments / Poliklinik Section ======= -->
    <section id="departments" class="departments section-bg">
        <div class="container" data-aos="fade-up">
            <div class="section-title">
                <h2>Poliklinik & Unit Pelayanan</h2>
                <p>Kenali lebih dekat fasilitas di setiap unit pelayanan Klinik Utama Kita Sehat Ciledug, Cirebon.</p>
            </div>

            <div class="row" data-aos="fade-up" data-aos-delay="100">
                <div class="col-lg-4 mb-5 mb-lg-0">
                    <ul class="nav nav-tabs flex-column">
                        <li class="nav-item">
                            <a class="nav-link active show" data-bs-toggle="tab" data-bs-target="#tab-1">
                                <h4>Poliklinik Rawat Jalan</h4>
                                <p>Klinik Spesialis Penyakit Dalam & Spesialis Jantung.</p>
                            </a>
                        </li>
                        <li class="nav-item mt-2">
                            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-2">
                                <h4>Instalasi Rawat Inap</h4>
                                <p>Kamar perawatan pasien reguler & VIP dengan pemantauan 24 jam.</p>
                            </a>
                        </li>
                        <li class="nav-item mt-2">
                            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-3">
                                <h4>Instalasi Gawat Darurat (IGD)</h4>
                                <p>Penanganan kegawatdaruratan medis & tindakan 24 jam.</p>
                            </a>
                        </li>
                        <li class="nav-item mt-2">
                            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-4">
                                <h4>Diagnostik, Lab & Farmasi</h4>
                                <p>Pemeriksaan EKG, Echocardiography, Laboratorium, dan Apotek.</p>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-8">
                    <div class="tab-content">
                        <div class="tab-pane active show" id="tab-1">
                            <h3>Poliklinik Rawat Jalan Spesialis</h3>
                            <p class="fst-italic">Pelayanan konsultasi dan pemeriksaan rawat jalan yang nyaman, tepat waktu,
                                dan terintegrasi dengan Rekam Medis Elektronik.</p>
                            <img src="{{ asset('kitasehat/ruangdokter.jpg') }}" alt="Ruang Poliklinik Klinik Utama Kita Sehat"
                                class="img-fluid rounded">
                            <p>Poliklinik Rawat Jalan Klinik Utama Kita Sehat melayani pasien Umum maupun peserta BPJS Kesehatan (JKN).
                                Layanan unggulan kami meliputi <strong>Poliklinik Spesialis Penyakit Dalam</strong> dan
                                <strong>Poliklinik Spesialis Jantung & Pembuluh Darah</strong>. Setiap ruang periksa dirancang
                                untuk menjaga privasi dan kenyamanan pasien saat berkonsultasi maupun menjalani pemeriksaan fisik.</p>
                        </div>
                        <div class="tab-pane" id="tab-2">
                            <h3>Instalasi Rawat Inap</h3>
                            <p class="fst-italic">Fasilitas ruang rawat inap yang bersih, tenang, dan dilengkapi peralatan medis
                                standar klinik utama untuk mendukung pemulihan pasien secara optimal.</p>
                            <img src="{{ asset('kitasehat/ranap2.jpg') }}" alt="Ruang Rawat Inap Klinik Utama Kita Sehat"
                                class="img-fluid rounded">
                            <p>Tersedia pilihan ruang perawatan reguler hingga <strong>Kamar Rawat Inap VIP</strong>. Pasien rawat inap
                                mendapatkan pemantauan kondisi klinis 24 jam oleh perawat dan dokter jaga, kunjungan berkala (visite)
                                dokter spesialis penanggung jawab pelayanan (DPJP), serta layanan gizi dan farmasi terpadu.</p>
                        </div>
                        <div class="tab-pane" id="tab-3">
                            <h3>Instalasi Gawat Darurat (IGD) 24 Jam</h3>
                            <p class="fst-italic">Siap melayani kondisi darurat medis kapan pun dibutuhkan, 24 jam sehari dan
                                7 hari seminggu.</p>
                            <img src="{{ asset('kitasehat/igd.jpg') }}" alt="IGD 24 Jam Klinik Utama Kita Sehat"
                                class="img-fluid rounded">
                            <p>Unit IGD Klinik Utama Kita Sehat dilengkapi dengan tempat tidur tindakan dan observasi, peralatan
                                resusitasi, oksigenasi, nebulizer, rekam jantung (EKG) darurat, serta tim dokter dan perawat terlatih
                                untuk memberikan pertolongan pertama yang cepat dan akurat sebelum tindakan lanjutan atau rawat inap.</p>
                        </div>
                        <div class="tab-pane" id="tab-4">
                            <h3>Penunjang Diagnostik, Ruang Tindakan & Farmasi</h3>
                            <p class="fst-italic">Dukungan fasilitas diagnostik modern untuk membantu dokter menegakkan diagnosis
                                secara cepat dan akurat.</p>
                            <img src="{{ asset('kitasehat/ruangtindakan.jpg') }}" alt="Ruang Tindakan & Penunjang"
                                class="img-fluid rounded">
                            <p>Klinik Utama Kita Sehat menyediakan layanan pemeriksaan <strong>Elektrokardiogram (EKG)</strong>,
                                <strong>Echocardiography (USG Jantung)</strong>, <strong>Laboratorium Klinik</strong>,
                                <strong>Medical Check-Up (MCU)</strong>, <strong>Vaksinasi</strong>, serta <strong>Instalasi Farmasi</strong>
                                yang terhubung langsung dengan resep elektronik dokter sehingga waktu tunggu obat menjadi lebih singkat.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- End Departments Section -->

    <!-- ======= Jadwal Dokter Section ======= -->
    <section id="jadwal" class="appointment">
        <div class="container" data-aos="fade-up">
            <div class="section-title">
                <h2>Jadwal Praktik Dokter</h2>
                <p>Berikut adalah jadwal praktik dokter di Klinik Utama Kita Sehat Ciledug, Cirebon. Jadwal dapat berubah
                    sewaktu-waktu; silakan hubungi WhatsApp kami atau cek melalui halaman pendaftaran online untuk konfirmasi kehadiran dokter hari ini.</p>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle mb-0">
                            <thead style="background-color: #3fbbc0; color: #fff;">
                                <tr>
                                    <th class="py-3 px-4">Hari</th>
                                    <th class="py-3 px-4">Poliklinik / Unit</th>
                                    <th class="py-3 px-4">Nama Dokter</th>
                                    <th class="py-3 px-4">Jam Praktik</th>
                                    <th class="py-3 px-4 text-center">Status / Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($jadwals as $item)
                                    <tr>
                                        <td class="px-4 fw-bold">{{ $item->namahari ?? $item->hari }}</td>
                                        <td class="px-4">
                                            <span class="badge bg-info text-dark">{{ $item->namapoli }}</span>
                                        </td>
                                        <td class="px-4 fw-semibold">{{ $item->namadokter }}</td>
                                        <td class="px-4"><i class="bi bi-clock me-1 text-muted"></i> {{ $item->jampraktek }} WIB</td>
                                        <td class="px-4 text-center">
                                            @if ($item->libur)
                                                <span class="badge bg-danger">Sedang Libur</span>
                                            @else
                                                <a href="{{ route('daftarantrian') }}" class="btn btn-sm text-white"
                                                    style="background-color: #3fbbc0;">
                                                    Daftar Online
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="px-4 fw-bold">Senin - Jumat</td>
                                        <td class="px-4"><span class="badge bg-info text-dark">POLI PENYAKIT DALAM</span></td>
                                        <td class="px-4 fw-semibold">dr. Doddy Rizqi Nugraha, Sp.PD</td>
                                        <td class="px-4"><i class="bi bi-clock me-1 text-muted"></i> 15:00 WIB - Selesai</td>
                                        <td class="px-4 text-center">
                                            <a href="{{ route('daftarantrian') }}" class="btn btn-sm text-white"
                                                style="background-color: #3fbbc0;">Daftar Online</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 fw-bold">Senin - Sabtu</td>
                                        <td class="px-4"><span class="badge bg-info text-dark">POLI JANTUNG & PEMBULUH DARAH</span></td>
                                        <td class="px-4 fw-semibold">Dokter Spesialis Jantung & Pembuluh Darah (Sp.JP)</td>
                                        <td class="px-4"><i class="bi bi-clock me-1 text-muted"></i> Sesuai Jadwal / Perjanjian</td>
                                        <td class="px-4 text-center">
                                            <a href="https://wa.me/6281220877566" target="_blank" rel="noopener"
                                                class="btn btn-sm btn-outline-secondary">Konfirmasi WA</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 fw-bold">Setiap Hari (24 Jam)</td>
                                        <td class="px-4"><span class="badge bg-danger">IGD & RAWAT INAP 24 JAM</span></td>
                                        <td class="px-4 fw-semibold">Tim Dokter Jaga IGD & Rawat Inap</td>
                                        <td class="px-4"><i class="bi bi-clock me-1 text-muted"></i> 24 Jam Non-Stop</td>
                                        <td class="px-4 text-center">
                                            <span class="badge bg-success">Siaga 24 Jam</span>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- End Jadwal Dokter Section -->

    <!-- ======= Persyaratan & Alur Pendaftaran Section ======= -->
    <section id="persyaratan" class="pricing section-bg">
        <div class="container" data-aos="fade-up">
            <div class="section-title">
                <h2>Persyaratan & Alur Berobat</h2>
                <p>Untuk kelancaran proses administrasi dan pelayanan di Klinik Utama Kita Sehat, mohon menyiapkan dokumen
                    persyaratan berikut sesuai dengan jenis kunjungan Anda.</p>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="box h-100 text-start" data-aos="fade-up" data-aos-delay="100">
                        <h3 class="text-center">Pasien Umum / Tunai</h3>
                        <div class="text-center mb-3">
                            <i class="fas fa-user-check fa-3x" style="color: #3fbbc0;"></i>
                        </div>
                        <ul class="text-start px-3">
                            <li><i class="bi bi-check2-circle text-success me-1"></i> Kartu Identitas asli (KTP / KIA / KK bagi pasien anak).</li>
                            <li><i class="bi bi-check2-circle text-success me-1"></i> Kartu Berobat / Nomor Rekam Medis Klinik Utama Kita Sehat (bagi pasien lama).</li>
                            <li><i class="bi bi-check2-circle text-success me-1"></i> Bukti Kode Booking (jika mendaftar melalui Antrian Online Website/WhatsApp).</li>
                            <li><i class="bi bi-check2-circle text-success me-1"></i> Hasil pemeriksaan laboratorium atau penunjang sebelumnya (bila ada).</li>
                        </ul>
                        <div class="btn-wrap text-center mt-auto">
                            <a href="{{ route('daftarantrian') }}" class="btn-buy">Daftar Pasien Umum</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mt-4 mt-md-0">
                    <div class="box featured h-100 text-start" data-aos="fade-up" data-aos-delay="200">
                        <h3 class="text-center">Pasien BPJS Kesehatan (JKN)</h3>
                        <div class="text-center mb-3">
                            <i class="fas fa-id-card fa-3x" style="color: #3fbbc0;"></i>
                        </div>
                        <ul class="text-start px-3">
                            <li><i class="bi bi-check2-circle text-success me-1"></i> Kartu BPJS Kesehatan / JKN-KIS aktif (atau kartu digital di aplikasi Mobile JKN) & KTP asli.</li>
                            <li><i class="bi bi-check2-circle text-success me-1"></i> Surat Rujukan aktif dari FKTP (Puskesmas / Klinik Pratama / Dokter Keluarga).</li>
                            <li><i class="bi bi-check2-circle text-success me-1"></i> Surat Kontrol asli dari Klinik Utama Kita Sehat (bagi pasien kunjungan kontrol ulang).</li>
                            <li><i class="bi bi-check2-circle text-success me-1"></i> Melakukan perekaman sidik jari (<em>fingerprint</em>) / validasi biometrik di anjungan pendaftaran.</li>
                        </ul>
                        <div class="btn-wrap text-center mt-auto">
                            <a href="{{ route('daftarantrian') }}" class="btn-buy">Daftar Antrian BPJS</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-12 mt-4 mt-lg-0">
                    <div class="box h-100 text-start" data-aos="fade-up" data-aos-delay="300">
                        <h3 class="text-center">Pasien Gawat Darurat (IGD)</h3>
                        <div class="text-center mb-3">
                            <i class="fas fa-ambulance fa-3x text-danger"></i>
                        </div>
                        <ul class="text-start px-3">
                            <li><i class="bi bi-check2-circle text-success me-1"></i> Pasien langsung menuju ruang <strong>IGD 24 Jam</strong> untuk dilakukan Triase & penanganan medis segera.</li>
                            <li><i class="bi bi-check2-circle text-success me-1"></i> Keluarga/pendamping melakukan pendaftaran di loket dengan membawa KTP / KK & Kartu BPJS Kesehatan.</li>
                            <li><i class="bi bi-check2-circle text-success me-1"></i> Untuk peserta BPJS Kesehatan, penjaminan IGD berlaku tanpa surat rujukan apabila memenuhi kriteria gawat darurat medis BPJS.</li>
                        </ul>
                        <div class="btn-wrap text-center mt-auto">
                            <a href="https://wa.me/6281220877566" target="_blank" rel="noopener" class="btn-buy">Hubungi IGD 24 Jam</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- End Persyaratan Section -->

    <!-- ======= Doctors Section ======= -->
    <section id="doctors" class="doctors">
        <div class="container" data-aos="fade-up">
            <div class="section-title">
                <h2>Tim Dokter Kami</h2>
                <p>Tim dokter Klinik Utama Kita Sehat terdiri dari dokter spesialis dan dokter umum yang berdedikasi serta
                    berpengalaman dalam memberikan pelayanan medis secara profesional dan empati.</p>
            </div>
            <div class="row justify-content-center">
                @forelse ($dokters as $dr)
                    <div class="col-lg-3 col-md-6 d-flex align-items-stretch mb-4">
                        <div class="member w-100" data-aos="fade-up" data-aos-delay="100">
                            <div class="member-img">
                                @if ($dr->gender == 'P')
                                    <img src="{{ asset('img/dr-female.jpg') }}" width="100%"
                                        class="img-fluid max-width" alt="{{ $dr->nama }}">
                                @else
                                    <img src="{{ asset('img/dr-male.jpg') }}" width="100%" class="img-fluid max-width"
                                        alt="{{ $dr->nama }}">
                                @endif
                            </div>
                            <div class="member-info">
                                <h4>{{ $dr->nama }}</h4>
                                <span>{{ $dr->title ?? 'Dokter Klinik Utama Kita Sehat' }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-lg-3 col-md-6 d-flex align-items-stretch mb-4">
                        <div class="member w-100" data-aos="fade-up" data-aos-delay="100">
                            <div class="member-img">
                                <img src="{{ asset('img/dr-male.jpg') }}" width="100%" class="img-fluid max-width"
                                    alt="dr. Doddy Rizqi Nugraha, Sp.PD">
                            </div>
                            <div class="member-info">
                                <h4>dr. Doddy Rizqi Nugraha, Sp.PD</h4>
                                <span>Dokter Spesialis Penyakit Dalam</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 d-flex align-items-stretch mb-4">
                        <div class="member w-100" data-aos="fade-up" data-aos-delay="200">
                            <div class="member-img">
                                <img src="{{ asset('img/dr-male.jpg') }}" width="100%" class="img-fluid max-width"
                                    alt="Dokter Spesialis Jantung">
                            </div>
                            <div class="member-info">
                                <h4>Tim Dokter Spesialis Jantung</h4>
                                <span>Poliklinik Jantung & Pembuluh Darah</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 d-flex align-items-stretch mb-4">
                        <div class="member w-100" data-aos="fade-up" data-aos-delay="300">
                            <div class="member-img">
                                <img src="{{ asset('img/dr-female.jpg') }}" width="100%" class="img-fluid max-width"
                                    alt="Tim Dokter Umum & IGD">
                            </div>
                            <div class="member-info">
                                <h4>Tim Dokter Umum & IGD</h4>
                                <span>Pelayanan IGD 24 Jam & Rawat Inap</span>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section><!-- End Doctors Section -->

    <!-- ======= Gallery Section ======= -->
    <section id="gallery" class="gallery section-bg">
        <div class="container" data-aos="fade-up">
            <div class="section-title">
                <h2>Galeri Fasilitas Klinik</h2>
                <p>Potret gedung dan fasilitas pelayanan medis di Klinik Utama Kita Sehat Ciledug, Kabupaten Cirebon.</p>
            </div>

            <div class="gallery-slider swiper">
                <div class="swiper-wrapper align-items-center">
                    <div class="swiper-slide">
                        <a class="gallery-lightbox" href="{{ asset('kitasehat/depan.jpg') }}"
                            title="Gedung Klinik Utama Kita Sehat">
                            <img src="{{ asset('kitasehat/depan.jpg') }}" class="img-fluid rounded"
                                alt="Gedung Klinik Utama Kita Sehat">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="gallery-lightbox" href="{{ asset('kitasehat/fotodepankitasehat.jpg') }}"
                            title="Tampak Depan Klinik Utama Kita Sehat">
                            <img src="{{ asset('kitasehat/fotodepankitasehat.jpg') }}" class="img-fluid rounded"
                                alt="Tampak Depan Klinik Utama Kita Sehat">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="gallery-lightbox" href="{{ asset('kitasehat/pendaftaran.jpg') }}"
                            title="Loket Pendaftaran & Informasi">
                            <img src="{{ asset('kitasehat/pendaftaran.jpg') }}" class="img-fluid rounded"
                                alt="Loket Pendaftaran & Informasi">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="gallery-lightbox" href="{{ asset('kitasehat/igd.jpg') }}"
                            title="Instalasi Gawat Darurat (IGD) 24 Jam">
                            <img src="{{ asset('kitasehat/igd.jpg') }}" class="img-fluid rounded"
                                alt="Instalasi Gawat Darurat (IGD) 24 Jam">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="gallery-lightbox" href="{{ asset('kitasehat/ruangdokter.jpg') }}"
                            title="Ruang Konsultasi Poliklinik Dokter Spesialis">
                            <img src="{{ asset('kitasehat/ruangdokter.jpg') }}" class="img-fluid rounded"
                                alt="Ruang Konsultasi Poliklinik Dokter Spesialis">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="gallery-lightbox" href="{{ asset('kitasehat/ruangdokter2.jpg') }}"
                            title="Ruang Pemeriksaan Poliklinik">
                            <img src="{{ asset('kitasehat/ruangdokter2.jpg') }}" class="img-fluid rounded"
                                alt="Ruang Pemeriksaan Poliklinik">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="gallery-lightbox" href="{{ asset('kitasehat/ruangtindakan.jpg') }}"
                            title="Ruang Tindakan & Diagnostik Medis">
                            <img src="{{ asset('kitasehat/ruangtindakan.jpg') }}" class="img-fluid rounded"
                                alt="Ruang Tindakan & Diagnostik Medis">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="gallery-lightbox" href="{{ asset('kitasehat/ranap1.jpg') }}"
                            title="Fasilitas Kamar Rawat Inap">
                            <img src="{{ asset('kitasehat/ranap1.jpg') }}" class="img-fluid rounded"
                                alt="Fasilitas Kamar Rawat Inap">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="gallery-lightbox" href="{{ asset('kitasehat/ranap2.jpg') }}"
                            title="Ruang Perawatan Pasien Rawat Inap">
                            <img src="{{ asset('kitasehat/ranap2.jpg') }}" class="img-fluid rounded"
                                alt="Ruang Perawatan Pasien Rawat Inap">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="gallery-lightbox" href="{{ asset('kitasehat/ranapvip.jpg') }}"
                            title="Kamar Rawat Inap VIP">
                            <img src="{{ asset('kitasehat/ranapvip.jpg') }}" class="img-fluid rounded"
                                alt="Kamar Rawat Inap VIP">
                        </a>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section><!-- End Gallery Section -->

    <!-- ======= Frequently Asked Questions Section ======= -->
    <section id="faq" class="faq">
        <div class="container" data-aos="fade-up">
            <div class="section-title">
                <h2>Pertanyaan yang Sering Diajukan (FAQ)</h2>
                <p>Informasi seputar layanan pendaftaran, jam operasional, dan penjaminan BPJS Kesehatan di Klinik Utama Kita Sehat.</p>
            </div>

            <ul class="faq-list">
                <li>
                    <div data-bs-toggle="collapse" class="collapsed question" href="#faq1">
                        Apakah Klinik Utama Kita Sehat melayani pasien BPJS Kesehatan (JKN-KIS)?
                        <i class="bi bi-chevron-down icon-show"></i><i class="bi bi-chevron-up icon-close"></i>
                    </div>
                    <div id="faq1" class="collapse" data-bs-parent=".faq-list">
                        <p>
                            Ya, Klinik Utama Kita Sehat melayani peserta BPJS Kesehatan (JKN-KIS). Untuk pemeriksaan
                            Poliklinik Spesialis Rawat Jalan, pastikan Anda membawa Surat Rujukan aktif dari Fasilitas
                            Kesehatan Tingkat Pertama (Puskesmas/Klinik Pratama) atau Surat Kontrol yang masih berlaku,
                            serta KTP/Kartu BPJS untuk validasi sidik jari (<em>fingerprint</em>).
                        </p>
                    </div>
                </li>

                <li>
                    <div data-bs-toggle="collapse" href="#faq2" class="collapsed question">
                        Bagaimana cara mendaftar antrian poliklinik secara online?
                        <i class="bi bi-chevron-down icon-show"></i><i class="bi bi-chevron-up icon-close"></i>
                    </div>
                    <div id="faq2" class="collapse" data-bs-parent=".faq-list">
                        <p>
                            Anda dapat mendaftar secara online melalui tombol <strong>"Daftar Antrian Online"</strong> di
                            website ini dengan memasukkan NIK dan memilih jadwal dokter, atau melalui aplikasi
                            <strong>Mobile JKN</strong> bagi peserta BPJS Kesehatan. Setelah mendapatkan Kode Booking,
                            silakan lakukan <em>check-in</em> di anjungan mandiri klinik saat tiba di lokasi.
                        </p>
                    </div>
                </li>

                <li>
                    <div data-bs-toggle="collapse" href="#faq3" class="collapsed question">
                        Berapa jam operasional IGD dan Poliklinik di Klinik Utama Kita Sehat?
                        <i class="bi bi-chevron-down icon-show"></i><i class="bi bi-chevron-up icon-close"></i>
                    </div>
                    <div id="faq3" class="collapse" data-bs-parent=".faq-list">
                        <p>
                            Pelayanan <strong>Instalasi Gawat Darurat (IGD), Rawat Inap, Farmasi IGD, dan Laboratorium Darurat</strong>
                            buka selama <strong>24 jam setiap hari</strong> (termasuk hari Minggu dan libur nasional).
                            Sedangkan untuk layanan <strong>Poliklinik Spesialis Rawat Jalan</strong> beroperasi hari
                            Senin s.d. Sabtu sesuai dengan jadwal praktik masing-masing dokter spesialis.
                        </p>
                    </div>
                </li>

                <li>
                    <div data-bs-toggle="collapse" href="#faq4" class="collapsed question">
                        Pemeriksaan penunjang jantung apa saja yang tersedia di klinik?
                        <i class="bi bi-chevron-down icon-show"></i><i class="bi bi-chevron-up icon-close"></i>
                    </div>
                    <div id="faq4" class="collapse" data-bs-parent=".faq-list">
                        <p>
                            Klinik Utama Kita Sehat menyediakan layanan Poliklinik Jantung dan Penyakit Dalam yang dilengkapi
                            dengan pemeriksaan <strong>EKG (Elektrokardiografi / Rekam Jantung)</strong>,
                            <strong>Echocardiography (USG Jantung)</strong>, serta pemeriksaan laboratorium penunjang kardiovaskular.
                        </p>
                    </div>
                </li>

                <li>
                    <div data-bs-toggle="collapse" href="#faq5" class="collapsed question">
                        Di mana lokasi persis Klinik Utama Kita Sehat Ciledug?
                        <i class="bi bi-chevron-down icon-show"></i><i class="bi bi-chevron-up icon-close"></i>
                    </div>
                    <div id="faq5" class="collapse" data-bs-parent=".faq-list">
                        <p>
                            Klinik Utama Kita Sehat beralamat di <strong>Jl. Raya Merdeka Utama (Jl. Merdeka Utara),
                            Desa Ciledug Kulon, Kecamatan Ciledug, Kabupaten Cirebon, Jawa Barat 45188</strong>.
                            Lokasinya sangat strategis di jalur utama Ciledug dan tidak jauh dari akses Pintu Tol Ciledug.
                        </p>
                    </div>
                </li>
            </ul>
        </div>
    </section><!-- End Frequently Asked Questions Section -->

    <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact section-bg">
        <div class="container">
            <div class="section-title">
                <h2>Kontak & Lokasi Kami</h2>
                <p>Hubungi layanan informasi dan pendaftaran Klinik Utama Kita Sehat Ciledug, Cirebon atau kunjungi langsung
                    lokasi kami melalui panduan peta di bawah ini.</p>
            </div>
        </div>
        <div>
            <iframe style="border:0; width: 100%; height: 350px;"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d247.5594178785326!2d108.75051453684007!3d-6.8965020672288615!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f0925960fd16f%3A0x7bf3a09815473d47!2sKlinik%20Utama%20Kita%20Sehat!5e0!3m2!1sid!2sid!4v1715662862407!5m2!1sid!2sid"
                frameborder="0" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <div class="container">
            <div class="row mt-5">
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="info-box h-100">
                                <i class="bx bx-map"></i>
                                <h3>Alamat Klinik</h3>
                                <p>
                                    Jl. Raya Merdeka Utama Ciledug, Desa Ciledug Kulon,<br>
                                    Kec. Ciledug, Kabupaten Cirebon, Jawa Barat 45188
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4 mt-4 mt-md-0">
                            <div class="info-box h-100">
                                <i class="bx bx-phone-call"></i>
                                <h3>Telepon & WhatsApp</h3>
                                <p>
                                    WhatsApp: <a href="https://wa.me/6281220877566" target="_blank" rel="noopener">0812-2087-7566</a><br>
                                    Telepon: <a href="tel:02318844992">(0231) 8844992</a>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4 mt-4 mt-md-0">
                            <div class="info-box h-100">
                                <i class="bx bx-globe"></i>
                                <h3>Website & Media Sosial</h3>
                                <p>
                                    Website: <a href="https://simrs.example.com" target="_blank" rel="noopener">simrs.example.com</a><br>
                                    Instagram: <a href="https://www.instagram.com/klinikutama_kitasehat/" target="_blank" rel="noopener">@klinikutama_kitasehat</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- End Contact Section -->

    @include('vendor.medico.footer')
@endsection
@section('css')
    <style>
        #hero .carousel-item {
            background-size: cover;
            background-position: center;
        }
    </style>
@endsection
