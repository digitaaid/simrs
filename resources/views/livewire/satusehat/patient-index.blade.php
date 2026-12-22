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
                <x-adminlte-small-box title="{{ $totalPasien }}" text="Total Pasien Database" theme="primary"
                    icon="fas fa-users" />
            </div>
            <div class="col-lg-4 col-6">
                <x-adminlte-small-box title="{{ $totalSynced }}" text="Sudah Sync IHS Satu Sehat" theme="success"
                    icon="fas fa-check-circle" />
            </div>
            <div class="col-lg-4 col-6">
                <x-adminlte-small-box title="{{ $totalUnsynced }}" text="Belum Sync IHS Satu Sehat" theme="warning"
                    icon="fas fa-exclamation-triangle" />
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <x-adminlte-card title="Cek Patient Langsung di Server Satu Sehat (GET)" theme="info" icon="fas fa-search"
            collapsible="collapsed">
            <div class="row">
                <div class="col-md-3">
                    <x-adminlte-select wire:model="lookupType" name="lookupType" igroup-size="sm">
                        <option value="nik">Cari by NIK</option>
                        <option value="ihs">Cari by IHS Number</option>
                    </x-adminlte-select>
                </div>
                <div class="col-md-6">
                    <x-adminlte-input wire:model="lookupValue" name="lookupValue"
                        placeholder="Masukkan NIK (16 digit) atau IHS Number (P...)" igroup-size="sm">
                        <x-slot name="appendSlot">
                            <x-adminlte-button wire:click="cariSatuSehat" theme="primary" label="Get Patient"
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
        <x-adminlte-card title="Bridging Data Pasien - Satu Sehat" theme="secondary" icon="fas fa-user-injured">
            <div class="row mb-2">
                <div class="col-md-4">
                    <x-adminlte-select wire:model.live="filterSync" name="filterSync" igroup-size="sm">
                        <option value="all">Semua Pasien</option>
                        <option value="synced">Sudah Memiliki IHS Number</option>
                        <option value="unsynced">Belum Memiliki IHS Number</option>
                    </x-adminlte-select>
                </div>
                <div class="col-md-4">
                    <div wire:loading class="text-primary pt-1">
                        <i class="fas fa-spinner fa-spin"></i> Memproses...
                    </div>
                </div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model.live.debounce.400ms="search" name="search"
                        placeholder="Cari No RM / Nama / NIK / IHS" igroup-size="sm">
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
                            <th>No RM</th>
                            <th>Nama Pasien</th>
                            <th>NIK</th>
                            <th>IHS Number (IdPatient)</th>
                            <th>Sex</th>
                            <th>Tgl Lahir</th>
                            <th>Alamat</th>
                            <th>Action Bridging</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pasiens as $item)
                            <tr wire:key="patient-{{ $item->id }}">
                                <td>{{ $loop->index + $pasiens->firstItem() }}</td>
                                <td>
                                    <a href="{{ route('pasien.edit', $item->norm) }}" wire:navigate>
                                        {{ $item->norm }}
                                    </a>
                                </td>
                                <td>{{ $item->nama }}</td>
                                <td><x-masked-nik :value="$item->nik" /></td>
                                <td>
                                    @if ($item->idpatient)
                                        <span class="badge badge-success">{{ $item->idpatient }}</span>
                                    @else
                                        <span class="badge badge-warning">Belum Sync</span>
                                    @endif
                                </td>
                                <td>{{ $item->gender }}</td>
                                <td>{{ $item->tgl_lahir }}</td>
                                <td>{{ Str::limit($item->alamat, 40) }}</td>
                                <td>
                                    <x-adminlte-button wire:click="syncByNik('{{ $item->norm }}')" class="btn-xs"
                                        theme="info" icon="fas fa-sync" title="GET Patient by NIK" label="Get IHS" />

                                    @if ($item->idpatient)
                                        <x-adminlte-button wire:click="getPatientDetail('{{ $item->norm }}')"
                                            class="btn-xs" theme="primary" icon="fas fa-eye"
                                            title="Lihat Detail Satu Sehat" label="Detail" />
                                        <x-adminlte-button wire:click="openPatchModal('{{ $item->norm }}')"
                                            class="btn-xs" theme="warning" icon="fas fa-edit"
                                            title="PATCH / Update Patient Satu Sehat" label="Patch" />
                                    @else
                                        <x-adminlte-button wire:click="openCreateModal('{{ $item->norm }}')"
                                            class="btn-xs" theme="success" icon="fas fa-plus"
                                            title="Create Patient ke Satu Sehat" label="Create" />
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">Data pasien tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-2">
                {{ $pasiens->links() }}
            </div>
        </x-adminlte-card>
    </div>

    {{-- Modal Create / Patch Patient Satu Sehat --}}
    @if ($showFormModal)
        <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-{{ $formMode === 'create' ? 'success' : 'warning' }}">
                        <h5 class="modal-title">
                            <i class="fas fa-user-injured"></i>
                            {{ $formMode === 'create' ? 'Create Patient ke Satu Sehat (POST)' : 'Update Patient Satu Sehat (PATCH)' }}
                            - {{ $norm }}
                        </h5>
                        <button type="button" class="close" wire:click="closeFormModal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="max-height: 75vh; overflow-y: auto;">
                        @if ($formMode === 'patch')
                            <div class="alert alert-info py-2">
                                <strong>IHS Number:</strong> {{ $idpatient }}
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <x-adminlte-input wire:model="nik" name="nik" label="NIK *" igroup-size="sm" />
                                <x-adminlte-input wire:model="nama" name="nama" label="Nama Lengkap *"
                                    igroup-size="sm" />
                                <x-adminlte-select wire:model="gender" name="gender" label="Jenis Kelamin *"
                                    igroup-size="sm">
                                    <option value="L">Laki-laki (male)</option>
                                    <option value="P">Perempuan (female)</option>
                                </x-adminlte-select>
                                <x-adminlte-input wire:model="tgl_lahir" name="tgl_lahir" label="Tanggal Lahir *"
                                    type="date" igroup-size="sm" />
                                <x-adminlte-select wire:model="marital_status" name="marital_status"
                                    label="Status Pernikahan" igroup-size="sm">
                                    <option value="U">Unmarried (U)</option>
                                    <option value="S">Single (S)</option>
                                    <option value="M">Married (M)</option>
                                    <option value="D">Divorced (D)</option>
                                    <option value="W">Widowed (W)</option>
                                </x-adminlte-select>
                                @if ($formMode === 'create')
                                    <x-adminlte-input wire:model="multiple_birth" name="multiple_birth"
                                        label="Kelahiran Kembar (Multiple Birth)" type="number" min="0"
                                        igroup-size="sm" />
                                @endif
                            </div>

                            <div class="col-md-6">
                                <x-adminlte-input wire:model="alamat" name="alamat" label="Alamat Jalan *"
                                    igroup-size="sm" />
                                <div class="row">
                                    <div class="col-6">
                                        <x-adminlte-input wire:model="city_name" name="city_name" label="Kota/Kab"
                                            igroup-size="sm" />
                                    </div>
                                    <div class="col-6">
                                        <x-adminlte-input wire:model="postal_code" name="postal_code"
                                            label="Kode Pos" igroup-size="sm" />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <x-adminlte-input wire:model="province_code" name="province_code"
                                            label="Kode Provinsi" placeholder="32" igroup-size="sm" />
                                    </div>
                                    <div class="col-6">
                                        <x-adminlte-input wire:model="city_code" name="city_code"
                                            label="Kode Kab/Kota" placeholder="3212" igroup-size="sm" />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <x-adminlte-input wire:model="district_code" name="district_code"
                                            label="Kode Kecamatan" placeholder="321212" igroup-size="sm" />
                                    </div>
                                    <div class="col-6">
                                        <x-adminlte-input wire:model="village_code" name="village_code"
                                            label="Kode Desa/Kel" placeholder="3212122013" igroup-size="sm" />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <x-adminlte-input wire:model="rt" name="rt" label="RT"
                                            igroup-size="sm" />
                                    </div>
                                    <div class="col-6">
                                        <x-adminlte-input wire:model="rw" name="rw" label="RW"
                                            igroup-size="sm" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if ($formMode === 'create')
                            <hr class="my-2">
                            <h6 class="text-muted">Kontak Darurat / Keluarga (Opsional)</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <x-adminlte-input wire:model="contact_name" name="contact_name"
                                        label="Nama Kontak" igroup-size="sm" />
                                </div>
                                <div class="col-md-6">
                                    <x-adminlte-input wire:model="contact_phone" name="contact_phone"
                                        label="No HP Kontak" igroup-size="sm" />
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <x-adminlte-button wire:click="closeFormModal" theme="secondary" label="Batal"
                            icon="fas fa-times" class="btn-sm" />
                        <x-adminlte-button wire:click="submitForm"
                            theme="{{ $formMode === 'create' ? 'success' : 'warning' }}"
                            label="{{ $formMode === 'create' ? 'Kirim Create ke Satu Sehat' : 'Kirim Patch ke Satu Sehat' }}"
                            icon="fas fa-paper-plane" class="btn-sm" />
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Detail JSON Satu Sehat --}}
    @if ($showDetailModal)
        <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title"><i class="fas fa-code"></i> {{ $detailTitle }}</h5>
                        <button type="button" class="close" wire:click="closeDetailModal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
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
