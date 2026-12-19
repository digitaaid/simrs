<div class="row">
    <x-flash-message />

    @if ($openModalDetail && $detailSep)
        <div class="col-md-12">
            <x-adminlte-card title="Detail SEP: {{ data_get($detailSep, 'noSep', '-') }}" theme="info">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm table-bordered mb-0">
                            <tr>
                                <th width="35%">No SEP</th>
                                <td>{{ data_get($detailSep, 'noSep', '-') }}</td>
                            </tr>
                            <tr>
                                <th>Tgl SEP</th>
                                <td>{{ data_get($detailSep, 'tglSep', '-') }}</td>
                            </tr>
                            <tr>
                                <th>Jenis Pelayanan</th>
                                <td>{{ data_get($detailSep, 'jnsPelayanan', '-') }}</td>
                            </tr>
                            <tr>
                                <th>Poli / Kelas Rawat</th>
                                <td>{{ data_get($detailSep, 'poli', '-') }} / {{ data_get($detailSep, 'kelasRawat', '-') }}</td>
                            </tr>
                            <tr>
                                <th>Diagnosa</th>
                                <td>{{ data_get($detailSep, 'diagnosa', '-') }}</td>
                            </tr>
                            <tr>
                                <th>DPJP</th>
                                <td>{{ data_get($detailSep, 'dpjp.nmDPJP', '-') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm table-bordered mb-0">
                            <tr>
                                <th width="35%">No Kartu</th>
                                <td>{{ data_get($detailSep, 'peserta.noKartu', '-') }}</td>
                            </tr>
                            <tr>
                                <th>Nama Peserta</th>
                                <td>{{ data_get($detailSep, 'peserta.nama', '-') }}</td>
                            </tr>
                            <tr>
                                <th>No MR</th>
                                <td>{{ data_get($detailSep, 'peserta.noMr', '-') }}</td>
                            </tr>
                            <tr>
                                <th>No Rujukan</th>
                                <td>{{ data_get($detailSep, 'noRujukan', '-') }}</td>
                            </tr>
                            <tr>
                                <th>Status Kecelakaan</th>
                                <td>{{ data_get($detailSep, 'nmstatusKecelakaan', '-') }}</td>
                            </tr>
                            <tr>
                                <th>Catatan</th>
                                <td>{{ data_get($detailSep, 'catatan', '-') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                <x-slot name="footerSlot">
                    <a target="_blank" href="{{ route('vclaim.sep_print') }}?noSep={{ data_get($detailSep, 'noSep') }}">
                        <x-adminlte-button theme="success" class="btn-sm" icon="fas fa-print" label="Print SEP" />
                    </a>
                    <x-adminlte-button wire:click="tutupDetail" theme="danger" class="btn-sm" icon="fas fa-times" label="Tutup" />
                </x-slot>
            </x-adminlte-card>
        </div>
    @endif

    @if ($openModalPulang)
        <div class="col-md-6">
            <x-adminlte-card title="Update Tanggal Pulang SEP: {{ $pulangNoSep }}" theme="warning">
                <x-adminlte-input wire:model="tglPulang" type="date" name="tglPulang" label="Tanggal Pulang"
                    fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                <x-adminlte-select wire:model.live="statusPulang" name="statusPulang" label="Status Pulang"
                    fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm">
                    <option value="1">Atas Persetujuan Dokter</option>
                    <option value="3">Atas Permintaan Sendiri</option>
                    <option value="4">Meninggal</option>
                    <option value="5">Lain-lain</option>
                </x-adminlte-select>
                @if ($statusPulang === '4')
                    <x-adminlte-input wire:model="noSuratMeninggal" name="noSuratMeninggal" label="No Surat Meninggal"
                        fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                    <x-adminlte-input wire:model="tglMeninggal" type="date" name="tglMeninggal" label="Tgl Meninggal"
                        fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                @endif
                <x-adminlte-input wire:model="noLPManual" name="noLPManual" label="No LP Manual (Opsional)"
                    fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                <x-slot name="footerSlot">
                    <x-adminlte-button theme="success" icon="fas fa-save" class="btn-sm" label="Simpan"
                        wire:click="updateTanggalPulang" wire:loading.attr="disabled" wire:target="updateTanggalPulang"
                        wire:confirm="Yakin ingin update tanggal pulang SEP {{ $pulangNoSep }}?" />
                    <x-adminlte-button wire:click="tutupModalPulang" theme="danger" class="btn-sm" icon="fas fa-times" label="Tutup" />
                </x-slot>
            </x-adminlte-card>
        </div>
    @endif

    <div class="col-md-12">
        <x-adminlte-card title="Table SEP Kunjungan" theme="secondary">
            <div class="row mb-2">
                <div class="col-md-3">
                    <x-adminlte-select wire:model="jenispelayanan" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="jenispelayanan" label="Pelayanan">
                        <option value="1">Rawat Inap</option>
                        <option value="2">Rawat Jalan</option>
                    </x-adminlte-select>
                </div>
                <div class="col-md-3">
                    <x-adminlte-input wire:model="tanggal" wire:keydown.enter="cari" type="date" name="tanggal"
                        fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                        label="Tgl SEP">
                        <x-slot name="appendSlot">
                            <x-adminlte-button wire:click="cari" wire:loading.attr="disabled" wire:target="cari"
                                theme="primary" label="Cari" />
                        </x-slot>
                    </x-adminlte-input>
                </div>
                <div class="col-md-3">
                    <x-adminlte-input wire:model="cariNoSep" wire:keydown.enter="lihatDetail()" name="cariNoSep"
                        igroup-size="sm" placeholder="Cek No SEP langsung...">
                        <x-slot name="appendSlot">
                            <x-adminlte-button wire:click="lihatDetail()" wire:loading.attr="disabled"
                                wire:target="lihatDetail" theme="info" label="Cek SEP" />
                        </x-slot>
                    </x-adminlte-input>
                </div>
                <div class="col-md-3">
                    @if (count($kunjungans) > 0)
                        <x-adminlte-input wire:model.live.debounce.300ms="search" name="search" igroup-size="sm"
                            placeholder="Filter hasil tabel..." />
                    @endif
                </div>
            </div>

            <div wire:loading wire:target="cari,lihatDetail,hapusSep,updateTanggalPulang" class="col-md-12">
                @include('components.placeholder.placeholder-text')
            </div>

            <div wire:loading.remove wire:target="cari">
                <div class="table-responsive">
                    <table class="table text-nowrap table-sm table-hover table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>No SEP</th>
                                <th>Tgl SEP</th>
                                <th>Tgl Pulang</th>
                                <th>No Kartu</th>
                                <th>Nama</th>
                                <th>Action</th>
                                <th>Pelayanan</th>
                                <th>Kelas Rawat</th>
                                <th>Poli</th>
                                <th>Diagnosa</th>
                                <th>No Rujukan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($this->filteredKunjungans as $item)
                                <tr wire:key="sep-{{ $item['noSep'] ?? $loop->index }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $item['noSep'] ?? '-' }}</strong></td>
                                    <td>{{ $item['tglSep'] ?? '-' }}</td>
                                    <td>{{ $item['tglPlgSep'] ?? '-' }}</td>
                                    <td>{{ $item['noKartu'] ?? '-' }}</td>
                                    <td>{{ $item['nama'] ?? '-' }}</td>
                                    <td>
                                        <a target="_blank" href="{{ route('vclaim.sep_print') }}?noSep={{ $item['noSep'] }}">
                                            <x-adminlte-button theme="success" class="btn-xs" icon="fas fa-print" title="Print SEP" />
                                        </a>
                                        <x-adminlte-button theme="info" class="btn-xs"
                                            wire:click="lihatDetail('{{ $item['noSep'] }}')" icon="fas fa-eye" title="Detail SEP" />
                                        <x-adminlte-button theme="warning" class="btn-xs"
                                            wire:click="bukaModalPulang('{{ $item['noSep'] }}')" icon="fas fa-calendar-check" title="Update Tgl Pulang" />
                                        <x-adminlte-button theme="danger" class="btn-xs"
                                            wire:click="hapusSep('{{ $item['noSep'] }}')"
                                            wire:confirm="Apakah anda yakin ingin menghapus SEP {{ $item['noSep'] }}?"
                                            icon="fas fa-trash" title="Hapus SEP" />
                                    </td>
                                    <td>{{ $item['jnsPelayanan'] ?? '-' }}</td>
                                    <td class="text-center">{{ $item['kelasRawat'] ?? '-' }}</td>
                                    <td>{{ $item['poli'] ?? '-' }}</td>
                                    <td>{{ $item['diagnosa'] ?? '-' }}</td>
                                    <td>{{ $item['noRujukan'] ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center text-muted py-3">
                                        Belum ada data SEP. Pilih jenis pelayanan dan tanggal, lalu klik Cari (atau masukkan No SEP langsung).
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </x-adminlte-card>
    </div>
</div>
