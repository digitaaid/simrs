<div id="laboratorium">
    @livewire('laboratorium.modal-laboratorium', ['lazy' => true, 'kunjungan' => $kunjungan])
</div>
<div id="radiologi">
    @livewire('radiologi.modal-radiologi', ['lazy' => true, 'kunjungan' => $kunjungan])
</div>
<div id="penunjanglainnya">
    @livewire('penunjang.modal-penunjang', ['lazy' => true, 'kunjungan' => $kunjungan])
</div>
