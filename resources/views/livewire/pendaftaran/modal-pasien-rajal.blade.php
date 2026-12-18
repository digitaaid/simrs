<div id="modal-pasien-rajal-wrapper">
    <style>
        /* Kontras Teks Pilihan Dropdown Select2 Wilayah */
        .select2-wilayah-title {
            color: #1a202c;
        }

        .select2-wilayah-subtext {
            color: #334155;
            font-size: 85%;
        }

        /* Saat item disorot / hover / navigasi keyboard (background biru) */
        .select2-container--bootstrap4 .select2-results__option--highlighted .select2-wilayah-title,
        .select2-container--bootstrap4 .select2-results__option--highlighted[aria-selected] .select2-wilayah-title,
        .select2-results__option--highlighted .select2-wilayah-title {
            color: #ffffff !important;
        }

        .select2-container--bootstrap4 .select2-results__option--highlighted .select2-wilayah-subtext,
        .select2-container--bootstrap4 .select2-results__option--highlighted[aria-selected] .select2-wilayah-subtext,
        .select2-results__option--highlighted .select2-wilayah-subtext {
            color: #f8fafc !important;
            opacity: 0.95;
        }
    </style>
    @if ($form)
        <x-modal size="xl" title="{{ $id ? 'Edit Data Pasien' : 'Tambah Data Pasien' }}" icon="fas fa-user-injured"
            theme="{{ $id ? 'warning' : 'success' }}" closeAction="closeForm">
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
                <input type="hidden" wire:model="id" name="id">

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
                                <span wire:loading.remove wire:target="cariNIK"><i class="fas fa-search"></i>
                                    Cari</span>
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
                                <span wire:loading.remove wire:target="cariNomorKartu"><i class="fas fa-search"></i>
                                    Cari</span>
                                <span wire:loading wire:target="cariNomorKartu"><i
                                        class="fas fa-spinner fa-spin"></i></span>
                            </button>
                        </x-slot>
                    </x-adminlte-input>
                    <x-adminlte-input wire:model="idpatient" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="idpatient" label="IdPatient">
                        <x-slot name="appendSlot">
                            <button type="button" class="btn btn-primary btn-sm" wire:click="cariIdPatient()"
                                wire:loading.attr="disabled" wire:target="cariIdPatient">
                                <span wire:loading.remove wire:target="cariIdPatient"><i class="fas fa-search"></i>
                                    Cari</span>
                                <span wire:loading wire:target="cariIdPatient"><i
                                        class="fas fa-spinner fa-spin"></i></span>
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
                        <div class="col-8" wire:ignore>
                            <select id="select2_rajal_tempat_lahir" data-field="tempat_lahir"
                                class="form-control form-control-sm select2-wilayah-pasien" style="width: 100%;">
                                <option value="">-- Pilih Tempat Lahir --</option>
                            </select>
                        </div>
                    </div>
                    <x-adminlte-input wire:model="tgl_lahir" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="tgl_lahir" label="Tgl Lahir *"
                        type="date" />
                    <x-adminlte-input wire:model="multiple_birth" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="multiple_birth" label="Kelahiran Ke"
                        type="number" min="0" placeholder="0 jika bukan kembar" />
                    <x-adminlte-select wire:model="status_pernikahan" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" name="status_pernikahan"
                        label="Status Nikah">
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
                                <input type="checkbox" class="custom-control-input" id="is_meninggal_rajal_modal"
                                    wire:model.live="is_meninggal">
                                <label class="custom-control-label" for="is_meninggal_rajal_modal">Pasien
                                    Meninggal</label>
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

                    <div class="form-group row">
                        <label class="text-left col-4 col-form-label col-form-label-sm">Desa *</label>
                        <div class="col-8" wire:ignore>
                            <select id="select2_rajal_desa" data-field="desa_id"
                                class="form-control form-control-sm select2-wilayah-pasien" style="width: 100%;">
                                <option value="">-- Cari / Pilih Kelurahan/Desa --</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="text-left col-4 col-form-label col-form-label-sm">Kecamatan *</label>
                        <div class="col-8" wire:ignore>
                            <select id="select2_rajal_kecamatan" data-field="kecamatan_id"
                                class="form-control form-control-sm select2-wilayah-pasien" style="width: 100%;"
                                disabled>
                                <option value="">-- Pilih Kecamatan --</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="text-left col-4 col-form-label col-form-label-sm">Kabupaten *</label>
                        <div class="col-8" wire:ignore>
                            <select id="select2_rajal_kabupaten" data-field="kabupaten_id"
                                class="form-control form-control-sm select2-wilayah-pasien" style="width: 100%;"
                                disabled>
                                <option value="">-- Pilih Kabupaten/Kota --</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="text-left col-4 col-form-label col-form-label-sm">Provinsi *</label>
                        <div class="col-8" wire:ignore>
                            <select id="select2_rajal_provinsi" data-field="provinsi_id"
                                class="form-control form-control-sm select2-wilayah-pasien" style="width: 100%;">
                                <option value="">-- Pilih Provinsi --</option>
                            </select>
                        </div>
                    </div>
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
                <x-adminlte-button wire:click='closeForm' class="btn-sm" label="Tutup" theme="danger"
                    icon="fas fa-times" />
                <div wire:loading wire:target="store" class="ml-2 text-muted small">Menyimpan...</div>
            </x-slot>
        </x-modal>
    @endif

    <x-adminlte-card theme="primary" title="Data Pasien" icon="fas fa-user-injured">
        @if (flash()->message)
            <x-adminlte-alert theme="{{ flash()->class }}" title="{{ flash()->class }} !" dismissable>
                {{ flash()->message }}
            </x-adminlte-alert>
        @endif
        <div class="row mb-2">
            <div class="col-md-8">
                <button type="button" wire:click='tambahPasien' class="btn btn-sm btn-success mb-2"
                    wire:loading.attr="disabled" wire:target="tambahPasien">
                    <span wire:loading.remove wire:target="tambahPasien">
                        <i class="fas fa-user-plus mr-1"></i> Tambah Pasien Baru
                    </span>
                    <span wire:loading wire:target="tambahPasien">
                        <i class="fas fa-spinner fa-spin mr-1"></i> Memuat...
                    </span>
                </button>
            </div>
            <div class="col-md-4">
                <x-adminlte-input wire:model.live.debounce.300ms="search" name="searchPasien"
                    placeholder="Cari No RM / Nama / NIK / No BPJS / Alamat" igroup-size="sm">
                    <x-slot name="prependSlot">
                        <div class="input-group-text text-primary">
                            <i class="fas fa-search"></i>
                        </div>
                    </x-slot>
                </x-adminlte-input>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table text-nowrap table-sm table-hover table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>No RM</th>
                        <th>Nama Pasien</th>
                        <th>Sex</th>
                        <th>No BPJS</th>
                        <th>NIK</th>
                        <th>Action</th>
                        <th>Alamat</th>
                        <th>No HP</th>
                        <th>Tempat Lahir</th>
                        <th>Tgl Lahir</th>
                        <th>PIC</th>
                        <th>Updated</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pasiens as $item)
                        <tr>
                            <td>{{ $loop->index + $pasiens->firstItem() }}</td>
                            <td>{{ $item->norm }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->gender }}</td>
                            <td>{{ $item->nomorkartu }}</td>
                            <td>{{ $item->nik }}</td>
                            <td>
                                <x-adminlte-button wire:click="pilihPasien('{{ $item->norm }}')" theme="success"
                                    class="btn-xs" icon="fas fa-check" title="Pilih Pasien" label="Pilih" />
                                <x-adminlte-button
                                    onclick="window.open('{{ route('print.label.pasien') }}?norm={{ $item->norm }}', 'Print Label Pasien', 'window settings');"
                                    theme="primary" icon="fas fa-address-book" title="Print Label" label="Label" class="btn-xs" />
                                <button type="button" wire:click='editPasien({{ $item->id }})'
                                    class="btn btn-xs btn-warning" title="Edit Pasien" wire:loading.attr="disabled"
                                    wire:target="editPasien({{ $item->id }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <x-adminlte-button wire:click='nonaktifPasien({{ $item->id }})' theme="danger"
                                    class="btn-xs" icon="fas fa-times" title="Nonaktifkan Pasien"
                                    wire:confirm='Apakah anda yakin akan menonaktifkan pasien tersebut ?' />
                            </td>
                            <td>{{ $item->alamat }}</td>
                            <td>{{ $item->nohp }}</td>
                            <td>{{ $item->tempat_lahir }}</td>
                            <td>{{ $item->tgl_lahir?->format('Y-m-d') }}</td>
                            <td>{{ $item->pic }}</td>
                            <td>{{ $item->updated_at }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="13" class="text-center text-muted py-3">
                                Data pasien tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-2">
            {{ $pasiens->links() }}
        </div>
        <x-slot name="footerSlot">
            <div wire:loading>
                <div class="spinner-border spinner-border-sm text-primary" role="status">
                </div>
                Loading ...
            </div>
        </x-slot>
    </x-adminlte-card>

    @script
        <script>
            const initSelect2Element = ($el, placeholder) => {
                if (!$el.length || typeof $ === 'undefined' || !$.fn.select2) return;

                const $modalContent = $el.closest('.modal-content');
                $el.select2({
                    theme: 'bootstrap4',
                    width: '100%',
                    allowClear: true,
                    placeholder: placeholder || $el.find('option:first').text(),
                    dropdownParent: $modalContent.length ? $modalContent : $el.closest('.modal')
                });

                $el.off('change.wilayahPasien').on('change.wilayahPasien', function() {
                    const field = $(this).data('field');
                    const val = $(this).val();
                    $wire.set(field, val || null);
                });

                $el.off('select2:open.wilayahPasien').on('select2:open.wilayahPasien', function() {
                    setTimeout(() => {
                        const searchField = document.querySelector(
                            '.select2-container--open .select2-search__field');
                        if (searchField) {
                            searchField.focus();
                        }
                    }, 10);
                });
            };

            const updateSelect2Options = ($el, optionsMap, selectedValue, placeholder, disableIfEmpty = false) => {
                if (!$el.length || typeof $ === 'undefined' || !$.fn.select2) return;

                if ($el.hasClass('select2-hidden-accessible')) {
                    $el.select2('destroy');
                }

                const entries = Object.entries(optionsMap || {});
                const normalizedSelected = selectedValue ? String(selectedValue).trim().toLowerCase() : '';

                $el.empty();
                $el.append(new Option(placeholder, '', false, false));

                let matched = false;
                entries.forEach(([code, name]) => {
                    const isSelected = Boolean(
                        normalizedSelected &&
                        (normalizedSelected === String(name).trim().toLowerCase() ||
                            normalizedSelected === String(code).trim().toLowerCase())
                    );
                    if (isSelected) matched = true;
                    $el.append(new Option(name, name, isSelected, isSelected));
                });

                if (selectedValue && !matched) {
                    $el.append(new Option(selectedValue, selectedValue, true, true));
                }

                const shouldDisable = disableIfEmpty ? entries.length === 0 : false;
                $el.prop('disabled', shouldDisable);
                if (shouldDisable) {
                    $el.attr('disabled', 'disabled');
                } else {
                    $el.removeAttr('disabled');
                }

                initSelect2Element($el, placeholder);
            };

            const syncSelect2Value = ($el, selectedValue) => {
                if (!$el.length || !$el.hasClass('select2-hidden-accessible')) return;

                const normalized = selectedValue ? String(selectedValue).trim().toLowerCase() : '';
                let matchedVal = '';

                if (normalized) {
                    $el.find('option').each(function() {
                        const optVal = $(this).val();
                        if (optVal && String(optVal).trim().toLowerCase() === normalized) {
                            matchedVal = optVal;
                            return false;
                        }
                    });

                    if (!matchedVal) {
                        $el.append(new Option(selectedValue, selectedValue, true, true));
                        matchedVal = selectedValue;
                    }
                }

                if (($el.val() || '') !== matchedVal) {
                    $el.val(matchedVal).trigger('change.select2');
                }
            };

            const initDesaSelect2 = ($el, placeholder) => {
                if (!$el.length || typeof $ === 'undefined' || !$.fn.select2) return;

                const $modalContent = $el.closest('.modal-content');
                $el.select2({
                    theme: 'bootstrap4',
                    width: '100%',
                    allowClear: true,
                    placeholder: placeholder || '-- Cari / Pilih Kelurahan/Desa --',
                    dropdownParent: $modalContent.length ? $modalContent : $el.closest('.modal'),
                    ajax: {
                        delay: 250,
                        data: function(params) {
                            return {
                                q: params.term || '',
                                page: params.page || 1
                            };
                        },
                        transport: function(params, success, failure) {
                            let cancelled = false;
                            const q = (params.data && params.data.q) ? params.data.q : '';
                            const page = (params.data && params.data.page) ? params.data.page : 1;

                            $wire.searchDesa(q, page)
                                .then((res) => {
                                    if (!cancelled) {
                                        success(res);
                                    }
                                })
                                .catch((err) => {
                                    if (!cancelled) {
                                        failure(err);
                                    }
                                });

                            return {
                                abort: function() {
                                    cancelled = true;
                                }
                            };
                        },
                        processResults: function(data, params) {
                            params.page = params.page || 1;
                            return {
                                results: (data && data.results) ? data.results : [],
                                pagination: {
                                    more: Boolean(data && data.pagination && data.pagination.more)
                                }
                            };
                        },
                        cache: false
                    },
                    templateResult: function(item) {
                        if (item.loading || !item.id) return item.text;

                        const $container = $('<div class="py-0"></div>');
                        const $title = $(
                                '<div class="font-weight-bold select2-wilayah-title" style="line-height: 1.25;"></div>'
                                )
                            .text(item.name || item.text);
                        $container.append($title);

                        if (item.wilayah_text) {
                            const $sub = $(
                                    '<small class="select2-wilayah-subtext d-block" style="line-height: 1.25;"></small>'
                                    )
                                .text(item.wilayah_text);
                            $container.append($sub);
                        }

                        return $container;
                    },
                    templateSelection: function(item) {
                        if (!item || !item.id) return item ? item.text : '';
                        return item.name || item.text;
                    }
                });

                $el.off('change.wilayahPasien').on('change.wilayahPasien', function() {
                    const val = $(this).val();
                    $wire.pilihDesa(val || null);
                });

                $el.off('select2:open.wilayahPasien').on('select2:open.wilayahPasien', function() {
                    setTimeout(() => {
                        const searchField = document.querySelector(
                            '.select2-container--open .select2-search__field');
                        if (searchField) {
                            searchField.focus();
                        }
                    }, 10);
                });
            };

            const updateDesaSelect2 = ($el, desaName, desaCode, placeholder) => {
                if (!$el.length || typeof $ === 'undefined' || !$.fn.select2) return;

                $el.prop('disabled', false).removeAttr('disabled');

                if (!$el.hasClass('select2-hidden-accessible')) {
                    initDesaSelect2($el, placeholder);
                }

                if (!desaName) {
                    $el.find('option').not(':first').remove();
                    $el.val('').trigger('change.select2');
                    return;
                }

                const optVal = String(desaCode || desaName);
                if (String($el.val() || '') !== optVal) {
                    $el.find('option').not(':first').remove();
                    $el.append(new Option(desaName, optVal, true, true));
                    $el.trigger('change.select2');
                }
            };

            $wire.on('wilayah-updated', ({
                wilayah
            }) => {
                if (!wilayah) return;
                setTimeout(() => {
                    if (typeof $ === 'undefined' || !$.fn.select2) return;

                    if (wilayah.includeStatic) {
                        updateSelect2Options(
                            $('#select2_rajal_tempat_lahir'),
                            wilayah.tempatLahirList,
                            wilayah.tempat_lahir,
                            '-- Pilih Tempat Lahir --',
                            false
                        );
                        updateSelect2Options(
                            $('#select2_rajal_provinsi'),
                            wilayah.provinsis,
                            wilayah.provinsi_id,
                            '-- Pilih Provinsi --',
                            false
                        );
                    } else if (wilayah.provinsi_id !== undefined) {
                        syncSelect2Value($('#select2_rajal_provinsi'), wilayah.provinsi_id);
                    }

                    updateSelect2Options(
                        $('#select2_rajal_kabupaten'),
                        wilayah.kabupatens,
                        wilayah.kabupaten_id,
                        '-- Pilih Kabupaten/Kota --',
                        true
                    );
                    updateSelect2Options(
                        $('#select2_rajal_kecamatan'),
                        wilayah.kecamatans,
                        wilayah.kecamatan_id,
                        '-- Pilih Kecamatan --',
                        true
                    );
                    updateDesaSelect2(
                        $('#select2_rajal_desa'),
                        wilayah.desa_id,
                        wilayah.desa_code,
                        '-- Cari / Pilih Kelurahan/Desa --'
                    );
                }, 50);
            });
        </script>
    @endscript
</div>
