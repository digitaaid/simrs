@php
    $sk = $kunjungan?->suratKontrol;
    $isJkn = $isJkn ?? !empty($kunjungan?->nomorkartu);
@endphp
@if ($sk && $sk->isDibuat())
    <span class="badge badge-success">Sudah</span>
    <br>
    <small class="text-muted">
        {{ $sk->noSuratKontrol }}
        @if ($sk->tglRencanaKontrol)
            ({{ $sk->tglRencanaKontrol->format('d/m/Y') }})
        @endif
    </small>
@elseif ($sk && $sk->isTidakKontrol())
    <span class="badge badge-info">Tidak Kontrol</span>
    <br>
    <small class="text-muted"
        title="{{ $sk->alasan_tidak_kontrol }}{{ $sk->catatan && $sk->catatan !== $sk->alasan_tidak_kontrol ? ' - ' . $sk->catatan : '' }}">
        {{ \Illuminate\Support\Str::limit($sk->alasan_tidak_kontrol, 45) }}
        @if ($sk->catatan && $sk->catatan !== $sk->alasan_tidak_kontrol)
            <br>{{ \Illuminate\Support\Str::limit($sk->catatan, 45) }}
        @endif
    </small>
@elseif ($kunjungan && $isJkn)
    <span class="badge badge-danger">Belum</span>
@else
    <span class="text-muted">-</span>
@endif
