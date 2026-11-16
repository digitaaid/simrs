<div class="row">
    <x-flash-message />
    {{-- navigasi --}}
    <div class="col-md-3">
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
                    </a>
                    <a href="#asesmenigd" class="nav-link">
                        <i class="fas fa-file-medical"></i> Asesmen Awal Medis IGD
                    </a>
                    <a href="#asesmenkeperawatanigd" class="nav-link">
                        <i class="fas fa-user-nurse"></i> Asesmen Keperawatan IGD
                    </a>
                    <a href="#dischargeplanning" class="nav-link">
                        <i class="fas fa-clipboard-check"></i> Discharge Planning
                    </a>
                    <a href="#resumemedisigd" class="nav-link">
                        <i class="fas fa-file-medical-alt"></i> Resume Medis IGD
                    </a>
                    {{-- <a href="#sbartbak" class="nav-link">
                        <i class="fas fa-comment-medical"></i> SBAR TBAK
                    </a>
                    <a href="#soap" class="nav-link">
                        <i class="fas fa-notes-medical"></i> SOAP
                    </a> --}}
                    <a href="#layanan" class="nav-link">
                        <i class="fas fa-hand-holding-medical"></i> Layanan & Tindakan
                    </a>
                    <a href="#resepobat" class="nav-link">
                        <i class="fas fa-prescription-bottle-alt"></i> Resep Obat
                    </a>
                    <a href="#berkasigd" class="nav-link">
                        <i class="fas fa-folder-open"></i> Berkas IGD
                    </a>

                </li>
            </ul>
            <x-slot name="footerSlot">
                <a
                    href="{{ route('keperawatan.igd') }}?tanggal={{ $kunjungan?->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('Y-m-d') : now()->format('Y-m-d') }}">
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
    <div class="col-md-9" style="overflow-y: auto ;max-height: 600px ;">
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
        <div id="dischargeplanning">
            @livewire('igd.modal-discharge-planning-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="resumemedisigd">
            @livewire('igd.modal-resume-medis-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="layanan">
            @livewire('igd.modal-layanan-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="resepobat">
            @livewire('igd.modal-resep-dokter-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="berkasigd">
            <x-adminlte-card theme="dark" title="Berkas IGD (Gabungan PDF)" icon="fas fa-folder-open">
                <p class="text-sm text-muted mb-3">
                    Gabungan seluruh dokumen Rekam Medis IGD: <strong>Triase (RM2-IGD)</strong>, <strong>Asesmen Awal Medis (RM3-IGD)</strong>,
                    <strong>Asesmen Keperawatan IGD</strong>, <strong>Discharge Planning (RM7-IGD)</strong>, dan <strong>Resume Medis (RM8-IGD)</strong>.
                </p>
                @if ($kunjungan?->kode)
                    <div class="mb-3">
                        <a href="{{ route('print.berkas.igd', $kunjungan->kode) }}" target="_blank"
                            class="btn btn-danger btn-sm">
                            <i class="fas fa-file-pdf"></i> Print Gabungan Semua Berkas IGD (PDF)
                        </a>
                    </div>
                    <div class="d-flex flex-wrap">
                        <a href="{{ route('print.triase.igd', $kunjungan->kode) }}" target="_blank"
                            class="btn btn-outline-primary btn-xs mr-2 mb-2">
                            <i class="fas fa-print"></i> 1. Triase (RM2-IGD)
                        </a>
                        <a href="{{ route('print.asesmen.igd', $kunjungan->kode) }}" target="_blank"
                            class="btn btn-outline-primary btn-xs mr-2 mb-2">
                            <i class="fas fa-print"></i> 2. Asesmen Awal Medis (RM3-IGD)
                        </a>
                        <a href="{{ route('print.asesmen.keperawatan.igd', $kunjungan->kode) }}" target="_blank"
                            class="btn btn-outline-primary btn-xs mr-2 mb-2">
                            <i class="fas fa-print"></i> 3. Asesmen Keperawatan IGD
                        </a>
                        <a href="{{ route('print.discharge.planning.igd', $kunjungan->kode) }}" target="_blank"
                            class="btn btn-outline-primary btn-xs mr-2 mb-2">
                            <i class="fas fa-print"></i> 4. Discharge Planning (RM7-IGD)
                        </a>
                        <a href="{{ route('print.resume.medis.igd', $kunjungan->kode) }}" target="_blank"
                            class="btn btn-outline-primary btn-xs mr-2 mb-2">
                            <i class="fas fa-print"></i> 5. Resume Medis (RM8-IGD)
                        </a>
                    </div>
                @endif
            </x-adminlte-card>
        </div>
    </div>
</div>
