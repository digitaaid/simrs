<div>
    @php
        $sudahDiisi = (bool) ($asesmen?->status_asesmen_perawat || $asesmen?->waktu_asesmen_perawat);
        $kesadaranMap = [
            '1' => 'Sadar Baik/Alert',
            '2' => 'Berespon dengan kata-kata/Voice',
            '3' => 'Hanya berespons jika dirangsang nyeri/pain',
            '4' => 'Pasien tidak sadar/unresponsive',
            '5' => 'Gelisah atau bingung',
            '6' => 'Acute Confusional States',
        ];
        $kesadaranLabel = $asesmen?->tingkat_kesadaran
            ? ($kesadaranMap[(string) $asesmen->tingkat_kesadaran] ?? $asesmen->tingkat_kesadaran)
            : '-';
    @endphp

    <x-adminlte-card theme="primary" title="Pemeriksaan Perawat" icon="fas fa-user-nurse">
        @if (flash()->message)
            <x-adminlte-alert theme="{{ flash()->class }}" title="{{ flash()->class }} !" dismissable>
                {{ flash()->message }}
            </x-adminlte-alert>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                @if ($sudahDiisi)
                    <span class="badge badge-success"><i class="fas fa-check"></i> Sudah Diisi</span>
                @else
                    <span class="badge badge-secondary">Belum Diisi</span>
                @endif
            </div>
            <div>
                <button type="button" wire:click="bukaModal" wire:loading.attr="disabled" wire:target="bukaModal"
                    class="btn btn-sm btn-primary">
                    <span wire:loading.remove wire:target="bukaModal">
                        <i class="fas {{ $sudahDiisi ? 'fa-edit' : 'fa-plus' }}"></i>
                    </span>
                    <span wire:loading wire:target="bukaModal">
                        <span class="spinner-border spinner-border-sm" role="status"></span>
                    </span>
                    {{ $sudahDiisi ? 'Edit Pemeriksaan Perawat' : 'Isi Pemeriksaan Perawat' }}
                </button>
                @if ($kodebooking)
                    <a href="{{ route('print.asesmen.keperawatan.rajal', $kodebooking) }}" target="_blank"
                        class="btn btn-info btn-sm ml-1">
                        <i class="fas fa-print"></i> Print PDF
                    </a>
                @endif
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-sm text-sm mb-0">
                <tr>
                    <th colspan="4" class="text-center bg-light">ASESMEN KEPERAWATAN RAWAT JALAN (PEMERIKSAAN PERAWAT)</th>
                </tr>
                <tr>
                    <td style="width: 22%;"><strong>Waktu Asesmen</strong></td>
                    <td style="width: 28%;">
                        {{ $asesmen?->waktu_asesmen_perawat ? \Carbon\Carbon::parse($asesmen->waktu_asesmen_perawat)->format('d-m-Y H:i') . ' WIB' : '-' }}
                    </td>
                    <td style="width: 20%;"><strong>Perawat Pemeriksa</strong></td>
                    <td style="width: 30%;">{{ $asesmen?->pic_perawat ?: '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Subjective (S)</strong></td>
                    <td colspan="3">
                        Sumber Data: {{ $asesmen?->sumber_data ?: '-' }} |
                        Pernah Berobat: {{ $asesmen?->pernah_berobat ?: '-' }}<br>
                        Keluhan Utama: {{ $asesmen?->keluhan_utama ?: '-' }}<br>
                        Riwayat Pengobatan: {{ $asesmen?->riwayat_pengobatan ?: '-' }} |
                        Riwayat Penyakit: {{ $asesmen?->riwayat_penyakit ?: '-' }} |
                        Riwayat Alergi: {{ $asesmen?->riwayat_alergi ?: '-' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Objective (O) - TTV</strong></td>
                    <td colspan="3">
                        Nadi: {{ $asesmen?->denyut_jantung ?: '-' }} bpm |
                        RR: {{ $asesmen?->pernapasan ?: '-' }} spm |
                        TD: {{ $asesmen?->sistole ?: '-' }}/{{ $asesmen?->distole ?: '-' }} mmHg |
                        Suhu: {{ $asesmen?->suhu ?: '-' }} &deg;C |
                        BB/TB: {{ $asesmen?->berat_badan ?: '-' }} kg / {{ $asesmen?->tinggi_badan ?: '-' }} cm |
                        BSA/BMI: {{ $asesmen?->bsa ?: '-' }} / {{ $asesmen?->bmi ?: '-' }} |
                        Kesadaran: {{ $kesadaranLabel }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Pemeriksaan Fisik</strong></td>
                    <td colspan="3">{!! $asesmen?->pemeriksaan_fisik_perawat ? nl2br(e($asesmen->pemeriksaan_fisik_perawat)) : '-' !!}</td>
                </tr>
                <tr>
                    <td><strong>Penunjang</strong></td>
                    <td colspan="3">
                        Lab: {{ $asesmen?->pemeriksaan_lab ?: '-' }} |
                        Rad: {{ $asesmen?->pemeriksaan_rad ?: '-' }} |
                        Lainnya: {{ $asesmen?->pemeriksaan_penunjang ?: '-' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Diagnosa Keperawatan (A)</strong></td>
                    <td colspan="3">{!! $asesmen?->diagnosa_keperawatan ? nl2br(e($asesmen->diagnosa_keperawatan)) : '-' !!}</td>
                </tr>
                <tr>
                    <td><strong>Planning (P)</strong></td>
                    <td colspan="3">
                        Rencana: {{ $asesmen?->rencana_keperawatan ?: '-' }}<br>
                        Tindakan: {{ $asesmen?->tindakan_keperawatan ?: '-' }}<br>
                        Evaluasi: {{ $asesmen?->evaluasi_keperawatan ?: '-' }}
                    </td>
                </tr>
            </table>
        </div>

        <x-slot name="footerSlot">
            <button type="button" wire:click="bukaModal" wire:loading.attr="disabled" wire:target="bukaModal"
                class="btn btn-sm btn-primary">
                <span wire:loading.remove wire:target="bukaModal">
                    <i class="fas {{ $sudahDiisi ? 'fa-edit' : 'fa-plus' }}"></i>
                </span>
                <span wire:loading wire:target="bukaModal">
                    <span class="spinner-border spinner-border-sm" role="status"></span>
                </span>
                {{ $sudahDiisi ? 'Edit Pemeriksaan Perawat' : 'Isi Pemeriksaan Perawat' }}
            </button>
            @if ($kodebooking)
                <a href="{{ route('print.asesmen.keperawatan.rajal', $kodebooking) }}" target="_blank"
                    class="btn btn-info btn-sm ml-1">
                    <i class="fas fa-print"></i> Print Pemeriksaan Perawat (PDF)
                </a>
            @endif
            @if (flash()->message)
                <span class="ml-2 text-{{ flash()->class }}" wire:loading.remove>
                    {{ flash()->message }}
                </span>
            @endif
        </x-slot>
    </x-adminlte-card>

    @if ($showModal)
        <x-modal size="xl" title="Form Pemeriksaan Perawat Rawat Jalan" icon="fas fa-user-nurse" theme="primary"
            closeAction="tutupModal">
            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    <ul class="mb-0 pl-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <input type="hidden" name="kodebooking" wire:model="kodebooking">
            <input type="hidden" name="antrian_id" wire:model="antrian_id">
            <input type="hidden" name="kodekunjungan" wire:model="kodekunjungan">
            <input type="hidden" name="kunjungan_id" wire:model="kunjungan_id">

            <h6>Subjective (S) - Keluhan Utama & Riwayat Penyakit</h6>
            <div class="row">
                <div class="col-md-6">
                    <x-adminlte-select name="sumber_data" label="Sumber Data" fgroup-class="row"
                        label-class="text-left col-3" igroup-size="sm" igroup-class="col-9" wire:model="sumber_data">
                        <option value=null disabled>Pilih Sumber Data</option>
                        <option>Pasien Sendiri / Autoanamase</option>
                        <option>Keluarga / Alloanamnesa</option>
                    </x-adminlte-select>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-4"><b>Riwayat Pernah Berobat :</b></div>
                        <div class="col-md-3">
                            <div class="custom-control custom-radio">
                                <input class="custom-control-input" type="radio" id="pernahberobat1"
                                    name="pernah_berobat" value="Iya" wire:model="pernah_berobat">
                                <label for="pernahberobat1" class="custom-control-label">Iya</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="custom-control custom-radio">
                                <input class="custom-control-input" type="radio" id="pernahberobat2"
                                    name="pernah_berobat" value="Tidak" wire:model="pernah_berobat">
                                <label for="pernahberobat2" class="custom-control-label">Tidak</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <x-adminlte-textarea igroup-size="sm" rows=4 label="Keluhan Utama" name="keluhan_utama"
                        wire:model="keluhan_utama" />
                </div>
                <div class="col-md-6">
                    <x-adminlte-textarea igroup-size="sm" rows=4 label="Riwayat Pengobatan" name="riwayat_pengobatan"
                        wire:model="riwayat_pengobatan" />
                </div>
                <div class="col-md-6">
                    <x-adminlte-textarea igroup-size="sm" rows=3 label="Riwayat Penyakit" name="riwayat_penyakit"
                        wire:model="riwayat_penyakit" />
                </div>
                <div class="col-md-6">
                    <x-adminlte-textarea igroup-size="sm" rows=3 label="Riwayat Alergi" name="riwayat_alergi"
                        wire:model="riwayat_alergi" />
                </div>
            </div>

            <h6>Objective (O) - Pemeriksaan Fisik</h6>
            <div class="row">
                <div class="col-md-6">
                    <x-adminlte-input name="denyut_jantung" label="Denyut Jantung" igroup-size="sm" type="number"
                        fgroup-class="row" label-class="text-left col-5" igroup-class="col-7"
                        wire:model="denyut_jantung">
                        <x-slot name="appendSlot">
                            <div class="input-group-text bg-secondary">
                                bpm
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                    <x-adminlte-input name="pernapasan" label="Pernapasan" igroup-size="sm" fgroup-class="row"
                        label-class="text-left col-5" igroup-class="col-7" type="number" wire:model="pernapasan">
                        <x-slot name="appendSlot">
                            <div class="input-group-text bg-secondary">
                                spm
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                    <x-adminlte-input name="sistole" label="Sistole" igroup-size="sm" fgroup-class="row"
                        label-class="text-left col-5" igroup-class="col-7" type="number" wire:model="sistole">
                        <x-slot name="appendSlot">
                            <div class="input-group-text bg-secondary">
                                mmHg
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                    <x-adminlte-input name="distole" label="Diastole" igroup-size="sm" fgroup-class="row"
                        label-class="text-left col-5" igroup-class="col-7" type="number" wire:model="distole">
                        <x-slot name="appendSlot">
                            <div class="input-group-text bg-secondary">
                                mmHg
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                </div>
                <div class="col-md-6">
                    <x-adminlte-input name="suhu" label="Suhu Tubuh" igroup-size="sm" fgroup-class="row"
                        label-class="text-left col-5" igroup-class="col-7" wire:model="suhu">
                        <x-slot name="appendSlot">
                            <div class="input-group-text bg-secondary">
                                celcius
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                    <x-adminlte-input name="berat_badan" label="Berat Badan" igroup-size="sm" fgroup-class="row"
                        label-class="text-left col-5" igroup-class="col-7" type="number"
                        wire:model.live="berat_badan" wire:change="calculateBsa">
                        <x-slot name="appendSlot">
                            <div class="input-group-text bg-secondary">
                                kg
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                    <x-adminlte-input name="tinggi_badan" type="number" label="Tinggi Badan" fgroup-class="row"
                        label-class="text-left col-5" igroup-size="sm" igroup-class="col-7"
                        wire:model.live="tinggi_badan" wire:change="calculateBsa">
                        <x-slot name="appendSlot">
                            <div class="input-group-text bg-secondary">
                                cm
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                    <x-adminlte-input name="bsa" label="Index BSA (m2)" fgroup-class="row"
                        label-class="text-left col-5" igroup-size="sm" igroup-class="col-7" readonly
                        wire:model="bsa">
                        <x-slot name="appendSlot">
                            <div class="input-group-text bg-secondary">
                                kg/m2
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                    <x-adminlte-input name="bmi" label="Index BMI" fgroup-class="row"
                        label-class="text-left col-5" igroup-size="sm" igroup-class="col-7" readonly
                        wire:model="bmi">
                        <x-slot name="appendSlot">
                            <div class="input-group-text bg-secondary">
                                m/kg
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                </div>
            </div>

            <x-adminlte-select name="tingkat_kesadaran" label="Tingkat Kesadaran" wire:model="tingkat_kesadaran">
                <option value=null disabled>Pilih Tingkat Kesadaran</option>
                <option value="1">Sadar Baik/Alert</option>
                <option value="2">Berespon dengan kata-kata/Voice</option>
                <option value="3">Hanya berespons jika dirangsang nyeri/pain</option>
                <option value="4">Pasien tidak sadar/unresponsive</option>
                <option value="5">Gelisah atau bingung</option>
                <option value="6">Acute Confusional States</option>
            </x-adminlte-select>
            <x-adminlte-textarea igroup-size="sm" rows=4 label="Pemeriksaan Fisik Perawat *"
                name="pemeriksaan_fisik_perawat" wire:model="pemeriksaan_fisik_perawat" />

            <h6>Expertise Laboratorium, Radiologi, & Penunjang Lainnya</h6>
            <div class="row">
                <div class="col-md-4">
                    <x-adminlte-textarea igroup-size="sm" rows=4 label="Hasil Pemeriksaan Laboratorium"
                        name="pemeriksaan_lab" wire:model="pemeriksaan_lab"></x-adminlte-textarea>
                </div>
                <div class="col-md-4">
                    <x-adminlte-textarea igroup-size="sm" rows=4 label="Hasil Pemeriksaan Radiologi"
                        name="pemeriksaan_rad" wire:model="pemeriksaan_rad"></x-adminlte-textarea>
                </div>
                <div class="col-md-4">
                    <x-adminlte-textarea igroup-size="sm" rows=4 label="Hasil Pemeriksaan Penunjang Lainnya"
                        name="pemeriksaan_penunjang" wire:model="pemeriksaan_penunjang"></x-adminlte-textarea>
                </div>
            </div>

            <h6>Assessment (A)</h6>
            <x-adminlte-textarea igroup-size="sm" rows=3 label="Diagnosa Keperawatan *" name="diagnosa_keperawatan"
                wire:model="diagnosa_keperawatan"></x-adminlte-textarea>

            <h6>Planning (P)</h6>
            <x-adminlte-textarea igroup-size="sm" rows=3 label="Rencana Keperawatan" name="rencana_keperawatan"
                wire:model="rencana_keperawatan"></x-adminlte-textarea>
            <x-adminlte-textarea igroup-size="sm" rows=3 label="Tindakan Keperawatan" name="tindakan_keperawatan"
                wire:model="tindakan_keperawatan"></x-adminlte-textarea>
            <x-adminlte-textarea igroup-size="sm" rows=3 label="Evaluasi Keperawatan" name="evaluasi_keperawatan"
                wire:model="evaluasi_keperawatan"></x-adminlte-textarea>

            <h6>Tanda Tangan Perawat Yang Memeriksa</h6>
            <div class="row">
                <div class="col-md-6">
                    <x-adminlte-select name="user_perawat" label="Perawat" fgroup-class="row"
                        label-class="text-left col-3" igroup-size="sm" igroup-class="col-9" wire:model="user_perawat">
                        <option value=null disabled>Pilih Perawat</option>
                        @foreach ($perawats as $id => $item)
                            <option value="{{ $id }}">{{ $item }}</option>
                        @endforeach
                    </x-adminlte-select>
                </div>
            </div>

            <x-slot name="footerSlot">
                <button type="button" wire:click="tutupModal" wire:loading.attr="disabled"
                    class="btn btn-sm btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="button" wire:click="simpanAsesmen" wire:loading.attr="disabled"
                    wire:target="simpanAsesmen"
                    wire:confirm="Apakah anda ingin menyimpan asesmen ini ?" class="btn btn-sm btn-success">
                    <span wire:loading.remove wire:target="simpanAsesmen">
                        <i class="fas fa-save"></i> Simpan Pemeriksaan Perawat
                    </span>
                    <span wire:loading wire:target="simpanAsesmen">
                        <span class="spinner-border spinner-border-sm" role="status"></span> Menyimpan ...
                    </span>
                </button>
            </x-slot>
        </x-modal>
    @endif
</div>
