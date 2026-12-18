<div class="row">
    <div class="col-md-12">
        <x-adminlte-card title="Identitas Pasien (Standar SatuSehat)" theme="secondary" icon="fas fa-user-injured">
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
                            <div class="btn btn-primary" wire:click='cariNIK'>
                                <i class="fas fa-search"></i> Cari
                            </div>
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
                            <div class="btn btn-primary" wire:click='cariNomorKartu'>
                                <i class="fas fa-search"></i> Cari
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                    <x-adminlte-input wire:model="idpatient" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="idpatient" label="IdPatient">
                        <x-slot name="appendSlot">
                            <div class="btn btn-primary" wire:click="cariIdPatient()">
                                <i class="fas fa-search"></i> Cari
                            </div>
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
                    <x-adminlte-input wire:model.live.debounce.400ms="tempat_lahir" list="tempat_lahir_list" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" name="tempat_lahir"
                        label="Tempat Lahir *" />
                    <datalist id="tempat_lahir_list">
                        @foreach ($kabupatens as $code => $name)
                            <option value="{{ $name }}"></option>
                        @endforeach
                    </datalist>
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
                                <input type="checkbox" class="custom-control-input" id="is_meninggal"
                                    wire:model.live="is_meninggal">
                                <label class="custom-control-label" for="is_meninggal">Pasien Meninggal</label>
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
                    <x-adminlte-input wire:model.live.debounce.400ms="provinsi_id" list="provinsi_id_list" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" name="provinsi_id"
                        label="Provinsi" />
                    <datalist id="provinsi_id_list">
                        @foreach ($provinsis as $code => $name)
                            <option value="{{ $name }}"></option>
                        @endforeach
                    </datalist>
                    <x-adminlte-input wire:model.live.debounce.400ms="kabupaten_id" list="kabupaten_id_list" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" name="kabupaten_id"
                        label="Kabupaten" />
                    <datalist id="kabupaten_id_list">
                        @foreach ($kabupatens as $code => $name)
                            <option value="{{ $name }}"></option>
                        @endforeach
                    </datalist>
                    <x-adminlte-input wire:model.live.debounce.400ms="kecamatan_id" list="kecamatan_id_list" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" name="kecamatan_id"
                        label="Kecamatan" />
                    <datalist id="kecamatan_id_list">
                        @foreach ($kecamatans as $code => $name)
                            <option value="{{ $name }}"></option>
                        @endforeach
                    </datalist>
                    <x-adminlte-input wire:model.live.debounce.400ms="desa_id" list="desa_id_list" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" name="desa_id"
                        label="Desa" />
                    <datalist id="desa_id_list">
                        @foreach ($desas as $code => $name)
                            <option value="{{ $name }}"></option>
                        @endforeach
                    </datalist>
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
                <x-adminlte-button label="Simpan" class="btn-sm" icon="fas fa-save"
                    wire:click="store" wire:confirm="Apakah anda yakin ingin menyimpan data pasien ini?"
                    theme="success" />
                <a wire:navigate href="{{ route('pasien.index') }}">
                    <x-adminlte-button class="btn-sm" label="Kembali" theme="danger" icon="fas fa-arrow-left" />
                </a>
                <div wire:loading class="ml-2 text-muted small">Loading...</div>
            </x-slot>
        </x-adminlte-card>
    </div>
</div>
