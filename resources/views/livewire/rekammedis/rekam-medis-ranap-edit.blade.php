<div class="row">
    <x-loading-overlay />
    <x-flash-message />

    {{-- navigasi --}}
    <div class="col-md-3 onepage-nav">
        <x-nav-label-pasien :kunjungan="$kunjungan" />
        <x-adminlte-card theme="secondary" title="Navigasi RM Rawat Inap" body-class="p-0">
            <ul class="nav nav-pills flex-column">
                <li class="nav-item">
                    <a href="#datapasien" class="nav-link">
                        <i class="fas fa-users"></i> Data Pasien (Pendaftaran)
                        @if ($kunjungan)
                            <span class="badge bg-success float-right">{{ $kunjungan->nama }}</span>
                        @else
                            <span class="badge bg-danger float-right">Belum Daftar</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#kunjunganranap" class="nav-link">
                        <i class="fas fa-procedures"></i> Kunjungan Rawat Inap
                        @if ($kunjungan)
                            @switch($kunjungan->status)
                                @case(1)
                                    <span class="badge bg-warning float-right">{{ $kunjungan->status }}. Aktif</span>
                                @break
                                @case(2)
                                    <span class="badge bg-success float-right">{{ $kunjungan->status }}. Selesai</span>
                                @break
                                @case(99)
                                    <span class="badge bg-danger float-right">{{ $kunjungan->status }}. Batal</span>
                                @break
                                @default
                            @endswitch
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#spri" class="nav-link">
                        <i class="fas fa-file-medical"></i> Surat Perintah Rawat Inap
                        @if ($kunjungan?->spri_episode)
                            <span class="badge bg-success float-right"><i class="fas fa-check"></i> Sudah</span>
                        @else
                            <span class="badge bg-secondary float-right">Belum</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#suratkontrol" class="nav-link">
                        <i class="fas fa-file-medical"></i> Surat Kontrol &amp; SPRI
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#modalsep" class="nav-link">
                        <i class="fas fa-file-medical"></i> SEP
                        @if ($kunjungan?->sep)
                            <span class="badge bg-success float-right">{{ $kunjungan->sep }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#identitas" class="nav-link">
                        <i class="fas fa-user-injured"></i> Identitas Pasien
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#asesmenranap" class="nav-link">
                        <i class="fas fa-user-md"></i> Asesmen Medis Rawat Inap
                        @if ($kunjungan?->asesmenranap)
                            <span class="badge bg-success float-right"><i class="fas fa-check"></i> Sudah</span>
                        @else
                            <span class="badge bg-secondary float-right">Belum</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#perintahlisan" class="nav-link">
                        <i class="fas fa-phone-volume"></i> SBAR-TBAK / Perintah Lisan
                        <span class="badge bg-info float-right">{{ $kunjungan?->perintah_lisan_episode?->count() ?? 0 }} Catatan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#cpptranap" class="nav-link">
                        <i class="fas fa-notes-medical"></i> CPPT Rawat Inap
                        <span class="badge bg-info float-right">{{ $kunjungan?->cppt_ranap?->count() ?? 0 }} Catatan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#handover" class="nav-link">
                        <i class="fas fa-exchange-alt"></i> Hand Over Pasien
                        <span class="badge bg-info float-right">{{ $kunjungan?->hand_over_episode?->count() ?? 0 }} Catatan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#implementasievaluasi" class="nav-link">
                        <i class="fas fa-user-nurse"></i> Implementasi &amp; Evaluasi
                        <span class="badge bg-info float-right">{{ $kunjungan?->implementasi_evaluasi_episode?->count() ?? 0 }} Catatan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#grafik" class="nav-link">
                        <i class="fas fa-chart-line"></i> Grafik (RM7.22-RI)
                        <span class="badge bg-info float-right">{{ $kunjungan?->grafik_episode?->count() ?? 0 }} Data</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#resumeranap" class="nav-link">
                        <i class="fas fa-file-medical-alt"></i> Resume Medis Rawat Inap
                        @if ($kunjungan?->resume_ranap)
                            <span class="badge bg-success float-right"><i class="fas fa-check"></i> Sudah</span>
                        @else
                            <span class="badge bg-secondary float-right">Belum</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#resumekeperawatan" class="nav-link">
                        <i class="fas fa-file-medical"></i> Resume Keperawatan (RM12-RI)
                        @if ($kunjungan?->resume_keperawatan_ranap)
                            <span class="badge bg-success float-right"><i class="fas fa-check"></i> Sudah</span>
                        @else
                            <span class="badge bg-secondary float-right">Belum</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#dischargeplanning" class="nav-link">
                        <i class="fas fa-clipboard-check"></i> Discharge Planning
                        @if ($kunjungan?->relationLoaded('discharge_planning_ranap') && $kunjungan->discharge_planning_ranap)
                            <span class="badge bg-success float-right"><i class="fas fa-check"></i> Sudah</span>
                        @else
                            <span class="badge bg-secondary float-right">Belum</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#layanan" class="nav-link">
                        <i class="fas fa-hand-holding-medical"></i> Layanan &amp; Tindakan
                        <span class="badge bg-success float-right">{{ money($kunjungan?->layanans?->sum('subtotal') ?? 0, 'IDR') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#penunjang" class="nav-link">
                        <i class="fas fa-x-ray"></i> Penunjang (Lab / Rad)
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#laboratorium" class="nav-link">
                        <i class="fas fa-flask"></i> Hasil Laboratorium
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#radiologi" class="nav-link">
                        <i class="fas fa-x-ray"></i> Hasil Radiologi
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#penunjanglainnya" class="nav-link">
                        <i class="fas fa-file-medical"></i> Penunjang Lainnya
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#resepobat" class="nav-link">
                        <i class="fas fa-prescription-bottle-alt"></i> Resep Obat Dokter
                        <span class="badge bg-success float-right">{{ money($kunjungan?->resepfarmasidetails?->sum('subtotal') ?? 0, 'IDR') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#pemulanganpasien" class="nav-link">
                        <i class="fas fa-bed"></i> Pemulangan Pasien
                        @if ($kunjungan?->tgl_pulang)
                            <span class="badge bg-success float-right">{{ $kunjungan->tgl_pulang }}</span>
                        @else
                            <span class="badge bg-warning float-right">Belum Pulang</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#invoiceranap" class="nav-link">
                        <i class="fas fa-file-invoice-dollar"></i> Invoice Rawat Inap
                        <span class="badge bg-success float-right">{{ money(($kunjungan?->layanans?->sum('subtotal') ?? 0) + ($kunjungan?->resepfarmasidetails?->sum('subtotal') ?? 0), 'IDR') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#berkasigd" class="nav-link">
                        <i class="fas fa-folder-open"></i> Berkas IGD
                    </a>
                </li>
            </ul>
            <x-slot name="footerSlot">
                <a href="{{ route('rekammedis.ranap') }}?tanggal={{ $kunjungan?->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('Y-m-d') : now()->format('Y-m-d') }}">
                    <x-adminlte-button class="btn-xs mb-1" label="Kembali" theme="danger" icon="fas fa-arrow-left" />
                </a>
                @if ($kunjungan && $kunjungan->status == 1)
                    <x-adminlte-button wire:click='batal'
                        wire:confirm='Apakah anda yakin ingin membatalkan kunjungan ini ?' label="Batal"
                        class="btn-xs mb-1" icon="fas fa-times" theme="danger" />
                @endif
            </x-slot>
        </x-adminlte-card>
    </div>

    {{-- form --}}
    <div class="col-md-9 onepage-content">
        <div id="datapasien">
            @livewire('pendaftaran.modal-pasien-rajal', ['lazy' => true])
        </div>
        <div id="kunjunganranap">
            @livewire('ranap.modal-kunjungan-ranap', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="spri">
            @livewire('ranap.modal-spri', ['kunjungan' => $kunjungan, 'asal' => 'RANAP', 'lazy' => true])
        </div>
        <div id="suratkontrol">
            @livewire('pendaftaran.modal-suratkontrol', ['kunjungan' => $kunjungan, 'lazy' => true])
        </div>
        <div id="modalsep">
            @livewire('pendaftaran.modal-sep', ['kunjungan' => $kunjungan, 'lazy' => true])
        </div>
        <div id="identitas">
            @livewire('igd.modal-identitas-pasien', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="asesmenranap">
            @livewire('ranap.modal-asesmen-ranap', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="perintahlisan">
            @livewire('ranap.modal-perintah-lisan-ranap', ['lazy' => true, 'kunjungan' => $kunjungan, 'asal' => 'RANAP'])
        </div>
        <div id="cpptranap">
            @livewire('ranap.modal-cppt-ranap', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="handover">
            @livewire('ranap.modal-hand-over-ranap', ['lazy' => true, 'kunjungan' => $kunjungan, 'asal' => 'RANAP'])
        </div>
        <div id="implementasievaluasi">
            @livewire('ranap.modal-implementasi-evaluasi-ranap', ['lazy' => true, 'kunjungan' => $kunjungan, 'asal' => 'RANAP'])
        </div>
        <div id="grafik">
            @livewire('ranap.modal-grafik-ranap', ['lazy' => true, 'kunjungan' => $kunjungan, 'asal' => 'RANAP'])
        </div>
        <div id="resumeranap">
            @livewire('ranap.modal-resume-ranap', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="resumekeperawatan">
            @livewire('ranap.modal-resume-keperawatan-ranap', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="dischargeplanning">
            @livewire('ranap.modal-discharge-planning-ranap', ['lazy' => true, 'kunjungan' => $kunjungan])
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
        <div id="pemulanganpasien">
            @livewire('ranap.modal-pemulangan-ranap', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="invoiceranap">
            <x-adminlte-card theme="primary" title="Nota Pembayaran Pasien">
                <iframe src="{{ route('print.notarajalf', $kunjungan->kode) }}" width="100%" height="500"
                    frameborder="0"></iframe>
            </x-adminlte-card>
        </div>
        <div id="berkasigd">
            @livewire('igd.modal-berkas-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
    </div>
</div>
