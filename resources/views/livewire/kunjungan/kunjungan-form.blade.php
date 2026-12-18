<div class="row">
    <x-loading-overlay />
    <x-flash-message />
    <div class="col-md-12">
        <x-adminlte-card title="{{ $id ? 'Edit Data Kunjungan Pasien' : 'Tambah Data Kunjungan Pasien' }}"
            theme="secondary" icon="fas fa-address-book">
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
                {{-- Kolom 1: Identitas Pasien --}}
                <div class="col-md-4">
                    <h6 class="text-primary font-weight-bold border-bottom pb-1 mb-2">Identitas Pasien</h6>
                    <x-adminlte-input wire:model="norm" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="norm" label="No RM *"
                        placeholder="Ketik No RM / Nama / NIK">
                        <x-slot name="appendSlot">
                            <button type="button" class="btn btn-primary btn-sm" wire:click="cariPasien"
                                wire:loading.attr="disabled" wire:target="cariPasien">
                                <span wire:loading.remove wire:target="cariPasien">
                                    <i class="fas fa-search"></i> Cari
                                </span>
                                <span wire:loading wire:target="cariPasien">
                                    <i class="fas fa-spinner fa-spin"></i>
                                </span>
                            </button>
                        </x-slot>
                    </x-adminlte-input>

                    @if (!empty($searchPasienResults))
                        <div class="list-group mb-2 shadow-sm" style="max-height: 200px; overflow-y: auto;">
                            @foreach ($searchPasienResults as $p)
                                <button type="button" wire:click="pilihPasien({{ $p['id'] }})"
                                    class="list-group-item list-group-item-action py-1 px-2 small">
                                    <strong>{{ $p['norm'] }}</strong> - {{ $p['nama'] }}
                                    <br>
                                    <span class="text-muted">NIK: {{ $p['nik'] ?: '-' }} | Kartu: {{ $p['nomorkartu'] ?: '-' }}</span>
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <x-adminlte-input wire:model="nama" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="nama" label="Nama *" />
                    <x-adminlte-input wire:model="nomorkartu" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="nomorkartu" label="No Kartu *" />
                    <x-adminlte-input wire:model="tgl_lahir" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="tgl_lahir" label="Tgl Lahir *" type="date" />
                    <x-adminlte-select wire:model="gender" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="gender" label="Sex *">
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </x-adminlte-select>
                    <x-adminlte-input wire:model="kelas" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="kelas" label="Kelas *" />
                    <x-adminlte-input wire:model="penjamin" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="penjamin" label="Penjamin *" />
                </div>

                {{-- Kolom 2: Data Kunjungan & Pelayanan --}}
                <div class="col-md-4">
                    <h6 class="text-primary font-weight-bold border-bottom pb-1 mb-2">Kunjungan & Pelayanan</h6>
                    <x-adminlte-input wire:model="kode" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="kode" label="Kode"
                        placeholder="Otomatis jika kosong" />
                    <x-adminlte-input wire:model="counter" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="counter" label="Counter *" type="number"
                        min="1" />
                    <x-adminlte-input wire:model="tgl_masuk" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="tgl_masuk" label="Tgl Masuk *"
                        type="datetime-local" />
                    <x-adminlte-input wire:model="tgl_pulang" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="tgl_pulang" label="Tgl Pulang"
                        type="datetime-local" />
                    <x-adminlte-select wire:model="jeniskunjungan" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="jeniskunjungan" label="Jns Kunjungan *">
                        <option value="">Pilih Jenis Kunjungan</option>
                        <option value="1">Rujukan FKTP</option>
                        <option value="2">Umum</option>
                        <option value="3">Kontrol</option>
                        <option value="4">Rujukan Antar RS</option>
                        <option value="5">IGD</option>
                        <option value="6">Rawat Inap</option>
                    </x-adminlte-select>
                    <x-adminlte-select wire:model="cara_masuk" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="cara_masuk" label="Cara Masuk *">
                        <option value="">Pilih Cara Masuk</option>
                        <option value="gp">Rujukan FKTP</option>
                        <option value="hosp-trans">Rujukan FKRTL</option>
                        <option value="mp">Rujukan Spesialis</option>
                        <option value="outp">Dari Rawat Jalan</option>
                        <option value="inp">Dari Rawat Inap</option>
                        <option value="emd">Dari Rawat Darurat</option>
                        <option value="born">Lahir di RS</option>
                        <option value="nursing">Rujukan Panti Jompo</option>
                        <option value="psych">Rujukan dari RS Jiwa</option>
                        <option value="rehab">Rujukan Fasilitas Rehab</option>
                        <option value="other">Lain-lain</option>
                    </x-adminlte-select>
                    <x-adminlte-select wire:model="jaminan" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="jaminan" label="Jaminan *">
                        <option value="">Pilih Jaminan</option>
                        @foreach ($jaminans as $kodeJaminan => $namaJaminan)
                            <option value="{{ $kodeJaminan }}">{{ $namaJaminan }}</option>
                        @endforeach
                    </x-adminlte-select>
                    <x-adminlte-select wire:model="unit" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="unit" label="Unit *">
                        <option value="">Pilih Unit</option>
                        @foreach ($units as $kodeUnit => $namaUnit)
                            <option value="{{ $kodeUnit }}">{{ $namaUnit }}</option>
                        @endforeach
                    </x-adminlte-select>
                    <x-adminlte-select wire:model="dokter" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="dokter" label="Dokter *">
                        <option value="">Pilih Dokter</option>
                        @foreach ($dokters as $kodeDokter => $namaDokter)
                            <option value="{{ $kodeDokter }}">{{ $namaDokter }}</option>
                        @endforeach
                    </x-adminlte-select>
                </div>

                {{-- Kolom 3: BPJS, Diagnosa & Status --}}
                <div class="col-md-4">
                    <h6 class="text-primary font-weight-bold border-bottom pb-1 mb-2">BPJS, Diagnosa & Status</h6>
                    <x-adminlte-input wire:model="sep" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="sep" label="No SEP" />
                    <x-adminlte-input wire:model="nomorreferensi" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="nomorreferensi" label="No Referensi" />
                    <x-adminlte-input wire:model="diagnosa_awal" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="diagnosa_awal" label="Dx Awal" />
                    <x-adminlte-input wire:model="diagnosa1" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="diagnosa1" label="Diagnosa 1" />
                    <x-adminlte-input wire:model="diagnosa2" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="diagnosa2" label="Diagnosa 2" />
                    <x-adminlte-select wire:model="status" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="status" label="Status *">
                        <option value="1">Aktif / Proses</option>
                        <option value="2">Selesai / Pulang</option>
                        <option value="99">Batal</option>
                    </x-adminlte-select>
                    <x-adminlte-input wire:model="status_pulang" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="status_pulang" label="Status Pulang" />
                    <x-adminlte-input wire:model="alasan_pulang" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="alasan_pulang" label="Alasan Pulang" />
                    <x-adminlte-input wire:model="keterangan" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="keterangan" label="Keterangan" />
                    <x-adminlte-input wire:model="catatan" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="catatan" label="Catatan" />
                </div>
            </div>

            <x-slot name="footerSlot">
                <button type="button" class="btn btn-sm btn-success" wire:click="store"
                    wire:loading.attr="disabled" wire:target="store">
                    <span wire:loading.remove wire:target="store">
                        <i class="fas fa-save mr-1"></i> {{ $id ? 'Update' : 'Simpan' }}
                    </span>
                    <span wire:loading wire:target="store">
                        <i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...
                    </span>
                </button>
                <a href="{{ route('kunjungan-pasien.index') }}" class="btn btn-sm btn-danger">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
            </x-slot>
        </x-adminlte-card>
    </div>

    @if ($kunjungan)
        <div class="col-md-12">
            @livewire('perawat.modal-layanan-tindakan', ['kunjungan' => $kunjungan, 'lazy' => true])
        </div>
    @endif
</div>
