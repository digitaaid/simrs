<div>
    <x-flash-message />

    <x-adminlte-card title="Upload Berkas Pasien" theme="secondary" icon="fas fa-file-upload">
        <x-slot name="toolsSlot">
            <div class="d-inline-flex align-items-center">
                <span wire:loading class="badge badge-warning mr-2">
                    <i class="fas fa-spinner fa-spin mr-1"></i> Memuat...
                </span>
                <span class="badge badge-light mr-2">
                    {{ number_format($items->total()) }} Berkas
                </span>
                <button type="button" wire:click="openCreateModal" class="btn btn-xs btn-success">
                    <i class="fas fa-plus mr-1"></i> Upload Berkas
                </button>
            </div>
        </x-slot>

        {{-- Filter --}}
        <div class="row mb-2">
            <div class="col-md-5 col-sm-12 mb-2">
                <label class="small font-weight-bold mb-1">Cari Berkas / Pasien</label>
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text text-primary"><i class="fas fa-search"></i></span>
                    </div>
                    <input type="text"
                        wire:model.live.debounce.400ms="search"
                        class="form-control form-control-sm"
                        placeholder="Nama pasien, No RM, Kode Kunjungan, Nama Berkas...">
                    @if ($search !== '')
                        <div class="input-group-append">
                            <button type="button" wire:click="$set('search', '')" class="btn btn-default" title="Hapus pencarian">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-md-3 col-sm-6 mb-2">
                <label class="small font-weight-bold mb-1">Label / Kategori</label>
                <select wire:model.live="filterLabel" class="form-control form-control-sm">
                    <option value="">Semua Label</option>
                    @foreach ($labels as $lbl)
                        <option value="{{ $lbl }}">{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2 col-sm-6 mb-2">
                <label class="small font-weight-bold mb-1">Tipe File</label>
                <select wire:model.live="filterType" class="form-control form-control-sm">
                    <option value="">Semua Tipe</option>
                    <option value="pdf">PDF</option>
                    <option value="image">Gambar (JPG/PNG)</option>
                    <option value="other">Dokumen Lainnya</option>
                </select>
            </div>

            <div class="col-md-2 col-sm-12 mb-2 d-flex align-items-end">
                @if ($search !== '' || $filterLabel !== '' || $filterType !== '')
                    <button type="button" wire:click="resetFilter" class="btn btn-sm btn-outline-secondary btn-block">
                        <i class="fas fa-undo mr-1"></i> Reset
                    </button>
                @endif
            </div>
        </div>

        {{-- Tabel Berkas --}}
        <div class="table-responsive">
            <table class="table table-sm table-hover table-bordered mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 45px;" class="text-center">#</th>
                        <th>Pasien</th>
                        <th>Kunjungan / Booking</th>
                        <th>Nama Berkas</th>
                        <th>Label</th>
                        <th style="width: 80px;" class="text-center">Tipe</th>
                        <th style="width: 140px;">Tanggal Upload</th>
                        <th style="width: 150px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        @php
                            $typeLower = strtolower((string) $item->type);
                            $isImage = in_array($typeLower, ['jpg', 'jpeg', 'png', 'webp'], true);
                            $isPdf = $typeLower === 'pdf';
                            $fileLink = $item->resolvedFileUrl();
                        @endphp
                        <tr wire:key="file-upload-{{ $item->id }}">
                            <td class="text-center align-middle">
                                {{ ($items->currentPage() - 1) * $items->perPage() + $loop->iteration }}
                            </td>
                            <td class="align-middle">
                                <div class="font-weight-bold">{{ $item->namapasien ?: '-' }}</div>
                                @if ($item->norm)
                                    <small class="text-muted">RM: {{ $item->norm }}</small>
                                @endif
                            </td>
                            <td class="align-middle text-nowrap">
                                @if ($item->kodekunjungan)
                                    <div><span class="badge badge-light border">{{ $item->kodekunjungan }}</span></div>
                                @endif
                                @if ($item->kodebooking && $item->kodebooking !== $item->kodekunjungan)
                                    <small class="text-muted">{{ $item->kodebooking }}</small>
                                @endif
                                @if (! $item->kodekunjungan && ! $item->kodebooking)
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="align-middle font-weight-bold">
                                {{ $item->nama }}
                            </td>
                            <td class="align-middle">
                                @if ($item->label)
                                    <span class="badge badge-info">{{ $item->label }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                <span class="badge {{ $isPdf ? 'badge-danger' : ($isImage ? 'badge-success' : 'badge-secondary') }}">
                                    {{ strtoupper($typeLower ?: 'FILE') }}
                                </span>
                            </td>
                            <td class="align-middle text-nowrap">
                                <small>{{ $item->created_at?->format('d/m/Y H:i') ?? '-' }}</small>
                            </td>
                            <td class="text-center align-middle text-nowrap">
                                @if ($item->fileurl)
                                    <a href="{{ $fileLink }}" target="_blank" rel="noopener" class="btn btn-xs btn-info" title="Lihat / Unduh Berkas">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                @endif
                                <button type="button" wire:click="openEditModal({{ $item->id }})" class="btn btn-xs btn-warning" title="Edit Berkas">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" wire:click="confirmDelete({{ $item->id }})" class="btn btn-xs btn-danger" title="Hapus Berkas">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Belum ada berkas yang diunggah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($items->hasPages())
            <div class="mt-2">
                {{ $items->links() }}
            </div>
        @endif
    </x-adminlte-card>

    {{-- Modal Upload / Edit Berkas --}}
    @if ($showModal)
        <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header py-2 bg-secondary text-white">
                        <h6 class="modal-title mb-0">
                            <i class="fas fa-file-upload mr-1"></i>
                            {{ $editingId ? 'Edit Berkas Pasien' : 'Upload Berkas Pasien Baru' }}
                        </h6>
                        <button type="button" wire:click="closeModal" class="close text-white">
                            <span>&times;</span>
                        </button>
                    </div>
                    <form wire:submit.prevent="save">
                        <div class="modal-body">
                            {{-- Cari Kunjungan (opsional) --}}
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold mb-1">Cari Kunjungan Pasien (Opsional)</label>
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                                    </div>
                                    <input type="text"
                                        wire:model.live.debounce.350ms="searchKunjungan"
                                        class="form-control form-control-sm"
                                        placeholder="Ketik No RM, Nama Pasien, atau Kode Kunjungan...">
                                    @if ($kunjungan_id)
                                        <div class="input-group-append">
                                            <button type="button" wire:click="clearKunjungan" class="btn btn-outline-danger" title="Lepas tautan kunjungan">
                                                <i class="fas fa-unlink"></i>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                                @if ($kunjunganOptions->isNotEmpty())
                                    <div class="list-group mt-1 shadow-sm" style="max-height: 180px; overflow-y: auto;">
                                        @foreach ($kunjunganOptions as $kunj)
                                            <button type="button"
                                                wire:click="selectKunjungan({{ $kunj->id }})"
                                                class="list-group-item list-group-item-action py-1 px-2 small">
                                                <strong>{{ $kunj->nama }}</strong> (RM: {{ $kunj->norm }})
                                                <span class="text-muted ml-1">• {{ $kunj->kode }} • {{ $kunj->units?->nama ?? '-' }} • {{ \Carbon\Carbon::parse($kunj->tgl_masuk)->format('d/m/Y') }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                @endif
                                @if ($kodekunjungan !== '')
                                    <small class="text-success d-block mt-1">
                                        <i class="fas fa-link mr-1"></i>Terhubung ke kunjungan: <strong>{{ $kodekunjungan }}</strong>
                                    </small>
                                @endif
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group mb-2">
                                        <label class="small font-weight-bold mb-1">No RM</label>
                                        <input type="text" wire:model="norm" class="form-control form-control-sm @error('norm') is-invalid @enderror" placeholder="Contoh: 00001234">
                                        @error('norm') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group mb-2">
                                        <label class="small font-weight-bold mb-1">Nama Pasien <span class="text-danger">*</span></label>
                                        <input type="text" wire:model="namapasien" class="form-control form-control-sm @error('namapasien') is-invalid @enderror" placeholder="Nama lengkap pasien">
                                        @error('namapasien') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-7">
                                    <div class="form-group mb-2">
                                        <label class="small font-weight-bold mb-1">Nama Berkas <span class="text-danger">*</span></label>
                                        <input type="text" wire:model="nama" class="form-control form-control-sm @error('nama') is-invalid @enderror" placeholder="Contoh: Hasil Lab Darah / Surat Rujukan">
                                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group mb-2">
                                        <label class="small font-weight-bold mb-1">Label / Kategori</label>
                                        <input type="text" wire:model="label" list="labelBerkasSuggestions" class="form-control form-control-sm @error('label') is-invalid @enderror" placeholder="Pilih atau ketik label...">
                                        <datalist id="labelBerkasSuggestions">
                                            <option value="Hasil Laboratorium">
                                            <option value="Hasil Radiologi">
                                            <option value="Surat Rujukan">
                                            <option value="Surat Kontrol">
                                            <option value="Identitas (KTP/KK/BPJS)">
                                            <option value="Resume Medis">
                                            <option value="Penunjang Lainnya">
                                        </datalist>
                                        @error('label') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-1">
                                <label class="small font-weight-bold mb-1">
                                    File Berkas {!! $editingId ? '<span class="text-muted font-weight-normal">(Kosongkan jika tidak diganti)</span>' : '<span class="text-danger">*</span>' !!}
                                </label>
                                <input type="file" wire:model="file" class="form-control-file form-control-sm @error('file') is-invalid @enderror" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx">
                                <small class="text-muted d-block mt-1">Format: PDF, JPG, JPEG, PNG, WEBP, DOC, DOCX (Maks. 10 MB).</small>
                                <div wire:loading wire:target="file" class="small text-info mt-1">
                                    <i class="fas fa-spinner fa-spin mr-1"></i> Mengunggah file sementara...
                                </div>
                                @error('file') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="modal-footer py-2">
                            <button type="button" wire:click="closeModal" class="btn btn-sm btn-secondary">Batal</button>
                            <button type="submit" class="btn btn-sm btn-primary" wire:loading.attr="disabled" wire:target="save,file">
                                <span wire:loading.remove wire:target="save"><i class="fas fa-save mr-1"></i> Simpan</span>
                                <span wire:loading wire:target="save"><i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Konfirmasi Hapus --}}
    @if ($deleteId)
        <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-sm" role="document">
                <div class="modal-content">
                    <div class="modal-header py-2 bg-danger text-white">
                        <h6 class="modal-title mb-0"><i class="fas fa-trash mr-1"></i> Hapus Berkas</h6>
                        <button type="button" wire:click="cancelDelete" class="close text-white">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-0">Yakin ingin menghapus berkas <strong>{{ $deleteNama }}</strong>?</p>
                    </div>
                    <div class="modal-footer py-2">
                        <button type="button" wire:click="cancelDelete" class="btn btn-xs btn-secondary">Batal</button>
                        <button type="button" wire:click="destroy" class="btn btn-xs btn-danger" wire:loading.attr="disabled">
                            <i class="fas fa-trash mr-1"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
