<div id="berkasigd">
    <x-adminlte-card theme="dark" title="Berkas IGD (Gabungan PDF)" icon="fas fa-folder-open">
        <p class="text-sm text-muted mb-3">
            Gabungan seluruh dokumen Rekam Medis IGD: <strong>Triase (RM2-IGD)</strong>, <strong>Asesmen Awal Medis (RM3-IGD)</strong>,
            <strong>Asesmen Keperawatan IGD</strong>, <strong>Observasi IGD (RM6-IGD)</strong>, <strong>Discharge Planning (RM7-IGD)</strong>, dan <strong>Resume Medis (RM8-IGD)</strong>.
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
                <a href="{{ route('print.observasi.igd', $kunjungan->kode) }}" target="_blank"
                    class="btn btn-outline-primary btn-xs mr-2 mb-2">
                    <i class="fas fa-print"></i> 4. Observasi IGD (RM6-IGD)
                </a>
                <a href="{{ route('print.discharge.planning.igd', $kunjungan->kode) }}" target="_blank"
                    class="btn btn-outline-primary btn-xs mr-2 mb-2">
                    <i class="fas fa-print"></i> 5. Discharge Planning (RM7-IGD)
                </a>
                <a href="{{ route('print.resume.medis.igd', $kunjungan->kode) }}" target="_blank"
                    class="btn btn-outline-primary btn-xs mr-2 mb-2">
                    <i class="fas fa-print"></i> 6. Resume Medis (RM8-IGD)
                </a>
            </div>
        @endif
    </x-adminlte-card>
</div>
