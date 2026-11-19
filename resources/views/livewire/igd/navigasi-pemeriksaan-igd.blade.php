<div class="col-md-3 onepage-nav">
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
                {{-- <a href="#sbartbak" class="nav-link">
                    <i class="fas fa-comment-medical"></i> SBAR TBAK
                </a>
                <a href="#soap" class="nav-link">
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
