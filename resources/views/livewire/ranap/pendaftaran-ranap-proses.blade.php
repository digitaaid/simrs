<div class="row">
    {{-- profile --}}
    <div class="col-md-12">
        @if (flash()->message)
            <x-adminlte-alert theme="{{ flash()->class }}" title="{{ flash()->class }} !" dismissable>
                {{ flash()->message }}
            </x-adminlte-alert>
        @endif
        <x-adminlte-card theme="primary" theme-mode="outline">
            @include('livewire.ranap.modal-profil-ranap')
        </x-adminlte-card>
    </div>
    {{-- navigasi --}}
    <div class="col-md-3 onepage-nav">
        <x-nav-label-pasien :kunjungan="$kunjungan" />
        <x-adminlte-card theme="secondary" title="Navigasi" body-class="p-0">
            <ul class="nav nav-pills flex-column">
                <li class="nav-item">
                    <a href="#datapasien" class="nav-link">
                        <i class="fas fa-users"></i> Data Pasien
                        @if ($kunjungan)
                            <span class="badge bg-success float-right">{{ $kunjungan->nama }}</span>
                        @else
                            <span class="badge bg-danger float-right">Belum Daftar</span>
                        @endif
                    </a>
                    <a href="#spri" class="nav-link">
                        <i class="fas fa-file-medical"></i> Surat Perintah Rawat Inap
                        @if ($kunjungan?->spri_episode)
                            <span class="badge bg-success float-right"><i class="fas fa-check"></i> Sudah</span>
                        @else
                            <span class="badge bg-secondary float-right">Belum</span>
                        @endif
                    </a>
                    <a href="#kunjunganigd" class="nav-link">
                        <i class="fas fa-ambulance"></i> Kunjungan
                        @if ($kunjungan)
                            @switch($kunjungan->status)
                                @case(1)
                                    <span class="badge bg-warning float-right">{{ $kunjungan->status }}. Aktif
                                    </span>
                                @break

                                @case(2)
                                    <span class="badge bg-success float-right">{{ $kunjungan->status }}. Selesai
                                    </span>
                                @break

                                @case(99)
                                    <span class="badge bg-danger float-right">{{ $kunjungan->status }}. Batal
                                    </span>
                                @break

                                @default
                            @endswitch
                        @else
                            <span class="badge bg-danger float-right">0. Belum Daftar</span>
                        @endif
                    </a>
                    @if ($kunjungan)
                        <a href="#suratkontrol" class="nav-link">
                            <i class="fas fa-file-medical"></i> Surat Kontrol & SPRI
                            @php
                                $skNav = $kunjungan->suratKontrol;
                            @endphp
                            @if ($skNav && $skNav->isDibuat())
                                <span class="badge bg-success float-right">Sudah Dibuatkan</span>
                            @elseif ($skNav && $skNav->isTidakKontrol())
                                <span class="badge bg-info float-right">Tidak Kontrol</span>
                            @else
                                <span class="badge bg-danger float-right">Belum Dibuatkan</span>
                            @endif
                        </a>
                        <a href="#modalsep" class="nav-link">
                            <i class="fas fa-file-medical"></i> SEP
                            @if ($kunjungan->sep)
                                <span class="badge bg-success float-right">{{ $kunjungan->sep }}</span>
                            @endif
                        </a>
                        {{-- <a href="#cpptranap" class="nav-link">
                        <i class="fas fa-file-medical"></i> CPPT Pasien Ranap
                        <span class="badge bg-success float-right">{{ $kunjungan->cppt_ranap->count() }} Catatan
                        </span>
                    </a> --}}
                        {{-- <a href="#triaseigd" class="nav-link">
                        <i class="fas fa-ambulance"></i> Triase & Anamnesis
                    </a>
                    <a href="#anamnesis" class="nav-link">
                        <i class="fas fa-user-md"></i> Asesmen Awal
                    </a>
                    <a href="#identitaspasien" class="nav-link">
                        <i class="fas fa-users"></i> Diagnosis Klinis
                    </a> --}}
                        <a href="#layanan" class="nav-link">
                            <i class="fas fa-hand-holding-medical"></i> Layanan & Tindakan
                            @if ($kunjungan->layanans)
                                <span
                                    class="badge bg-success float-right">{{ money($kunjungan->layanans->sum('subtotal'), 'IDR') }}
                                </span>
                            @else
                                <span class="badge bg-success float-right">{{ money(0, 'IDR') }}
                                </span>
                            @endif
                        </a>
                        <a href="#resepobat" class="nav-link">
                            <i class="fas fa-prescription-bottle-alt"></i> Resep Obat Dokter
                            @if ($kunjungan->resepfarmasidetails)
                                <span
                                    class="badge bg-success float-right">{{ money($kunjungan->resepfarmasidetails->sum('subtotal'), 'IDR') }}
                                </span>
                            @else
                                <span class="badge bg-success float-right">{{ money(0, 'IDR') }}
                                </span>
                            @endif
                        </a>
                        {{-- <a href="#resumeranap" class="nav-link">
                        <i class="fas fa-file-medical"></i> Resume Rawat Inap
                        @if ($kunjungan->resume_ranap)
                            <span class="badge bg-success float-right">Sudah</span>
                        @else
                            <span class="badge bg-danger float-right">Belum</span>
                        @endif
                    </a> --}}
                        <a href="#invoiceranap" class="nav-link">
                            <i class="fas fa-file-medical"></i> Invoice Rawat Inap
                            @if ($kunjungan->resepfarmasidetails || $kunjungan->layanans)
                                <span
                                    class="badge bg-success float-right">{{ money($kunjungan->layanans?->sum('subtotal') + $kunjungan->resepfarmasidetails?->sum('subtotal'), 'IDR') }}
                                </span>
                            @else
                                <span class="badge bg-success float-right">{{ money(0, 'IDR') }}
                                </span>
                            @endif
                        </a>
                        <a href="#pemulanganpasien" class="nav-link">
                            <i class="fas fa-bed"></i> Pemulangan Pasien
                            @if ($kunjungan->tgl_pulang)
                                <span class="badge bg-success float-right">{{ $kunjungan->tgl_pulang }}</span>
                            @else
                                <span class="badge bg-warning float-right">Belum Pulang</span>
                            @endif
                        </a>
                        <a href="#berkasigd" class="nav-link">
                            <i class="fas fa-folder-open"></i> Berkas IGD
                        </a>
                    @endif
                </li>
            </ul>
            <x-slot name="footerSlot">
                <a
                    href="{{ route('pendaftaran.ranap') }}?tanggal={{ $antrian->tanggalperiksa ?? now()->format('Y-m-d') }}">
                    <x-adminlte-button class="btn-xs mb-1" label="Kembali" theme="danger" icon="fas fa-arrow-left" />
                </a>
                <x-adminlte-button wire:click='batal'
                    wire:confirm='Apakah anda yakin ingin membatalkan antrian dan kunjungan ini ?' label="Batal"
                    class="btn-xs mb-1" icon="fas fa-times" theme="danger" />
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
        <div id="datapasien">
            @livewire('pendaftaran.modal-pasien-rajal', ['lazy' => true])
        </div>
        <div id="kunjunganigd">
            @livewire('ranap.modal-kunjungan-ranap', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="spri">
            @livewire('ranap.modal-spri', ['kunjungan' => $kunjungan, 'asal' => 'RANAP', 'lazy' => true])
        </div>
        @if ($kunjungan)
            <div id="suratkontrol">
                @livewire('pendaftaran.modal-suratkontrol', ['kunjungan' => $kunjungan, 'lazy' => true])
            </div>
            <div id="modalsep">
                @livewire('pendaftaran.modal-sep', ['kunjungan' => $kunjungan, 'lazy' => true])
            </div>
            {{-- <div id="cpptranap">
                @livewire('ranap.modal-cppt-ranap', ['kunjungan' => $kunjungan, 'lazy' => true])
            </div> --}}
            <div id="layanan">
                @livewire('igd.modal-layanan-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
            </div>
            <div id="resepobat">
                @livewire('igd.modal-resep-dokter-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
            </div>
            {{-- <div id="resumeranap">
                @livewire('ranap.modal-resume-ranap', ['lazy' => true, 'kunjungan' => $kunjungan])
            </div> --}}
            <div id="invoiceranap">
                <x-adminlte-card theme="primary" title="Nota Pembayaran Pasien">
                    <iframe src="{{ route('print.notarajalf', $kunjungan->kode) }}" width="100%" height="500"
                        frameborder="0"></iframe>
                </x-adminlte-card>

            </div>
            <div id="pemulanganpasien">
                @livewire('ranap.modal-pemulangan-ranap', ['lazy' => true, 'kunjungan' => $kunjungan])
            </div>
            <div id="berkasigd">
                @livewire('igd.modal-berkas-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
            </div>
        @endif
    </div>
</div>
