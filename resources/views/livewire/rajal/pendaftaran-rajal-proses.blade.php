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
        <x-nav-label-pasien :pasien="$pasien" :antrian="$antrian" :kunjungan="$kunjungan" />
        <x-adminlte-card theme="secondary" title="Navigasi" body-class="p-0">
            <ul class="nav nav-pills flex-column">
                <li class="nav-item">
                    <a href="#datapasien" class="nav-link">
                        <i class="fas fa-users"></i> Data Pasien
                        <span class="badge bg-success float-right">{{ $pasiencount }} Pasien</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#identitas" class="nav-link">
                        <i class="fas fa-user-injured"></i> Identitas Pasien
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#riwayatkunjungan" class="nav-link">
                        <i class="fas fa-history"></i> Riwayat Kunjungan
                        <span class="badge bg-info float-right">
                            {{ $pasien ? $pasien->kunjungans()->count() : 0 }} Kunjungan
                        </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#berkasbpjs" class="nav-link">
                        <i class="fas fa-file-medical"></i> Berkas BPJS Pasien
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
                <li class="nav-item">
                    <a href="#antrian" class="nav-link">
                        <i class="fas fa-user-plus"></i> Antrian & Kunjungan
                        @if ($antrian && $antrian->status && $antrian->kunjungan)
                            <span class="badge bg-success float-right">Sudah</span>
                        @elseif ($antrian && $antrian->status)
                            <span class="badge bg-warning float-right">Belum Kunjungan</span>
                        @else
                            <span class="badge bg-danger float-right">Belum</span>
                        @endif
                    </a>
                </li>

                @if ($antrian && $antrian->kunjungan)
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
                        <x-adminlte-button wire:click='panggilPendaftaran' wire:loading.attr="disabled"
                            wire:target="panggilPendaftaran" class="btn-xs mb-1" label="Panggil Pendaftaran"
                            theme="primary" icon="fas fa-microphone" />
                    @endif
                    @if ($antrian->taskid == 2)
                        @if ($antrian?->kunjungan?->status)
                            <x-adminlte-button wire:click='selesaiPendaftaran'
                                wire:confirm='Apakah anda yakin antrian ini telah selesai ?' label="Selesai Pendaftaran"
                                class="btn-xs mb-1" icon="fas fa-check" theme="success" />
                        @endif
                    @endif
                    <x-adminlte-button wire:click='konfirmasiBatal' wire:loading.attr="disabled"
                        wire:target="konfirmasiBatal" label="Batal" class="btn-xs mb-1" icon="fas fa-times"
                        theme="danger" />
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
        <div id="datapasien">
            @livewire('pendaftaran.modal-pasien-rajal', ['lazy' => true])
        </div>
        <div id="identitas">
            @livewire(
                'igd.modal-identitas-pasien',
                [
                    'lazy' => true,
                    'kunjungan' => $kunjungan,
                    'antrian' => $antrian,
                    'pasien' => $pasien,
                ],
                key('identitas-pasien-' . ($pasien?->norm ?? ($norm ?? 'empty')))
            )
        </div>
        <div id="riwayatkunjungan">
            @livewire(
                'pasien.riwayat-kunjungan-pasien',
                [
                    'pasien' => $pasien,
                    'norm' => $pasien?->norm ?? $norm,
                ],
                key('riwayat-kunjungan-' . ($pasien?->norm ?? ($norm ?? 'empty')))
            )
        </div>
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
        <div id="antrian">
            @livewire('pendaftaran.modal-antrian-rajal', [
                'antrian' => $antrian,
                'pasien' => $pasien,
            ], key('antrian-rajal-' . ($antrian?->kodebooking ?? 'new') . '-' . ($pasien?->norm ?? $norm ?? 'empty')))
        </div>

        @if ($antrian)
            @if ($antrian->kunjungan)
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

    @if ($modalKonfirmasiBatal && $antrian)
        @php
            $noSepBatal = $antrian->kunjungan?->sep ?: $antrian->sep;
            $skBatal = $antrian->kunjungan?->suratKontrol;
            $noSurkonBatal = $skBatal && $skBatal->isDibuat() ? $skBatal->noSuratKontrol : $antrian->nomorsuratkontrol;
            $hasBerkasBpjs = !empty($noSepBatal) || !empty($noSurkonBatal);
        @endphp
        <x-modal size="lg" title="Konfirmasi Pembatalan Pasien" icon="fas fa-exclamation-triangle"
            theme="danger" closeAction="batalKonfirmasiBatal">
            <div class="alert alert-danger mb-3">
                <i class="fas fa-exclamation-circle mr-1"></i>
                <strong>Perhatian!</strong> Anda akan membatalkan pendaftaran pasien berikut. Status
                <strong>Antrian</strong>
                @if ($antrian->kunjungan)
                    dan <strong>Kunjungan</strong>
                @endif
                akan diubah menjadi <strong>Batal (99)</strong>
                @if ($antrian->bridgingantrian)
                    serta dikirim pembatalan ke <strong>Antrean BPJS</strong>
                @endif
                .
            </div>

            <div class="row">
                <div class="col-md-6 mb-2">
                    <div class="card card-outline card-danger mb-0 h-100">
                        <div class="card-header py-1 px-2">
                            <span class="small font-weight-bold text-danger">
                                <i class="fas fa-ticket-alt mr-1"></i>Informasi Antrian
                            </span>
                        </div>
                        <div class="card-body p-2">
                            <table class="table table-sm table-bordered mb-0 small">
                                <tbody>
                                    <tr>
                                        <th class="bg-light" style="width: 40%;">Kode Booking</th>
                                        <td class="text-monospace font-weight-bold">{{ $antrian->kodebooking }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">No. Antrean</th>
                                        <td><strong>{{ $antrian->nomorantrean ?? '-' }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Tgl Periksa</th>
                                        <td>{{ $antrian->tanggalperiksa ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Poli / Dokter</th>
                                        <td>
                                            {{ $antrian->namapoli ?? ($antrian->kodepoli ?? '-') }}<br>
                                            <span
                                                class="text-muted">{{ $antrian->namadokter ?? ($antrian->kodedokter ?? '-') }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Jenis Pasien</th>
                                        <td>
                                            <span
                                                class="badge {{ $antrian->jenispasien === 'JKN' ? 'badge-primary' : 'badge-secondary' }}">
                                                {{ $antrian->jenispasien ?? '-' }}
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-2">
                    <div class="card card-outline card-warning mb-0 h-100">
                        <div class="card-header py-1 px-2">
                            <span class="small font-weight-bold text-warning">
                                <i class="fas fa-hospital-user mr-1"></i>Informasi Kunjungan
                            </span>
                        </div>
                        <div class="card-body p-2">
                            @if ($antrian->kunjungan)
                                <table class="table table-sm table-bordered mb-0 small">
                                    <tbody>
                                        <tr>
                                            <th class="bg-light" style="width: 40%;">Kode Kunjungan</th>
                                            <td class="text-monospace font-weight-bold">
                                                {{ $antrian->kunjungan->kode }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Counter</th>
                                            <td>Kunjungan ke-{{ $antrian->kunjungan->counter ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Tgl Masuk</th>
                                            <td>{{ $antrian->kunjungan->tgl_masuk ? \Carbon\Carbon::parse($antrian->kunjungan->tgl_masuk)->format('d/m/Y H:i') : '-' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Unit / Dokter</th>
                                            <td>
                                                {{ $antrian->kunjungan->units->nama ?? ($antrian->kunjungan->unit ?? '-') }}<br>
                                                <span
                                                    class="text-muted">{{ $antrian->kunjungan->dokters->nama ?? ($antrian->kunjungan->dokter ?? '-') }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Status Saat Ini</th>
                                            <td><span class="badge badge-warning">Aktif</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            @else
                                <div class="alert alert-info py-2 px-2 mb-0 small">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Pasien belum memiliki data kunjungan yang terdaftar.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="alert {{ $hasBerkasBpjs ? 'alert-warning' : 'alert-light border' }} mt-2 mb-2 small">
                <div class="font-weight-bold mb-1">
                    <i class="fas fa-file-medical mr-1"></i>Pengecekan Berkas BPJS (SEP &amp; Surat Kontrol)
                </div>
                <div class="mb-1">
                    <strong>No. SEP:</strong>
                    @if ($noSepBatal)
                        <span class="badge badge-danger text-monospace">{{ $noSepBatal }}</span>
                    @else
                        <span class="badge badge-secondary">Tidak Ada</span>
                    @endif
                    <span class="mx-2">|</span>
                    <strong>No. Surat Kontrol / SPRI:</strong>
                    @if ($noSurkonBatal)
                        <span class="badge badge-warning text-monospace">{{ $noSurkonBatal }}</span>
                    @else
                        <span class="badge badge-secondary">Tidak Ada</span>
                    @endif
                </div>
                <div class="mb-0">
                    Pembatalan antrian &amp; kunjungan <strong>tidak otomatis menghapus</strong> SEP maupun Surat
                    Kontrol / SPRI di server BPJS VClaim.
                    Silakan cek dan batalkan berkas terkait pada modul <strong>Berkas BPJS Pasien</strong> apabila
                    diperlukan.
                </div>
            </div>

            <div class="form-group mb-0">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="small font-weight-bold mb-0">Alasan Pembatalan</label>
                    <span class="small text-muted">
                        <i class="fab fa-whatsapp text-success mr-1"></i>
                        No. WA:
                        <strong>{{ $this->whatsappBatalNumber !== '' ? $this->whatsappBatalNumber : 'Tidak tersedia (pilih kontak manual)' }}</strong>
                    </span>
                </div>
                <input type="text" wire:model.live.debounce.300ms="alasanBatal" class="form-control form-control-sm"
                    placeholder="Masukkan alasan pembatalan...">
            </div>

            <x-slot name="footerSlot">
                <a href="{{ $this->whatsappBatalUrl }}" target="_blank" rel="noopener noreferrer"
                    class="btn btn-success btn-sm"
                    title="Buka WhatsApp dengan pesan pembatalan dan alasan di atas">
                    <i class="fab fa-whatsapp mr-1"></i>Chat WA Pembatalan
                </a>
                <button type="button" class="btn btn-warning btn-sm" wire:click="batalKonfirmasiBatal"
                    onclick="document.getElementById('berkasbpjs')?.scrollIntoView({ behavior: 'smooth' });">
                    <i class="fas fa-file-medical mr-1"></i>Cek Berkas BPJS
                </button>
                <x-adminlte-button wire:click="batal" wire:loading.attr="disabled" wire:target="batal"
                    class="btn-sm" theme="danger" icon="fas fa-times"
                    label="Ya, Batalkan Antrian &amp; Kunjungan" />
                <x-adminlte-button wire:click="batalKonfirmasiBatal" class="btn-sm" theme="secondary"
                    icon="fas fa-arrow-left" label="Kembali" />
            </x-slot>
        </x-modal>
    @endif
</div>
