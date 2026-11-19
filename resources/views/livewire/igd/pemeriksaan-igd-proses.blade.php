<div class="row">
    <x-flash-message />
    {{-- navigasi --}}
    @include('livewire.igd.navigasi-pemeriksaan-igd')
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
        <div id="dischargeplanning">
            @livewire('igd.modal-discharge-planning-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="resumemedisigd">
            @livewire('igd.modal-resume-medis-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="spri">
            @livewire('ranap.modal-spri', ['lazy' => true, 'kunjungan' => $kunjungan, 'asal' => 'IGD'])
        </div>
        <div id="layanan">
            @livewire('igd.modal-layanan-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="penunjang">
            @livewire('igd.modal-penunjang-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="resepobat">
            @livewire('igd.modal-resep-dokter-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
        <div id="berkasigd">
            @livewire('igd.modal-berkas-igd', ['lazy' => true, 'kunjungan' => $kunjungan])
        </div>
    </div>
</div>
