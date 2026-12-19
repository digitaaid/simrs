<div class="row">
    @if (flash()->message)
        <div class="col-md-12">
            <x-adminlte-alert theme="{{ flash()->class }}" title="{{ ucfirst(flash()->class) }}!" dismissable>
                {{ flash()->message }}
            </x-adminlte-alert>
        </div>
    @endif

    @if ($showForm)
        <div class="modal fade show d-block" tabindex="-1" role="dialog" aria-modal="true"
            style="background-color: rgba(0, 0, 0, 0.5); overflow-y: auto;">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-{{ $isEdit ? 'warning' : 'success' }}">
                        <h5 class="modal-title">
                            <i class="fas fa-bed mr-1"></i>
                            {{ $isEdit ? 'Update Ketersediaan Kamar' : 'Tambah Ruangan Baru Aplicares' }}
                        </h5>
                        <button type="button" class="close" wire:click="closeForm" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form wire:submit="saveRuangan">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Kode Kelas <span class="text-danger">*</span></label>
                                        <select class="form-control form-control-sm" wire:model="kodekelas" {{ $isEdit ? 'disabled' : '' }}>
                                            <option value="">-- Pilih Kelas Kamar --</option>
                                            @foreach ($kelas as $k)
                                                <option value="{{ $k['kodekelas'] ?? '' }}">
                                                    {{ $k['kodekelas'] ?? '' }} - {{ $k['namakelas'] ?? '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('kodekelas') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Kode Ruang RS <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm" wire:model="koderuang"
                                            placeholder="Contoh: RG01" {{ $isEdit ? 'readonly' : '' }}>
                                        @error('koderuang') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Nama Ruang <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm" wire:model="namaruang"
                                            placeholder="Contoh: Ruang Anggrek VIP">
                                        @error('namaruang') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Kapasitas <span class="text-danger">*</span></label>
                                        <input type="number" min="0" class="form-control form-control-sm" wire:model="kapasitas">
                                        @error('kapasitas') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Tersedia Total <span class="text-danger">*</span></label>
                                        <input type="number" min="0" class="form-control form-control-sm" wire:model="tersedia">
                                        @error('tersedia') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Tersedia Pria</label>
                                        <input type="number" min="0" class="form-control form-control-sm" wire:model="tersediapria">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tersedia Wanita</label>
                                        <input type="number" min="0" class="form-control form-control-sm" wire:model="tersediawanita">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tersedia Pria/Wanita</label>
                                        <input type="number" min="0" class="form-control form-control-sm" wire:model="tersediapriawanita">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <x-adminlte-button label="Batal" theme="secondary" class="btn-sm" icon="fas fa-times"
                                wire:click="closeForm" />
                            <x-adminlte-button type="submit" label="{{ $isEdit ? 'Update ke Aplicares' : 'Simpan Ruangan Baru' }}"
                                theme="{{ $isEdit ? 'warning' : 'success' }}" class="btn-sm" icon="fas fa-save"
                                wire:loading.attr="disabled" wire:target="saveRuangan" />
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <div class="col-md-12">
        <x-adminlte-card title="Data Ketersediaan Kamar Aplicares BPJS" theme="secondary" icon="fas fa-clinic-medical">
            <div class="row mb-3 align-items-end">
                <div class="col-md-3">
                    <label class="mb-1">Kode PPK</label>
                    <input type="text" class="form-control form-control-sm" wire:model="kodeppk" placeholder="Kode PPK Faskes">
                </div>
                <div class="col-md-2">
                    <label class="mb-1">Start</label>
                    <input type="number" min="1" class="form-control form-control-sm" wire:model="start">
                </div>
                <div class="col-md-2">
                    <label class="mb-1">Limit</label>
                    <input type="number" min="1" class="form-control form-control-sm" wire:model="limit">
                </div>
                <div class="col-md-5 d-flex flex-wrap" style="gap: 6px;">
                    <x-adminlte-button label="Muat Data" theme="info" class="btn-sm" icon="fas fa-search"
                        wire:click="loadKetersediaanKamar" wire:loading.attr="disabled" wire:target="loadKetersediaanKamar" />
                    <x-adminlte-button label="Tambah Ruangan" theme="success" class="btn-sm" icon="fas fa-plus"
                        wire:click="openCreateForm" />
                    <x-adminlte-button label="Sinkron Semua Kamar SIMRS" theme="primary" class="btn-sm" icon="fas fa-sync-alt"
                        wire:click="update_bed" wire:loading.attr="disabled" wire:target="update_bed"
                        wire:confirm="Sinkronkan seluruh data kamar dari SIMRS ke Aplicares BPJS?" />
                </div>
            </div>

            <div wire:loading wire:target="loadKetersediaanKamar,update_bed,saveRuangan,hapusRuangan" class="mb-2">
                @include('components.placeholder.placeholder-text')
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Kode Ruang</th>
                            <th>Nama Ruangan</th>
                            <th>Kode Kelas</th>
                            <th>Nama Kelas</th>
                            <th>Kapasitas</th>
                            <th>Tersedia</th>
                            <th>Pria</th>
                            <th>Wanita</th>
                            <th>Pria/Wanita</th>
                            <th>Status</th>
                            <th>Last Update</th>
                            <th style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ruangan as $index => $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><code>{{ $item['koderuang'] ?? '-' }}</code></td>
                                <td>{{ $item['namaruang'] ?? '-' }}</td>
                                <td><code>{{ $item['kodekelas'] ?? '-' }}</code></td>
                                <td>{{ $item['namakelas'] ?? '-' }}</td>
                                <td>{{ $item['kapasitas'] ?? 0 }}</td>
                                <td>{{ $item['tersedia'] ?? 0 }}</td>
                                <td>{{ $item['tersediapria'] ?? 0 }}</td>
                                <td>{{ $item['tersediawanita'] ?? 0 }}</td>
                                <td>{{ $item['tersediapriawanita'] ?? 0 }}</td>
                                <td>{{ $item['stat'] ?? '-' }}</td>
                                <td>{{ $item['lastupdate'] ?? '-' }}</td>
                                <td>
                                    <div class="btn-group">
                                        <x-adminlte-button class="btn-sm" theme="warning" icon="fas fa-edit" title="Edit / Update"
                                            wire:click="openEditForm({{ $index }})" />
                                        <x-adminlte-button class="btn-sm" theme="danger" icon="fas fa-trash" title="Hapus dari Aplicares"
                                            wire:click="hapusRuangan('{{ $item['kodekelas'] ?? '' }}', '{{ $item['koderuang'] ?? '' }}')"
                                            wire:confirm="Hapus ruangan {{ $item['namaruang'] ?? '' }} ({{ $item['koderuang'] ?? '' }}) dari Aplicares BPJS?" />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="13" class="text-center text-muted">Tidak ada data ketersediaan kamar di Aplicares.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-adminlte-card>
    </div>
</div>
