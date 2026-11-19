<div id="berkasigd">
    <x-adminlte-card theme="dark" title="Berkas Rekam Medis IGD" icon="fas fa-folder-open">
        @if ($kunjunganIgd?->kode)
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap: 8px;">
                <div class="text-sm text-muted">
                    @if ($isRanapEpisode)
                        <span class="badge badge-info mr-1">1 Episode IGD &rarr; Ranap</span>
                        Kode Kunjungan IGD: <strong>{{ $kunjunganIgd->kode }}</strong>
                    @else
                        Kode Kunjungan IGD: <strong>{{ $kunjunganIgd->kode }}</strong>
                    @endif
                </div>
                <a href="{{ route('print.berkas.igd', $kunjunganIgd->kode) }}" target="_blank"
                    class="btn btn-danger btn-sm">
                    <i class="fas fa-file-pdf mr-1"></i> Print Gabungan Semua Berkas IGD (PDF)
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="14%">Kode</th>
                            <th width="26%">Nama Berkas</th>
                            <th width="14%" class="text-center">Status</th>
                            <th>Keterangan Pengisian</th>
                            <th width="14%" class="text-center">PDF</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($berkasList as $berkas)
                            <tr>
                                <td class="text-center align-middle">{{ $berkas['no'] }}</td>
                                <td class="align-middle"><code>{{ $berkas['kode'] }}</code></td>
                                <td class="align-middle font-weight-bold">{{ $berkas['nama'] }}</td>
                                <td class="text-center align-middle">
                                    @if ($berkas['sudah'])
                                        <span class="badge badge-success">
                                            <i class="fas fa-check mr-1"></i> Sudah Diisi
                                        </span>
                                    @else
                                        <span class="badge badge-secondary">
                                            <i class="fas fa-minus-circle mr-1"></i> Belum Diisi
                                        </span>
                                    @endif
                                </td>
                                <td class="align-middle text-sm {{ $berkas['sudah'] ? 'text-dark' : 'text-muted font-italic' }}">
                                    {{ $berkas['keterangan'] }}
                                </td>
                                <td class="text-center align-middle">
                                    @if ($berkas['url'])
                                        <a href="{{ $berkas['url'] }}" target="_blank"
                                            class="btn btn-xs {{ $berkas['sudah'] ? 'btn-primary' : 'btn-outline-secondary' }}">
                                            <i class="fas fa-file-pdf mr-1"></i> Lihat PDF
                                        </a>
                                    @else
                                        <button type="button" class="btn btn-xs btn-outline-secondary" disabled
                                            title="Berkas belum dibuat">
                                            <i class="fas fa-file-pdf mr-1"></i> Belum Ada
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-light border text-muted mb-0">
                <i class="fas fa-info-circle mr-1"></i>
                Tidak ditemukan data kunjungan IGD pada episode ini.
            </div>
        @endif
    </x-adminlte-card>
</div>
