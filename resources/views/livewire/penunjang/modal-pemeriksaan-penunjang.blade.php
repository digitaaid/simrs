<div>
    @php
        $sudahDiisi =
            (bool) (filled($asesmen?->pemeriksaan_lab) ||
                filled($asesmen?->pemeriksaan_rad) ||
                filled($asesmen?->pemeriksaan_penunjang) ||
                !empty($asesmen?->waktu_asesmen_penunjang));
        $waktuSimpan = $asesmen?->waktu_asesmen_penunjang
            ? \Carbon\Carbon::parse($asesmen->waktu_asesmen_penunjang)->format('d-m-Y H:i') . ' WIB'
            : null;
        $picSimpan =
            $asesmen?->pic_penunjang ?: ($sudahDiisi ? ($asesmen?->pic_perawat ?: $asesmen?->pic_dokter) : null);
    @endphp

    <div class="card card-primary card-tabs mb-3">
        <div class="card-header p-0 pt-1">
            <ul class="nav nav-tabs align-items-center" role="tablist">
                <li class="pt-2 pb-1 px-3">
                    <h3 class="card-title mb-0"><i class="fas fa-flask mr-1"></i> Pemeriksaan Penunjang</h3>
                </li>
                <li class="nav-item">
                    <a href="#" wire:click.prevent="switchTab('berkas')"
                        class="nav-link {{ $activeTab === 'berkas' ? 'active' : '' }}">
                        <i class="fas fa-file-upload mr-1"></i> Upload Berkas
                        @if ($berkasPasiens->count() > 0)
                            <span class="badge badge-info ml-1">{{ $berkasPasiens->count() }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" wire:click.prevent="switchTab('laboratorium')"
                        class="nav-link {{ $activeTab === 'laboratorium' ? 'active' : '' }}">
                        <i class="fas fa-vials mr-1"></i> Laboratorium
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" wire:click.prevent="switchTab('radiologi')"
                        class="nav-link {{ $activeTab === 'radiologi' ? 'active' : '' }}">
                        <i class="fas fa-x-ray mr-1"></i> Radiologi
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" wire:click.prevent="switchTab('penunjang')"
                        class="nav-link {{ $activeTab === 'penunjang' ? 'active' : '' }}">
                        <i class="fas fa-file-medical mr-1"></i> Penunjang Lainnya
                    </a>
                </li>
                <li class="ml-auto pr-3 pb-1 d-flex align-items-center">
                    @if ($sudahDiisi)
                        <span class="badge badge-success px-2 py-1">
                            <i class="fas fa-check-circle mr-1"></i> Sudah Diisi
                        </span>
                        @if ($picSimpan || $waktuSimpan)
                            <small class="text-white ml-2 d-none d-md-inline">
                                <i class="fas fa-user-check mr-1"></i>{{ $picSimpan ?: 'Petugas' }}@if ($waktuSimpan) &bull; {{ $waktuSimpan }}@endif
                            </small>
                        @endif
                    @else
                        <span class="badge badge-light text-secondary px-2 py-1">Belum Diisi</span>
                    @endif
                </li>
            </ul>
        </div>
        <div class="card-body p-3">
            @if ($activeTab === 'laboratorium')
                <div>
                    @livewire('laboratorium.modal-laboratorium', ['antrian' => $antrian, 'embedded' => true, 'lazy' => true], key('penunjang-lab-' . $antrian->id))
                </div>
            @elseif ($activeTab === 'radiologi')
                <div>
                    @livewire('radiologi.modal-radiologi', ['antrian' => $antrian, 'embedded' => true, 'lazy' => true], key('penunjang-rad-' . $antrian->id))
                </div>
            @elseif ($activeTab === 'penunjang')
                <div>
                    @livewire('penunjang.modal-penunjang', ['antrian' => $antrian, 'embedded' => true, 'lazy' => true], key('penunjang-lain-' . $antrian->id))
                </div>
            @else
                <div>
                    {{-- Form Upload Berkas Pasien --}}
                    <div class="border rounded p-2 mb-3 bg-light">
                        <div class="font-weight-bold text-primary mb-2">
                            <i class="fas fa-cloud-upload-alt mr-1"></i> Unggah Berkas Penunjang Pasien
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <label class="small font-weight-bold mb-1">Nama Berkas <span class="text-danger">*</span></label>
                                <input type="text" wire:model="uploadNama"
                                    class="form-control form-control-sm @error('uploadNama') is-invalid @enderror"
                                    placeholder="Mis. Hasil Lab / Foto Thorax / EKG">
                                @error('uploadNama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="small font-weight-bold mb-1">Label / Kategori</label>
                                <input type="text" wire:model="uploadLabel" list="penunjangLabelSuggestions"
                                    class="form-control form-control-sm @error('uploadLabel') is-invalid @enderror"
                                    placeholder="Pilih atau ketik label...">
                                <datalist id="penunjangLabelSuggestions">
                                    <option value="Hasil Laboratorium">
                                    <option value="Hasil Radiologi">
                                    <option value="Penunjang Lainnya">
                                    <option value="Resume Medis">
                                    <option value="Surat Rujukan">
                                    <option value="Surat Kontrol">
                                </datalist>
                                @error('uploadLabel') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="small font-weight-bold mb-1">File Berkas <span class="text-danger">*</span></label>
                                <input type="file" wire:model="uploadFile"
                                    class="form-control-file form-control-sm @error('uploadFile') is-invalid @enderror"
                                    accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx">
                                <small class="text-muted d-block">PDF/JPG/PNG/DOCX, maks. 10 MB.</small>
                                <div wire:loading wire:target="uploadFile" class="small text-info">
                                    <i class="fas fa-spinner fa-spin mr-1"></i> Mengunggah sementara...
                                </div>
                                @error('uploadFile') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-2 mb-2 d-flex align-items-end">
                                <button type="button" wire:click="simpanBerkas" wire:loading.attr="disabled"
                                    wire:target="simpanBerkas,uploadFile" class="btn btn-sm btn-primary btn-block">
                                    <span wire:loading.remove wire:target="simpanBerkas">
                                        <i class="fas fa-upload mr-1"></i> Upload
                                    </span>
                                    <span wire:loading wire:target="simpanBerkas">
                                        <i class="fas fa-spinner fa-spin mr-1"></i> Proses...
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Daftar Berkas Pasien --}}
                    <div class="table-responsive">
                        <table class="table table-sm table-hover table-bordered mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 40px;" class="text-center">#</th>
                                    <th>Nama Berkas</th>
                                    <th>Label</th>
                                    <th style="width: 80px;" class="text-center">Tipe</th>
                                    <th style="width: 150px;">Kunjungan</th>
                                    <th style="width: 135px;">Tanggal Upload</th>
                                    <th style="width: 100px;" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($berkasPasiens as $berkas)
                                    @php
                                        $typeLower = strtolower((string) $berkas->type);
                                        $isImage = in_array($typeLower, ['jpg', 'jpeg', 'png', 'webp'], true);
                                        $isPdf = $typeLower === 'pdf';
                                        $fileLink = $berkas->resolvedFileUrl();
                                        $isKunjunganIni = ($antrian->kunjungan_id && (int) $berkas->kunjungan_id === (int) $antrian->kunjungan_id)
                                            || ($antrian->id && (int) $berkas->antrian_id === (int) $antrian->id);
                                    @endphp
                                    <tr wire:key="penunjang-berkas-{{ $berkas->id }}">
                                        <td class="text-center align-middle">{{ $loop->iteration }}</td>
                                        <td class="align-middle font-weight-bold">
                                            {{ $berkas->nama }}
                                            @if ($isKunjunganIni)
                                                <span class="badge badge-primary ml-1">Kunjungan Ini</span>
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            @if ($berkas->label)
                                                <span class="badge badge-info">{{ $berkas->label }}</span>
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
                                            <small>{{ $berkas->kodekunjungan ?: ($berkas->kodebooking ?: '-') }}</small>
                                        </td>
                                        <td class="align-middle text-nowrap">
                                            <small>{{ $berkas->created_at?->format('d/m/Y H:i') ?? '-' }}</small>
                                        </td>
                                        <td class="text-center align-middle text-nowrap">
                                            @if ($berkas->fileurl)
                                                <button type="button" wire:click="lihatBerkas({{ $berkas->id }})"
                                                    wire:loading.attr="disabled" wire:target="lihatBerkas({{ $berkas->id }})"
                                                    class="btn btn-xs {{ $previewBerkasId === $berkas->id ? 'btn-primary' : 'btn-info' }}"
                                                    title="{{ $previewBerkasId === $berkas->id ? 'Tutup Preview' : 'Lihat Berkas' }}">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            @endif
                                            <button type="button" wire:click="hapusBerkas({{ $berkas->id }})"
                                                wire:confirm="Yakin ingin menghapus berkas '{{ $berkas->nama }}'?"
                                                wire:loading.attr="disabled" wire:target="hapusBerkas({{ $berkas->id }})"
                                                class="btn btn-xs btn-danger" title="Hapus Berkas">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @if ($previewBerkasId === $berkas->id && $previewBerkasUrl)
                                        <tr wire:key="penunjang-berkas-preview-{{ $berkas->id }}">
                                            <td colspan="7" class="p-2 bg-light">
                                                <div class="card card-outline card-info mb-0">
                                                    <div class="card-header py-1 px-2 d-flex justify-content-between align-items-center">
                                                        <span class="font-weight-bold text-info small">
                                                            <i class="fas fa-file-alt mr-1"></i> Preview: {{ $previewBerkasNama }}
                                                        </span>
                                                        <div class="ml-auto">
                                                            <a href="{{ $previewBerkasUrl }}" target="_blank" rel="noopener"
                                                                class="btn btn-xs btn-outline-primary mr-1" title="Buka di Tab Baru">
                                                                <i class="fas fa-external-link-alt mr-1"></i> Tab Baru
                                                            </a>
                                                            <button type="button" wire:click="tutupPreviewBerkas"
                                                                class="btn btn-xs btn-outline-secondary" title="Tutup Preview">
                                                                <i class="fas fa-times mr-1"></i> Tutup
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="card-body p-1 bg-white">
                                                        <iframe src="{{ $previewBerkasUrl }}"
                                                            style="width: 100%; height: 550px; border: 0; background: #fff;"
                                                            title="Preview {{ $previewBerkasNama }}"></iframe>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-3 text-muted">
                                            <i class="fas fa-inbox mr-1"></i> Belum ada berkas pasien yang diunggah.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
            <hr class="my-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <h6 class="mb-0 font-weight-bold text-primary">
                    <i class="fas fa-notes-medical mr-1"></i> Expertise Laboratorium, Radiologi, &amp; Penunjang Lainnya
                </h6>
            </div>
            <x-flash-message />

            @if ($terisiDariRiwayat)
                <div
                    class="alert alert-info py-2 px-3 d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <div class="small pr-2">
                        <i class="fas fa-history mr-1"></i>
                        <strong>Terisi Otomatis dari Riwayat Sebelumnya</strong>
                        @if ($riwayatSumberTanggal)
                            ({{ $riwayatSumberTanggal }}@if ($riwayatSumberPetugas)
                                — {{ $riwayatSumberPetugas }}
                            @endif)
                        @endif
                        . Silakan periksa dan sesuaikan sebelum menyimpan.
                    </div>
                    <button type="button" wire:click="kosongkanForm"
                        wire:confirm="Kosongkan seluruh isian expertise penunjang?" wire:loading.attr="disabled"
                        wire:target="kosongkanForm" class="btn btn-xs btn-outline-light mt-1 mt-md-0">
                        <i class="fas fa-eraser mr-1"></i> Kosongkan Form
                    </button>
                </div>
            @elseif ($lastAsesmenId)
                <div
                    class="alert alert-light border py-2 px-3 d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <div class="small text-muted pr-2">
                        <i class="fas fa-history mr-1 text-info"></i>
                        Pasien memiliki riwayat expertise penunjang sebelumnya
                        @if ($riwayatSumberTanggal)
                            (terakhir: <strong>{{ $riwayatSumberTanggal }}</strong>
                            @if ($riwayatSumberPetugas)
                                , {{ $riwayatSumberPetugas }}
                            @endif)
                        @endif
                        .
                    </div>
                    <button type="button" wire:click="muatDariRiwayat"
                        wire:confirm="Isian expertise saat ini akan diisi ulang dari riwayat kunjungan sebelumnya. Lanjutkan?"
                        wire:loading.attr="disabled" wire:target="muatDariRiwayat"
                        class="btn btn-xs btn-outline-info mt-1 mt-md-0">
                        <i class="fas fa-copy mr-1"></i> Isi dari Riwayat Sebelumnya
                    </button>
                </div>
            @endif

            <div class="row">
                <div class="col-md-4">
                    <x-adminlte-textarea igroup-size="sm" rows=3 label="Hasil Pemeriksaan Laboratorium"
                        name="pemeriksaan_lab" wire:model="pemeriksaan_lab"
                        placeholder="Ringkasan hasil lab (mis. Hb, Leukosit, GDS, dll)..."></x-adminlte-textarea>
                </div>
                <div class="col-md-4">
                    <x-adminlte-textarea igroup-size="sm" rows=3 label="Hasil Pemeriksaan Radiologi"
                        name="pemeriksaan_rad" wire:model="pemeriksaan_rad"
                        placeholder="Ringkasan hasil radiologi (mis. Ro Thorax, USG, CT-Scan)..."></x-adminlte-textarea>
                </div>
                <div class="col-md-4">
                    <x-adminlte-textarea igroup-size="sm" rows=3 label="Hasil Pemeriksaan Penunjang Lainnya"
                        name="pemeriksaan_penunjang" wire:model="pemeriksaan_penunjang"
                        placeholder="Hasil penunjang lain (mis. EKG, Spirometri, Echo)..."></x-adminlte-textarea>
                </div>
            </div>
        </div>
        <div class="card-footer bg-light py-2">
            <div class="d-flex flex-wrap justify-content-between align-items-center">
                <small class="text-muted">
                    @if ($sudahDiisi && ($picSimpan || $waktuSimpan))
                        <i class="fas fa-user-check text-success mr-1"></i>
                        Terakhir disimpan oleh <strong>{{ $picSimpan ?: 'Petugas' }}</strong>
                        @if ($waktuSimpan)
                            pada {{ $waktuSimpan }}
                        @endif
                    @else
                        <i class="fas fa-info-circle mr-1"></i>
                        Belum ada expertise penunjang yang tersimpan pada kunjungan ini.
                    @endif
                </small>
                <div class="mt-2 mt-sm-0">
                    <button type="button" wire:click="simpanExpertise" wire:loading.attr="disabled"
                        wire:target="simpanExpertise" class="btn btn-sm btn-success">
                        <span wire:loading.remove wire:target="simpanExpertise">
                            <i class="fas fa-save mr-1"></i> Simpan Expertise Penunjang
                        </span>
                        <span wire:loading wire:target="simpanExpertise">
                            <span class="spinner-border spinner-border-sm mr-1" role="status"></span> Menyimpan ...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
