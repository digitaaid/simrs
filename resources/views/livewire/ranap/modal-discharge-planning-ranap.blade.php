<div>
    <x-loading-overlay />
    <x-adminlte-card theme="primary" title="Rencana Pemulangan Pasien / Discharge Planning (RM11-RI)"
        icon="fas fa-clipboard-check">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                @if ($planning)
                    <span class="badge badge-success"><i class="fas fa-check"></i> Sudah Diisi</span>
                @else
                    <span class="badge badge-secondary">Belum Diisi</span>
                @endif
            </div>
            <div>
                <button type="button" wire:click="bukaModal" class="btn btn-sm btn-primary">
                    <i class="fas {{ $planning ? 'fa-edit' : 'fa-plus' }}"></i>
                    {{ $planning ? 'Edit Discharge Planning' : 'Isi Discharge Planning' }}
                </button>
                @if ($planning)
                    <button type="button" wire:click="hapus"
                        wire:confirm="Apakah anda yakin ingin menghapus data Discharge Planning ini?"
                        class="btn btn-sm btn-danger ml-1">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                @endif
                @if ($kunjungan?->kode)
                    <a href="{{ route('print.dischargeplanningranap') }}?kode={{ $kunjungan->kode }}" target="_blank"
                        class="btn btn-info btn-sm ml-1">
                        <i class="fas fa-print"></i> Print PDF
                    </a>
                @endif
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-sm text-sm mb-0">
                <tr>
                    <th colspan="4" class="text-center bg-light">RENCANA PEMULANGAN PASIEN (DISCHARGE PLANNING)</th>
                </tr>
                <tr>
                    <td style="width: 20%;"><strong>Tgl Masuk</strong></td>
                    <td style="width: 30%;">
                        {{ $planning?->tgl_masuk ? $planning->tgl_masuk->format('d-m-Y') : ($kunjungan->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('d-m-Y') : '-') }}
                        @if ($planning?->jam_masuk)
                            ({{ $planning->jam_masuk }} WIB)
                        @endif
                    </td>
                    <td style="width: 20%;"><strong>Ruang Rawat / Kelas</strong></td>
                    <td style="width: 30%;">{{ $planning?->ruang_rawat ?: ($kunjungan->units?->nama ?? '-') }}</td>
                </tr>
                <tr>
                    <td><strong>Dokter DPJP</strong></td>
                    <td colspan="3">{{ $planning?->dokter_dpjp ?: ($kunjungan->dokters?->nama ?? '-') }}</td>
                </tr>
                <tr>
                    <th colspan="4" class="bg-light">SAAT MASUK RUMAH SAKIT</th>
                </tr>
                <tr>
                    <td><strong>Alasan Masuk Klinik</strong></td>
                    <td colspan="3">{!! $planning?->alasan_masuk_klinik ? nl2br(e($planning->alasan_masuk_klinik)) : '-' !!}</td>
                </tr>
                <tr>
                    <td><strong>Diagnosa Medis</strong></td>
                    <td colspan="3">{!! $planning?->diagnosa_medis ? nl2br(e($planning->diagnosa_medis)) : '-' !!}</td>
                </tr>
                <tr>
                    <td><strong>Estimasi / Rencana Pemulangan</strong></td>
                    <td colspan="3">{!! $planning?->estimasi_rencana_pemulangan ? nl2br(e($planning->estimasi_rencana_pemulangan)) : '-' !!}</td>
                </tr>
                @if ($planning)
                    <tr>
                        <th colspan="4" class="bg-light">KETERANGAN RENCANA PEMULANGAN</th>
                    </tr>
                    <tr>
                        <td><strong>1. Pengaruh Rawat Inap</strong></td>
                        <td colspan="3">
                            <div>• Pasien &amp; Keluarga: <strong>{{ $planning->pengaruh_pasien_keluarga ?: '-' }}</strong>
                                {{ $planning->pengaruh_pasien_keluarga_ket ? "({$planning->pengaruh_pasien_keluarga_ket})" : '' }}
                            </div>
                            <div>• Pekerjaan / Sekolah: <strong>{{ $planning->pengaruh_pekerjaan ?: '-' }}</strong>
                                {{ $planning->pengaruh_pekerjaan_ket ? "({$planning->pengaruh_pekerjaan_ket})" : '' }}
                            </div>
                            <div>• Keuangan: <strong>{{ $planning->pengaruh_keuangan ?: '-' }}</strong>
                                {{ $planning->pengaruh_keuangan_ket ? "({$planning->pengaruh_keuangan_ket})" : '' }}
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>3. Bantuan Diperlukan</strong></td>
                        <td colspan="3">
                            @php
                                $bantuanList = is_array($planning->bantuan_diperlukan) ? $planning->bantuan_diperlukan : [];
                                if ($planning->bantuan_lainnya) {
                                    $bantuanList[] = $planning->bantuan_lainnya;
                                }
                            @endphp
                            {{ !empty($bantuanList) ? implode(', ', $bantuanList) : '-' }}
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Perawat (TTD)</strong></td>
                        <td colspan="3">
                            {{ $planning->tgl_ttd ? $planning->tgl_ttd->translatedFormat('d F Y') : '-' }}
                            &mdash; <strong>{{ $planning->nama_perawat ?: '-' }}</strong>
                        </td>
                    </tr>
                @endif
            </table>
        </div>

        <x-slot name="footerSlot">
            <button type="button" wire:click="bukaModal" class="btn btn-sm btn-primary">
                <i class="fas {{ $planning ? 'fa-edit' : 'fa-plus' }}"></i>
                {{ $planning ? 'Edit Discharge Planning' : 'Isi Discharge Planning' }}
            </button>
            @if ($kunjungan?->kode)
                <a href="{{ route('print.dischargeplanningranap') }}?kode={{ $kunjungan->kode }}" target="_blank"
                    class="btn btn-info btn-sm ml-1">
                    <i class="fas fa-print"></i> Print PDF
                </a>
            @endif
            @if (flash()->message)
                <span class="ml-2 text-{{ flash()->class }}" wire:loading.remove>
                    {{ flash()->message }}
                </span>
            @endif
        </x-slot>
    </x-adminlte-card>

    {{-- Modal Form Discharge Planning (RM11-RI) --}}
    @if ($showModal)
        <x-modal size="xl" title="Form Rencana Pemulangan Pasien / Discharge Planning (RM11-RI)"
            icon="fas fa-clipboard-check" theme="primary" closeAction="tutupModal">

            <div class="row">
                <div class="col-md-3">
                    <x-adminlte-input wire:model="tgl_masuk" type="date" igroup-size="sm" name="dp_tgl_masuk"
                        label="Tgl Masuk" />
                </div>
                <div class="col-md-2">
                    <x-adminlte-input wire:model="jam_masuk" igroup-size="sm" name="dp_jam_masuk"
                        label="Jam (WIB)" placeholder="09.00" />
                </div>
                <div class="col-md-3">
                    <x-adminlte-input wire:model="ruang_rawat" igroup-size="sm" name="dp_ruang_rawat"
                        label="Ruang Rawat / Kelas" />
                </div>
                <div class="col-md-4">
                    <x-adminlte-select wire:model="dokter_dpjp" igroup-size="sm" name="dp_dokter_dpjp"
                        label="Dokter DPJP">
                        <option value="">-- Pilih Dokter DPJP --</option>
                        @foreach ($dokters as $namaDokter)
                            <option value="{{ $namaDokter }}">{{ $namaDokter }}</option>
                        @endforeach
                    </x-adminlte-select>
                </div>
            </div>

            <hr class="my-2">
            <h6 class="font-weight-bold text-primary mb-2">SAAT MASUK RUMAH SAKIT</h6>
            <div class="row">
                <div class="col-md-4">
                    <x-adminlte-textarea wire:model="alasan_masuk_klinik" rows="2" igroup-size="sm"
                        name="dp_alasan_masuk_klinik" label="Alasan Masuk Klinik" />
                </div>
                <div class="col-md-4">
                    <x-adminlte-textarea wire:model="diagnosa_medis" rows="2" igroup-size="sm"
                        name="dp_diagnosa_medis" label="Diagnosa Medis" />
                </div>
                <div class="col-md-4">
                    <x-adminlte-textarea wire:model="estimasi_rencana_pemulangan" rows="2" igroup-size="sm"
                        name="dp_estimasi_rencana_pemulangan" label="Estimasi / Rencana Pemulangan Pasien" />
                </div>
            </div>

            <hr class="my-2">
            <h6 class="font-weight-bold text-primary mb-2">KETERANGAN RENCANA PEMULANGAN</h6>

            {{-- 1. Pengaruh Rawat Inap --}}
            <div class="border rounded p-2 mb-2">
                <label class="font-weight-bold d-block mb-1">1. Pengaruh Rawat Inap terhadap :</label>
                <div class="row mb-1 align-items-center">
                    <div class="col-md-4">• Pasien dan Keluarga Pasien</div>
                    <div class="col-md-3">
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="dp_p1a_t" wire:model.live="pengaruh_pasien_keluarga" value="Tidak" class="custom-control-input">
                            <label class="custom-control-label" for="dp_p1a_t">Tidak</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="dp_p1a_y" wire:model.live="pengaruh_pasien_keluarga" value="Ya" class="custom-control-input">
                            <label class="custom-control-label" for="dp_p1a_y">Ya</label>
                        </div>
                    </div>
                    <div class="col-md-5">
                        @if ($pengaruh_pasien_keluarga === 'Ya')
                            <input type="text" class="form-control form-control-sm" wire:model="pengaruh_pasien_keluarga_ket" placeholder="Jelaskan...">
                        @endif
                    </div>
                </div>
                <div class="row mb-1 align-items-center">
                    <div class="col-md-4">• Pekerjaan / Sekolah</div>
                    <div class="col-md-3">
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="dp_p1b_t" wire:model.live="pengaruh_pekerjaan" value="Tidak" class="custom-control-input">
                            <label class="custom-control-label" for="dp_p1b_t">Tidak</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="dp_p1b_y" wire:model.live="pengaruh_pekerjaan" value="Ya" class="custom-control-input">
                            <label class="custom-control-label" for="dp_p1b_y">Ya</label>
                        </div>
                    </div>
                    <div class="col-md-5">
                        @if ($pengaruh_pekerjaan === 'Ya')
                            <input type="text" class="form-control form-control-sm" wire:model="pengaruh_pekerjaan_ket" placeholder="Jelaskan...">
                        @endif
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-md-4">• Keuangan</div>
                    <div class="col-md-3">
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="dp_p1c_t" wire:model.live="pengaruh_keuangan" value="Tidak" class="custom-control-input">
                            <label class="custom-control-label" for="dp_p1c_t">Tidak</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="dp_p1c_y" wire:model.live="pengaruh_keuangan" value="Ya" class="custom-control-input">
                            <label class="custom-control-label" for="dp_p1c_y">Ya</label>
                        </div>
                    </div>
                    <div class="col-md-5">
                        @if ($pengaruh_keuangan === 'Ya')
                            <input type="text" class="form-control form-control-sm" wire:model="pengaruh_keuangan_ket" placeholder="Jelaskan...">
                        @endif
                    </div>
                </div>
            </div>

            {{-- 2. Antisipasi --}}
            <div class="border rounded p-2 mb-2">
                <div class="row align-items-center">
                    <div class="col-md-5 font-weight-bold">2. Antisipasi terhadap masalah saat pulang :</div>
                    <div class="col-md-3">
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="dp_p2_t" wire:model.live="antisipasi_masalah" value="Tidak" class="custom-control-input">
                            <label class="custom-control-label" for="dp_p2_t">Tidak</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="dp_p2_y" wire:model.live="antisipasi_masalah" value="Ya" class="custom-control-input">
                            <label class="custom-control-label" for="dp_p2_y">Ya</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        @if ($antisipasi_masalah === 'Ya')
                            <input type="text" class="form-control form-control-sm" wire:model="antisipasi_masalah_ket" placeholder="Jelaskan...">
                        @endif
                    </div>
                </div>
            </div>

            {{-- 3. Bantuan diperlukan --}}
            <div class="border rounded p-2 mb-2">
                <label class="font-weight-bold d-block mb-1">3. Bantuan diperlukan dalam hal :</label>
                <div class="d-flex flex-wrap">
                    @foreach (\App\Models\DischargePlanningRanap::BANTUAN_OPTIONS as $idx => $opt)
                        <div class="custom-control custom-checkbox mr-3 mb-1">
                            <input type="checkbox" class="custom-control-input" id="dp_bantuan_{{ $idx }}"
                                wire:model="bantuan_diperlukan" value="{{ $opt }}">
                            <label class="custom-control-label" for="dp_bantuan_{{ $idx }}">{{ $opt }}</label>
                        </div>
                    @endforeach
                </div>
                <input type="text" class="form-control form-control-sm mt-1" wire:model="bantuan_lainnya"
                    placeholder="Bantuan lainnya (opsional)...">
            </div>

            {{-- 4. Adakah yang membantu --}}
            <div class="border rounded p-2 mb-2">
                <div class="row align-items-center">
                    <div class="col-md-5 font-weight-bold">4. Adakah yang membantu keperluan diatas :</div>
                    <div class="col-md-3">
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="dp_p4_a" wire:model.live="ada_yang_membantu" value="Ada" class="custom-control-input">
                            <label class="custom-control-label" for="dp_p4_a">Ada</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="dp_p4_t" wire:model.live="ada_yang_membantu" value="Tidak" class="custom-control-input">
                            <label class="custom-control-label" for="dp_p4_t">Tidak</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control form-control-sm" wire:model="ada_yang_membantu_ket"
                            placeholder="Jelaskan...">
                    </div>
                </div>
            </div>

            {{-- 5 - 12 --}}
            @php
                $pertanyaanList = [
                    ['no' => 5, 'field' => 'tinggal_sendiri', 'label' => 'Apakah pasien tinggal sendiri setelah keluar dari Rumah sakit ?', 'placeholder' => 'Jelaskan orang yang akan merawat...'],
                    ['no' => 6, 'field' => 'peralatan_medis', 'label' => 'Apakah pasien mengunakan peralatan medis di rumah setelah keluar Rumah Sakit ? (Cateter, NGT, Double Lumen, Oksigen, dll)', 'placeholder' => 'Jelaskan...'],
                    ['no' => 7, 'field' => 'alat_bantu', 'label' => 'Apakah pasien memerlukan alat bantu setelah keluar dari Rumah Sakit ? (Tongkat, Kursi Roda, Walker, dll)', 'placeholder' => 'Jelaskan...'],
                    ['no' => 8, 'field' => 'perawatan_khusus', 'label' => 'Apakah memerlukan bantuan /perawatan khusus di rumah setelah keluar dari Rumah Sakit ? (Home Care, Home Visit)', 'placeholder' => 'Jelaskan...'],
                    ['no' => 9, 'field' => 'masalah_kebutuhan_pribadi', 'label' => 'Apakah bermasalah dalam memenuhi kebutuhan pribadinya setelah keluar dari Rumah Sakit ? (Makan / Minum, BAB / BAK, dll)', 'placeholder' => 'Jelaskan...'],
                    ['no' => 10, 'field' => 'nyeri_kronis', 'label' => 'Apakah pasien memiliki nyeri kronis dan kelelahan setelah keluar dari Rumah sakit ?', 'placeholder' => 'Jelaskan...'],
                    ['no' => 11, 'field' => 'edukasi_kesehatan', 'label' => 'Apakah pasien dan Keluarga memerlukan edukasi kesehatan setelah keluar dari Rumah Sakit ? (Obat-obatan, Efek samping Obat, Nyeri, Diet, Mencari pertolongan, Follow Up, dll)', 'placeholder' => 'Jelaskan...'],
                    ['no' => 12, 'field' => 'ketrampilan_khusus', 'label' => 'Apakah pasien dan Keluarga memerlukan ketrampilan khusus setelah keluar dari Rumah Sakit ? (Perawatan Luka, Injeksi, Perawatan Bayi, dll)', 'placeholder' => 'Jelaskan...'],
                ];
            @endphp

            @foreach ($pertanyaanList as $q)
                @php
                    $f = $q['field'];
                    $fKet = $f . '_ket';
                @endphp
                <div class="border rounded p-2 mb-2">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <strong>{{ $q['no'] }}.</strong> {{ $q['label'] }}
                        </div>
                        <div class="col-md-2">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="dp_{{ $f }}_t" wire:model.live="{{ $f }}" value="Tidak" class="custom-control-input">
                                <label class="custom-control-label" for="dp_{{ $f }}_t">Tidak</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="dp_{{ $f }}_y" wire:model.live="{{ $f }}" value="Ya" class="custom-control-input">
                                <label class="custom-control-label" for="dp_{{ $f }}_y">Ya</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            @if ($this->{$f} === 'Ya')
                                <input type="text" class="form-control form-control-sm" wire:model="{{ $fKet }}"
                                    placeholder="{{ $q['placeholder'] }}">
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="row mt-2">
                <div class="col-md-6">
                    <x-adminlte-input wire:model="tgl_ttd" type="date" igroup-size="sm" name="dp_tgl_ttd"
                        label="Tanggal TTD ({{ \App\Models\Pengaturan::current()->kotaTtd() }})" />
                </div>
                <div class="col-md-6">
                    <x-adminlte-input wire:model="nama_perawat" igroup-size="sm" name="dp_nama_perawat"
                        label="Nama Perawat" />
                </div>
            </div>

            <x-slot name="footerSlot">
                <button type="button" wire:click="tutupModal" class="btn btn-sm btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="button" wire:click="simpan" class="btn btn-sm btn-success">
                    <i class="fas fa-save"></i> Simpan Discharge Planning
                </button>
            </x-slot>
        </x-modal>
    @endif
</div>
