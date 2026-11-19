<div class="flex-grow-1 d-flex flex-column">
    <x-anjungan-header />

    <div class="row flex-grow-1">
        <div class="col-lg-7 mb-3 mb-lg-0">
            <div class="kiosk-panel">
                <div class="kiosk-panel-header">
                    <span><i class="fas fa-id-card-alt mr-2"></i>Formulir Antrian Mandiri</span>
                    <span class="badge badge-light text-success px-2 py-1" style="font-size: 0.78rem;">BPJS / RUJUKAN</span>
                </div>
                <div class="kiosk-panel-body">
                    @if (flash()->message)
                        <x-adminlte-alert theme="{{ flash()->class }}" title="{{ flash()->class }}">
                            {{ flash()->message }}
                        </x-adminlte-alert>
                    @endif

                    <div class="form-group mb-3">
                        <label class="font-weight-bold d-block mb-2">Pilih Identitas Pencarian:</label>
                        <div class="d-flex flex-wrap" style="gap: 16px;">
                            <div class="custom-control custom-radio">
                                <input class="custom-control-input" type="radio" wire:model.live='inputidentitas'
                                    value="nik" id="customRadio1" name="customRadio">
                                <label for="customRadio1" class="custom-control-label font-weight-bold">NIK Pasien</label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input class="custom-control-input" type="radio" wire:model.live='inputidentitas'
                                    value="nomorkartu" id="customRadio2" name="customRadio">
                                <label for="customRadio2" class="custom-control-label font-weight-bold">Nomor Kartu BPJS</label>
                            </div>
                        </div>
                    </div>

                    @if ($inputidentitas == 'nik')
                        <x-adminlte-input wire:model='nik' name="nik" placeholder="Masukkan NIK Pasien (16 digit)" igroup-size="lg">
                            <x-slot name="appendSlot">
                                <x-adminlte-button wire:click='cariPasien' theme="primary" label="Cari Pasien" icon="fas fa-search" />
                            </x-slot>
                            <x-slot name="prependSlot">
                                <div class="input-group-text text-primary">
                                    <i class="fas fa-id-card"></i>
                                </div>
                            </x-slot>
                        </x-adminlte-input>
                    @else
                        <x-adminlte-input wire:model='nomorkartu' name="nomorkartu" placeholder="Masukkan Nomor Kartu BPJS (13 digit)"
                            igroup-size="lg">
                            <x-slot name="appendSlot">
                                <x-adminlte-button wire:click='cariPasien' theme="primary" label="Cari Pasien" icon="fas fa-search" />
                            </x-slot>
                            <x-slot name="prependSlot">
                                <div class="input-group-text text-success">
                                    <i class="fas fa-notes-medical"></i>
                                </div>
                            </x-slot>
                        </x-adminlte-input>
                    @endif

                    @if ($keyInput)
                        <div class="d-flex flex-wrap mb-3" style="gap: 8px;" role="group" aria-label="Keypad Angka">
                            @for ($i = 0; $i <= 9; $i++)
                                <button type="button" class="btn btn-outline-primary kiosk-keypad-btn"
                                    wire:click="addDigit('{{ $i }}')">{{ $i }}</button>
                            @endfor
                            <button type="button" class="btn btn-danger kiosk-keypad-btn px-3" wire:click="deleteDigit()">
                                <i class="fas fa-backspace mr-1"></i> Hapus
                            </button>
                        </div>
                    @endif

                    @if (count($rujukans) || count($suratkontrols) || count($rujukanrs))
                        @if (!$nomorreferensi)
                            @foreach ($rujukans as $item)
                                <a href="#"
                                    wire:click="pilihSurat('{{ $item->noKunjungan }}', '1', '{{ $item->poliRujukan->kode }}')">
                                    <x-adminlte-card class="mb-2 withLoad border-warning" body-class="bg-warning">
                                        <h5 class="font-weight-bold mb-1">SURAT RUJUKAN Klinik {{ $item->poliRujukan->nama }}</h5>
                                        <div>Asal Rujukan: {{ $item->provPerujuk->nama }}</div>
                                        <div>Nomor Rujukan: <strong>{{ $item->noKunjungan }}</strong> &bull; Tgl: {{ $item->tglKunjungan }}</div>
                                    </x-adminlte-card>
                                </a>
                            @endforeach
                            @foreach ($rujukanrs as $item)
                                <a href="#"
                                    wire:click="pilihSurat('{{ $item->noKunjungan }}', '4', '{{ $item->poliRujukan->kode }}')">
                                    <x-adminlte-card class="mb-2 withLoad border-warning" body-class="bg-warning">
                                        <h5 class="font-weight-bold mb-1">SURAT RUJUKAN POLIKLINIK {{ $item->poliRujukan->nama }}</h5>
                                        <div>Asal Rujukan: {{ $item->provPerujuk->nama }}</div>
                                        <div>Nomor Rujukan: <strong>{{ $item->noKunjungan }}</strong> &bull; Tgl: {{ $item->tglKunjungan }}</div>
                                    </x-adminlte-card>
                                </a>
                            @endforeach
                            @foreach ($suratkontrols as $item)
                                <a href="#"
                                    wire:click="pilihSurat('{{ $item->noSuratKontrol }}', '3','{{ $item->poliTujuan }}')">
                                    <x-adminlte-card class="mb-2 withLoad border-warning" body-class="bg-warning">
                                        <h5 class="font-weight-bold mb-1">SURAT KONTROL POLIKLINIK {{ $item->namaPoliTujuan }}</h5>
                                        <div>Tgl Kontrol: {{ $item->tglRencanaKontrol }} &bull; Nomor: <strong>{{ $item->noSuratKontrol }}</strong></div>
                                        <div>Status: {{ $item->terbitSEP }} Dipakai</div>
                                    </x-adminlte-card>
                                </a>
                            @endforeach
                        @endif

                        <x-adminlte-input wire:model='nomorreferensi' name="nomorreferensi"
                            placeholder="Nomor Rujukan / Surat Kontrol" igroup-size="lg" readonly>
                            <x-slot name="prependSlot">
                                <div class="input-group-text text-primary">
                                    <i class="fas fa-file-medical"></i>
                                </div>
                            </x-slot>
                        </x-adminlte-input>

                        <x-adminlte-select wire:model.live='kodepoli' name="kodepoli" igroup-size="lg">
                            <x-slot name="prependSlot" readonly>
                                <div class="input-group-text text-success">
                                    <i class="fas fa-clinic-medical"></i>
                                </div>
                            </x-slot>
                            <option selected value="">-- Pilih Poliklinik --</option>
                            @foreach ($polikliniks as $item)
                                <option value="{{ $item->kodesubspesialis }}">{{ $item->namasubspesialis }}</option>
                            @endforeach
                        </x-adminlte-select>

                        <x-adminlte-select wire:model.live='jadwaldokter' name="jadwaldokter" igroup-size="lg">
                            <x-slot name="prependSlot">
                                <div class="input-group-text text-primary">
                                    <i class="fas fa-user-md"></i>
                                </div>
                            </x-slot>
                            <option selected value="">-- Pilih Jadwal Dokter --</option>
                            @foreach ($jadwals as $item)
                                <option value="{{ $item->id }}">{{ $item->jampraktek }} - {{ $item->namadokter }}</option>
                            @endforeach
                        </x-adminlte-select>
                    @else
                        @if (!$nik || !$nomorkartu)
                            <x-adminlte-alert theme="info" title="Petunjuk Pengisian">
                                Silakan masukkan NIK atau Nomor Kartu BPJS terlebih dahulu, lalu tekan <strong>Cari Pasien</strong>.
                            </x-adminlte-alert>
                        @else
                            <x-adminlte-alert theme="danger" title="Rujukan Tidak Ditemukan">
                                Pasien tidak memiliki Rujukan atau Surat Kontrol aktif. Silakan hubungi Duta MJKN atau petugas pendaftaran untuk bantuan pengecekan.
                            </x-adminlte-alert>
                        @endif
                    @endif
                </div>
                <div class="kiosk-panel-footer">
                    <div class="d-flex flex-wrap" style="gap: 10px;">
                        <a wire:navigate href="{{ route('anjunganantrian.index') }}" class="btn btn-danger kiosk-util-btn">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                        @if ($jadwaldokter)
                            <button type="button" wire:click='daftar' class="btn btn-success kiosk-util-btn">
                                <i class="fas fa-user-plus mr-1"></i> Daftar Antrian
                            </button>
                        @endif
                    </div>
                    <div wire:loading class="text-primary font-weight-bold">
                        <i class="fas fa-spinner fa-spin mr-1"></i> Memproses data...
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <x-anjungan-info />
        </div>
    </div>
</div>
