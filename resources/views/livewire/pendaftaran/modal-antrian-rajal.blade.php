<div>
    <x-flash-message />
    <x-adminlte-card theme="primary" title="Antrian & Kunjungan Pasien">
        <x-slot name="toolsSlot">
            <span wire:loading class="badge badge-warning mr-2">
                <i class="fas fa-spinner fa-spin mr-1"></i> Memproses...
            </span>
            @if ($kode)
                <span class="badge badge-success">Mode Update</span>
            @else
                <span class="badge badge-info">Pendaftaran Baru</span>
            @endif
        </x-slot>
        <form wire:submit="editAntrian">
            <input type="hidden" wire:model='antrianId' name="antrianId">
            <div class="row">
                <div class="col-md-6">
                    <x-adminlte-input wire:model='kodebooking' name="kodebooking" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" label="Kodebooking"
                        readonly />
                    <x-adminlte-input wire:model='kode' name="kode" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" label="Kode Kunjungan" igroup-size="sm" readonly />
                    <x-adminlte-input wire:model='counter' name="counter" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" label="Counter" igroup-size="sm" readonly />
                    <x-adminlte-input wire:model='nomorkartu' name="nomorkartu" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" label="Nomor Kartu">
                        <x-slot name="appendSlot">
                            <button type="button" class="btn btn-warning btn-sm" wire:click='cariNomorKartu'
                                wire:loading.attr="disabled" wire:target="cariNomorKartu">
                                <span wire:loading.remove wire:target="cariNomorKartu">
                                    <i class="fas fa-id-card"></i> Cek
                                </span>
                                <span wire:loading wire:target="cariNomorKartu">
                                    <i class="fas fa-spinner fa-spin"></i>
                                </span>
                            </button>
                        </x-slot>
                    </x-adminlte-input>
                    <x-adminlte-input wire:model='nik' name="nik" class="nik-id" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" label="NIK">
                        <x-slot name="appendSlot">
                            <button type="button" class="btn btn-warning btn-sm" wire:click='cariNIK'
                                wire:loading.attr="disabled" wire:target="cariNIK">
                                <span wire:loading.remove wire:target="cariNIK">
                                    <i class="fas fa-id-card"></i> Cek
                                </span>
                                <span wire:loading wire:target="cariNIK">
                                    <i class="fas fa-spinner fa-spin"></i>
                                </span>
                            </button>
                        </x-slot>
                    </x-adminlte-input>
                    <x-adminlte-input wire:model='norm' name="norm" label="No RM" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm">
                        <x-slot name="appendSlot">
                            <div class="btn btn-primary" wire:click='cariNoRM'>
                                <i class="fas fa-search"></i> Cari
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                    <x-adminlte-input wire:model='nama' name="nama" label="Nama Pasien" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                    <x-adminlte-input wire:model='nohp' name="nohp" class="nohp-id" label="Nomor HP"
                        fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                    <x-adminlte-input wire:model='tgl_lahir' name="tgl_lahir" type='date' label="Tanggal Lahir"
                        fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                    <x-adminlte-input wire:model='gender' name="gender" label="Jenis Kelamin" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                    <x-adminlte-input wire:model='hakkelas' name="hakkelas" label="Kelas Pasien" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                    <x-adminlte-input wire:model='jenispeserta' name="jenispeserta" label="Jenis Peserta"
                        fgroup-class="row" label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" />
                    <div class="form-group mb-1">
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" wire:model='pasienbaru'
                                id="pasienbaru1" value="1">
                            <label for="pasienbaru1" class="custom-control-label">Pasien Baru</label>
                        </div>
                    </div>
                    <div class="form-group mb-1">
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" wire:model='bridgingantrian'
                                id="bridgingantrian1" value="1">
                            <label for="bridgingantrian1" class="custom-control-label">Bridging Antrian BPJS</label>
                        </div>
                    </div>
                    <div class="form-group mb-1 d-flex flex-wrap align-items-center" style="gap: 14px;">
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" wire:model="frista"
                                id="antrian_frista1">
                            <label for="antrian_frista1" class="custom-control-label">Frista</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" wire:model="fingerprint"
                                id="antrian_finger1">
                            <label for="antrian_finger1" class="custom-control-label">Fingerprint</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" wire:model="kessan"
                                id="antrian_kessan1">
                            <label for="antrian_kessan1" class="custom-control-label">KESSAN</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <x-adminlte-input wire:model.live='tgl_masuk' name="tgl_masuk" type='datetime-local'
                        label="Tanggal Masuk" fgroup-class="row" label-class="text-left col-4" igroup-class="col-8"
                        igroup-size="sm" />
                    <x-adminlte-select wire:model.live='kodepoli' fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="kodepoli" label="Poliklinik">
                        <option value=null disabled>Pilih Poliklinik</option>
                        @foreach ($polikliniks as $key => $value)
                            <option value="{{ $key }}">{{ $value }}</option>
                        @endforeach
                    </x-adminlte-select>
                    <x-adminlte-select wire:model.live='kodedokter' fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="kodedokter" label="Dokter">
                        <option value=null disabled>Pilih Dokter</option>
                        @foreach ($dokters as $key => $value)
                            <option value="{{ $key }}">{{ $value }}</option>
                        @endforeach
                    </x-adminlte-select>
                    <x-adminlte-select wire:model.live='jampraktek' wire:click='getJadwalDokter' fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" name="jampraktek"
                        label="Jam Praktek">
                        <option value=null disabled>Pilih Jam Praktek</option>
                        @foreach ($jadwals as $item)
                            <option value="{{ $item->jampraktek }}">
                                {{ $item->jampraktek }} {{ $item->libur ? '(LIBUR)' : '' }}
                            </option>
                        @endforeach
                    </x-adminlte-select>
                    @if (!empty($jadwalCheck['checked']))
                        @php
                            $jcStatus = $jadwalCheck['status'] ?? 'unknown';
                            $jcAlertClass = match (true) {
                                !($jadwalCheck['aman'] ?? true) => 'alert-danger',
                                !empty($jadwalCheck['tutup']) => 'alert-warning',
                                default => 'alert-success',
                            };
                            $jcIcon = match (true) {
                                !($jadwalCheck['aman'] ?? true) => 'fas fa-ban',
                                !empty($jadwalCheck['tutup']) => 'fas fa-clock',
                                default => 'fas fa-check-circle',
                            };
                        @endphp
                        <div class="alert {{ $jcAlertClass }} py-1 px-2 mb-2 small">
                            <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 4px;">
                                <span>
                                    <i class="{{ $jcIcon }} mr-1"></i>
                                    <strong>{{ $jadwalCheck['pesan'] ?? '' }}</strong>
                                </span>
                                @if (!empty($jadwalCheck['kapasitas']))
                                    <span class="badge badge-light text-dark border">
                                        Total: {{ $jadwalCheck['terpakai'] }}/{{ $jadwalCheck['kapasitas'] }} (Sisa {{ $jadwalCheck['sisa'] }})
                                        | JKN: {{ $jadwalCheck['terpakai_jkn'] }}/{{ $jadwalCheck['kuota_jkn'] }}
                                        | Non-JKN: {{ $jadwalCheck['terpakai_nonjkn'] }}/{{ $jadwalCheck['kuota_nonjkn'] }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif
                    <x-adminlte-select wire:model.live='jenispasien' fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="jenispasien" label="Jenis Pasien">
                        <option value=null disabled>Pilih Jenis Pasien</option>
                        <option value="JKN">JKN</option>
                        <option value="NON-JKN">NON-JKN</option>
                    </x-adminlte-select>
                    <x-adminlte-select wire:model='jaminan' igroup-size="sm" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" name="jaminan" label="Jaminan Pasien">
                        <option value=null disabled>Pilih Jaminan</option>
                        @foreach ($jaminans as $key => $item)
                            <option value="{{ $key }}">{{ $item }} ({{ $key }})</option>
                        @endforeach
                    </x-adminlte-select>
                    <x-adminlte-select wire:model="caramasuk" fgroup-class="row" label-class="text-left col-4"
                        igroup-class="col-8" igroup-size="sm" name="caramasuk" label="Cara Masuk">
                        <option value=null disabled>Pilih Cara Masuk</option>
                        <option value="other">Datang Sendiri (other)</option>
                        <option value="gp">Rujukan FKTP / Puskesmas (gp)</option>
                        <option value="mp">Rujukan Dokter / Praktik Mandiri (mp)</option>
                        <option value="hosp-trans">Rujukan Rumah Sakit Lain (hosp-trans)</option>
                        <option value="emd">Dari IGD Fasyankes Ini (emd)</option>
                        <option value="outp">Dari Poliklinik Lain (outp)</option>
                        <option value="inp">Dari Rawat Inap (inp)</option>
                        <option value="nursing">Dari Panti / Rumah Perawatan (nursing)</option>
                        <option value="psych">Dari Rumah Sakit Jiwa (psych)</option>
                        <option value="rehab">Dari Fasilitas Rehabilitasi (rehab)</option>
                        <option value="born">Lahir di RS (born)</option>
                    </x-adminlte-select>
                    <div class="position-relative">
                        <x-adminlte-input wire:model.live.debounce.500ms="diagnosa" name="diagnosa"
                            placeholder="Ketik min 3 huruf (mis. A00 / J06)..." autocomplete="off"
                            fgroup-class="row" label-class="text-left col-4" igroup-class="col-8"
                            igroup-size="sm" label="Diagnosa Awal">
                            <x-slot name="appendSlot">
                                @if ($searchingDiagnosa)
                                    <button type="button" class="btn btn-secondary btn-sm"
                                        wire:click="tutupPencarianDiagnosa" title="Tutup Pencarian">
                                        <i class="fas fa-times"></i>
                                    </button>
                                @else
                                    <button type="button" class="btn btn-primary btn-sm"
                                        wire:click="cariDiagnosa" wire:loading.attr="disabled"
                                        wire:target="cariDiagnosa,diagnosa">
                                        <i class="fas fa-search"></i> Cari
                                    </button>
                                @endif
                            </x-slot>
                        </x-adminlte-input>
                        <x-search-table :isSearching="$searchingDiagnosa" :data="$diagnosas"
                            :columns="['Kode ICD-10', 'Nama Diagnosa']" clickEvent="selectDiagnosa" />
                    </div>
                    @if ($jenispasien == 'JKN')
                        <div class="form-group row mb-2">
                            <label class="text-left col-4 col-form-label col-form-label-sm font-weight-bold">
                                Sumber Referensi
                            </label>
                            <div class="col-8 d-flex align-items-center" style="gap: 14px;">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input class="custom-control-input" type="radio" id="sumberRefRujukan"
                                        wire:model.live="sumberReferensi" value="rujukan">
                                    <label class="custom-control-label" for="sumberRefRujukan">Rujukan</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input class="custom-control-input" type="radio" id="sumberRefSurkon"
                                        wire:model.live="sumberReferensi" value="surat_kontrol">
                                    <label class="custom-control-label" for="sumberRefSurkon">Surat Kontrol /
                                        SPRI</label>
                                </div>
                            </div>
                        </div>
                        @if ($sumberReferensi === 'rujukan')
                            <x-adminlte-select fgroup-class="row" label-class="text-left col-4" igroup-class="col-8"
                                igroup-size="sm" name="asalRujukan" wire:model='asalRujukan' label="Jenis Rujukan">
                                <option value=null>Pilih Asal Rujukan</option>
                                <option value="1">Rujukan FKTP</option>
                                <option value="2">Rujukan Antar RS</option>
                            </x-adminlte-select>
                            <div class="position-relative">
                                <x-adminlte-input wire:model='noRujukan' name="noRujukan" wire:click='cariRujukan'
                                    placeholder="Klik atau ketik No Rujukan..." autocomplete="off" fgroup-class="row"
                                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                    label="No Rujukan">
                                    <x-slot name="appendSlot">
                                        @if ($searchingRujukan)
                                            <button type="button" class="btn btn-secondary btn-sm"
                                                wire:click='tutupPencarianRujukan' title="Tutup Pencarian">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-primary btn-sm"
                                                wire:click='cariRujukan' wire:loading.attr="disabled"
                                                wire:target="cariRujukan">
                                                <i class="fas fa-search"></i> Cari
                                            </button>
                                        @endif
                                    </x-slot>
                                </x-adminlte-input>
                                <x-search-table :isSearching="$searchingRujukan" :data="$rujukans" :columns="[
                                    'No',
                                    'No. Rujukan',
                                    'Tgl Kunjungan',
                                    'Faskes Perujuk',
                                    'Poli Tujuan',
                                    'Diagnosa',
                                    'Pelayanan',
                                ]"
                                    clickEvent="pilihRujukan" />
                            </div>
                        @else
                            <div class="position-relative">
                                <x-adminlte-input wire:model='noSurat' name="noSurat" wire:click='cariSuratKontrol'
                                    placeholder="Klik atau ketik No Surat Kontrol / SPRI..." autocomplete="off"
                                    fgroup-class="row" label-class="text-left col-4" igroup-class="col-8"
                                    igroup-size="sm" label="No Surat Kontrol">
                                    <x-slot name="appendSlot">
                                        @if ($searchingSuratKontrol)
                                            <button type="button" class="btn btn-secondary btn-sm"
                                                wire:click='tutupPencarianSuratKontrol' title="Tutup Pencarian">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-primary btn-sm"
                                                wire:click='cariSuratKontrol' wire:loading.attr="disabled"
                                                wire:target="cariSuratKontrol">
                                                <i class="fas fa-search"></i> Cari
                                            </button>
                                        @endif
                                    </x-slot>
                                </x-adminlte-input>
                                <x-search-table :isSearching="$searchingSuratKontrol" :data="$suratkontrols" :columns="[
                                    'No',
                                    'No. Surkon / SPRI',
                                    'Jenis',
                                    'Tgl Rencana',
                                    'Poli Tujuan',
                                    'Dokter',
                                    'SEP Asal',
                                    'Terbit SEP',
                                ]"
                                    clickEvent="pilihSuratKontrol" />
                            </div>
                        @endif
                        <div class="form-group mb-2">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" type="checkbox" wire:model.live="buatSep"
                                    id="buatSepBaruSekaligus">
                                <label for="buatSepBaruSekaligus"
                                    class="custom-control-label font-weight-bold text-primary">
                                    Buat SEP Baru Sekaligus (Buat SEP &rarr; Kunjungan &rarr; Sinkron Antrian)
                                </label>
                            </div>
                        </div>
                        @if ($buatSep)
                            <div class="p-2 mb-2 rounded border bg-light">
                                <div class="small font-weight-bold text-primary mb-2">
                                    <i class="fas fa-file-medical mr-1"></i>Pengaturan Pembuatan SEP VClaim
                                </div>
                                <x-adminlte-select wire:model="sepTujuanKunj" name="sepTujuanKunj" fgroup-class="row"
                                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                    label="Tujuan Kunjungan">
                                    <option value="0">0 - Normal</option>
                                    <option value="1">1 - Prosedur</option>
                                    <option value="2">2 - Konsul Dokter</option>
                                </x-adminlte-select>
                                <x-adminlte-select wire:model="sepFlagProcedure" name="sepFlagProcedure"
                                    fgroup-class="row" label-class="text-left col-4" igroup-class="col-8"
                                    igroup-size="sm" label="Flag Procedure">
                                    <option value="">Normal</option>
                                    <option value="0">0 - Prosedur Tidak Berkelanjutan</option>
                                    <option value="1">1 - Prosedur dan Terapi Berkelanjutan</option>
                                </x-adminlte-select>
                                <x-adminlte-select wire:model="sepKdPenunjang" name="sepKdPenunjang"
                                    fgroup-class="row" label-class="text-left col-4" igroup-class="col-8"
                                    igroup-size="sm" label="Penunjang">
                                    <option value="">Normal</option>
                                    <option value="1">1 - Radioterapi</option>
                                    <option value="2">2 - Kemoterapi</option>
                                    <option value="3">3 - Rehabilitasi Medik</option>
                                    <option value="4">4 - Rehabilitasi Psikososial</option>
                                    <option value="5">5 - Transfusi Darah</option>
                                    <option value="6">6 - Pelayanan Gigi</option>
                                    <option value="7">7 - Laboratorium</option>
                                    <option value="8">8 - USG</option>
                                    <option value="9">9 - Lain-Lain</option>
                                    <option value="10">10 - Farmasi</option>
                                    <option value="11">11 - MRI</option>
                                    <option value="12">12 - Hemodialisa</option>
                                </x-adminlte-select>
                                <x-adminlte-select wire:model="sepAssesmentPel" name="sepAssesmentPel"
                                    fgroup-class="row" label-class="text-left col-4" igroup-class="col-8"
                                    igroup-size="sm" label="Assesment Pelayanan">
                                    <option value="">Normal</option>
                                    <option value="0">0 - Poli tujuan beda dengan poli rujukan dan hari beda
                                    </option>
                                    <option value="1">1 - Poli spesialis tidak tersedia pada hari sebelumnya
                                    </option>
                                    <option value="2">2 - Jam Poli telah berakhir pada hari sebelumnya</option>
                                    <option value="3">3 - Dokter Spesialis tidak praktek pada hari sebelumnya
                                    </option>
                                    <option value="4">4 - Atas Instruksi RS</option>
                                    <option value="5">5 - Tujuan Kontrol</option>
                                </x-adminlte-select>
                                <x-adminlte-select wire:model="sepEksekutif" name="sepEksekutif" fgroup-class="row"
                                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                    label="Poli Eksekutif">
                                    <option value="0">0 - Reguler</option>
                                    <option value="1">1 - Eksekutif</option>
                                </x-adminlte-select>
                                <x-adminlte-input wire:model="sepCatatan" name="sepCatatan" fgroup-class="row"
                                    label-class="text-left col-4" igroup-class="col-8" igroup-size="sm"
                                    label="Catatan SEP *" />
                                <div class="small text-muted">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    SEP akan dibuat ke VClaim terlebih dahulu menggunakan Rujukan/Surkon, Poli, Dokter,
                                    dan Diagnosa Awal di atas, lalu otomatis disimpan ke Kunjungan &amp; disinkronkan ke
                                    Antrian.
                                </div>
                            </div>
                        @endif
                        <x-adminlte-input wire:model="sep" name="sep" fgroup-class="row"
                            label-class="text-left col-4" igroup-class="col-8" igroup-size="sm" label="Nomor SEP">
                            <x-slot name="appendSlot">
                                <button type="button" class="btn btn-primary btn-sm" title="Print SEP"
                                    onclick="const noSep = document.querySelector('input[name=\'sep\']')?.value?.trim(); if (noSep) { window.open('{{ route('vclaim.sep_print') }}?noSep=' + encodeURIComponent(noSep), 'SEP Print', 'window settings'); } else { alert('Nomor SEP belum diisi.'); }">
                                    <i class="fas fa-print"></i> Print
                                </button>
                            </x-slot>
                        </x-adminlte-input>
                    @endif
                </div>
            </div>
        </form>
        <x-slot name="footerSlot">
            <x-adminlte-button theme="{{ $kode ? 'warning' : 'success' }}" icon="fas fa-save" class="btn-sm"
                label="{{ $kode ? 'Update Antrian & Kunjungan' : 'Simpan Antrian & Kunjungan' }}"
                wire:click="editAntrian" wire:loading.attr="disabled"
                wire:confirm="{{ $kode ? 'Apakah anda yakin akan memperbarui data antrian dan kunjungan ?' : 'Apakah anda yakin akan menyimpan data antrian dan kunjungan ?' }}" />
            <span wire:loading class="text-primary small ml-2">
                <i class="fas fa-spinner fa-spin mr-1"></i> Memproses...
            </span>
            <x-footer-card-message />
        </x-slot>
    </x-adminlte-card>

    @if ($modalPesertaBpjs && $pesertaBpjs)
        <x-modal-info-peserta-bpjs :peserta="$pesertaBpjs" closeAction="tutupModalPesertaBpjs" />
    @endif
</div>
