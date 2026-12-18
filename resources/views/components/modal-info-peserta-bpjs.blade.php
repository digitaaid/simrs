@props([
    'peserta',
    'closeAction' => 'tutupModalPesertaBpjs',
])

@php
    $statusKetBpjs = (string) ($peserta->statusPeserta->keterangan ?? '-');
    $statusKodeBpjs = (string) ($peserta->statusPeserta->kode ?? '');
    $isPesertaAktifBpjs = $statusKodeBpjs === '0'
        || (stripos($statusKetBpjs, 'AKTIF') !== false && stripos($statusKetBpjs, 'TIDAK') === false && stripos($statusKetBpjs, 'NON') === false);
    $sexLabelBpjs = match (strtoupper((string) ($peserta->sex ?? ''))) {
        'L' => 'Laki-laki',
        'P' => 'Perempuan',
        default => $peserta->sex ?? '-',
    };
@endphp

<x-modal size="xl" title="Info Peserta BPJS — {{ $peserta->nama ?? '-' }}" icon="fas fa-id-card"
    theme="primary" :closeAction="$closeAction">
    <div class="alert {{ $isPesertaAktifBpjs ? 'alert-success' : 'alert-danger' }} py-2 px-3 mb-3 d-flex flex-wrap align-items-center justify-content-between"
        style="gap: 8px;">
        <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
            <i class="fas {{ $isPesertaAktifBpjs ? 'fa-check-circle' : 'fa-exclamation-triangle' }} fa-lg"></i>
            <div>
                <div class="font-weight-bold">
                    {{ $peserta->nama ?? '-' }}
                    <span class="badge badge-light text-dark ml-1 text-monospace">{{ $peserta->noKartu ?? '-' }}</span>
                </div>
                <div class="small">
                    NIK: <span class="text-monospace">{{ $peserta->nik ?? '-' }}</span>
                    | Faskes 1: <strong>{{ $peserta->provUmum->nmProvider ?? '-' }}</strong>
                </div>
            </div>
        </div>
        <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
            <span class="badge {{ $isPesertaAktifBpjs ? 'badge-light text-success' : 'badge-light text-danger' }} px-2 py-1">
                Status: {{ $statusKetBpjs }}
            </span>
            <span class="badge badge-light text-dark px-2 py-1">
                {{ $peserta->hakKelas->keterangan ?? '-' }}
            </span>
            <span class="badge badge-light text-dark px-2 py-1">
                {{ $peserta->jenisPeserta->keterangan ?? '-' }}
            </span>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4 mb-2">
            <div class="card card-outline card-primary mb-0 h-100">
                <div class="card-header py-1 px-2">
                    <span class="small font-weight-bold text-primary">
                        <i class="fas fa-user mr-1"></i>Identitas Peserta
                    </span>
                </div>
                <div class="card-body p-2">
                    <table class="table table-sm table-bordered mb-0 small">
                        <tbody>
                            <tr>
                                <th class="bg-light" style="width: 42%;">No. Kartu BPJS</th>
                                <td class="text-monospace font-weight-bold">{{ $peserta->noKartu ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">NIK</th>
                                <td class="text-monospace">{{ $peserta->nik ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Nama Lengkap</th>
                                <td class="font-weight-bold">{{ $peserta->nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">No. RM</th>
                                <td class="text-monospace">{{ $peserta->mr->noMR ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Jenis Kelamin</th>
                                <td>{{ $sexLabelBpjs }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tanggal Lahir</th>
                                <td>{{ $peserta->tglLahir ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Umur Sekarang</th>
                                <td>{{ $peserta->umur->umurSekarang ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">No. Telepon</th>
                                <td>{{ $peserta->mr->noTelepon ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">PISA</th>
                                <td>{{ $peserta->pisa ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-2">
            <div class="card card-outline {{ $isPesertaAktifBpjs ? 'card-success' : 'card-danger' }} mb-0 h-100">
                <div class="card-header py-1 px-2">
                    <span class="small font-weight-bold {{ $isPesertaAktifBpjs ? 'text-success' : 'text-danger' }}">
                        <i class="fas fa-shield-alt mr-1"></i>Kepesertaan &amp; Faskes
                    </span>
                </div>
                <div class="card-body p-2">
                    <table class="table table-sm table-bordered mb-0 small">
                        <tbody>
                            <tr>
                                <th class="bg-light" style="width: 42%;">Status Peserta</th>
                                <td>
                                    <span class="badge {{ $isPesertaAktifBpjs ? 'badge-success' : 'badge-danger' }}">
                                        {{ $statusKetBpjs }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Jenis Peserta</th>
                                <td>
                                    {{ $peserta->jenisPeserta->keterangan ?? '-' }}
                                    @if (!empty($peserta->jenisPeserta->kode))
                                        <span class="text-muted">({{ $peserta->jenisPeserta->kode }})</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Hak Kelas</th>
                                <td>
                                    <span class="badge badge-info">{{ $peserta->hakKelas->keterangan ?? '-' }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Faskes Tingkat 1</th>
                                <td>
                                    <strong>{{ $peserta->provUmum->nmProvider ?? '-' }}</strong>
                                    @if (!empty($peserta->provUmum->kdProvider))
                                        <div class="text-muted text-monospace">Kode: {{ $peserta->provUmum->kdProvider }}</div>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tgl Cetak Kartu</th>
                                <td>{{ $peserta->tglCetakKartu ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tanggal TMT</th>
                                <td>{{ $peserta->tglTMT ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tanggal TAT</th>
                                <td>{{ $peserta->tglTAT ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-2">
            <div class="card card-outline card-info mb-0 h-100">
                <div class="card-header py-1 px-2">
                    <span class="small font-weight-bold text-info">
                        <i class="fas fa-info-circle mr-1"></i>Informasi Tambahan &amp; COB
                    </span>
                </div>
                <div class="card-body p-2">
                    <table class="table table-sm table-bordered mb-0 small">
                        <tbody>
                            <tr>
                                <th class="bg-light" style="width: 42%;">Prolanis PRB</th>
                                <td>
                                    @if (!empty($peserta->informasi->prolanisPRB))
                                        <span class="badge badge-warning">{{ $peserta->informasi->prolanisPRB }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Dinsos</th>
                                <td>{{ $peserta->informasi->dinsos ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">No. SKTM</th>
                                <td>{{ $peserta->informasi->noSKTM ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">eSEP</th>
                                <td>{{ $peserta->informasi->eSEP ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th colspan="2" class="bg-secondary text-white py-1">
                                    <i class="fas fa-briefcase-medical mr-1"></i>COB (Asuransi Tambahan)
                                </th>
                            </tr>
                            <tr>
                                <th class="bg-light">No. Asuransi</th>
                                <td>{{ $peserta->cob->noAsuransi ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Nama Asuransi</th>
                                <td>{{ $peserta->cob->nmAsuransi ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tgl TMT COB</th>
                                <td>{{ $peserta->cob->tglTMT ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tgl TAT COB</th>
                                <td>{{ $peserta->cob->tglTAT ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <x-slot name="footerSlot">
        <x-adminlte-button wire:click="{{ $closeAction }}" class="btn-sm" label="Tutup" theme="secondary"
            icon="fas fa-times" />
    </x-slot>
</x-modal>
