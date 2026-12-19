<div class="row">
    <x-flash-message />

    <div class="col-md-12">
        <div class="card card-primary card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="pt-2 px-3">
                        <h3 class="card-title"><i class="fas fa-exchange-alt mr-1"></i> Mutasi &amp; Stok Antar Depo</h3>
                    </li>
                    <li class="nav-item">
                        <a href="javascript:void(0)" wire:click="setTab('mutasi')"
                            class="nav-link {{ $activeTab === 'mutasi' ? 'active' : '' }}">
                            <i class="fas fa-dolly mr-1"></i> Request &amp; Riwayat Mutasi
                            @if ($pendingCount > 0)
                                <span class="badge badge-warning ml-1">{{ $pendingCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="javascript:void(0)" wire:click="setTab('stok_depo')"
                            class="nav-link {{ $activeTab === 'stok_depo' ? 'active' : '' }}">
                            <i class="fas fa-warehouse mr-1"></i> Saldo Stok Per Depo
                        </a>
                    </li>
                </ul>
            </div>

            <div class="card-body">
                @if ($activeTab === 'mutasi')
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <select wire:model.live="filterDepo" class="form-control form-control-sm">
                                <option value="">Semua Depo Tujuan</option>
                                @foreach (\App\Models\StokObat::DEPOS as $code => $label)
                                    <option value="{{ $code }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select wire:model.live="filterStatus" class="form-control form-control-sm">
                                <option value="">Semua Status</option>
                                @foreach (\App\Models\MutasiObat::STATUS_LABELS as $code => $label)
                                    <option value="{{ $code }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="text" wire:model.live.debounce.300ms="search"
                                class="form-control form-control-sm" placeholder="Cari Kode Mutasi, Pemohon, Keterangan...">
                        </div>
                        <div class="col-md-2 text-right">
                            <button type="button" wire:click="openRequestModal" class="btn btn-sm btn-success btn-block">
                                <i class="fas fa-plus mr-1"></i> Buat Request
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover text-xs">
                            <thead class="thead-light">
                                <tr>
                                    <th>Kode Mutasi</th>
                                    <th>Tgl Request</th>
                                    <th>Depo Asal</th>
                                    <th>Depo Tujuan</th>
                                    <th>Item</th>
                                    <th>Pemohon</th>
                                    <th>Status</th>
                                    <th>Diproses Oleh</th>
                                    <th width="140">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($mutasis as $item)
                                    <tr>
                                        <td class="font-weight-bold">{{ $item->kode }}</td>
                                        <td>{{ $item->tanggal_request?->format('d-m-Y H:i') }}</td>
                                        <td><span class="badge badge-light border">{{ \App\Models\StokObat::depoLabel($item->depo_asal) }}</span></td>
                                        <td><span class="badge badge-info">{{ \App\Models\StokObat::depoLabel($item->depo_tujuan) }}</span></td>
                                        <td>{{ $item->details_count }} item</td>
                                        <td>
                                            {{ $item->requested_by_name ?: '-' }}
                                            @if ($item->keterangan)
                                                <br><span class="text-muted">{{ $item->keterangan }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $item->statusBadge() }}">{{ $item->statusLabel() }}</span>
                                        </td>
                                        <td>
                                            {{ $item->approved_by_name ?: '-' }}
                                            @if ($item->tanggal_approve)
                                                <br><span class="text-muted">{{ $item->tanggal_approve->format('d-m-Y H:i') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->status === \App\Models\MutasiObat::STATUS_REQUEST)
                                                <button type="button" wire:click="openApproveModal({{ $item->id }})"
                                                    class="btn btn-xs btn-primary" title="Proses / Approve Mutasi">
                                                    <i class="fas fa-check-double mr-1"></i> Proses
                                                </button>
                                                <button type="button" wire:click="deleteRequest({{ $item->id }})"
                                                    wire:confirm="Hapus request mutasi {{ $item->kode }}?"
                                                    class="btn btn-xs btn-danger" title="Hapus Request">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @else
                                                <button type="button" wire:click="openApproveModal({{ $item->id }})"
                                                    class="btn btn-xs btn-secondary" title="Lihat Detail">
                                                    <i class="fas fa-eye mr-1"></i> Detail
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center text-muted py-3">
                                            Belum ada data request mutasi obat antar depo.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-2">{{ $mutasis->links() }}</div>
                @else
                    <div class="row mb-3">
                        <div class="col-md-5">
                            <input type="text" wire:model.live.debounce.300ms="searchStokDepo"
                                class="form-control form-control-sm" placeholder="Cari nama obat untuk melihat saldo per depo...">
                        </div>
                        <div class="col-md-7 text-right">
                            <button type="button" wire:click="openRequestModal" class="btn btn-sm btn-success">
                                <i class="fas fa-exchange-alt mr-1"></i> Mutasi Stok Antar Depo
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover text-xs">
                            <thead class="thead-light">
                                <tr>
                                    <th>Nama Obat</th>
                                    <th>Satuan</th>
                                    <th class="text-right">Depo Farmasi Utama</th>
                                    <th class="text-right">Depo IGD</th>
                                    <th class="text-right">Depo Rawat Inap</th>
                                    <th class="text-right">Total Semua Depo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($stokDepoList as $obat)
                                    @php
                                        $sFarmasi = $stokMaps['FARMASI'][$obat->id] ?? 0;
                                        $sIgd = $stokMaps['IGD'][$obat->id] ?? 0;
                                        $sRanap = $stokMaps['RANAP'][$obat->id] ?? 0;
                                        $sTotal = $sFarmasi + $sIgd + $sRanap;
                                    @endphp
                                    <tr>
                                        <td class="font-weight-bold">{{ $obat->nama }}</td>
                                        <td>{{ $obat->satuan ?: $obat->kemasan }}</td>
                                        <td class="text-right {{ $sFarmasi <= 0 ? 'text-danger' : 'text-primary font-weight-bold' }}">{{ $sFarmasi }}</td>
                                        <td class="text-right {{ $sIgd <= 0 ? 'text-muted' : 'text-success font-weight-bold' }}">{{ $sIgd }}</td>
                                        <td class="text-right {{ $sRanap <= 0 ? 'text-muted' : 'text-info font-weight-bold' }}">{{ $sRanap }}</td>
                                        <td class="text-right font-weight-bold">{{ $sTotal }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-3">Data obat tidak ditemukan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-2">{{ $stokDepoList->links() }}</div>
                @endif
            </div>
        </div>
    </div>

    {{-- MODAL BUAT REQUEST MUTASI --}}
    @if ($showRequestModal)
        <x-modal size="xl" title="Buat Request Mutasi Stok Antar Depo" icon="fas fa-dolly" theme="success"
            closeAction="closeRequestModal">
            <div class="row">
                <div class="col-md-4">
                    <x-adminlte-select wire:model.live="depo_asal" igroup-size="sm" name="depo_asal" label="Depo Asal (Pengirim)">
                        @foreach (\App\Models\StokObat::DEPOS as $code => $label)
                            <option value="{{ $code }}">{{ $label }}</option>
                        @endforeach
                    </x-adminlte-select>
                </div>
                <div class="col-md-4">
                    <x-adminlte-select wire:model.live="depo_tujuan" igroup-size="sm" name="depo_tujuan" label="Depo Tujuan (Peminta)">
                        @foreach (\App\Models\StokObat::DEPOS as $code => $label)
                            <option value="{{ $code }}">{{ $label }}</option>
                        @endforeach
                    </x-adminlte-select>
                </div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model="keterangan" igroup-size="sm" name="mutasi_ket"
                        label="Keterangan" placeholder="Contoh: Permintaan stok rutin IGD" />
                </div>
            </div>

            <div class="table-responsive mt-2">
                <table class="table table-sm table-bordered text-xs">
                    <thead class="bg-light">
                        <tr>
                            <th width="36">
                                <button type="button" wire:click="addItem" class="btn btn-xs btn-success" title="Tambah Baris">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </th>
                            <th>Nama Obat</th>
                            <th class="text-center" width="110">Stok {{ $depo_asal }}</th>
                            <th class="text-center" width="110">Stok {{ $depo_tujuan }}</th>
                            <th width="110">Qty Request</th>
                            <th>Catatan Item</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $idx => $row)
                            <tr wire:key="mutasi-item-{{ $idx }}">
                                <td class="text-center">
                                    <button type="button" wire:click="removeItem({{ $idx }})"
                                        class="btn btn-xs btn-danger"><i class="fas fa-times"></i></button>
                                </td>
                                <td class="position-relative">
                                    <input type="text" wire:model="items.{{ $idx }}.nama_obat"
                                        wire:keyup.debounce.300ms="cariObat({{ $idx }})"
                                        wire:click="cariObat({{ $idx }})"
                                        class="form-control form-control-sm" placeholder="Ketik & pilih nama obat...">
                                    @if (!empty($searchingObat[$idx]) && !empty($obatResults))
                                        <div class="list-group position-absolute w-100 shadow-sm" style="z-index: 1050; max-height: 220px; overflow-y: auto;">
                                            @foreach ($obatResults as $res)
                                                <button type="button"
                                                    wire:click="pilihObat({{ $idx }}, {{ $res['id'] }})"
                                                    class="list-group-item list-group-item-action py-1 px-2 text-xs d-flex justify-content-between">
                                                    <span><b>{{ $res['nama'] }}</b> ({{ $res['satuan'] }})</span>
                                                    <span class="badge badge-info">Asal: {{ $res['stok_asal'] }} | Tujuan: {{ $res['stok_tujuan'] }}</span>
                                                </button>
                                            @endforeach
                                        </div>
                                    @endif
                                    @error("items.$idx.obat_id")
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </td>
                                <td class="text-center align-middle font-weight-bold text-primary">{{ $row['stok_asal'] }}</td>
                                <td class="text-center align-middle text-muted">{{ $row['stok_tujuan'] }}</td>
                                <td>
                                    <input type="number" min="1" wire:model="items.{{ $idx }}.qty_request"
                                        class="form-control form-control-sm">
                                </td>
                                <td>
                                    <input type="text" wire:model="items.{{ $idx }}.keterangan"
                                        class="form-control form-control-sm" placeholder="Opsional">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-slot name="footerSlot">
                <button type="button" class="btn btn-sm btn-success" wire:click="submitRequest" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="submitRequest"><i class="fas fa-paper-plane mr-1"></i> Kirim Request Mutasi</span>
                    <span wire:loading wire:target="submitRequest"><i class="fas fa-spinner fa-spin mr-1"></i> Mengirim...</span>
                </button>
                <button type="button" class="btn btn-sm btn-secondary" wire:click="closeRequestModal">Tutup</button>
            </x-slot>
        </x-modal>
    @endif

    {{-- MODAL APPROVAL / DETAIL MUTASI --}}
    @if ($showApproveModal && $selectedMutasi)
        <x-modal size="xl" title="Proses Mutasi {{ $selectedMutasi->kode }} ({{ \App\Models\StokObat::depoLabel($selectedMutasi->depo_asal) }} → {{ \App\Models\StokObat::depoLabel($selectedMutasi->depo_tujuan) }})"
            icon="fas fa-check-double" theme="primary" closeAction="closeApproveModal">
            <div class="row mb-2 text-xs">
                <div class="col-md-4"><b>Pemohon:</b> {{ $selectedMutasi->requested_by_name ?: '-' }}</div>
                <div class="col-md-4"><b>Tgl Request:</b> {{ $selectedMutasi->tanggal_request?->format('d-m-Y H:i') }}</div>
                <div class="col-md-4"><b>Status:</b> <span class="badge badge-{{ $selectedMutasi->statusBadge() }}">{{ $selectedMutasi->statusLabel() }}</span></div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-bordered text-xs">
                    <thead class="bg-light">
                        <tr>
                            <th>Nama Obat</th>
                            <th class="text-center" width="90">Stok {{ $selectedMutasi->depo_asal }}</th>
                            <th class="text-center" width="90">Qty Request</th>
                            <th width="110">Qty Disetujui</th>
                            <th width="130">No. Batch</th>
                            <th width="140">Tgl Expire</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($selectedMutasi->details as $d)
                            @php $isEditable = $selectedMutasi->status === \App\Models\MutasiObat::STATUS_REQUEST; @endphp
                            <tr>
                                <td class="font-weight-bold">{{ $d->nama_obat }} <span class="text-muted">({{ $d->satuan }})</span></td>
                                <td class="text-center font-weight-bold text-primary">{{ $stokAsalPreview[$d->obat_id] ?? 0 }}</td>
                                <td class="text-center">{{ $d->qty_request }}</td>
                                <td>
                                    @if ($isEditable)
                                        <input type="number" min="0" wire:model="approvalInputs.{{ $d->id }}.qty_approved"
                                            class="form-control form-control-sm">
                                    @else
                                        <b>{{ $d->qty_approved }}</b>
                                    @endif
                                </td>
                                <td>
                                    @if ($isEditable)
                                        <input type="text" wire:model="approvalInputs.{{ $d->id }}.no_batch"
                                            class="form-control form-control-sm" placeholder="Auto FEFO">
                                    @else
                                        {{ $d->no_batch ?: '-' }}
                                    @endif
                                </td>
                                <td>
                                    @if ($isEditable)
                                        <input type="date" wire:model="approvalInputs.{{ $d->id }}.tgl_expire"
                                            class="form-control form-control-sm">
                                    @else
                                        {{ $d->tgl_expire?->format('d-m-Y') ?: '-' }}
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-2">
                <x-adminlte-input wire:model="catatan_approval" igroup-size="sm" name="catatan_approval"
                    label="Catatan Approval / Penolakan" :readonly="$selectedMutasi->status !== \App\Models\MutasiObat::STATUS_REQUEST" />
            </div>

            <x-slot name="footerSlot">
                @if ($selectedMutasi->status === \App\Models\MutasiObat::STATUS_REQUEST)
                    <button type="button" class="btn btn-sm btn-success" wire:click="approveMutasi"
                        wire:loading.attr="disabled"
                        wire:confirm="Setujui mutasi ini dan pindahkan stok antar depo sekarang?">
                        <span wire:loading.remove wire:target="approveMutasi"><i class="fas fa-check mr-1"></i> Setujui &amp; Pindahkan Stok</span>
                        <span wire:loading wire:target="approveMutasi"><i class="fas fa-spinner fa-spin mr-1"></i> Memproses...</span>
                    </button>
                    <button type="button" class="btn btn-sm btn-danger" wire:click="rejectMutasi"
                        wire:loading.attr="disabled" wire:confirm="Tolak request mutasi ini?">
                        <i class="fas fa-ban mr-1"></i> Tolak
                    </button>
                @endif
                <button type="button" class="btn btn-sm btn-secondary" wire:click="closeApproveModal">Tutup</button>
            </x-slot>
        </x-modal>
    @endif
</div>
