<div class="row">
    <x-loading-overlay />
    <x-flash-message />
    <div class="col-md-12">
        {{-- Modal Konfirmasi Hapus Kunjungan --}}
        @if ($deleteModal)
            <x-modal size="md" title="Konfirmasi Hapus Kunjungan" icon="fas fa-trash" theme="danger">
                <p class="mb-2">Apakah Anda yakin ingin menghapus data kunjungan pasien berikut?</p>
                <table class="table table-sm table-bordered mb-0">
                    <tr>
                        <th width="35%">Kode Kunjungan</th>
                        <td>{{ $deleteKode }}</td>
                    </tr>
                    <tr>
                        <th>No RM</th>
                        <td>{{ $deleteNorm }}</td>
                    </tr>
                    <tr>
                        <th>Nama Pasien</th>
                        <td><strong>{{ $deleteNama }}</strong></td>
                    </tr>
                </table>
                <x-slot name="footerSlot">
                    <x-adminlte-button label="Ya, Hapus" class="btn-sm" icon="fas fa-trash"
                        wire:click="destroy" theme="danger" />
                    <x-adminlte-button label="Batal" class="btn-sm" icon="fas fa-times"
                        wire:click="closeDeleteModal" theme="secondary" />
                </x-slot>
            </x-modal>
        @endif

        <x-adminlte-card title="Data Kunjungan Pasien" theme="secondary" icon="fas fa-address-book">
            <div class="row mb-2">
                <div class="col-md-3 mb-2">
                    <a href="{{ route('kunjungan-pasien.create') }}" class="btn btn-sm btn-success">
                        <i class="fas fa-folder-plus mr-1"></i> Tambah Kunjungan
                    </a>
                </div>
                <div class="col-md-9">
                    <div class="row">
                        <div class="col-md-2 mb-1">
                            <input type="date" wire:model.live="filterTanggalMasuk"
                                class="form-control form-control-sm" title="Filter Tanggal Masuk">
                        </div>
                        <div class="col-md-2 mb-1">
                            <select wire:model.live="filterJenisKunjungan" class="form-control form-control-sm">
                                <option value="">Semua Jenis</option>
                                <option value="1">Rujukan FKTP</option>
                                <option value="2">Umum</option>
                                <option value="3">Kontrol</option>
                                <option value="4">Rujukan Antar RS</option>
                                <option value="5">IGD</option>
                                <option value="6">Rawat Inap</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-1">
                            <select wire:model.live="filterUnit" class="form-control form-control-sm">
                                <option value="">Semua Unit</option>
                                @foreach ($units as $kode => $namaUnit)
                                    <option value="{{ $kode }}">{{ $namaUnit }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 mb-1">
                            <select wire:model.live="filterStatus" class="form-control form-control-sm">
                                <option value="">Semua Status</option>
                                <option value="1">Aktif / Proses</option>
                                <option value="2">Selesai / Pulang</option>
                                <option value="99">Batal</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-1">
                            <div class="input-group input-group-sm">
                                <input type="text" wire:model.live.debounce.300ms="search"
                                    class="form-control form-control-sm"
                                    placeholder="Cari Kode / RM / Nama / SEP / Diagnosa">
                                <div class="input-group-append">
                                    <button type="button" wire:click="resetFilters" class="btn btn-outline-secondary"
                                        title="Reset Filter">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div wire:loading.flex
                wire:target="search,filterTanggalMasuk,filterJenisKunjungan,filterStatus,filterUnit,sort,gotoPage,previousPage,nextPage"
                class="align-items-center text-primary small mb-2">
                <i class="fas fa-spinner fa-spin mr-2"></i> Memuat data kunjungan...
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover align-middle">
                    <thead class="thead-light">
                        <tr>
                            <th width="40" class="text-center">#</th>
                            <th style="cursor: pointer;" wire:click="sort('tgl_masuk')">
                                Kode & Waktu
                                @if ($sortBy === 'tgl_masuk')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th style="cursor: pointer;" wire:click="sort('norm')">
                                Pasien
                                @if ($sortBy === 'norm')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th>Pelayanan & Jaminan</th>
                            <th>BPJS & Diagnosa</th>
                            <th width="110" class="text-center" style="cursor: pointer;" wire:click="sort('status')">
                                Status
                                @if ($sortBy === 'status')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th width="85" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $jenisLabels = [
                                '1' => ['Rujukan FKTP', 'badge-primary'],
                                '2' => ['Umum', 'badge-secondary'],
                                '3' => ['Kontrol', 'badge-info'],
                                '4' => ['Rujukan Antar RS', 'badge-warning'],
                                '5' => ['IGD', 'badge-danger'],
                                '6' => ['Rawat Inap', 'badge-dark'],
                            ];
                            $statusLabels = [
                                '1' => ['Aktif', 'badge-success'],
                                '2' => ['Selesai', 'badge-primary'],
                                '99' => ['Batal', 'badge-danger'],
                            ];
                        @endphp
                        @forelse ($kunjungans as $item)
                            @php
                                $jenisInfo = $jenisLabels[(string) $item->jeniskunjungan] ?? [$item->jeniskunjungan ?: '-', 'badge-light'];
                                $statusInfo = $statusLabels[(string) $item->status] ?? [$item->status ?: '-', 'badge-secondary'];
                            @endphp
                            <tr>
                                <td class="text-center">{{ $loop->index + $kunjungans->firstItem() }}</td>
                                <td>
                                    <div class="d-flex align-items-center flex-wrap" style="gap: 4px;">
                                        <a href="{{ route('kunjungan-pasien.edit', $item->id) }}"
                                            class="badge badge-primary">
                                            {{ $item->kode }}
                                        </a>
                                        <span class="badge badge-light border">Ke-{{ $item->counter }}</span>
                                    </div>
                                    <small class="text-muted d-block mt-1">
                                        Masuk: {{ $item->tgl_masuk ? \Carbon\Carbon::parse($item->tgl_masuk)->format('d/m/Y H:i') : '-' }}
                                    </small>
                                    @if ($item->tgl_pulang)
                                        <small class="text-muted d-block">
                                            Pulang: {{ \Carbon\Carbon::parse($item->tgl_pulang)->format('d/m/Y H:i') }}
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center flex-wrap" style="gap: 4px;">
                                        <span class="badge badge-secondary">{{ $item->norm }}</span>
                                        @if ($item->gender)
                                            <span class="badge {{ $item->gender == 'L' ? 'badge-info' : 'badge-pink' }}"
                                                style="{{ $item->gender == 'P' ? 'background-color:#e83e8c;color:#fff;' : '' }}">
                                                {{ $item->gender }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="font-weight-bold mt-1">{{ $item->nama }}</div>
                                    <small class="text-muted">
                                        Kartu: {{ $item->nomorkartu ?: '-' }}
                                    </small>
                                </td>
                                <td>
                                    <span class="badge {{ $jenisInfo[1] }}">{{ $jenisInfo[0] }}</span>
                                    <div class="mt-1 small">
                                        <strong>Unit:</strong> {{ $item->units->nama ?? $item->unit }}
                                    </div>
                                    <div class="small">
                                        <strong>Dokter:</strong> {{ $item->dokters->nama ?? $item->dokter }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $jaminans[$item->jaminan] ?? $item->jaminan }}
                                        @if ($item->kelas)
                                            | Kelas {{ $item->kelas }}
                                        @endif
                                    </small>
                                </td>
                                <td>
                                    <div class="small">
                                        <span class="text-muted">SEP:</span> {{ $item->sep ?: '-' }}
                                    </div>
                                    <div class="small">
                                        <span class="text-muted">Ref:</span> {{ $item->nomorreferensi ?: '-' }}
                                    </div>
                                    <div class="small">
                                        <span class="text-muted">Dx:</span>
                                        {{ $item->diagnosa1 ?: ($item->diagnosa_awal ?: '-') }}
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $statusInfo[1] }}">{{ $statusInfo[0] }}</span>
                                    @if ($item->status_pulang)
                                        <div class="small text-muted mt-1">Pulang: {{ $item->status_pulang }}</div>
                                    @endif
                                </td>
                                <td class="text-center text-nowrap">
                                    <div class="btn-group btn-group-xs">
                                        <a href="{{ route('kunjungan-pasien.edit', $item->id) }}"
                                            class="btn btn-xs btn-warning" title="Edit Kunjungan">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" wire:click="confirmDelete({{ $item->id }})"
                                            class="btn btn-xs btn-danger" title="Hapus Kunjungan">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="fas fa-address-book fa-lg mb-2 d-block"></i>
                                    Data kunjungan pasien tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $kunjungans->links() }}
        </x-adminlte-card>
    </div>
</div>
