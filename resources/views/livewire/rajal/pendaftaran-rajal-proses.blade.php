<div class="row">
    <div class="col-md-12">
        @if (flash()->message)
            <x-adminlte-alert theme="{{ flash()->class }}" title="{{ flash()->class }} !" dismissable>
                {{ flash()->message }}
            </x-adminlte-alert>
        @endif
    </div>
    {{-- navigasi --}}
    <div class="col-md-3 onepage-nav">
        <x-nav-label-pasien :antrian="$antrian" :kunjungan="$kunjungan" />
        <x-adminlte-card theme="secondary" title="Navigasi" body-class="p-0">
            <ul class="nav nav-pills flex-column">
                <li class="nav-item">
                    <a href="#identitas" class="nav-link">
                        <i class="fas fa-user-injured"></i> Identitas Pasien
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-info-circle"></i> Status Antrian
                        @if ($antrian)
                            @switch($antrian->taskid)
                                @case(0)
                                    <span class="badge bg-secondary float-right">{{ $antrian->taskid }}. Belum Checkin</span>
                                @break

                                @case(1)
                                    <span class="badge bg-warning float-right">{{ $antrian->taskid }}. Tunggu Pendaftaran</span>
                                @break

                                @case(2)
                                    <span class="badge bg-primary float-right">{{ $antrian->taskid }}. Proses Pendaftaran</span>
                                @break

                                @case(3)
                                    <span class="badge bg-warning float-right">{{ $antrian->taskid }}. Tunggu Dokter</span>
                                @break

                                @case(4)
                                    <span class="badge bg-primary float-right">{{ $antrian->taskid }}. Pelayanan Dokter</span>
                                @break

                                @case(5)
                                    <span class="badge bg-warning float-right">{{ $antrian->taskid }}. Tunggu Farmasi</span>
                                @break

                                @case(6)
                                    <span class="badge bg-primary float-right">{{ $antrian->taskid }}. Pelayanan Farmasi</span>
                                @break

                                @case(7)
                                    <span class="badge bg-success float-right">{{ $antrian->taskid }}. Selesai</span>
                                @break

                                @case(99)
                                    <span class="badge bg-danger float-right">{{ $antrian->taskid }}. Batal</span>
                                @break

                                @default
                            @endswitch
                        @else
                            <span class="badge bg-secondary float-right">Belum Daftar</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#datapasien" class="nav-link">
                        <i class="fas fa-users"></i> Data Pasien
                        <span class="badge bg-success float-right">{{ $pasiencount }} Pasien</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#antrian" class="nav-link">
                        <i class="fas fa-user-plus"></i> Antrian
                        @if ($antrian)
                            @if ($antrian->status)
                                <span class="badge bg-success float-right">Sudah</span>
                            @else
                                <span class="badge bg-danger float-right">Belum</span>
                            @endif
                        @else
                            <span class="badge bg-danger float-right">Belum</span>

                        @endif
                    </a>
                </li>
                @if ($antrian)
                    <li class="nav-item">
                        <a href="#kunjungan" class="nav-link">
                            <i class="fas fa-user-plus"></i> Kunjungan
                            @if ($antrian->kunjungan)
                                <span class="badge bg-success float-right">Sudah</span>
                            @else
                                <span class="badge bg-danger float-right">Belum Kunjungan</span>
                            @endif
                        </a>
                    </li>
                    @if ($antrian->jenispasien == 'JKN')
                        <li class="nav-item">
                            <a href="#modalsep" class="nav-link">
                                <i class="fas fa-file-medical"></i> SEP
                                @if ($antrian->sep)
                                    <span class="badge bg-success float-right">Sudah Dibuatkan</span>
                                @else
                                    <span class="badge bg-danger float-right">Belum Dibuatkan</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#suratkontrol" class="nav-link">
                                <i class="fas fa-file-medical"></i> Surat Kontrol
                                {{-- @if ($antrian->suratkontrols->count())
                            <span class="badge bg-success float-right">Sudah Ada SKontrol Berikutnya</span>
                        @else
                            <span class="badge bg-danger float-right">Belum Ada SKontrol Berikutnya</span>
                        @endif --}}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#rujukanfktp" class="nav-link">
                                <i class="fas fa-file-medical"></i> Rujukan FKTP
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#rujukanrs" class="nav-link">
                                <i class="fas fa-file-medical"></i> Rujukan Antar RS
                            </a>
                        </li>
                    @endif
                    @if ($antrian->kunjungan)
                        <li class="nav-item">
                            <a href="#cppt" class="nav-link">
                                <i class="fas fa-file-medical"></i> CPPT
                                <span class="badge bg-success float-right">
                                    {{ $antrian->pasien ? $antrian->pasien->kunjungans->count() : 0 }} Kunjungan
                                </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#layanan" class="nav-link">
                                <i class="fas fa-hand-holding-medical"></i> Layanan & Tindakan
                                <span class="badge bg-success float-right">
                                    {{ $antrian->kunjungan?->layanans->count() }} Layanan
                                </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#notaPembayaran" class="nav-link">
                                <i class="fas fa-file-invoice-dollar"></i> Nota Pembayaran
                            </a>
                        </li>
                    @endif
                @endif
            </ul>
            <x-slot name="footerSlot">
                <a
                    href="{{ route('pendaftaran.rajal.index') }}?tanggalperiksa={{ $antrian->tanggalperiksa ?? now()->format('Y-m-d') }}">
                    <x-adminlte-button class="btn-xs mb-1" label="Kembali" theme="danger" icon="fas fa-arrow-left" />
                </a>
                @if ($antrian)
                    @if ($antrian->taskid == 0)
                        <x-adminlte-button wire:click='checkinHadir' class="btn-xs mb-1" label="Checkin/Hadir"
                            theme="primary" icon="fas fa-check" />
                    @endif
                    @if ($antrian->taskid == 1 || $antrian->taskid == 2)
                        <x-adminlte-button wire:click='panggilPendaftaran' class="btn-xs mb-1"
                            label="Panggil Pendaftaran" theme="primary" icon="fas fa-microphone" />
                    @endif
                    @if ($antrian->taskid == 2)
                        @if ($antrian?->kunjungan?->status)
                            <x-adminlte-button wire:click='selesaiPendaftaran'
                                wire:confirm='Apakah anda yakin antrian ini telah selesai ?' label="Selesai Pendaftaran"
                                class="btn-xs mb-1" icon="fas fa-check" theme="success" />
                        @endif
                    @endif
                    <x-adminlte-button wire:click='batal'
                        wire:confirm='Apakah anda yakin ingin membatalkan antrian dan kunjungan ini ?' label="Batal"
                        class="btn-xs mb-1" icon="fas fa-times" theme="danger" />
                @endif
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
            @livewire('igd.modal-identitas-pasien', ['lazy' => true, 'kunjungan' => $kunjungan, 'antrian' => $antrian])
        </div>
        <div id="datapasien">
            @livewire('pendaftaran.modal-pasien-rajal', ['lazy' => true])
        </div>
        <div id="antrian">
            @livewire('pendaftaran.modal-antrian-rajal', ['antrian' => $antrian, 'lazy' => true])
        </div>
        @if ($antrian)
            <div id="kunjungan">
                @livewire('pendaftaran.modal-kunjungan-rajal', ['antrian' => $antrian, 'lazy' => true])
            </div>
            @if ($antrian->kunjungan)
                @if ($antrian->pasien && $antrian->jenispasien == 'JKN')
                    <div id="suratkontrol">
                        @livewire('pendaftaran.modal-suratkontrol', ['kunjungan' => $kunjungan, 'lazy' => true])
                    </div>
                    <div id="modalsep">
                        @livewire('pendaftaran.modal-sep', ['kunjungan' => $kunjungan, 'lazy' => true])
                    </div>
                @endif
                <div id="cppt">
                    @livewire('dokter.modal-cppt', ['antrian' => $antrian, 'lazy' => true])
                </div>
                <div id="layanan">
                    @livewire('perawat.modal-layanan-tindakan', ['kunjungan' => $kunjungan, 'lazy' => true])
                </div>
                <div id="notaPembayaran">
                    <x-adminlte-card theme="primary" title="Nota Pembayaran Pasien">
                        <iframe src="{{ route('print.notarajalf', $antrian->kunjungan->kode) }}" width="100%"
                            height="500" frameborder="0"></iframe>
                    </x-adminlte-card>
                </div>
            @endif
        @endif
    </div>
</div>
