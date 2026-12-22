<div class="row">
    @if (flash()->message)
        <div class="col-md-12">
            <x-adminlte-alert theme="{{ flash()->class }}" title="{{ strtoupper(flash()->class) }} !" dismissable>
                {{ flash()->message }}
            </x-adminlte-alert>
        </div>
    @endif

    <div class="col-md-12">
        <div class="row">
            <div class="col-lg-4 col-6">
                <x-adminlte-small-box title="{{ $totalDokter }}" text="Total Dokter Database" theme="primary"
                    icon="fas fa-user-md" />
            </div>
            <div class="col-lg-4 col-6">
                <x-adminlte-small-box title="{{ $totalSynced }}" text="Sudah Sync Practitioner ID" theme="success"
                    icon="fas fa-check-circle" />
            </div>
            <div class="col-lg-4 col-6">
                <x-adminlte-small-box title="{{ $totalUnsynced }}" text="Belum Sync Practitioner ID" theme="warning"
                    icon="fas fa-exclamation-triangle" />
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <x-adminlte-card title="Cek Practitioner Langsung di Server Satu Sehat (GET)" theme="info" icon="fas fa-search"
            collapsible="collapsed">
            <div class="row">
                <div class="col-md-3">
                    <x-adminlte-select wire:model="lookupType" name="lookupType" igroup-size="sm">
                        <option value="nik">Cari by NIK</option>
                        <option value="ihs">Cari by Practitioner ID</option>
                    </x-adminlte-select>
                </div>
                <div class="col-md-6">
                    <x-adminlte-input wire:model="lookupValue" name="lookupValue"
                        placeholder="Masukkan NIK (16 digit) atau Practitioner ID (1000...)" igroup-size="sm">
                        <x-slot name="appendSlot">
                            <x-adminlte-button wire:click="cariSatuSehat" theme="primary" label="Get Practitioner"
                                icon="fas fa-cloud-download-alt" />
                        </x-slot>
                    </x-adminlte-input>
                </div>
                <div class="col-md-3">
                    <div wire:loading wire:target="cariSatuSehat" class="text-info pt-1">
                        <i class="fas fa-spinner fa-spin"></i> Mengambil data...
                    </div>
                </div>
            </div>
        </x-adminlte-card>
    </div>

    <div class="col-md-12">
        <x-adminlte-card title="Bridging Data Dokter (Practitioner) - Satu Sehat" theme="secondary"
            icon="fas fa-user-md">
            <div class="row mb-2">
                <div class="col-md-4">
                    <x-adminlte-select wire:model.live="filterSync" name="filterSync" igroup-size="sm">
                        <option value="all">Semua Dokter</option>
                        <option value="synced">Sudah Memiliki Practitioner ID</option>
                        <option value="unsynced">Belum Memiliki Practitioner ID</option>
                    </x-adminlte-select>
                </div>
                <div class="col-md-4">
                    <div wire:loading class="text-primary pt-1">
                        <i class="fas fa-spinner fa-spin"></i> Memproses...
                    </div>
                </div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model.live.debounce.400ms="search" name="search"
                        placeholder="Cari Nama / Kode / NIK / Practitioner ID" igroup-size="sm">
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-search"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm text-nowrap table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Kode</th>
                            <th>Kode JKN</th>
                            <th>Nama Dokter</th>
                            <th>NIK</th>
                            <th>Practitioner ID (IHS)</th>
                            <th>Sex</th>
                            <th>SIP</th>
                            <th>Action Bridging</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dokters as $item)
                            <tr wire:key="dokter-{{ $item->id }}">
                                <td>{{ $loop->index + $dokters->firstItem() }}</td>
                                <td>{{ $item->kode }}</td>
                                <td>{{ $item->kodejkn ?? '-' }}</td>
                                <td>{{ $item->nama }}</td>
                                <td><x-masked-nik :value="$item->nik" /></td>
                                <td>
                                    @if ($item->idpractitioner)
                                        <span class="badge badge-success">{{ $item->idpractitioner }}</span>
                                    @else
                                        <span class="badge badge-warning">Belum Sync</span>
                                    @endif
                                </td>
                                <td>{{ $item->gender ?? '-' }}</td>
                                <td>{{ $item->sip ?? '-' }}</td>
                                <td>
                                    <x-adminlte-button wire:click="syncByNik({{ $item->id }})" class="btn-xs"
                                        theme="info" icon="fas fa-sync" title="GET Practitioner by NIK"
                                        label="Get ID" />
                                    @if ($item->idpractitioner || $item->nik)
                                        <x-adminlte-button wire:click="getPractitionerDetail({{ $item->id }})"
                                            class="btn-xs" theme="primary" icon="fas fa-eye"
                                            title="Lihat Detail Satu Sehat" label="Detail" />
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">Data dokter tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-2">
                {{ $dokters->links() }}
            </div>
        </x-adminlte-card>
    </div>

    {{-- Modal Detail JSON Satu Sehat --}}
    @if ($showDetailModal)
        <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title"><i class="fas fa-user-md"></i> {{ $detailTitle }}</h5>
                        <button type="button" class="close" wire:click="closeDetailModal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="max-height: 75vh; overflow-y: auto;">
                        @if (!empty($detailSummary))
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <table class="table table-sm table-bordered mb-0">
                                        <tr>
                                            <th width="40%">Practitioner ID</th>
                                            <td><span class="badge badge-success">{{ $detailSummary['id'] }}</span></td>
                                        </tr>
                                        <tr>
                                            <th>Nama</th>
                                            <td>{{ $detailSummary['nama'] }}</td>
                                        </tr>
                                        <tr>
                                            <th>Gender</th>
                                            <td>{{ $detailSummary['gender'] }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-sm table-bordered mb-0">
                                        <tr>
                                            <th width="40%">Tgl Lahir</th>
                                            <td>{{ $detailSummary['birthDate'] }}</td>
                                        </tr>
                                        <tr>
                                            <th>STR-KKI</th>
                                            <td>{{ $detailSummary['str'] }}</td>
                                        </tr>
                                        <tr>
                                            <th>Kota</th>
                                            <td>{{ $detailSummary['city'] }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        @endif
                        <pre class="bg-light p-3 border rounded" style="font-size: 12px;">{{ $detailJson }}</pre>
                    </div>
                    <div class="modal-footer">
                        <x-adminlte-button wire:click="closeDetailModal" theme="secondary" label="Tutup"
                            icon="fas fa-times" class="btn-sm" />
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
