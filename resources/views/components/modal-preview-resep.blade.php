@props([
    'resepPreview',
    'closeAction' => 'closeModalResep',
    'resepDokterNewTab' => false,
    'resepFarmasiNewTab' => false,
])

@php
    $isResepFarmasiOnly = $resepPreview instanceof \App\Models\ResepFarmasi;
    $prevFarmasi = $isResepFarmasiOnly ? $resepPreview : $resepPreview->resepfarmasi;
    $prevFarmasiDetails =
        $prevFarmasi?->resepfarmasidetails ?? ($resepPreview->resepfarmasidetails ?? collect());
    $prevDokterDetails = $isResepFarmasiOnly ? collect() : ($resepPreview->resepobatdetails ?? collect());
    $prevKunj = $resepPreview->kunjungan;
    $prevDokter = $resepPreview->namadokter ?: ($prevKunj?->dokters?->nama ?? '-');
    $prevUnit = $resepPreview->namaunit ?: ($prevKunj?->units?->nama ?? '-');
    $prevWaktu = '-';
    if (!empty($resepPreview->waktu)) {
        try {
            $prevWaktu = \Carbon\Carbon::parse($resepPreview->waktu)->format('d/m/Y H:i');
        } catch (\Throwable $e) {
            $prevWaktu = (string) $resepPreview->waktu;
        }
    }
    $prevStatusBadge = match ((string) ($resepPreview->status ?? '')) {
        '1' => ['1. Order Baru', 'badge-warning'],
        '2' => ['2. Peracikan', 'badge-primary'],
        '3' => ['3. Selesai', 'badge-success'],
        default => ['Status ' . ($resepPreview->status ?? '-'), 'badge-secondary'],
    };
    $dokterMapByName = $prevDokterDetails->keyBy(fn ($item) => mb_strtolower(trim((string) $item->nama)));
    $adaPenyesuaianFarmasi = $prevFarmasiDetails->isNotEmpty() && (
        $prevFarmasiDetails->count() !== $prevDokterDetails->count()
        || $prevFarmasiDetails->contains(function ($fd) use ($dokterMapByName) {
            $st = $fd->status_serah ?: \App\Models\ResepFarmasiDetail::STATUS_DIBERIKAN;
            if ($st !== \App\Models\ResepFarmasiDetail::STATUS_DIBERIKAN) {
                return true;
            }
            $dokItem = $dokterMapByName->get(mb_strtolower(trim((string) $fd->nama)));
            if (!$dokItem) {
                return true;
            }
            return (int) $fd->jumlah !== (int) $dokItem->jumlah;
        })
    );
@endphp

