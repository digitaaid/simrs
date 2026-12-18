<div class="row">
    <div class="col-md-12">
        @if (flash()->message)
            <x-adminlte-alert theme="{{ flash()->class }}" title="{{ flash()->class }} !" dismissable>
                {{ flash()->message }}
            </x-adminlte-alert>
        @endif
    </div>
    {{-- navigasis --}}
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
                    <a href="#riwayatkunjungan" class="nav-link">
                        <i class="fas fa-history"></i> Riwayat Kunjungan
                        <span class="badge bg-info float-right">
                            {{ $kunjunganCount }} Kunjungan
                        </span>
                    </a>
                </li>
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
                <li class="nav-item">
                    <a href="#icare" class="nav-link">
                        <i class="fas fa-file-medical"></i> I-Care JKN
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#cppt" class="nav-link">
                        <i class="fas fa-file-medical"></i> CPPT Rajal
                        <span class="badge bg-success float-right">
                            {{ $kunjunganCount }} Kunjungan
                        </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#pemeriksaanperawat" class="nav-link">
                        <i class="fas fa-user-nurse"></i> Pemeriksaan Perawat
                        @if ($antrian->asesmenrajal?->status_asesmen_perawat)
                            <span class="badge bg-success float-right">
                                {{ $antrian->asesmenrajal?->pic_perawat }}
                            </span>
                        @else
                            <span class="badge bg-danger float-right">Belum Asesmen</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#bmhp-section" class="nav-link">
                        <i class="fas fa-syringe"></i> Penggunaan BHP / BMHP
                        @if ($kunjungan)
                            <span class="badge bg-info float-right">
                                {{ $kunjungan->layanans()->where('klasifikasi', 'BMHP')->count() }} Item
                            </span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#pemeriksaanpenunjang" class="nav-link">
                        <i class="fas fa-flask"></i> Pemeriksaan Penunjang
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#resumerajal" class="nav-link">
                        <i class="fas fa-file-medical-alt"></i> Resume Rawat Jalan
                    </a>
                </li>
            </ul>
            <x-slot name="footerSlot">
                <a
                    href="{{ route('keperawatan.rajal.index') }}?tanggalperiksa={{ $antrian->tanggalperiksa }}&jadwal={{ $antrian->jadwal_id }}">
                    <x-adminlte-button class="btn-xs mb-2" label="Kembali" theme="danger" icon="fas fa-arrow-left" />
                </a>
                @if ($this->antrian->asesmenrajal)
                    <x-adminlte-button wire:click='selesaiPerawat'
                        wire:confirm='Apakah anda yakin telah selesai pemeriksaan perawat ?' class="btn-xs mb-2"
                        label="Selesai & Kembali" theme="success" icon="fas fa-check" />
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
        <div id="icare">
            @livewire('dokter.modal-icare', ['antrian' => $antrian, 'lazy' => true])
        </div>
        <div id="cppt">
            @livewire('dokter.modal-cppt', ['antrian' => $antrian, 'lazy' => true])
        </div>
        <div id="pemeriksaanperawat">
            @livewire('perawat.modal-perawat-rajal', ['antrian' => $antrian, 'lazy' => true])
        </div>
        @if ($kunjungan)
            <div id="layanan">
                @livewire('perawat.modal-layanan-tindakan', ['kunjungan' => $kunjungan, 'lazy' => true])
            </div>
        @endif
        <div id="pemeriksaanpenunjang">
            @livewire('penunjang.modal-pemeriksaan-penunjang', ['antrian' => $antrian, 'lazy' => true])
        </div>
        <div id="resumerajal">
            @livewire('dokter.modal-resume-rajal', ['antrian' => $antrian, 'lazy' => true])
        </div>
    </div>
</div>
