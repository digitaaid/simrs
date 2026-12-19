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
                    <a href="#" class="nav-link">
                        <i class="fas fa-info-circle"></i> Status Antrian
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
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#identitas" class="nav-link">
                        <i class="fas fa-user-injured"></i> Identitas Pasien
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
                        <i class="fas fa-user-plus"></i> Antrian & Kunjungan
                        @if ($antrian->status && $antrian->kunjungan)
                            <span class="badge bg-success float-right">Sudah Didaftarkan</span>
                        @elseif ($antrian->status)
                            <span class="badge bg-warning float-right">Belum Kunjungan</span>
                        @else
                            <span class="badge bg-danger float-right">Belum Didaftarkan</span>
                        @endif
                    </a>
                </li>
                @if ($antrian->jenispasien == 'JKN')
                    <li class="nav-item">
                        <a href="#berkasbpjs" class="nav-link">
                            <i class="fas fa-file-medical"></i> Berkas BPJS Kunjungan
                            <span class="float-right">
                                @if ($antrian?->sep || $antrian?->kunjungan?->sep)
                                    <span class="badge bg-success">SEP</span>
                                @else
                                    <span class="badge bg-danger">SEP</span>
                                @endif
                                @php
                                    $skNav = $antrian?->kunjungan?->suratKontrol;
                                @endphp
                                @if ($skNav && $skNav->isDibuat())
                                    <span class="badge bg-success">Surkon</span>
                                @elseif ($skNav && $skNav->isTidakKontrol())
                                    <span class="badge bg-info">Tidak Kontrol</span>
                                @else
                                    <span class="badge bg-danger">Surkon</span>
                                @endif
                            </span>
                        </a>
                    </li>
                @endif
                @if ($antrian->kunjungan)
                    <li class="nav-item">
                        <a href="#cppt" class="nav-link">
                            <i class="fas fa-file-medical"></i> CPPT
                            <span class="badge bg-success float-right">
                                {{ $antrian->pasien?->kunjungans_count ?? 0 }} Kunjungan
                            </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#layanan" class="nav-link">
                            <i class="fas fa-hand-holding-medical"></i> Layanan & Tindakan
                            <span class="badge bg-success float-right">
                                {{ $antrian->layanans_count ?? 0 }} Layanan
                            </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#notaPembayaran" class="nav-link">
                            <i class="fas fa-file-invoice-dollar"></i> Nota Pembayaran
                        </a>
                    </li>
                @endif
                <li class="nav-item">
                    <a href="#icare" class="nav-link">
                        <i class="fas fa-file-medical"></i> I-Care JKN
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#pemeriksaanpenunjang" class="nav-link">
                        <i class="fas fa-flask"></i> Pemeriksaan Penunjang
                    </a>
                </li>
                {{-- <li class="nav-item">
                    <a href="#asesmenrajal" class="nav-link">
                        <i class="fas fa-file-medical-alt"></i> Asesmen Rawat Jalan
                    </a>
                </li> --}}
                <li class="nav-item">
                    <a href="#pemeriksaanrekammedis" class="nav-link">
                        <i class="fas fa-file-medical-alt"></i> Asesmen Rekam Medis Rajal
                        @if ($antrian->asesmenrajal?->status_asesmen_dokter)
                            <span class="badge bg-success float-right">
                                {{ $antrian->asesmenrajal?->pic_dokter }}
                            </span>
                        @elseif ($antrian->asesmenrajal?->status_asesmen_perawat)
                            <span class="badge bg-info float-right">
                                {{ $antrian->asesmenrajal?->pic_perawat }}
                            </span>
                        @else
                            <span class="badge bg-danger float-right">Belum Asesmen</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#spri" class="nav-link">
                        <i class="fas fa-hospital-user"></i> Surat Pengantar Rawat Inap
                        @if ($antrian->spri || $antrian->kunjungan?->spriAsal)
                            <span class="badge bg-success float-right"><i class="fas fa-check"></i> Sudah</span>
                        @else
                            <span class="badge bg-secondary float-right">Belum</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#resumerajal" class="nav-link">
                        <i class="fas fa-file-medical-alt"></i> Resume Rawat Jalan
                    </a>
                </li>
            </ul>
            <x-slot name="footerSlot">
                <a href="{{ route('rekammedis.rajal') }}?tanggalperiksa={{ $antrian->tanggalperiksa }}">
                    <x-adminlte-button class="btn-xs mb-1" label="Kembali" theme="danger"
                        icon="fas fa-arrow-left" />
                </a>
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
                {{-- <a href="{{ route('batalantrian') }}?kodebooking={{ $antrian->kodebooking }}&keterangan=Dibatalkan dipendaftaran {{ Auth::user()->name }}"
                    class="btn btn-sm btn-danger withLoad">
                    <i class="fas fa-times"></i> Batal
                </a> --}}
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
        @if ($antrian->kunjungan)
            @if ($antrian->pasien && $antrian->jenispasien == 'JKN')
                <div id="berkasbpjs">
                    @livewire(
                        'pasien.berkas-bpjs-kunjungan',
                        [
                            'kunjungan' => $kunjungan,
                            'pasien' => $pasien,
                            'nomorkartu' => $pasien?->nomorkartu ?? $nomorkartu,
                            'lazy' => true,
                        ],
                        key('berkas-bpjs-' . ($pasien?->norm ?? ($nomorkartu ?? 'empty')) . '-' . ($kunjungan?->id ?? '0'))
                    )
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
                    <iframe src="{{ route('print.notarajalf', $antrian->kodebooking) }}" width="100%"
                        height="500" frameborder="0"></iframe>
                </x-adminlte-card>
            </div>
        @endif

        <div id="icare">
            @livewire('dokter.modal-icare', ['antrian' => $antrian, 'lazy' => true])
        </div>
        <div id="pemeriksaanpenunjang">
            @livewire('penunjang.modal-pemeriksaan-penunjang', ['antrian' => $antrian, 'lazy' => true])
        </div>
        {{-- @livewire('dokter.modal-asesmen-rajal') --}}
        <div id="pemeriksaanrekammedis">
            @livewire('rekammedis.modal-rekammedis-rajal', ['antrian' => $antrian, 'lazy' => true])
        </div>
        <div id="spri">
            @livewire('ranap.modal-spri', ['kunjungan' => $kunjungan, 'antrian' => $antrian, 'asal' => 'POLIKLINIK', 'lazy' => true])
        </div>
        <div id="resumerajal">
            @livewire('dokter.modal-resume-rajal', ['antrian' => $antrian, 'lazy' => true])
        </div>
    </div>
</div>
