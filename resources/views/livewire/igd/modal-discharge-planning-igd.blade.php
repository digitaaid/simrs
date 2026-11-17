<div>
    <x-adminlte-card theme="teal" title="Lembar Discharge Planning IGD (RM7-IGD)" icon="fas fa-clipboard-check">
        {{-- Tanggal & Diagnosa --}}
        <div class="row">
            <div class="col-md-6">
                <x-adminlte-input wire:model="tgl_masuk" type="date" igroup-size="sm" name="dp_tgl_masuk"
                    label="Tanggal Masuk" />
                <x-adminlte-input wire:model="diagnosa_masuk" igroup-size="sm" name="dp_diagnosa_masuk"
                    label="Diagnosa Masuk" placeholder="Diagnosa saat masuk IGD..." />
            </div>
            <div class="col-md-6">
                <x-adminlte-input wire:model="tgl_keluar" type="date" igroup-size="sm" name="dp_tgl_keluar"
                    label="Tanggal Keluar" />
                <x-adminlte-input wire:model="diagnosa_keluar" igroup-size="sm" name="dp_diagnosa_keluar"
                    label="Diagnosa Keluar" placeholder="Diagnosa saat keluar IGD..." />
            </div>
        </div>

        {{-- Dipulangkan dari klinik dalam keadaan --}}
        <div class="form-group">
            <label class="text-sm font-weight-bold mb-1">Dipulangkan dari klinik dalam keadaan :</label>
            <div class="border rounded p-2 bg-light">
                <div class="row">
                    @foreach ($this->keadaanPulangOptions as $opt)
                        <div class="col-md-4 col-sm-6">
                            <div class="custom-control custom-radio my-1">
                                <input class="custom-control-input" type="radio" id="dp_kp_{{ $loop->index }}"
                                    value="{{ $opt }}" wire:model="keadaan_pulang">
                                <label for="dp_kp_{{ $loop->index }}" class="custom-control-label font-weight-normal text-sm">
                                    {{ $opt }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- 1. Kontrol --}}
        <div class="card card-outline card-teal mb-3">
            <div class="card-header py-1">
                <h6 class="card-title text-sm font-weight-bold mb-0">1. Kontrol</h6>
            </div>
            <div class="card-body py-2">
                <div class="row">
                    <div class="col-md-4">
                        <x-adminlte-input wire:model="kontrol_tanggal" type="date" igroup-size="sm" name="dp_kontrol_tgl"
                            label="a. Tanggal" />
                    </div>
                    <div class="col-md-4">
                        <x-adminlte-input wire:model="kontrol_waktu" type="time" igroup-size="sm" name="dp_kontrol_waktu"
                            label="b. Waktu" />
                    </div>
                    <div class="col-md-4">
                        <x-adminlte-input wire:model="kontrol_unit" igroup-size="sm" name="dp_kontrol_unit"
                            label="c. Kontrol Ke (Poli/Faskes)" placeholder="cth: Poli Penyakit Dalam" />
                    </div>
                </div>
                <div class="row mt-1">
                    <div class="col-md-6">
                        <x-adminlte-input wire:model="kriteria_pemulangan" igroup-size="sm" name="dp_kriteria"
                            label="Kriteria Rencana Pemulangan (SatuSehat)" placeholder="cth: Pasien stabil / perlu pemantauan" />
                    </div>
                    <div class="col-md-6">
                        <x-adminlte-input wire:model="kontak_darurat_instruksi" igroup-size="sm" name="dp_kontak_darurat"
                            label="Dalam Keadaan Darurat Menghubungi" placeholder="cth: IGD RS / 119 jika sesak memberat" />
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. Lanjutan perawatan & 3. Aturan diet --}}
        <x-adminlte-textarea igroup-size="sm" rows="2"
            label="2. Lanjutan perawatan di rumah (pengobatan, perawatan luka, dll)"
            name="dp_lanjutan_perawatan" wire:model="lanjutan_perawatan"
            placeholder="Tuliskan instruksi lanjutan perawatan di rumah..." />

        <x-adminlte-textarea igroup-size="sm" rows="2"
            label="3. Aturan diet / nutrisi"
            name="dp_aturan_diet" wire:model="aturan_diet"
            placeholder="Tuliskan aturan diet / nutrisi pasien..." />

        {{-- 4. Obat-obatan yang masih diminum --}}
        <div class="card card-outline card-teal mb-3">
            <div class="card-header py-1 d-flex justify-content-between align-items-center">
                <h6 class="card-title text-sm font-weight-bold mb-0">4. Obat - obatan yang masih di minum :</h6>
                <button type="button" wire:click="tambahBarisObat" class="btn btn-xs btn-primary">
                    <i class="fas fa-plus"></i> Tambah Baris Obat
                </button>
            </div>
            <div class="card-body py-2">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm text-sm mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Nama Obat</th>
                                <th style="width: 180px;">Dosis</th>
                                <th>Efek Samping</th>
                                <th style="width: 45px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($obat_pulang as $idx => $row)
                                <tr>
                                    <td>
                                        <input type="text" class="form-control form-control-sm"
                                            wire:model="obat_pulang.{{ $idx }}.nama_obat" placeholder="Nama obat...">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm"
                                            wire:model="obat_pulang.{{ $idx }}.dosis" placeholder="Dosis / aturan pakai...">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm"
                                            wire:model="obat_pulang.{{ $idx }}.efek_samping" placeholder="Efek samping...">
                                    </td>
                                    <td class="text-center align-middle">
                                        <button type="button" wire:click="hapusBarisObat({{ $idx }})"
                                            class="btn btn-xs btn-danger">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- 5. Hasil Lab & Lain-lain --}}
        <x-adminlte-textarea igroup-size="sm" rows="2" label="5. Hasil Lab :" name="dp_hasil_lab"
            wire:model="hasil_lab" placeholder="Ringkasan hasil laboratorium..." />

        <x-adminlte-textarea igroup-size="sm" rows="2" label="Lain - lain ( Surat Keterangan Istirahat )"
            name="dp_lain_lain" wire:model="lain_lain" placeholder="Keterangan tambahan / surat keterangan istirahat..." />

        {{-- Tanda Tangan --}}
        <hr>
        <div class="row">
            <div class="col-md-3">
                <x-adminlte-input wire:model="tanggal_ttd" type="date" igroup-size="sm" name="dp_tgl_ttd"
                    label="Tanggal (Cirebon)" />
            </div>
            <div class="col-md-3">
                <x-adminlte-input wire:model="pasien_keluarga" igroup-size="sm" name="dp_pasien_keluarga"
                    label="Pasien / Keluarga" placeholder="Nama Pasien / Keluarga" />
            </div>
            <div class="col-md-3">
                <x-adminlte-input wire:model="perawat" igroup-size="sm" name="dp_perawat"
                    label="Perawat" placeholder="Nama Perawat" />
            </div>
            <div class="col-md-3">
                <x-adminlte-select wire:model="dokter" igroup-size="sm" name="dp_dokter" label="Mengetahui Dokter">
                    <option value="">-- Pilih Dokter --</option>
                    @foreach ($dokters as $namaDokter)
                        <option value="{{ $namaDokter }}">{{ $namaDokter }}</option>
                    @endforeach
                </x-adminlte-select>
            </div>
        </div>

        <x-slot name="footerSlot">
            <x-adminlte-button theme="success" icon="fas fa-save" class="btn-sm" label="Simpan Discharge Planning"
                wire:click="simpanDischargePlanning"
                wire:confirm="Apakah anda yakin akan menyimpan data Lembar Discharge Planning?" />
            @if ($kunjungan?->kode)
                <a href="{{ route('print.discharge.planning.igd', $kunjungan->kode) }}" target="_blank"
                    class="btn btn-primary btn-sm ml-1">
                    <i class="fas fa-print"></i> Print Discharge Planning (PDF)
                </a>
            @endif
            <div wire:loading class="ml-2">
                <div class="spinner-border spinner-border-sm text-primary"></div>
                Menyimpan ...
            </div>
            @if (flash()->message)
                <span class="ml-2 text-{{ flash()->class }}" wire:loading.remove>
                    {{ flash()->message }}
                </span>
            @endif
        </x-slot>
    </x-adminlte-card>
</div>