<x-modal size="xl"
    title="Detail & Cetak Resep - {{ $resepPreview->nama }} ({{ $resepPreview->kode }})"
    icon="fas fa-file-prescription" theme="primary" :closeAction="$closeAction">
    <div class="card card-outline card-primary mb-2">
        <div class="card-header py-1 px-2 bg-light d-flex flex-wrap justify-content-between align-items-center"
            style="gap: 6px;">
            <div>
                <strong class="text-primary">{{ $resepPreview->kode }}</strong>
                <span class="text-muted mx-1">&bull;</span>
                <span>RM: <b>{{ $resepPreview->norm ?: '-' }}</b></span>
                <span class="text-muted mx-1">&bull;</span>
                <span>Pasien: <b>{{ $resepPreview->nama }}</b></span>
                <span class="text-muted mx-1">&bull;</span>
                <i class="far fa-calendar-alt text-muted"></i> <b>{{ $prevWaktu }}</b>
                <span class="text-muted mx-1">&bull;</span>
                <span>{{ $prevUnit }}</span>
                @if ($prevKunj?->jaminans?->nama)
                    <span class="badge badge-secondary ml-1">{{ $prevKunj->jaminans->nama }}</span>
                @endif
            </div>
            <div>
                <span
                    class="badge {{ ($resepPreview->jenis_resep ?? '') === 'Racikan' ? 'badge-warning' : 'badge-info' }}">
                    {{ $resepPreview->jenis_resep ?? 'Non Racikan' }}
                </span>
                @if ((int) ($resepPreview->iterasi ?? 0) > 0)
                    <span class="badge badge-secondary">
                        Iterasi
                        {{ $resepPreview->iterasi_ke ? 'ke-' . $resepPreview->iterasi_ke . '/' : '' }}{{ $resepPreview->iterasi }}x
                    </span>
                @endif
                @if ($adaPenyesuaianFarmasi)
                    <span class="badge badge-warning">
                        <i class="fas fa-exchange-alt mr-1"></i> Ada Penyesuaian Farmasi
                    </span>
                @endif
                <span class="badge {{ $prevStatusBadge[1] }}">{{ $prevStatusBadge[0] }}</span>
            </div>
        </div>
        <div class="card-body p-2">
            {{-- 1. Resep Elektronik Dokter --}}
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <strong class="text-primary" style="font-size: 0.9rem;">
                        <i class="fas fa-file-prescription"></i> 1. Resep Elektronik Dokter
                    </strong>
                    <small class="text-muted">Dokter: <b>{{ $prevDokter }}</b></small>
                </div>
                <div class="table-responsive" style="max-height: 35vh; overflow-y: auto;">
                    <table class="table table-sm table-bordered table-hover mb-0" style="font-size: 0.8rem;">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-center" style="width: 32px;">#</th>
                                <th>Nama Obat</th>
                                <th>Dosis / Frekuensi</th>
                                <th>Cara Pakai</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-center">Racikan</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($prevDokterDetails as $d)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td><b>{{ $d->nama }}</b></td>
                                    <td>{{ $d->frekuensi ?: '-' }}</td>
                                    <td>{{ $d->waktu ?: '-' }}</td>
                                    <td class="text-center font-weight-bold">{{ $d->jumlah }}</td>
                                    <td class="text-center">
                                        @if (!empty($d->is_racikan))
                                            <span class="badge badge-warning">
                                                {{ $d->kelompok_racikan ?: 'R1' }} -
                                                {{ $d->nama_racikan ?: 'Racikan' }}
                                                @if ($d->bentuk_racikan || $d->jumlah_racikan)
                                                    ({{ $d->bentuk_racikan }}{{ $d->jumlah_racikan ? ' / ' . $d->jumlah_racikan : '' }})
                                                @endif
                                            </span>
                                        @else
                                            <span class="badge badge-light border">Non</span>
                                        @endif
                                    </td>
                                    <td>{{ $d->keterangan ?: '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-3">
                                        <i class="fas fa-inbox mr-1"></i> Tidak ada detail resep dokter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if (!empty($resepPreview->catatan_resep))
                    <div class="small text-danger mt-1">
                        <i class="fas fa-sticky-note"></i> <b>Catatan Resep Dokter:</b>
                        {{ $resepPreview->catatan_resep }}
                    </div>
                @endif
                <div class="mt-2 d-flex justify-content-end" style="gap: 6px;">
                    @if ($prevDokterDetails->isEmpty())
                        <button type="button" disabled class="btn btn-sm btn-secondary"
                            title="Tidak ada detail resep dokter">
                            <i class="fas fa-print mr-1"></i> Print Etiket Dokter
                        </button>
                        <button type="button" disabled class="btn btn-sm btn-secondary"
                            title="Tidak ada detail resep dokter">
                            <i class="fas fa-print mr-1"></i> Print Resep Dokter
                        </button>
                    @else
                        <button type="button"
                            onclick="window.open('{{ route('print.etiket') }}?kode={{ $resepPreview->kode }}&sumber=dokter', 'PrintEtiketWindow', 'width=950,height=720,scrollbars=yes,resizable=yes');"
                            class="btn btn-sm btn-warning" title="Print Etiket Resep Obat Dokter">
                            <i class="fas fa-print mr-1"></i> Print Etiket Dokter
                        </button>
                        @if ($resepDokterNewTab)
                            <a href="{{ route('print.resep', $resepPreview->kode) }}" target="_blank" rel="noopener"
                                class="btn btn-sm btn-primary" title="Cetak Resep Elektronik Dokter">
                                <i class="fas fa-print mr-1"></i> Print Resep Dokter
                            </a>
                        @else
                            <button type="button"
                                onclick="window.open('{{ route('print.resep', $resepPreview->kode) }}', 'PrintResepWindow', 'width=950,height=720,scrollbars=yes,resizable=yes');"
                                class="btn btn-sm btn-primary" title="Cetak Resep Elektronik Dokter">
                                <i class="fas fa-print mr-1"></i> Print Resep Dokter
                            </button>
                        @endif
                    @endif
                </div>
            </div>

            <hr class="my-2">

            {{-- 2. Dispensing / Penyerahan Obat Farmasi --}}
            @php
                $prevTotalFarmasi = 0;
            @endphp
            <div>
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <strong class="text-success" style="font-size: 0.9rem;">
                        <i class="fas fa-pills"></i> 2. Dispensing / Penyerahan Obat Farmasi
                    </strong>
                    <small class="text-muted">
                        Apoteker: <b>{{ $prevFarmasi?->nama_apoteker ?: '-' }}</b>
                        @if ($prevFarmasi?->waktu_serah)
                            ({{ \Carbon\Carbon::parse($prevFarmasi->waktu_serah)->format('d/m/Y H:i') }})
                        @endif
                    </small>
                </div>
                @if ($prevFarmasi?->penerima_obat || $prevFarmasi?->catatan_pio)
                    <div class="small text-muted mb-1">
                        @if ($prevFarmasi?->penerima_obat)
                            Penerima: <b>{{ $prevFarmasi->penerima_obat }}</b>
                        @endif
                        @if ($prevFarmasi?->catatan_pio)
                            @if ($prevFarmasi?->penerima_obat)
                                &bull;
                            @endif
                            PIO: <span class="text-dark">{{ $prevFarmasi->catatan_pio }}</span>
                        @endif
                    </div>
                @endif
                <div class="table-responsive" style="max-height: 35vh; overflow-y: auto;">
                    <table class="table table-sm table-bordered table-hover mb-0" style="font-size: 0.8rem;">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-center" style="width: 32px;">#</th>
                                <th>Nama Obat</th>
                                <th>Status Serah</th>
                                <th>Dosis</th>
                                <th>Cara Pakai</th>
                                <th class="text-right">Harga Satuan</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-right">Subtotal</th>
                                <th class="text-center">Racikan</th>
                                <th>Keterangan / Alasan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($prevFarmasiDetails as $fd)
                                @php
                                    $stSerah =
                                        $fd->status_serah ?: \App\Models\ResepFarmasiDetail::STATUS_DIBERIKAN;
                                    $stBadge = match ($stSerah) {
                                        \App\Models\ResepFarmasiDetail::STATUS_TEBUS_LUAR => [
                                            'Tebus Luar (ne det)',
                                            'badge-danger',
                                        ],
                                        \App\Models\ResepFarmasiDetail::STATUS_SEBAGIAN => [
                                            'Sebagian (det)',
                                            'badge-warning',
                                        ],
                                        \App\Models\ResepFarmasiDetail::STATUS_SUBSTITUSI => [
                                            'Substitusi',
                                            'badge-info',
                                        ],
                                        default => ['Diberikan (det)', 'badge-success'],
                                    };
                                    $hargaSatuan = (float) ($fd->harga ?? 0);
                                    $qtySerah = (int) ($fd->jumlah ?? 0);
                                    $subtotal = (float) ($fd->subtotal ?? $hargaSatuan * $qtySerah);
                                    if ($stSerah !== \App\Models\ResepFarmasiDetail::STATUS_TEBUS_LUAR) {
                                        $prevTotalFarmasi += $subtotal;
                                    }
                                    $dokMatch = $dokterMapByName->get(mb_strtolower(trim((string) $fd->nama)));
                                    $isAdjustedRow = $stSerah !== \App\Models\ResepFarmasiDetail::STATUS_DIBERIKAN
                                        || !$dokMatch
                                        || (int) $qtySerah !== (int) $dokMatch->jumlah;
                                @endphp
                                <tr class="{{ $isAdjustedRow ? 'table-warning' : '' }}">
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td><b>{{ $fd->nama }}</b></td>
                                    <td><span class="badge {{ $stBadge[1] }}">{{ $stBadge[0] }}</span>
                                    </td>
                                    <td>{{ $fd->frekuensi ?: '-' }}</td>
                                    <td>{{ $fd->waktu ?: '-' }}</td>
                                    <td class="text-right">{{ money($hargaSatuan, 'IDR') }}</td>
                                    <td class="text-center font-weight-bold">
                                        {{ $qtySerah }}
                                        @if ($fd->jumlah_diminta && (int) $fd->jumlah_diminta !== $qtySerah)
                                            <small class="text-muted font-weight-normal">/
                                                {{ $fd->jumlah_diminta }}</small>
                                        @endif
                                    </td>
                                    <td class="text-right font-weight-bold">{{ money($subtotal, 'IDR') }}
                                    </td>
                                    <td class="text-center">
                                        @if (!empty($fd->is_racikan))
                                            <span class="badge badge-warning">
                                                {{ $fd->kelompok_racikan ?: 'R1' }} -
                                                {{ $fd->nama_racikan ?: 'Racikan' }}
                                            </span>
                                        @else
                                            <span class="badge badge-light border">Non</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($fd->alasan_tidak_diberikan)
                                            <span
                                                class="text-danger">{{ $fd->alasan_tidak_diberikan }}</span>
                                        @else
                                            {{ $fd->keterangan ?: '-' }}
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted py-3">
                                        <i class="fas fa-inbox mr-1"></i> Belum ada realisasi resep farmasi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($prevFarmasiDetails->count())
                            <tfoot>
                                <tr class="bg-light">
                                    <th colspan="7" class="text-right">Total Estimasi Obat Diserahkan:</th>
                                    <th class="text-right text-primary">{{ money($prevTotalFarmasi, 'IDR') }}
                                    </th>
                                    <th colspan="2"></th>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
                <div class="mt-2 d-flex justify-content-end align-items-center flex-wrap" style="gap: 6px;">
                    @if ($prevFarmasiDetails->isEmpty())
                        <small class="text-muted mr-1">
                            <i class="fas fa-info-circle mr-1"></i> Lakukan <b>Telaah Resep</b> terlebih dahulu sebelum mencetak Etiket / Resep Farmasi.
                        </small>
                        <button type="button" disabled
                            class="btn btn-sm btn-secondary" title="Belum ada realisasi resep farmasi">
                            <i class="fas fa-print mr-1"></i> Print Etiket Farmasi
                        </button>
                        <button type="button" disabled
                            class="btn btn-sm btn-secondary" title="Belum ada realisasi resep farmasi">
                            <i class="fas fa-print mr-1"></i> Print Resep Farmasi
                        </button>
                    @else
                        <button type="button"
                            onclick="window.open('{{ route('print.etiket') }}?kode={{ $resepPreview->kode }}&sumber=farmasi', 'PrintEtiketWindow', 'width=950,height=720,scrollbars=yes,resizable=yes');"
                            class="btn btn-sm btn-warning" title="Print Etiket Resep Obat Farmasi">
                            <i class="fas fa-print mr-1"></i> Print Etiket Farmasi
                        </button>
                        @if ($resepFarmasiNewTab)
                            <a href="{{ route('print.resepfarmasi', $resepPreview->kode) }}" target="_blank" rel="noopener"
                                class="btn btn-sm btn-success" title="Cetak Resep Farmasi">
                                <i class="fas fa-print mr-1"></i> Print Resep Farmasi
                            </a>
                        @else
                            <button type="button"
                                onclick="window.open('{{ route('print.resepfarmasi', $resepPreview->kode) }}', 'PrintResepWindow', 'width=950,height=720,scrollbars=yes,resizable=yes');"
                                class="btn btn-sm btn-success" title="Cetak Resep Farmasi">
                                <i class="fas fa-print mr-1"></i> Print Resep Farmasi
                            </button>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>

    <x-slot name="footerSlot">
        @php
            $prevHasCopyResep = $prevFarmasiDetails->contains(function ($fd) {
                $st = $fd->status_serah ?: \App\Models\ResepFarmasiDetail::STATUS_DIBERIKAN;
                return in_array($st, [
                    \App\Models\ResepFarmasiDetail::STATUS_TEBUS_LUAR,
                    \App\Models\ResepFarmasiDetail::STATUS_SEBAGIAN,
                ], true);
            });
        @endphp
        <div class="d-flex flex-wrap justify-content-end" style="gap: 6px;">
            <button type="button"
                onclick="window.open('{{ route('print.copy_resep', $resepPreview->kode) }}', 'PrintCopyResepWindow', 'width=950,height=720,scrollbars=yes,resizable=yes');"
                class="btn btn-sm {{ $prevHasCopyResep ? 'btn-danger' : 'btn-outline-secondary' }}"
                title="Print Salinan Resep (Copy Resep / det / ne det)">
                <i class="fas fa-copy mr-1"></i> Print Copy Resep
            </button>
            @if ($resepPreview->kodebooking)
                <button type="button"
                    onclick="window.open('{{ route('print.notarajalf', $resepPreview->kodebooking) }}', 'PrintNotaWindow', 'width=950,height=720,scrollbars=yes,resizable=yes');"
                    class="btn btn-sm btn-warning" title="Print Nota Pembayaran">
                    <i class="fas fa-file-invoice-dollar mr-1"></i> Print Nota
                </button>
            @endif
            <x-adminlte-button wire:click="{{ $closeAction }}" class="btn-sm" label="Tutup" theme="secondary"
                icon="fas fa-times" />
        </div>
    </x-slot>
</x-modal>
