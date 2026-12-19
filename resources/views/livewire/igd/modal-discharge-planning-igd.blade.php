<div>
    <x-adminlte-card theme="teal" title="Lembar Discharge Planning IGD (RM7-IGD)" icon="fas fa-clipboard-check">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                @if ($discharge)
                    <span class="badge badge-success"><i class="fas fa-check"></i> Sudah Diisi</span>
                @else
                    <span class="badge badge-secondary">Belum Diisi</span>
                @endif
            </div>
            <div>
                <button type="button" wire:click="bukaModal" class="btn btn-sm btn-teal bg-teal">
                    <i class="fas {{ $discharge ? 'fa-edit' : 'fa-plus' }}"></i>
                    {{ $discharge ? 'Edit Discharge Planning' : 'Isi Discharge Planning' }}
                </button>
                @if ($kunjungan?->kode)
                    <a href="{{ route('print.discharge.planning.igd', $kunjungan->kode) }}" target="_blank"
                        class="btn btn-primary btn-sm ml-1">
                        <i class="fas fa-print"></i> Print PDF
                    </a>
                @endif
            </div>
        </div>

        @php
            $dpObat = $discharge?->obat_pulang ?? [];
            $dpTglTtd = $discharge?->tanggal_ttd ? $discharge->tanggal_ttd->translatedFormat('d F Y') : '-';
        @endphp

        {{-- Tampilan Text Table Sesuai Cetakan RM7-IGD --}}
        <div class="table-responsive">
            <table class="table table-bordered table-sm text-sm mb-0">
                <tr>
                    <th colspan="2" class="text-center bg-light">LEMBAR DISCHARGE PLANNING</th>
                </tr>
                <tr>
                    <td style="width: 50%;"><strong>Tanggal Masuk :</strong> {{ $discharge?->tgl_masuk ? $discharge->tgl_masuk->format('d-m-Y') : '-' }}</td>
                    <td style="width: 50%;"><strong>Tanggal Keluar :</strong> {{ $discharge?->tgl_keluar ? $discharge->tgl_keluar->format('d-m-Y') : '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Diagnosa Masuk :</strong> {{ $discharge?->diagnosa_masuk ?: '-' }}</td>
                    <td><strong>Diagnosa Keluar :</strong> {{ $discharge?->diagnosa_keluar ?: '-' }}</td>
                </tr>
                <tr>
                    <td colspan="2">
                        <strong>Dipulangkan dari klinik dalam keadaan :</strong>
                        {{ $discharge?->keadaan_pulang ?: '-' }}
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <strong>1. Kontrol</strong><br>
                        <span class="ml-3">a. Tanggal : {{ $discharge?->kontrol_tanggal ? $discharge->kontrol_tanggal->format('d-m-Y') : '-' }}</span><br>
                        <span class="ml-3">b. Waktu : {{ $discharge?->kontrol_waktu ?: '-' }}</span><br>
                        <span class="ml-3">c. Kontrol Ke : {{ $discharge?->kontrol_unit ?: '-' }}</span><br>
                        <span class="ml-3">d. Kriteria Pemulangan : {{ $discharge?->kriteria_pemulangan ?: '-' }}</span><br>
                        <span class="ml-3">e. Kontak Darurat : {{ $discharge?->kontak_darurat_instruksi ?: '-' }}</span>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <strong>2. Lanjutan perawatan di rumah (pengobatan, perawatan luka, dll) :</strong><br>
                        <div class="ml-3">{!! $discharge?->lanjutan_perawatan ? nl2br(e($discharge->lanjutan_perawatan)) : '-' !!}</div>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <strong>3. Aturan diet / nutrisi :</strong><br>
                        <div class="ml-3">{!! $discharge?->aturan_diet ? nl2br(e($discharge->aturan_diet)) : '-' !!}</div>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <strong>4. Obat - obatan yang masih di minum :</strong>
                        <table class="table table-bordered table-sm text-sm mt-1 mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 40%;">Nama Obat</th>
                                    <th style="width: 25%;">Dosis</th>
                                    <th style="width: 35%;">Efek Samping</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($dpObat as $row)
                                    <tr>
                                        <td>{{ $row['nama_obat'] ?? '-' }}</td>
                                        <td>{{ $row['dosis'] ?? '-' }}</td>
                                        <td>{{ $row['efek_samping'] ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">-</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <strong>5. Hasil Lab :</strong><br>
                        <div>{!! $discharge?->hasil_lab ? nl2br(e($discharge->hasil_lab)) : '-' !!}</div>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <strong>Lain - lain ( Surat Keterangan Istirahat ) :</strong><br>
                        <div>{!! $discharge?->lain_lain ? nl2br(e($discharge->lain_lain)) : '-' !!}</div>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <div class="row text-center">
                            <div class="col-md-3"><strong>Tanggal :</strong><br>{{ $dpTglTtd }}</div>
                            <div class="col-md-3"><strong>Pasien / Keluarga :</strong><br>{{ $discharge?->pasien_keluarga ?: '-' }}</div>
                            <div class="col-md-3"><strong>Perawat :</strong><br>{{ $discharge?->perawat ?: '-' }}</div>
                            <div class="col-md-3"><strong>Mengetahui Dokter :</strong><br>{{ $discharge?->dokter ?: '-' }}</div>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <x-slot name="footerSlot">
            <button type="button" wire:click="bukaModal" class="btn btn-sm btn-teal bg-teal">
                <i class="fas {{ $discharge ? 'fa-edit' : 'fa-plus' }}"></i>
                {{ $discharge ? 'Edit Discharge Planning' : 'Isi Discharge Planning' }}
            </button>
            @if ($kunjungan?->kode)
                <a href="{{ route('print.discharge.planning.igd', $kunjungan->kode) }}" target="_blank"
                    class="btn btn-primary btn-sm ml-1">
                    <i class="fas fa-print"></i> Print Discharge Planning (PDF)
                </a>
            @endif
            @if (flash()->message)
                <span class="ml-2 text-{{ flash()->class }}" wire:loading.remove>
                    {{ flash()->message }}
                </span>
            @endif
        </x-slot>
    </x-adminlte-card>

    {{-- Modal Form Discharge Planning --}}
    @if ($showModal)
        <x-modal size="xl" title="Form Lembar Discharge Planning IGD (RM7-IGD)" icon="fas fa-clipboard-check"
            theme="teal" closeAction="tutupModal">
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
                        label="Tanggal ({{ \App\Models\Pengaturan::current()->kotaTtd() }})" />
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
                <button type="button" wire:click="tutupModal" class="btn btn-sm btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="button" wire:click="simpanDischargePlanning" wire:loading.attr="disabled" wire:target="simpanDischargePlanning"
                    class="btn btn-sm btn-success">
                    <span wire:loading.remove wire:target="simpanDischargePlanning"><i class="fas fa-save"></i> Simpan Discharge Planning</span>
                    <span wire:loading wire:target="simpanDischargePlanning"><i class="fas fa-spinner fa-spin"></i> Menyimpan...</span>
                </button>
            </x-slot>
        </x-modal>
    @endif
</div>
