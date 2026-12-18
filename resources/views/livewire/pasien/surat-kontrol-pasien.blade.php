<div wire:init="initLoad">
    <style>
        .select2-container--open {
            z-index: 1060 !important;
        }
    </style>
    <x-loading-overlay target="cari,tambah,tambahSpri,lihat,hapus,hapusConfirmedSurkon,simpan,simpantidakkontrol" />
    <x-modal size="xl" title="Surat Kontrol &amp; SPRI Peserta" icon="fas fa-calendar-check" theme="primary"
        closeAction="tutupForm">
        @php
            $totalSpri = collect($suratkontrols)->filter(function ($row) {
                return (string) ($row->jnsKontrol ?? '') === '1'
                    || stripos((string) ($row->namaJnsKontrol ?? ''), 'SPRI') !== false;
            })->count();
            $totalSurkon = count($suratkontrols) - $totalSpri;
        @endphp
        <div class="row align-items-center mb-2">
            <div class="col-md-3 mb-1">
                <x-adminlte-select wire:model="formatfilter" igroup-size="sm" name="formatfilter" fgroup-class="mb-0">
                    <x-slot name="prependSlot">
                        <x-adminlte-button theme="secondary" icon="fas fa-filter" />
                    </x-slot>
                    <option value="" disabled>Pilih Format Filter</option>
                    <option value="2">Tanggal Rencana Kontrol</option>
                    <option value="1">Tanggal Entri</option>
                </x-adminlte-select>
            </div>
            <div class="col-md-4 mb-1">
                <x-adminlte-input wire:model="tanggal" type="month" name="tanggal" igroup-size="sm" fgroup-class="mb-0">
                    <x-slot name="prependSlot">
                        <x-adminlte-button theme="secondary" icon="fas fa-calendar-alt" />
                    </x-slot>
                    <x-slot name="appendSlot">
                        <x-adminlte-button wire:click='cari' wire:loading.attr="disabled" wire:target="cari"
                            theme="primary" label="Cari" />
                    </x-slot>
                </x-adminlte-input>
            </div>
            <div class="col-md-5 mb-1 d-flex flex-wrap align-items-center justify-content-md-end" style="gap: 4px;">
                <x-adminlte-button wire:click='tambah' wire:loading.attr="disabled" wire:target="tambah"
                    theme="success" icon="fas fa-plus" label="Buat Surkon" class="btn-xs" />
                <x-adminlte-button wire:click='tambahSpri' wire:loading.attr="disabled" wire:target="tambahSpri"
                    theme="info" icon="fas fa-bed" label="Buat SPRI" class="btn-xs" />
                <x-adminlte-button wire:click='tidakKontrol' theme="danger" icon="fas fa-times" label="Tidak Kontrol"
                    class="btn-xs" />
                <span wire:loading wire:target="initLoad,cari,tambah,tambahSpri,lihat,hapus,simpan" class="text-muted text-sm ml-1">
                    <i class="fas fa-spinner fa-spin"></i> Memuat...
                </span>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center justify-content-between mb-2" style="gap: 6px;">
            <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
                <span class="badge badge-warning px-2 py-1">
                    <i class="fas fa-calendar-check mr-1"></i>Surat Kontrol: {{ $totalSurkon }}
                </span>
                <span class="badge px-2 py-1" style="background-color: #6f42c1; color: #fff;">
                    <i class="fas fa-bed mr-1"></i>SPRI: {{ $totalSpri }}
                </span>
            </div>
            <span class="small text-muted">
                Total Data: <strong>{{ count($suratkontrols) }}</strong>
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover table-sm mb-0 small">
                <thead class="thead-light">
                    <tr>
                        <th class="text-nowrap">No. Surat &amp; Jenis</th>
                        <th class="text-nowrap">Aksi</th>
                        <th class="text-nowrap">Status SEP</th>
                        <th class="text-nowrap">Tgl Rencana &amp; Terbit</th>
                        <th style="min-width: 190px;">Poli &amp; Dokter Tujuan</th>
                        <th style="min-width: 180px;">SEP Asal &amp; Poli Asal</th>
                        <th class="text-nowrap">Peserta</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($suratkontrols as $item)
                        @php
                            $isSpriRow = (string) ($item->jnsKontrol ?? '') === '1'
                                || stripos((string) ($item->namaJnsKontrol ?? ''), 'SPRI') !== false;
                            $terbitSep = (string) ($item->terbitSEP ?? '-');
                            $isBelumSep = strcasecmp($terbitSep, 'Belum') === 0;
                        @endphp
                        <tr wire:key="surkon-{{ $item->noSuratKontrol ?? $loop->index }}">
                            <td class="text-nowrap">
                                <div class="font-weight-bold text-monospace">{{ $item->noSuratKontrol ?? '-' }}</div>
                                <div class="mt-1 d-flex flex-wrap" style="gap: 4px;">
                                    @if ($isSpriRow)
                                        <span class="badge" style="background-color: #6f42c1; color: #fff;">
                                            <i class="fas fa-bed mr-1"></i>{{ $item->namaJnsKontrol ?? 'SPRI' }}
                                        </span>
                                    @else
                                        <span class="badge badge-warning">
                                            <i class="fas fa-calendar-check mr-1"></i>{{ $item->namaJnsKontrol ?? 'Surat Kontrol' }}
                                        </span>
                                    @endif
                                    @if (!empty($item->jnsPelayanan))
                                        <span class="badge badge-light border">{{ $item->jnsPelayanan }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-nowrap">
                                <div class="btn-group btn-group-xs">
                                    <x-adminlte-button label="Edit" title="Edit {{ $isSpriRow ? 'SPRI' : 'Surat Kontrol' }}"
                                        wire:click="lihat('{{ $item->noSuratKontrol }}')" theme="warning" icon="fas fa-edit"
                                        class="btn-xs" />
                                    <x-adminlte-button label="Print"
                                        onclick="window.open('{{ route('vclaim.suratkontrol_print') }}?noSuratKontrol={{ $item->noSuratKontrol }}', 'Surat Kontrol Print', 'window settings');"
                                        theme="primary" icon="fas fa-print" title="Print" class="btn-xs" />
                                    @can('rajal-pendaftaran')
                                        <x-adminlte-button wire:click="konfirmasiHapusSurkon('{{ $item->noSuratKontrol }}')"
                                            theme="danger" icon="fas fa-trash" class="btn-xs" title="Hapus" />
                                    @endcan
                                </div>
                            </td>
                            <td class="text-nowrap text-center">
                                <span class="badge {{ $isBelumSep ? 'badge-success' : 'badge-secondary' }}">
                                    {{ $terbitSep }}
                                </span>
                            </td>
                            <td class="text-nowrap">
                                <div>
                                    <span class="text-muted">Rencana:</span>
                                    <strong>{{ !empty($item->tglRencanaKontrol) ? \Carbon\Carbon::parse($item->tglRencanaKontrol)->format('d/m/Y') : '-' }}</strong>
                                </div>
                                <div>
                                    <span class="text-muted">Terbit:</span>
                                    {{ !empty($item->tglTerbitKontrol) ? \Carbon\Carbon::parse($item->tglTerbitKontrol)->format('d/m/Y') : '-' }}
                                </div>
                            </td>
                            <td>
                                <div class="font-weight-bold text-primary">
                                    {{ $item->namaPoliTujuan ?? '-' }}
                                    @if (!empty($item->poliTujuan))
                                        <span class="text-muted text-monospace">({{ $item->poliTujuan }})</span>
                                    @endif
                                </div>
                                <div class="text-muted">
                                    {{ $item->namaDokter ?? '-' }}
                                    @if (!empty($item->kodeDokter))
                                        <span class="text-monospace">({{ $item->kodeDokter }})</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if (!empty($item->noSepAsalKontrol))
                                    <div class="text-monospace font-weight-bold">{{ $item->noSepAsalKontrol }}</div>
                                    <div class="text-muted">
                                        Tgl SEP: {{ !empty($item->tglSEP) ? \Carbon\Carbon::parse($item->tglSEP)->format('d/m/Y') : '-' }}
                                    </div>
                                @else
                                    <div class="text-muted">-</div>
                                @endif
                                @if (!empty($item->namaPoliAsal) || !empty($item->poliAsal))
                                    <div class="text-muted">
                                        Poli Asal: {{ $item->namaPoliAsal ?? '-' }}
                                        @if (!empty($item->poliAsal))
                                            ({{ $item->poliAsal }})
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                <div class="font-weight-bold">{{ $item->nama ?? '-' }}</div>
                                <div class="text-muted text-monospace">{{ $item->noKartu ?? '-' }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">
                                @if (!$initialLoaded)
                                    <i class="fas fa-spinner fa-spin mr-1"></i> Memuat data surat kontrol dari VClaim...
                                @else
                                    <i class="fas fa-inbox mr-1"></i>Tidak ada data surat kontrol / SPRI pada periode ini.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-slot name="footerSlot">
            <x-adminlte-button wire:click='tutupForm' class="btn-sm" label="Tutup" theme="secondary"
                icon="fas fa-times" />
        </x-slot>
    </x-modal>
    @if ($formSuratKontrol)
        @php
            $isSpriForm = $jenisKontrolForm === 'spri';
        @endphp
        <x-modal
            title="{{ $isSpriForm ? ($noSuratKontrol ? 'Edit SPRI' : 'Buat SPRI Baru') : ($noSuratKontrol ? 'Edit Surat Kontrol' : 'Buat Surat Kontrol Baru') }}"
            size='xl' icon="{{ $isSpriForm ? 'fas fa-bed' : 'fas fa-calendar-check' }}"
            theme="{{ $isSpriForm ? 'info' : 'dark' }}" closeAction="openSuratKontrol">
            <div class="row">
                <div class="{{ $isSpriForm ? 'col-md-12' : 'col-md-6' }}">
                    @if (!$noSuratKontrol)
                        <div class="form-group row mb-2">
                            <label class="text-left col-4 col-form-label col-form-label-sm font-weight-bold">
                                Jenis Dokumen
                            </label>
                            <div class="col-8 d-flex align-items-center" style="gap: 12px;">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input class="custom-control-input" type="radio" id="jenisSurkon"
                                        wire:model.live="jenisKontrolForm" value="surkon">
                                    <label class="custom-control-label small" for="jenisSurkon">Surat Kontrol</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input class="custom-control-input" type="radio" id="jenisSpri"
                                        wire:model.live="jenisKontrolForm" value="spri">
                                    <label class="custom-control-label small" for="jenisSpri">SPRI (Rawat Inap)</label>
                                </div>
                            </div>
                        </div>
                    @endif
                    <x-adminlte-input fgroup-class="row" label-class="text-left col-4" igroup-class="col-8"
                        igroup-size="sm" wire:model='nomorkartu' name="nomorkartu" label="Nomor Kartu" readonly />
                    <x-adminlte-input fgroup-class="row" label-class="text-left col-4" igroup-class="col-8"
                        igroup-size="sm" wire:model='namapx' name="namapx" label="Pasien" readonly />
                    <x-adminlte-input fgroup-class="row" label-class="text-left col-4" igroup-class="col-8"
                        igroup-size="sm" wire:model='noSuratKontrol' name="noSuratKontrol"
                        label="{{ $isSpriForm ? 'No. SPRI' : 'No. Surat Kontrol' }}" readonly />
                    <x-adminlte-input wire:model.live='tglRencanaKontrol' name="tglRencanaKontrol" type='date'
                        label="{{ $isSpriForm ? 'Tgl Rencana Rawat / SPRI' : 'Tgl Rencana Kontrol' }}"
                        fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                    @error('tglRencanaKontrol')
                        <div class="row mb-2">
                            <div class="offset-4 col-8 text-danger small">{{ $message }}</div>
                        </div>
                    @enderror
                    @if (!$isSpriForm)
                        <div class="position-relative">
                            <x-adminlte-input fgroup-class="row" label-class="text-left col-4" igroup-class="col-8"
                                igroup-size="sm" name="noSEP" wire:model='noSEP' wire:click='bukaPencarianSEP'
                                placeholder="Klik atau ketik No SEP..." autocomplete="off" label="No SEP">
                                <x-slot name="appendSlot">
                                    @if ($searchingSep)
                                        <x-adminlte-button wire:click='tutupPencarianSEP' theme="secondary"
                                            icon="fas fa-times" title="Tutup Pencarian" />
                                    @else
                                        <x-adminlte-button wire:click='bukaPencarianSEP' theme="info"
                                            icon="fas fa-search" title="Cari SEP" />
                                    @endif
                                </x-slot>
                            </x-adminlte-input>
                            <x-search-table :isSearching="$searchingSep" :data="$sepResults"
                                :columns="['No', 'No SEP', 'Tgl SEP', 'Poli', 'Kode Poli', 'PPK Pelayanan']"
                                clickEvent="pilihSEP" />
                        </div>
                        @error('noSEP')
                            <div class="row mb-2">
                                <div class="offset-4 col-8 text-danger small">{{ $message }}</div>
                            </div>
                        @enderror
                    @endif
                    <x-adminlte-select name="poliTujuan" wire:model.live="poliTujuan" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                        label="{{ $isSpriForm ? 'Poli Tujuan / Spesialis' : 'Poli Kontrol' }}">
                        <option value="">Pilih Poli Tujuan</option>
                        @foreach ($polis as $item)
                            <option value="{{ $item['kodePoli'] }}">
                                {{ $item['namaPoli'] }} ({{ $item['kodePoli'] }})
                            </option>
                        @endforeach
                    </x-adminlte-select>
                    @error('poliTujuan')
                        <div class="row mb-2">
                            <div class="offset-4 col-8 text-danger small">{{ $message }}</div>
                        </div>
                    @enderror
                    <x-adminlte-select name="kodeDokter" wire:model="kodeDokter" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" label="Dokter">
                        <option value="">Pilih Dokter</option>
                        @foreach ($dokters as $item)
                            <option value="{{ $item['kodeDokter'] }}">
                                {{ $item['namaDokter'] }}@if (!empty($item['jadwalPraktek']))
                                    ({{ $item['jadwalPraktek'] }})
                                @endif
                            </option>
                        @endforeach
                    </x-adminlte-select>
                    @error('kodeDokter')
                        <div class="row mb-2">
                            <div class="offset-4 col-8 text-danger small">{{ $message }}</div>
                        </div>
                    @enderror
                </div>
                @if (!$isSpriForm)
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
                            label="Kategori PRB">
                            <option value="">Pilih Kategori PRB</option>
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
                @endif
            </div>
            <x-slot name="footerSlot">
                <x-adminlte-button theme="success" icon="fas fa-save" class="btn-sm"
                    label="{{ $isSpriForm ? ($noSuratKontrol ? 'Update SPRI' : 'Simpan SPRI') : ($noSuratKontrol ? 'Update Surat Kontrol' : 'Simpan Surat Kontrol') }}"
                    wire:click="simpan" wire:loading.attr="disabled" wire:target="simpan" />
                <x-adminlte-button theme="secondary" icon="fas fa-times" class="btn-sm" label="Tutup"
                    wire:click="openSuratKontrol" />
            </x-slot>
        </x-modal>
    @endif
    @if ($confirmHapusSurkonNo)
        <x-modal size="md" title="Peringatan Penghapusan Surat Kontrol / SPRI"
            icon="fas fa-exclamation-triangle" theme="danger" closeAction="batalHapusSurkon">
            <div class="alert alert-warning mb-2">
                <i class="fas fa-exclamation-circle mr-1"></i>
                <strong>Perhatian!</strong> Surat Kontrol / SPRI akan dihapus permanen dari BPJS VClaim dan database SIMRS.
            </div>
            <p class="mb-1">Apakah Anda yakin ingin menghapus Surat Kontrol / SPRI berikut?</p>
            <div class="p-2 bg-light border rounded font-weight-bold text-monospace">
                {{ $confirmHapusSurkonNo }}
            </div>
            <x-slot name="footerSlot">
                <x-adminlte-button wire:click="batalHapusSurkon" class="btn-sm" label="Batal" theme="secondary"
                    icon="fas fa-times" />
                <x-adminlte-button wire:click="hapusConfirmedSurkon" wire:loading.attr="disabled"
                    wire:target="hapusConfirmedSurkon,hapus" class="btn-sm" label="Ya, Hapus Surat Kontrol"
                    theme="danger" icon="fas fa-trash" />
            </x-slot>
        </x-modal>
    @endif

    @if ($formTidakKontrol)
        <x-modal title="Form Tidak Surat Kontrol" size='xl' icon="fas fa-user-injured" theme="dark"
            closeAction="tidakKontrol">
            <div class="row">
                <div class="col-md-6">
                    <x-adminlte-input fgroup-class="row" label-class="text-left col-4" igroup-class="col-8"
                        igroup-size="sm" wire:model='kode_kunjungan' name="kode_kunjungan" label="Kunjungan"
                        readonly />
                    <x-adminlte-input fgroup-class="row" label-class="text-left col-4" igroup-class="col-8"
                        igroup-size="sm" wire:model='nomorkartu' name="nomorkartu" label="Nomor Kartu" readonly />
                    <x-adminlte-input fgroup-class="row" label-class="text-left col-4" igroup-class="col-8"
                        igroup-size="sm" wire:model='namapx' name="namapx" label="Pasien" readonly />
                    <x-adminlte-select fgroup-class="row" label-class="text-left col-4" igroup-class="col-8"
                        igroup-size="sm" name="alasan" wire:model='alasan' label="Alasan">
                        <option value="">Pilih Alasan</option>
                        @foreach ($alasanOptions as $opt)
                            <option value="{{ $opt }}">{{ $opt }}</option>
                        @endforeach
                    </x-adminlte-select>
                    @error('alasan')
                        <div class="row mb-2">
                            <div class="offset-4 col-8 text-danger small">{{ $message }}</div>
                        </div>
                    @enderror
                    <x-adminlte-input fgroup-class="row" label-class="text-left col-4" igroup-class="col-8"
                        igroup-size="sm" wire:model='keterangan' name="keterangan" label="Keterangan" />
                    @error('keterangan')
                        <div class="row mb-2">
                            <div class="offset-4 col-8 text-danger small">{{ $message }}</div>
                        </div>
                    @enderror
                </div>
            </div>
            <x-slot name="footerSlot">
                <x-adminlte-button theme="success" icon="fas fa-save" class="btn-sm" label="Simpan"
                    wire:click="simpantidakkontrol" wire:loading.attr="disabled" wire:target="simpantidakkontrol" />
                <x-adminlte-button theme="secondary" icon="fas fa-times" class="btn-sm" label="Tutup"
                    wire:click="tidakKontrol" />
            </x-slot>
        </x-modal>
    @endif

    @script
        <script>
            $wire.on('surkon-toast', (payload) => {
                const data = Array.isArray(payload) ? payload[0] : payload;
                const message = data?.message ?? '';
                const icon = data?.type ?? 'info';
                if (!message) return;

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: icon,
                        title: message,
                        showConfirmButton: false,
                        timer: 4000,
                        timerProgressBar: true,
                    });
                }
            });
        </script>
    @endscript
</div>
