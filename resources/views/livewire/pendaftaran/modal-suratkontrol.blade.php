<div>
    <x-adminlte-card theme="primary" title="Surat Kontrol Pasien">
        <div class="row">
            <div class="col-md-3">
                <x-adminlte-input wire:model="nomorkartu" name="nomorkartu" igroup-size="sm">
                    <x-slot name="prependSlot">
                        <x-adminlte-button theme="secondary" icon="fas fa-user-injured" />
                    </x-slot>
                </x-adminlte-input>
            </div>
            <div class="col-md-3">
                <x-adminlte-select wire:model="formatfilter" igroup-size="sm" name="formatfilter">
                    <x-slot name="prependSlot">
                        <x-adminlte-button theme="secondary" icon="fas fa-calendar-alt" />
                    </x-slot>
                    <option value=null disabled>Pilih Format Filter</option>
                    <option value="2">Tanggal Rencana Kontrol</option>
                    <option value="1">Tanggal Entri</option>
                </x-adminlte-select>
            </div>
            <div class="col-md-3">
                <x-adminlte-input wire:model="tanggal" type="month" name="tanggal" igroup-size="sm">
                    <x-slot name="prependSlot">
                        <x-adminlte-button theme="secondary" icon="fas fa-calendar-alt" />
                    </x-slot>
                    <x-slot name="appendSlot">
                        <x-adminlte-button wire:click='cariDataSuratKontrol' theme="primary" label="Cari" />
                    </x-slot>
                </x-adminlte-input>
            </div>
            <div class="col-md-3">
                <x-adminlte-button theme="success" icon="fas fa-plus" class="btn-sm mb-1" label="Surat Kontrol"
                    wire:click="buatSuratKontrol" />
                <x-adminlte-button theme="success" icon="fas fa-plus" class="btn-sm mb-1" label="SPRI"
                    wire:click="buatSPRI" />
                <x-adminlte-button theme="secondary" icon="fas fa-ban" class="btn-sm mb-1" label="Tidak Kontrol"
                    wire:click="bukaFormTidakKontrol" />
            </div>
        </div>
        @if ($kunjungan)
            <div class="mt-2 mb-2">
                @if ($suratKontrolLokal && $suratKontrolLokal->isDibuat())
                    <div class="alert alert-success py-2 px-3 mb-0 d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <i class="fas fa-check-circle mr-1"></i>
                            <strong>Sudah Dibuatkan Surat Kontrol:</strong>
                            {{ $suratKontrolLokal->noSuratKontrol }}
                            @if ($suratKontrolLokal->tglRencanaKontrol)
                                | Tgl Kontrol: <strong>{{ $suratKontrolLokal->tglRencanaKontrol->format('d/m/Y') }}</strong>
                            @endif
                            @if ($suratKontrolLokal->namaPoliTujuan)
                                | Poli: {{ $suratKontrolLokal->namaPoliTujuan }}
                            @endif
                            @if ($suratKontrolLokal->namaDokter)
                                | Dokter: {{ $suratKontrolLokal->namaDokter }}
                            @endif
                        </div>
                        <div class="mt-1 mt-md-0">
                            <a target="_blank"
                                href="{{ route('vclaim.suratkontrol_print') }}?noSuratKontrol={{ $suratKontrolLokal->noSuratKontrol }}">
                                <x-adminlte-button theme="light" class="btn-xs" icon="fas fa-print" label="Print" />
                            </a>
                            <x-adminlte-button theme="warning" class="btn-xs"
                                wire:click="editSurat('{{ $suratKontrolLokal->noSuratKontrol }}','{{ $suratKontrolLokal->noSepAsalKontrol }}')"
                                icon="fas fa-edit" label="Edit" />
                            <x-adminlte-button theme="danger" class="btn-xs"
                                wire:click="hapusSurat('{{ $suratKontrolLokal->noSuratKontrol }}')"
                                wire:confirm="Apakah anda yakin ingin menghapus surat kontrol ini?"
                                icon="fas fa-trash" label="Hapus" />
                        </div>
                    </div>
                @elseif ($suratKontrolLokal && $suratKontrolLokal->isTidakKontrol())
                    <div class="alert alert-info py-2 px-3 mb-0 d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <i class="fas fa-info-circle mr-1"></i>
                            <strong>Status: Tidak Kontrol</strong>
                            &mdash; Alasan: <strong>{{ $suratKontrolLokal->alasan_tidak_kontrol }}</strong>
                            @if ($suratKontrolLokal->catatan && $suratKontrolLokal->catatan !== $suratKontrolLokal->alasan_tidak_kontrol)
                                <span class="ml-1">({{ $suratKontrolLokal->catatan }})</span>
                            @endif
                            <small class="ml-2">
                                (Oleh: {{ $suratKontrolLokal->user ?? '-' }},
                                {{ $suratKontrolLokal->updated_at?->format('d/m/Y H:i') }})
                            </small>
                        </div>
                        <div class="mt-1 mt-md-0">
                            <x-adminlte-button theme="warning" class="btn-xs" icon="fas fa-edit" label="Ubah Alasan"
                                wire:click="bukaFormTidakKontrol" />
                            <x-adminlte-button theme="danger" class="btn-xs" icon="fas fa-trash" label="Hapus"
                                wire:click="hapusStatusTidakKontrol"
                                wire:confirm="Apakah anda yakin ingin menghapus status Tidak Kontrol?" />
                        </div>
                    </div>
                @else
                    <div class="alert alert-warning py-2 px-3 mb-0">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        <strong>Belum ada status surat kontrol</strong> untuk kunjungan ini. Silakan buat Surat Kontrol atau tandai Tidak Kontrol.
                    </div>
                @endif
            </div>
        @endif
        @if ($suratkontrols)
            <table class="table table-sm table-responsive table-bordered text-nowrap">
                <thead>
                    <tr>
                        <th>No Surat</th>
                        <th>Tgl Kontrol</th>
                        <th>Tgl Terbit</th>
                        <th>Action</th>
                        <th>Pelayanan</th>
                        <th>Jns Surat</th>
                        <th>Poli Asal</th>
                        <th>Poli Tujuan</th>
                        <th>Dokter</th>
                        <th>Terbit SEP</th>
                        <th>No SEP Asal</th>
                        <th>Tgl SEP Asal</th>
                        <th>No Kartu</th>
                        <th>Nama</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($suratkontrols as $item)
                        <tr>
                            <td>{{ $item->noSuratKontrol }}</td>
                            <td>{{ $item->tglRencanaKontrol }}</td>
                            <td>{{ $item->tglTerbitKontrol }}</td>
                            <td>

                                @if ($item->namaJnsKontrol == 'SPRI')
                                    <a target="_blank"
                                        href="{{ route('vclaim.spri_print') }}?noSuratKontrol={{ $item->noSuratKontrol }}&noKartu={{ $nomorkartu }}">
                                        <x-adminlte-button theme="success" class="btn-xs" icon="fas fa-print" />
                                    </a>
                                    <x-adminlte-button theme="warning" class="btn-xs"
                                        wire:click="editSPRI('{{ $item->noSuratKontrol }}')" icon="fas fa-edit" />
                                @else
                                    @if ($kunjungan)
                                        @if ($suratKontrolLokal && $suratKontrolLokal->isDibuat() && $suratKontrolLokal->noSuratKontrol === $item->noSuratKontrol)
                                            <span class="badge badge-success">Terhubung</span>
                                        @else
                                            <x-adminlte-button theme="primary" class="btn-xs"
                                                wire:click="hubungkanSuratKontrol('{{ $item->noSuratKontrol }}')"
                                                wire:confirm="Hubungkan surat kontrol {{ $item->noSuratKontrol }} dengan kunjungan ini?"
                                                wire:loading.attr="disabled"
                                                icon="fas fa-link" label="Hubungkan" />
                                        @endif
                                    @endif
                                    <a target="_blank"
                                        href="{{ route('vclaim.suratkontrol_print') }}?noSuratKontrol={{ $item->noSuratKontrol }}">
                                        <x-adminlte-button theme="success" class="btn-xs" icon="fas fa-print" />
                                    </a>
                                    <x-adminlte-button theme="warning" class="btn-xs"
                                        wire:click="editSurat('{{ $item->noSuratKontrol }}','{{ $item->noSepAsalKontrol }}')"
                                        icon="fas fa-edit" />
                                @endif
                                <x-adminlte-button theme="danger" class="btn-xs"
                                    wire:click="hapusSurat('{{ $item->noSuratKontrol }}')"
                                    wire:confirm='Apakah anda yakin ingin menghapus surat teresebut ?'
                                    icon="fas fa-trash" />
                            </td>
                            <td>{{ $item->jnsPelayanan }}</td>
                            <td>{{ $item->namaJnsKontrol }}</td>
                            <td>{{ $item->namaPoliAsal }}</td>
                            <td>{{ $item->namaPoliTujuan }}</td>
                            <td>{{ $item->namaDokter }} {{ $item->kodeDokter }}</td>
                            <td>{{ $item->terbitSEP }}</td>
                            <td>{{ $item->noSepAsalKontrol }}</td>
                            <td>{{ $item->tglSEP }}</td>
                            <td>{{ $item->noKartu }}</td>
                            <td>{{ $item->nama }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        <x-slot name="footerSlot">

            <div wire:loading>
                <div class="spinner-border spinner-border-sm text-primary" role="status">
                </div>
                Loading ...
            </div>
            @if (flash()->message)
                <div class="text-{{ flash()->class }}" wire:loading.remove>
                    Loading Result : {{ flash()->message }}
                </div>
            @endif
        </x-slot>
    </x-adminlte-card>
    @if ($formSuratKontrol)
        <x-modal size="xl" title="Surat Kontrol" icon="fas fa-user-injured" theme="dark">
            <div class="row">
                <div class="col-md-6">
                    @if ($noSuratKontrol)
                        <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                            igroup-size="sm" wire:model='noSuratKontrol' name="noSuratKontrol" label="noSuratKontrol"
                            readonly />
                    @endif
                    <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                        igroup-size="sm" wire:model='nomorkartu' name="nomorkartu" label="Nomor Kartu" />
                    <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                        igroup-size="sm" wire:model='nohp' name="nohp" label="No HP" />
                    <x-adminlte-select fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                        igroup-size="sm" name="noSEP" wire:model='noSEP' wire:click='cariSEP' label="No SEP">
                        <option value=null>Pilih No SEP</option>
                        @foreach ($seps as $key => $item)
                            <option value="{{ $item['noSep'] }}">{{ $item['noSep'] }}
                                {{ $item['tglSep'] }} {{ $item['poli'] }} {{ $item['ppkPelayanan'] }}</option>
                        @endforeach
                        <x-slot name="appendSlot">
                            <div class="btn btn-primary" wire:click='cariSEP'>
                                <i class="fas fa-search"></i> Cari
                            </div>
                        </x-slot>
                    </x-adminlte-select>
                    <x-adminlte-input wire:model='tglRencanaKontrol' name="tglRencanaKontrol" type='date'
                        label="Tgl Rencana Kontrol" fgroup-class="row" label-class="text-left col-3"
                        igroup-class="col-9" igroup-size="sm" />
                    <x-adminlte-select fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                        igroup-size="sm" name="poliKontrol" wire:model='poliKontrol' wire:click='cariPoli'
                        label="Poli Kontrol">
                        <option value=null>Pilih Poli Kontrol</option>
                        @foreach ($polis as $key => $item)
                            <option value="{{ $item['kodePoli'] }}">{{ $item['namaPoli'] }}
                                ({{ $item['persentase'] }} %)
                            </option>
                        @endforeach
                        <x-slot name="appendSlot">
                            <div class="btn btn-primary" wire:click='cariPoli'>
                                <i class="fas fa-search"></i> Cari
                            </div>
                        </x-slot>
                    </x-adminlte-select>
                    <x-adminlte-select fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                        igroup-size="sm" name="kodeDokter" wire:model='kodeDokter' wire:click='cariDokter'
                        label="Dokter">
                        <option value=null>Pilih Poli Kontrol</option>
                        @foreach ($dokters as $key => $item)
                            <option value="{{ $item['kodeDokter'] }}|{{ $item['jadwalPraktek'] }}">
                                {{ $item['namaDokter'] }}
                                ({{ $item['jadwalPraktek'] }})
                            </option>
                        @endforeach
                        <x-slot name="appendSlot">
                            <div class="btn btn-primary" wire:click='cariDokter'>
                                <i class="fas fa-search"></i> Cari
                            </div>
                        </x-slot>
                    </x-adminlte-select>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" wire:model='daftarantrian'
                                id="daftarantrian" value="1">
                            <label for="daftarantrian" class="custom-control-label">Daftarkan Antrian MJKN</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" wire:model.live='kategoriprb'
                                id="kategoriprb" value="1">
                            <label for="kategoriprb" class="custom-control-label">Pasien Kategori PRB</label>
                        </div>
                    </div>
                    @if ($kategoriprb)
                        <x-adminlte-select fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                            igroup-size="sm" name="kdStatusPRB" wire:model.live='kdStatusPRB'
                            wire:click='cariDokter' label="Kategori PRB">
                            <option value=null disabled>Pilih Kategori PRB</option>
                            <option value="01">Diabetes Melitus</option>
                            <option value="02">Hipertensi</option>
                            <option value="03">Asma</option>
                            <option value="04">Penyakit Jantung</option>
                            <option value="05">PPOK</option>
                            <option value="06">Skizofrenia</option>
                            <option value="07">Stroke</option>
                            <option value="08">Epilepsi</option>
                            <option value="09">SLE</option>
                        </x-adminlte-select>
                        @if ($kdStatusPRB == '01')
                            <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                                igroup-size="sm" type="number" step="0.1" min="0.1" max="15"
                                wire:model='HBA1C' name="HBA1C" label="HBA1C" />
                        @endif

                        @if ($kdStatusPRB == '01' || $kdStatusPRB == '07')
                            <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                                igroup-size="sm" type="number" step="1" min="10" max="500"
                                wire:model='GDP' name="GDP" label="GDP" />
                        @endif

                        @if ($kdStatusPRB == '01')
                            <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                                igroup-size="sm" type="number" step="1" min="10" max="500"
                                wire:model='GD2JPP' name="GD2JPP" label="GD2JPP" />
                        @endif

                        @if ($kdStatusPRB == '01' || $kdStatusPRB == '02')
                            <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                                igroup-size="sm" type="number" step="1" min="5" max="150"
                                wire:model='eGFR' name="eGFR" label="eGFR" />
                        @endif

                        @if ($kdStatusPRB == '01' || $kdStatusPRB == '07')
                            <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-4"
                                igroup-size="sm" type="number" step="1" min="20" max="200"
                                wire:model='TD_Sistolik' name="TD_Sistolik" label="TD Sistolik" />
                            <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-5"
                                igroup-size="sm" type="number" step="1" min="20" max="200"
                                wire:model='TD_Diastolik' name="TD_Diastolik" label="TD Diastolik" />
                            <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                                igroup-size="sm" type="number" step="1" min="20" max="500"
                                wire:model='LDL' name="LDL" label="LDL" />
                        @endif

                        @if ($kdStatusPRB == '02' || $kdStatusPRB == '04')
                            <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                                igroup-size="sm" type="number" step="1" min="20" max="200"
                                wire:model='Rata_TD_Sistolik' name="Rata_TD_Sistolik" label="Rata TD Sistolik" />
                            <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                                igroup-size="sm" type="number" step="1" min="20" max="200"
                                wire:model='Rata_TD_Diastolik' name="Rata_TD_Diastolik" label="Rata TD Diastolik" />
                        @endif

                        @if ($kdStatusPRB == '02')
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" wire:model='JantungKoroner'
                                        id="JantungKoroner" value="1">
                                    <label for="JantungKoroner" class="custom-control-label">Jantung Koroner</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" wire:model='Stroke'
                                        id="Stroke" value="1">
                                    <label for="Stroke" class="custom-control-label">Stroke</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" wire:model='VaskularPerifer'
                                        id="VaskularPerifer" value="1">
                                    <label for="VaskularPerifer" class="custom-control-label">Vaskular Perifer</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" wire:model='AtrialFibrilasi'
                                        id="AtrialFibrilasi" value="1">
                                    <label for="AtrialFibrilasi" class="custom-control-label">Atrial Fibrilasi</label>
                                </div>
                            </div>
                        @endif

                        @if ($kdStatusPRB == '02' || $kdStatusPRB == '04')
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" wire:model='Aritmia'
                                        id="Aritmia" value="1">
                                    <label for="Aritmia" class="custom-control-label">Aritmia</label>
                                </div>
                            </div>
                        @endif

                        @if ($kdStatusPRB == '04')
                            <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                                igroup-size="sm" type="number" step="1" min="20" max="200"
                                wire:model='NadiIstirahat' name="NadiIstirahat" label="Nadi Istirahat" />
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" wire:model='SesakNapas3Bulan'
                                        id="SesakNapas3Bulan" value="1">
                                    <label for="SesakNapas3Bulan" class="custom-control-label">Sesak Napas 3
                                        Bulan</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" wire:model='NyeriDada3Bulan'
                                        id="NyeriDada3Bulan" value="1">
                                    <label for="NyeriDada3Bulan" class="custom-control-label">Nyeri Dada 3
                                        Bulan</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox"
                                        wire:model='SesakNapasAktivitas' id="SesakNapasAktivitas" value="1">
                                    <label for="SesakNapasAktivitas" class="custom-control-label">Sesak Napas
                                        Aktivitas</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox"
                                        wire:model='NyeriDadaAktivitas' id="NyeriDadaAktivitas" value="1">
                                    <label for="NyeriDadaAktivitas" class="custom-control-label">Nyeri Dada
                                        Aktivitas</label>
                                </div>
                            </div>
                        @endif

                        @if ($kdStatusPRB == '03')
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" wire:model='Terkontrol'
                                        id="Terkontrol" value="1">
                                    <label for="Terkontrol" class="custom-control-label">Terkontrol</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" wire:model='Gejala2xMinggu'
                                        id="Gejala2xMinggu" value="1">
                                    <label for="Gejala2xMinggu" class="custom-control-label">Gejala 2x Minggu</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" wire:model='BangunMalam'
                                        id="BangunMalam" value="1">
                                    <label for="BangunMalam" class="custom-control-label">Bangun Malam</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox"
                                        wire:model='KeterbatasanFisik' id="KeterbatasanFisik" value="1">
                                    <label for="KeterbatasanFisik" class="custom-control-label">Keterbatasan
                                        Fisik</label>
                                </div>
                            </div>
                            <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                                igroup-size="sm" type="number" step="1" min="0" max="100"
                                wire:model='FungsiParu' name="FungsiParu" label="Fungsi Paru" />
                        @endif

                        @if ($kdStatusPRB == '05')
                            <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                                igroup-size="sm" type="number" step="1" min="0" max="40"
                                wire:model='SkorMMRC' name="SkorMMRC" label="Skor MMRC" />
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox"
                                        wire:model='Eksaserbasi1Tahun' id="Eksaserbasi1Tahun" value="1">
                                    <label for="Eksaserbasi1Tahun" class="custom-control-label">Eksaserbasi 1
                                        Tahun</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" wire:model='MampuAktivitas'
                                        id="MampuAktivitas" value="1">
                                    <label for="MampuAktivitas" class="custom-control-label">Mampu Aktivitas</label>
                                </div>
                            </div>
                        @endif

                        @if ($kdStatusPRB == '08')
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" wire:model='Epileptik6Bulan'
                                        id="Epileptik6Bulan" value="1">
                                    <label for="Epileptik6Bulan" class="custom-control-label">Epileptik 6
                                        Bulan</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" wire:model='EfekSampingOAB'
                                        id="EfekSampingOAB" value="1">
                                    <label for="EfekSampingOAB" class="custom-control-label">Efek Samping OAB</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" wire:model='HamilMenyusui'
                                        id="HamilMenyusui" value="1">
                                    <label for="HamilMenyusui" class="custom-control-label">Hamil / Menyusui</label>
                                </div>
                            </div>
                        @endif

                        @if ($kdStatusPRB == '06')
                            <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                                igroup-size="sm" type="number" step="1" min="0" max="100"
                                wire:model='Remisi' name="Remisi" label="Remisi" />
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" wire:model='TerapiRumatan'
                                        id="TerapiRumatan" value="1">
                                    <label for="TerapiRumatan" class="custom-control-label">Terapi Rutin /
                                        Terumatan</label>
                                </div>
                            </div>
                            <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                                igroup-size="sm" type="number" step="1" min="1" max="100"
                                wire:model='Usia' name="Usia" label="Usia" />
                        @endif

                        @if ($kdStatusPRB == '07')
                            <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                                igroup-size="sm" type="number" step="0.1" min="0.1" max="20"
                                wire:model='AsamUrat' name="AsamUrat" label="Asam Urat" />
                        @endif

                        @if ($kdStatusPRB == '09')
                            <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                                igroup-size="sm" type="number" step="1" min="0" max="100"
                                wire:model='RemisiSLE' name="RemisiSLE" label="Remisi SLE" />
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" wire:model='Hamil'
                                        id="Hamil" value="1">
                                    <label for="Hamil" class="custom-control-label">Hamil</label>
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
            <x-slot name="footerSlot">
                <x-adminlte-button theme="success" icon="fas fa-save" class="btn-sm" label="Simpan"
                    wire:click="insertSuratKontrol" wire:confirm='Apakah anda yakin ingin membuat surat kontrol ?' />
                <x-adminlte-button theme="danger" icon="fas fa-times" class="btn-sm" label="Tutup"
                    wire:click="buatSuratKontrol" />
            </x-slot>
        </x-modal>
    @endif
    @if ($formSpri)
        <x-modal size="xl" title="SPRI (Surat Perintah Rawat Inap)" icon="fas fa-user-injured" theme="dark">
            <div class="row">
                <div class="col-md-6">
                    @if ($noSPRI)
                        <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                            igroup-size="sm" wire:model='noSPRI' name="noSPRI" label="noSPRI" readonly />
                    @endif
                    <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                        igroup-size="sm" wire:model='nomorkartu' name="nomorkartu" label="Nomor Kartu" />
                    <x-adminlte-input fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                        igroup-size="sm" wire:model='nohp' name="nohp" label="No HP" />
                    <x-adminlte-select fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                        igroup-size="sm" name="kodeDokter" wire:model='kodeDokter' label="Dokter">
                        <option value=null>Pilih Dokter DPJP</option>
                        @foreach ($dokterss as $key => $nama)
                            <option value="{{ $key }}">{{ $nama }}</option>
                        @endforeach
                    </x-adminlte-select>
                    <x-adminlte-select fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                        igroup-size="sm" name="poliKontrol" wire:model='poliKontrol' label="Poliklinik">
                        <option value=null>Pilih Poliklinik</option>
                        @foreach ($units as $key => $nama)
                            <option value="{{ $key }}">{{ $nama }}</option>
                        @endforeach
                    </x-adminlte-select>
                    <x-adminlte-input wire:model='tglRencanaKontrol' name="tglRencanaKontrol" type='date'
                        label="Tgl Rawat Inap" fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                        igroup-size="sm" />
                </div>
            </div>
            <x-slot name="footerSlot">
                <x-adminlte-button theme="success" icon="fas fa-save" class="btn-sm" label="Simpan"
                    wire:click="insertSPRI" wire:confirm='Apakah anda yakin ingin membuat SPRI ?' />
                <x-adminlte-button theme="danger" icon="fas fa-times" class="btn-sm" label="Tutup"
                    wire:click="buatSPRI" />
            </x-slot>
        </x-modal>
    @endif
    @if ($formTidakKontrol)
        <x-modal size="lg" title="Tandai Pasien Tidak Kontrol" icon="fas fa-ban" theme="secondary">
            <div class="row">
                <div class="col-md-12">
                    <x-adminlte-select fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                        igroup-size="sm" name="alasanTidakKontrol" wire:model.live="alasanTidakKontrol"
                        label="Alasan Tidak Kontrol">
                        <option value="">-- Pilih Alasan --</option>
                        @foreach ($alasanOptions as $option)
                            <option value="{{ $option }}">{{ $option }}</option>
                        @endforeach
                    </x-adminlte-select>
                    <x-adminlte-textarea fgroup-class="row" label-class="text-left col-3" igroup-class="col-9"
                        igroup-size="sm" name="keteranganTidakKontrol" wire:model="keteranganTidakKontrol"
                        label="Keterangan" rows="3"
                        placeholder="Tuliskan keterangan tambahan (wajib diisi jika memilih Lainnya)..." />
                </div>
            </div>
            <x-slot name="footerSlot">
                <x-adminlte-button theme="success" icon="fas fa-save" class="btn-sm" label="Simpan"
                    wire:click="simpanTidakKontrol" wire:loading.attr="disabled"
                    wire:target="simpanTidakKontrol" />
                <x-adminlte-button theme="danger" icon="fas fa-times" class="btn-sm" label="Tutup"
                    wire:click="bukaFormTidakKontrol" />
            </x-slot>
        </x-modal>
    @endif

</div>
