<div class="row">
    <x-loading-overlay />
    <x-flash-message />
    <div class="col-md-12">
        {{-- Modal Import Data --}}
        @if ($formImport)
            <x-modal size="lg" title="Import Data Pasien" icon="fas fa-file-import" theme="dark">
                <x-adminlte-input-file wire:model='fileImport' name="fileImport"
                    placeholder="{{ $fileImport ? $fileImport->getClientOriginalName() : 'Pilih File Import' }}"
                    igroup-size="sm" label="File Import" />
                <div wire:loading wire:target="fileImport" class="text-info small mt-1">
                    <i class="fas fa-spinner fa-spin mr-1"></i> Mengunggah file...
                </div>
                <div wire:loading wire:target="import" class="text-primary small mt-1">
                    <i class="fas fa-spinner fa-spin mr-1"></i> Sedang memproses import data pasien...
                </div>
                <x-slot name="footerSlot">
                    <button type="button" class="btn btn-sm btn-success" wire:click='import'
                        wire:confirm='Apakah anda yakin akan mengimport data pasien ?'
                        wire:loading.attr="disabled" wire:target="import,fileImport">
                        <span wire:loading.remove wire:target="import">
                            <i class="fas fa-save mr-1"></i> Import
                        </span>
                        <span wire:loading wire:target="import">
                            <i class="fas fa-spinner fa-spin mr-1"></i> Mengimport...
                        </span>
                    </button>
                    <x-adminlte-button theme="danger" wire:click='closeFormImport' class="btn-sm" icon="fas fa-times"
                        label="Tutup" wire:loading.attr="disabled" wire:target="import" />
                </x-slot>
            </x-modal>
        @endif

        {{-- Modal Tambah / Edit Pasien --}}
        @if ($formModal)
            <x-modal size="xl" title="{{ $id ? 'Edit Data Pasien' : 'Tambah Data Pasien' }}"
                icon="fas fa-user-injured" theme="{{ $id ? 'warning' : 'success' }}">
                @if (flash()->message)
                    <x-adminlte-alert theme="{{ flash()->class }}" title="{{ flash()->class }} !" dismissable>
                        {{ flash()->message }}
                    </x-adminlte-alert>
                @endif
                @if ($errors->any())
                    <x-adminlte-alert theme="danger" title="Validasi Gagal !" dismissable>
                        <ul class="mb-0 pl-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </x-adminlte-alert>
                @endif

                <div class="row">
                    {{-- Kolom 1: Identitas & Kepesertaan --}}
                    <div class="col-md-4">
                        <h6 class="text-primary font-weight-bold border-bottom pb-1 mb-2">Identitas & Kepesertaan</h6>
                        <x-adminlte-input wire:model="norm" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="norm" label="No RM"
                            placeholder="Otomatis jika kosong" />
                        <x-adminlte-input wire:model="nama" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="nama" label="Nama *" />
                        <x-adminlte-select wire:model="jenis_identitas" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="jenis_identitas" label="Jns Identitas">
                            <option value="NIK">NIK (WNI)</option>
                            <option value="NIK_IBU">NIK Ibu (Bayi)</option>
                            <option value="PASPOR">Paspor (WNA)</option>
                            <option value="KITAS">KITAS (WNA)</option>
                        </x-adminlte-select>
                        <x-adminlte-input wire:model="nik" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="nik" label="NIK">
                            <x-slot name="appendSlot">
                                <button type="button" class="btn btn-primary btn-sm" wire:click='cariNIK'
                                    wire:loading.attr="disabled" wire:target="cariNIK">
                                    <span wire:loading.remove wire:target="cariNIK"><i class="fas fa-search"></i> Cari</span>
                                    <span wire:loading wire:target="cariNIK"><i class="fas fa-spinner fa-spin"></i></span>
                                </button>
                            </x-slot>
                        </x-adminlte-input>
                        <x-adminlte-input wire:model="no_paspor" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="no_paspor" label="Paspor/KITAS"
                            placeholder="Khusus WNA" />
                        <x-adminlte-input wire:model="nik_ibu" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="nik_ibu" label="NIK Ibu"
                            placeholder="Khusus pasien bayi" />
                        <x-adminlte-input wire:model="nomorkartu" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="nomorkartu" label="No Kartu">
                            <x-slot name="appendSlot">
                                <button type="button" class="btn btn-primary btn-sm" wire:click='cariNomorKartu'
                                    wire:loading.attr="disabled" wire:target="cariNomorKartu">
                                    <span wire:loading.remove wire:target="cariNomorKartu"><i class="fas fa-search"></i> Cari</span>
                                    <span wire:loading wire:target="cariNomorKartu"><i class="fas fa-spinner fa-spin"></i></span>
                                </button>
                            </x-slot>
                        </x-adminlte-input>
                        <x-adminlte-input wire:model="idpatient" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="idpatient" label="IdPatient">
                            <x-slot name="appendSlot">
                                <button type="button" class="btn btn-primary btn-sm" wire:click="cariIdPatient()"
                                    wire:loading.attr="disabled" wire:target="cariIdPatient">
                                    <span wire:loading.remove wire:target="cariIdPatient"><i class="fas fa-search"></i> Cari</span>
                                    <span wire:loading wire:target="cariIdPatient"><i class="fas fa-spinner fa-spin"></i></span>
                                </button>
                            </x-slot>
                        </x-adminlte-input>
                        <x-adminlte-input wire:model="hakkelas" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="hakkelas" label="Hak Kelas" />
                        <x-adminlte-input wire:model="jenispeserta" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="jenispeserta" label="Jns Peserta" />
                        <x-adminlte-input wire:model="fktp" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="fktp" label="FKTP" />
                    </div>

                    {{-- Kolom 2: Demografi, Telekomunikasi & Status --}}
                    <div class="col-md-4">
                        <h6 class="text-primary font-weight-bold border-bottom pb-1 mb-2">Demografi & Kontak</h6>
                        <x-adminlte-select wire:model="gender" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="gender" label="Sex *">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </x-adminlte-select>
                        <div class="form-group row">
                            <label class="text-left col-4 col-form-label col-form-label-sm">Tempat Lahir *</label>
                            <div class="col-8">
                                <select id="select2_tempat_lahir" data-field="tempat_lahir"
                                    class="form-control form-control-sm select2-wilayah" style="width: 100%;">
                                    <option value="">-- Pilih Tempat Lahir --</option>
                                    @if ($tempat_lahir && !in_array($tempat_lahir, $tempatLahirList) && !array_key_exists($tempat_lahir, $tempatLahirList))
                                        <option value="{{ $tempat_lahir }}" selected>{{ $tempat_lahir }}</option>
                                    @endif
                                    @foreach ($tempatLahirList as $code => $name)
                                        <option value="{{ $name }}" @selected($tempat_lahir == $name || $tempat_lahir == $code)>
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <x-adminlte-input wire:model="tgl_lahir" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="tgl_lahir" label="Tgl Lahir *" type="date" />
                        <x-adminlte-input wire:model="multiple_birth" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="multiple_birth" label="Kelahiran Ke"
                            type="number" min="0" placeholder="0 jika bukan kembar" />
                        <x-adminlte-select wire:model="status_pernikahan" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="status_pernikahan" label="Status Nikah">
                            <option value="">Pilih Status</option>
                            <option value="U">Belum Menikah (Unmarried)</option>
                            <option value="M">Menikah (Married)</option>
                            <option value="W">Cerai Mati (Widowed)</option>
                            <option value="D">Cerai Hidup (Divorced)</option>
                            <option value="L">Terpisah (Legally Separated)</option>
                        </x-adminlte-select>
                        <x-adminlte-select wire:model="bahasa" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="bahasa" label="Bahasa">
                            <option value="id-ID">Indonesia (id-ID)</option>
                            <option value="en">Inggris (en)</option>
                        </x-adminlte-select>
                        <x-adminlte-input wire:model="nohp" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="nohp" label="No HP *" />
                        <x-adminlte-input wire:model="no_telp_rumah" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="no_telp_rumah" label="Telp Rumah" />
                        <x-adminlte-input wire:model="email" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="email" label="Email" type="email" />

                        <div class="form-group row">
                            <label class="text-left col-4 col-form-label col-form-label-sm">Meninggal</label>
                            <div class="col-8 d-flex align-items-center">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="is_meninggal_modal"
                                        wire:model.live="is_meninggal">
                                    <label class="custom-control-label" for="is_meninggal_modal">Pasien Meninggal</label>
                                </div>
                            </div>
                        </div>
                        @if ($is_meninggal)
                            <x-adminlte-input wire:model="tgl_meninggal" fgroup-class="row" label-class="text-left col-4"
                                igroup-class="col-8" igroup-size="sm" name="tgl_meninggal" label="Tgl Meninggal"
                                type="datetime-local" />
                        @endif
                    </div>

                    {{-- Kolom 3: Alamat Administratif & Kontak Darurat --}}
                    <div class="col-md-4">
                        <h6 class="text-primary font-weight-bold border-bottom pb-1 mb-2">Alamat & Kontak Keluarga</h6>
                        <x-adminlte-input wire:model="alamat" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="alamat" label="Alamat *" />
                        <div class="form-group row">
                            <label class="text-left col-4 col-form-label col-form-label-sm">RT / RW</label>
                            <div class="col-4">
                                <input type="text" class="form-control form-control-sm" wire:model="rt"
                                    placeholder="RT">
                            </div>
                            <div class="col-4">
                                <input type="text" class="form-control form-control-sm" wire:model="rw"
                                    placeholder="RW">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="text-left col-4 col-form-label col-form-label-sm">Provinsi</label>
                            <div class="col-8">
                                <select id="select2_provinsi" data-field="provinsi_id"
                                    class="form-control form-control-sm select2-wilayah" style="width: 100%;">
                                    <option value="">-- Pilih Provinsi --</option>
                                    @foreach ($provinsis as $code => $name)
                                        <option value="{{ $name }}" @selected($provinsi_id == $name || $provinsi_id == $code)>
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="text-left col-4 col-form-label col-form-label-sm">Kabupaten</label>
                            <div class="col-8">
                                <select id="select2_kabupaten" data-field="kabupaten_id"
                                    class="form-control form-control-sm select2-wilayah" style="width: 100%;"
                                    @disabled(empty($kabupatens))>
                                    <option value="">-- Pilih Kabupaten/Kota --</option>
                                    @foreach ($kabupatens as $code => $name)
                                        <option value="{{ $name }}" @selected($kabupaten_id == $name || $kabupaten_id == $code)>
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="text-left col-4 col-form-label col-form-label-sm">Kecamatan</label>
                            <div class="col-8">
                                <select id="select2_kecamatan" data-field="kecamatan_id"
                                    class="form-control form-control-sm select2-wilayah" style="width: 100%;"
                                    @disabled(empty($kecamatans))>
                                    <option value="">-- Pilih Kecamatan --</option>
                                    @foreach ($kecamatans as $code => $name)
                                        <option value="{{ $name }}" @selected($kecamatan_id == $name || $kecamatan_id == $code)>
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="text-left col-4 col-form-label col-form-label-sm">Desa</label>
                            <div class="col-8">
                                <select id="select2_desa" data-field="desa_id"
                                    class="form-control form-control-sm select2-wilayah" style="width: 100%;"
                                    @disabled(empty($desas))>
                                    <option value="">-- Pilih Kelurahan/Desa --</option>
                                    @foreach ($desas as $code => $name)
                                        <option value="{{ $name }}" @selected($desa_id == $name || $desa_id == $code)>
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="text-left col-4 col-form-label col-form-label-sm">Kode Pos / Negara</label>
                            <div class="col-5">
                                <input type="text" class="form-control form-control-sm" wire:model="kode_pos"
                                    placeholder="Kode Pos">
                            </div>
                            <div class="col-3">
                                <input type="text" class="form-control form-control-sm" wire:model="negara"
                                    placeholder="ID">
                            </div>
                        </div>
                        <x-adminlte-input wire:model="nama_ibu_kandung" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="nama_ibu_kandung" label="Ibu Kandung" />
                        <x-adminlte-input wire:model="nama_kontak" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="nama_kontak" label="Nama Kontak" />
                        <x-adminlte-input wire:model="no_hp_kontak" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="no_hp_kontak" label="HP Kontak" />
                        <x-adminlte-select wire:model="hubungan_kontak" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="hubungan_kontak" label="Hubungan">
                            <option value="C">Kontak Darurat (C)</option>
                            <option value="N">Keluarga Terdekat (N)</option>
                            <option value="MTH">Ibu (MTH)</option>
                            <option value="FTH">Ayah (FTH)</option>
                            <option value="SPS">Pasangan (SPS)</option>
                        </x-adminlte-select>
                        <x-adminlte-input wire:model="keterangan" fgroup-class="row" label-class="text-left col-4"
                            igroup-class="col-8" igroup-size="sm" name="keterangan" label="Keterangan" />
                    </div>
                </div>

                <x-slot name="footerSlot">
                    <x-adminlte-button label="{{ $id ? 'Update' : 'Simpan' }}" class="btn-sm" icon="fas fa-save"
                        wire:click="store" theme="success" />
                    <x-adminlte-button label="Batal" class="btn-sm" icon="fas fa-times"
                        wire:click="closeFormModal" theme="danger" />
                    <div wire:loading wire:target="store" class="ml-2 text-muted small">Menyimpan...</div>
                </x-slot>
            </x-modal>
        @endif

        {{-- Modal Konfirmasi Hapus Pasien --}}
        @if ($deleteModal)
            <x-modal size="md" title="Konfirmasi Hapus Pasien" icon="fas fa-trash" theme="danger">
                <p class="mb-2">Apakah Anda yakin ingin menghapus data pasien berikut?</p>
                <table class="table table-sm table-bordered mb-0">
                    <tr>
                        <th width="35%">No RM</th>
                        <td>{{ $deleteNorm }}</td>
                    </tr>
                    <tr>
                        <th>Nama Pasien</th>
                        <td><strong>{{ $deleteNama }}</strong></td>
                    </tr>
                    <tr>
                        <th>NIK</th>
                        <td>{{ \App\Support\DataMasker::nik($deleteNik) ?: '-' }}</td>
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

        {{-- Tabel Data Pasien --}}
        <x-adminlte-card title="Data Pasien" theme="secondary" icon="fas fa-user-injured">
            <div class="row mb-2">
                <div class="col-md-8 d-flex align-items-center flex-wrap" style="gap: 4px;">
                    <button type="button" wire:click="openCreate" class="btn btn-sm btn-success"
                        wire:loading.attr="disabled" wire:target="openCreate">
                        <span wire:loading.remove wire:target="openCreate"><i class="fas fa-folder-plus mr-1"></i> Tambah</span>
                        <span wire:loading wire:target="openCreate"><i class="fas fa-spinner fa-spin mr-1"></i> Membuka...</span>
                    </button>
                    <button type="button" wire:click='export'
                        wire:confirm='Apakah anda yakin akan mendownload file pasien saat ini ?'
                        class="btn btn-sm btn-primary" wire:loading.attr="disabled" wire:target="export">
                        <span wire:loading.remove wire:target="export"><i class="fas fa-file-export mr-1"></i> Export</span>
                        <span wire:loading wire:target="export"><i class="fas fa-spinner fa-spin mr-1"></i> Exporting...</span>
                    </button>
                    <button type="button" wire:click='openFormImport' class="btn btn-sm btn-primary"
                        wire:loading.attr="disabled" wire:target="openFormImport">
                        <span wire:loading.remove wire:target="openFormImport"><i class="fas fa-file-import mr-1"></i> Import</span>
                        <span wire:loading wire:target="openFormImport"><i class="fas fa-spinner fa-spin mr-1"></i> Membuka...</span>
                    </button>
                </div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model.live.debounce.300ms="search" name="search"
                        placeholder="Cari Nama / RM / NIK / BPJS / Wilayah" igroup-size="sm">
                        <x-slot name="appendSlot">
                            <span class="btn btn-primary btn-sm">
                                <span wire:loading.remove wire:target="search">Cari</span>
                                <span wire:loading wire:target="search"><i class="fas fa-spinner fa-spin"></i></span>
                            </span>
                        </x-slot>
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-search" wire:loading.remove wire:target="search"></i>
                                <i class="fas fa-spinner fa-spin" wire:loading wire:target="search"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                </div>
            </div>
            <div wire:loading.flex wire:target="search,sort,gotoPage,previousPage,nextPage,getPatientId"
                class="align-items-center text-primary small mb-2">
                <i class="fas fa-spinner fa-spin mr-2"></i> Memuat data pasien...
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover align-middle">
                    <thead class="thead-light">
                        <tr>
                            <th width="40" class="text-center">#</th>
                            <th style="cursor: pointer;" wire:click="sort('norm')">
                                Pasien
                                @if ($sortBy === 'norm')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th style="cursor: pointer;" wire:click="sort('nik')">
                                Identitas & SatuSehat
                                @if ($sortBy === 'nik')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th>Kontak & Alamat</th>
                            <th width="140" style="cursor: pointer;" wire:click="sort('updated_at')">
                                Diperbarui
                                @if ($sortBy === 'updated_at')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th width="85" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pasiens as $item)
                            <tr>
                                <td class="text-center">{{ $loop->index + $pasiens->firstItem() }}</td>
                                <td>
                                    <div class="d-flex align-items-center flex-wrap" style="gap: 4px;">
                                        <a href="javascript:void(0)" wire:click="openEdit({{ $item->id }})"
                                            class="badge badge-primary">
                                            {{ $item->norm }}
                                        </a>
                                        @if ($item->gender)
                                            <span
                                                class="badge {{ $item->gender == 'L' ? 'badge-info' : 'badge-pink' }}"
                                                style="{{ $item->gender == 'P' ? 'background-color:#e83e8c;color:#fff;' : '' }}">
                                                {{ $item->gender }}
                                            </span>
                                        @endif
                                        @if ($item->is_meninggal)
                                            <span class="badge badge-dark">Meninggal</span>
                                        @endif
                                    </div>
                                    <div class="font-weight-bold mt-1">{{ $item->nama }}</div>
                                    <small class="text-muted">
                                        @if ($item->tempat_lahir || $item->tgl_lahir)
                                            {{ $item->tempat_lahir }}{{ $item->tempat_lahir && $item->tgl_lahir ? ', ' : '' }}{{ $item->tgl_lahir?->locale('id')->translatedFormat('j F Y') }}
                                            @if ($item->tgl_lahir)
                                                ({{ $item->tgl_lahir->age }} th)
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </small>
                                </td>
                                <td>
                                    <div>
                                        <small class="text-muted">{{ $item->jenis_identitas ?: 'NIK' }}:</small>
                                        <span class="font-weight-medium">
                                            {{ \App\Support\DataMasker::nik($item->nik ?: ($item->no_paspor ?: $item->nik_ibu)) ?: '-' }}
                                        </span>
                                    </div>
                                    <div>
                                        <small class="text-muted">BPJS:</small>
                                        <span>{{ \App\Support\DataMasker::bpjs($item->nomorkartu) ?: '-' }}</span>
                                        @if ($item->jenispeserta)
                                            <span class="badge badge-secondary">{{ $item->jenispeserta }}</span>
                                        @endif
                                    </div>
                                    <div class="mt-1">
                                        @if ($item->idpatient)
                                            <span class="badge badge-success" title="ID SatuSehat">
                                                <i class="fas fa-check-circle mr-1"></i>{{ $item->idpatient }}
                                            </span>
                                        @else
                                            <span class="badge badge-light border text-muted">Belum Sync IHS</span>
                                            @if ($item->nik)
                                                <button type="button"
                                                    wire:click="getPatientId('{{ $item->nik }}')"
                                                    wire:loading.attr="disabled"
                                                    wire:target="getPatientId('{{ $item->nik }}')"
                                                    class="btn btn-xs btn-warning ml-1"
                                                    title="Sinkron IdPatient SatuSehat">
                                                    <i class="fas fa-sync" wire:loading.remove
                                                        wire:target="getPatientId('{{ $item->nik }}')"></i>
                                                    <i class="fas fa-spinner fa-spin" wire:loading
                                                        wire:target="getPatientId('{{ $item->nik }}')"></i>
                                                </button>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                                <td style="max-width: 280px;">
                                    <div>
                                        <i class="fas fa-phone-alt text-muted mr-1"></i>
                                        <span>{{ \App\Support\DataMasker::phone($item->nohp) ?: '-' }}</span>
                                    </div>
                                    <small class="text-muted d-block mt-1" style="line-height: 1.3;">
                                        {{ $item->alamat ?: '-' }}
                                        @if ($item->rt || $item->rw)
                                            RT {{ $item->rt ?: '-' }}/RW {{ $item->rw ?: '-' }}
                                        @endif
                                        @php
                                            $wilayah = array_filter([
                                                $item->desa_id,
                                                $item->kecamatan_id,
                                                $item->kabupaten_id,
                                                $item->provinsi_id,
                                            ]);
                                        @endphp
                                        @if (!empty($wilayah))
                                            <br>{{ implode(', ', $wilayah) }}
                                        @endif
                                    </small>
                                </td>
                                <td>
                                    <div class="small font-weight-medium">{{ $item->pic ?: '-' }}</div>
                                    <small class="text-muted">{{ $item->updated_at?->format('d/m/Y H:i') }}</small>
                                </td>
                                <td class="text-center text-nowrap">
                                    <div class="btn-group btn-group-xs">
                                        <button type="button" wire:click="openEdit({{ $item->id }})"
                                            class="btn btn-xs btn-warning" title="Edit Pasien">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" wire:click="confirmDelete({{ $item->id }})"
                                            class="btn btn-xs btn-danger" title="Hapus Pasien">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="fas fa-user-slash fa-lg mb-2 d-block"></i>
                                    Data pasien tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $pasiens->links() }}
        </x-adminlte-card>
    </div>

    @script
        <script>
            const initWilayahSelect2 = () => {
                if (typeof $ === 'undefined' || !$.fn.select2) return;

                $('.select2-wilayah').each(function() {
                    const $el = $(this);
                    if ($el.hasClass('select2-hidden-accessible')) {
                        $el.select2('destroy');
                    }
                    $el.select2({
                        theme: 'bootstrap4',
                        width: '100%',
                        allowClear: true,
                        placeholder: $el.find('option:first').text(),
                        dropdownParent: $el.closest('.modal')
                    });

                    $el.off('change.wilayah').on('change.wilayah', function() {
                        const field = $(this).data('field');
                        const val = $(this).val();
                        $wire.set(field, val);
                    });
                });
            };

            $wire.on('wilayah-updated', () => {
                setTimeout(initWilayahSelect2, 50);
            });

            Livewire.hook('morphed', () => {
                setTimeout(initWilayahSelect2, 50);
            });
        </script>
    @endscript
</div>
