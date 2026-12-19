@php
    $skNav = $kunjungan?->suratKontrol;
@endphp
@if ($skNav && $skNav->isDibuat())
    <span class="badge bg-success float-right">Sudah Dibuatkan</span>
@elseif ($skNav && $skNav->isTidakKontrol())
    <span class="badge bg-info float-right">Tidak Kontrol</span>
@else
    <span class="badge bg-danger float-right">Belum Dibuatkan</span>
@endif
