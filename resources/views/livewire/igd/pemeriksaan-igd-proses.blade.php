<div class="row">
    <x-flash-message />
    {{-- navigasi --}}
    <div class="col-md-3 onepage-nav">
        <x-nav-label-pasien :kunjungan="$kunjungan" />
        <x-adminlte-card theme="primary" title="Navigasi" body-class="p-0">
            <ul class="nav nav-pills flex-column">
                <li class="nav-item">
                    <a href="#identitas" class="nav-link">
                        <i class="fas fa-user-injured"></i> Identitas Pasien
                    </a>
                    {{-- <a href="#generalconsent" class="nav-link">
                    <i class="fas fa-file"></i> General Consent
                </a> --}}
                    <a href="#triaseigd" class="nav-link">
                        <i class="fas fa-ambulance"></i> Triase Gawat Darurat
                        @if ($kunjungan?->triaseigd)
                            <span class="badge bg-success float-right"><i class="fas fa-check"></i> Sudah</span>
                        @else
                            <span class="badge bg-secondary float-right">Belum</span>
                        @endif
                    </a>
                    <a href="#asesmenigd" class="nav-link">
                        <i class="fas fa-file-medical"></i> Asesmen Awal Medis IGD
                        @if ($kunjungan?->asesmenigd?->jam_asesmen || $kunjungan?->asesmenigd?->keluhan_utama)
                            <span class="badge bg-success float-right"><i class="fas fa-check"></i> Sudah</span>
                        @else
                            <span class="badge bg-secondary float-right">Belum</span>
                        @endif
                    </a>
                    <a href="#asesmenkeperawatanigd" class="nav-link">
                        <i class="fas fa-user-nurse"></i> Asesmen Keperawatan IGD
                        @if ($kunjungan?->asesmenkeperawatanigd)
                            <span class="badge bg-success float-right"><i class="fas fa-check"></i> Sudah</span>
                        @else
                            <span class="badge bg-secondary float-right">Belum</span>
                        @endif
                    </a>
                    <a href="#observasiigd" class="nav-link">
                        <i class="fas fa-clipboard-check"></i> Observasi IGD
                        @if ($kunjungan?->observasiigd)
                            <span class="badge bg-success float-right"><i class="fas fa-check"></i> Sudah</span>
                        @else
                            <span class="badge bg-secondary float-right">Belum</span>
                        @endif
                    </a>
                    <a href="#grafik" class="nav-link">
                        <i class="fas fa-chart-line"></i> Grafik (RM7.22-RI)
                        <span class="badge bg-info float-right">{{ $kunjungan?->grafik_episode?->count() ?? 0 }}
                            Data</span>
                    </a>
                    <a href="#implementasievaluasi" class="nav-link">
                        <i class="fas fa-user-nurse"></i> Implementasi &amp; Evaluasi
                        <span class="badge bg-info float-right">{{ $kunjungan?->implementasi_evaluasi_episode?->count() ?? 0 }}
                            Catatan</span>
                    </a>
                    <a href="#handover" class="nav-link">
                        <i class="fas fa-exchange-alt"></i> Hand Over Pasien
                        <span class="badge bg-info float-right">{{ $kunjungan?->hand_over_episode?->count() ?? 0 }}
                            Catatan</span>
                    </a>
                    <a href="#dischargeplanning" class="nav-link">
                        <i class="fas fa-clipboard-check"></i> Discharge Planning
                        @if ($kunjungan?->dischargeplanningigd)
                            <span class="badge bg-success float-right"><i class="fas fa-check"></i> Sudah</span>
                        @else
                            <span class="badge bg-secondary float-right">Belum</span>
                        @endif
                    </a>
                    <a href="#resumemedisigd" class="nav-link">
                        <i class="fas fa-file-medical-alt"></i> Resume Medis IGD
                        @if ($kunjungan?->resumemedisigd)
                            <span class="badge bg-success float-right"><i class="fas fa-check"></i> Sudah</span>
                        @else
                            <span class="badge bg-secondary float-right">Belum</span>
                        @endif
                    </a>
                    <a href="#spri" class="nav-link">
                        <i class="fas fa-hospital-user"></i> Surat Perintah Rawat Inap
                        @if ($kunjungan?->spri_episode)
                            <span class="badge bg-success float-right"><i class="fas fa-check"></i> Sudah</span>
                        @else
                            <span class="badge bg-secondary float-right">Belum</span>
                        @endif
                    </a>
                    @if ($kunjungan)
                        <a href="#suratkontrol" class="nav-link">
                            <i class="fas fa-file-medical"></i> Surat Kontrol & SPRI
                            @include('livewire.partials.surat-kontrol-nav-badge', ['kunjungan' => $kunjungan])
                        </a>
                    @endif
                    <a href="#perintahlisan" class="nav-link">
                        <i class="fas fa-phone-volume"></i> SBAR-TBAK / Perintah Lisan
                        <span class="badge bg-info float-right">{{ $kunjungan?->perintah_lisan_episode?->count() ?? 0 }}
                            Catatan</span>
                    </a>
                    {{-- <a href="#soap" class="nav-link">
                    <i class="fas fa-notes-medical"></i> SOAP
                </a> --}}
                    <a href="#layanan" class="nav-link">
                        <i class="fas fa-hand-holding-medical"></i> Layanan & Tindakan
                        @if ($kunjungan?->layanans)
                            <span
                                class="badge bg-success float-right">{{ money($kunjungan->layanans->sum('subtotal'), 'IDR') }}
                            </span>
                        @else
                            <span class="badge bg-success float-right">{{ money(0, 'IDR') }}
                            </span>
                        @endif
                    </a>
                    <a href="#penunjang" class="nav-link">
                        <i class="fas fa-x-ray"></i> Penunjang (Lab / Rad)
                    </a>
                    <a href="#laboratorium" class="nav-link">
                        <i class="fas fa-flask"></i> Hasil Laboratorium
                    </a>
                    <a href="#radiologi" class="nav-link">
                        <i class="fas fa-x-ray"></i> Hasil Radiologi
                    </a>
                    <a href="#penunjanglainnya" class="nav-link">
                        <i class="fas fa-file-medical"></i> Penunjang Lainnya
                    </a>
                    <a href="#resepobat" class="nav-link">
                        <i class="fas fa-prescription-bottle-alt"></i> Resep Obat Dokter
                        @if ($kunjungan?->resepfarmasidetails)
                            <span
                                class="badge bg-success float-right">{{ money($kunjungan->resepfarmasidetails->sum('subtotal'), 'IDR') }}
                            </span>
                        @else
                            <span class="badge bg-success float-right">{{ money(0, 'IDR') }}
                            </span>
                        @endif
                    </a>
                    <a href="#berkasigd" class="nav-link">
                        <i class="fas fa-folder-open"></i> Berkas IGD
                    </a>
                </li>
            </ul>
            <x-slot name="footerSlot">
                <a
                    href="{{ route('pemeriksaan.igd') }}?tanggal={{ $kunjungan?->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('Y-m-d') : now()->format('Y-m-d') }}">
                    <x-adminlte-button class="btn-xs mb-1" label="Kembali" theme="danger" icon="fas fa-arrow-left" />
                </a>
                <div wire:loading>
                    <div class="spinner-border spinner-border-sm text-primary" role="status">
                    </div>
                    Loading ...
                </div>
            </x-slot>
        </x-adminlte-card>
    </div>
    {{-- form --}}
    <div class="col-md-9 onepage-content">
        <div id="identitas">
            @livewire('igd.modal-identitas-pasien', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        {{-- <div id="generalconsent">
            @livewire('igd.modal-general-consent', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div> --}}
        <div id="triaseigd">
            @livewire('igd.modal-triase-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="asesmenigd">
            @livewire('igd.modal-asesmen-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="asesmenkeperawatanigd">
            @livewire('igd.modal-asesmen-keperawatan-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="observasiigd">
            @livewire('igd.modal-observasi-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="grafik">
            @livewire('ranap.modal-grafik-ranap', ['lazy' => true, 'kunjungan' => $kunjungan, 'asal' => 'IGD', 'readonly' => true])
        </div>
        <div id="implementasievaluasi">
            @livewire('ranap.modal-implementasi-evaluasi-ranap', ['lazy' => true, 'kunjungan' => $kunjungan, 'asal' => 'IGD'])
        </div>
        <div id="handover">
            @livewire('ranap.modal-hand-over-ranap', ['lazy' => true, 'kunjungan' => $kunjungan, 'asal' => 'IGD'])
        </div>
        <div id="dischargeplanning">
            @livewire('igd.modal-discharge-planning-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="resumemedisigd">
            @livewire('igd.modal-resume-medis-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="spri">
            @livewire('ranap.modal-spri', ['lazy' => true, 'kunjungan' => $kunjungan, 'asal' => 'IGD'])
        </div>
        @if ($kunjungan)
            <div id="suratkontrol">
                @livewire('pendaftaran.modal-suratkontrol', ['kunjungan' => $kunjungan, 'lazy' => true])
            </div>
        @endif
        <div id="perintahlisan">
            @livewire('ranap.modal-perintah-lisan-ranap', ['lazy' => true, 'kunjungan' => $kunjungan, 'asal' => 'IGD'])
        </div>
        <div id="layanan">
            @livewire('igd.modal-layanan-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="penunjang">
            @livewire('igd.modal-penunjang-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        @include('livewire.partials.hasil-penunjang-modals', ['kunjungan' => $kunjungan])
        <div id="resepobat">
            @livewire('igd.modal-resep-dokter-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="berkasigd">
            @livewire('igd.modal-berkas-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
    </div>
</div>
