<div>
    <x-loading-overlay />
    <x-adminlte-card theme="primary" title="Resume Medis Rawat Inap (RM11.1-RI)" icon="fas fa-file-medical-alt">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                @if ($resume)
                    <span class="badge badge-success"><i class="fas fa-check"></i> Sudah Diisi</span>
                @else
                    <span class="badge badge-secondary">Belum Diisi</span>
                @endif
            </div>
            <div>
                <button type="button" wire:click="bukaModal" class="btn btn-sm btn-primary">
                    <i class="fas {{ $resume ? 'fa-edit' : 'fa-plus' }}"></i>
                    {{ $resume ? 'Edit Resume Medis' : 'Isi Resume Medis' }}
                </button>
                @if ($kunjungan?->kode)
                    <a href="{{ route('print.resumeranap') }}?kode={{ $kunjungan->kode }}" target="_blank"
                        class="btn btn-info btn-sm ml-1">
                        <i class="fas fa-print"></i> Print PDF
                    </a>
                @endif
            </div>
        </div>

        @php
            $sekunderItems = is_array($resume?->diagnosis_sekunder_list) ? $resume->diagnosis_sekunder_list : [];
            $tindakanItems = is_array($resume?->tindakan_list) ? $resume->tindakan_list : [];
            $obatItems = is_array($resume?->obat_pulang) ? $resume->obat_pulang : [];
        @endphp

        <div class="table-responsive">
            <table class="table table-bordered table-sm text-sm mb-0">
                <tr>
                    <th colspan="4" class="text-center bg-light">RESUME MEDIS RAWAT INAP (RM11.1-RI)</th>
                </tr>
                <tr>
                    <td style="width: 18%;"><strong>Tgl Masuk</strong></td>
                    <td style="width: 32%;">
                        {{ $resume?->tgl_masuk ? $resume->tgl_masuk->format('d-m-Y') : ($kunjungan->tgl_masuk ? \Carbon\Carbon::parse($kunjungan->tgl_masuk)->format('d-m-Y') : '-') }}
                        @if ($resume?->jam_masuk)
                            ({{ $resume->jam_masuk }} WIB)
                        @endif
                    </td>
                    <td style="width: 18%;"><strong>Tgl Keluar</strong></td>
                    <td style="width: 32%;">
                        {{ $resume?->tgl_keluar ? $resume->tgl_keluar->format('d-m-Y') : ($kunjungan->tgl_pulang ? \Carbon\Carbon::parse($kunjungan->tgl_pulang)->format('d-m-Y') : 'Belum Pulang') }}
                        @if ($resume?->jam_keluar)
                            ({{ $resume->jam_keluar }} WIB)
                        @endif
                    </td>
                </tr>
                <tr>
                    <td><strong>Ruang Rawat / Kelas</strong></td>
                    <td>{{ $resume?->ruang_rawat ?: ($kunjungan->units?->nama ?? '-') }}</td>
                    <td><strong>Dokter DPJP</strong></td>
                    <td>{{ $resume?->dokter_dpjp ?: ($kunjungan->dokters?->nama ?? '-') }}</td>
                </tr>
                <tr>
                    <td><strong>Diagnosis Masuk</strong></td>
                    <td colspan="3">{!! $resume?->diagnosis_masuk ? nl2br(e($resume->diagnosis_masuk)) : '-' !!}</td>
                </tr>
                <tr>
                    <td><strong>Anamnesis / Pemeriksaan Fisik</strong></td>
                    <td colspan="3">
                        @if ($resume?->anamnesis)
                            <div>{!! nl2br(e($resume->anamnesis)) !!}</div>
                        @endif
                        @if ($resume?->pemeriksaan_fisik)
                            <div class="mt-1">{!! nl2br(e($resume->pemeriksaan_fisik)) !!}</div>
                        @endif
                        @if (!$resume?->anamnesis && !$resume?->pemeriksaan_fisik)
                            -
                        @endif
                        <div class="mt-1"><strong>Alergi:</strong> {{ $resume?->riwayat_alergi ?: '-' }}</div>
                    </td>
                </tr>
                <tr>
                    <td><strong>Alasan Pasien Dirawat</strong></td>
                    <td colspan="3">{!! $resume?->alasan_dirawat ? nl2br(e($resume->alasan_dirawat)) : '-' !!}</td>
                </tr>
                <tr>
                    <td><strong>Pemeriksaan Penunjang</strong></td>
                    <td colspan="3">{!! $resume?->pemeriksaan_penunjang ? nl2br(e($resume->pemeriksaan_penunjang)) : '-' !!}</td>
                </tr>
                <tr>
                    <td><strong>Diagnosis Akhir / Utama</strong></td>
                    <td colspan="2">{!! $resume?->diagnosis_primer ? nl2br(e($resume->diagnosis_primer)) : '-' !!}</td>
                    <td><strong>ICD-10:</strong> {{ $resume?->kode_icd10_utama ?: '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Diagnosis Sekunder</strong></td>
                    <td colspan="3">
                        @if (!empty($sekunderItems))
                            @foreach ($sekunderItems as $sek)
                                <div>
                                    {{ $sek['diagnosa'] ?? '-' }}
                                    @if (!empty($sek['kode_icd10']))
                                        <span class="badge badge-info ml-1">ICD-10: {{ $sek['kode_icd10'] }}</span>
                                    @endif
                                </div>
                            @endforeach
                        @elseif ($resume?->diagnosis_sekunder)
                            {!! nl2br(e($resume->diagnosis_sekunder)) !!}
                        @else
                            -
                        @endif
                    </td>
                </tr>
                <tr>
                    <td><strong>Tindakan / Operasi</strong></td>
                    <td colspan="3">
                        @if (!empty($tindakanItems))
                            @foreach ($tindakanItems as $tind)
                                <div>
                                    {{ $tind['tindakan'] ?? '-' }}
                                    @if (!empty($tind['tanggal']))
                                        <span class="text-muted">(Tgl: {{ $tind['tanggal'] }})</span>
                                    @endif
                                    @if (!empty($tind['kode_icd9']))
                                        <span class="badge badge-secondary ml-1">ICD-9-CM: {{ $tind['kode_icd9'] }}</span>
                                    @endif
                                </div>
                            @endforeach
                        @elseif ($resume?->tindakan_operasi)
                            {!! nl2br(e($resume->tindakan_operasi)) !!}
                        @else
                            -
                        @endif
                    </td>
                </tr>
                <tr>
                    <td><strong>Pengobatan Selama di Klinik</strong></td>
                    <td colspan="3">{!! $resume?->pengobatan ? nl2br(e($resume->pengobatan)) : '-' !!}</td>
                </tr>
                <tr>
                    <td><strong>Kondisi Saat Pulang</strong></td>
                    <td>{{ $resume?->kondisi_pulang ?: '-' }}</td>
                    <td><strong>Cara Pulang</strong></td>
                    <td>
                        @php
                            $caraMap = \App\Models\ResumeRanap::CARA_PULANG_OPTIONS;
                            $caraLabel = $caraMap[$resume?->cara_pulang ?? ''] ?? ($resume?->cara_pulang ?: '-');
                        @endphp
                        {{ $caraLabel }}
                        @if ($resume?->cara_pulang == '3' && $resume?->dirujukke)
                            ({{ $resume->dirujukke }})
                        @elseif ($resume?->cara_pulang == '6' && $resume?->cara_pulang_lainnya)
                            ({{ $resume->cara_pulang_lainnya }})
                        @endif
                    </td>
                </tr>
                <tr>
                    <td><strong>Anjuran Setelah Pulang</strong></td>
                    <td colspan="3">
                        Kontrol Poliklinik: <strong>{{ $resume?->anjuran_kontrol_poli ?: '-' }}</strong> |
                        Tanggal: <strong>{{ $resume?->tgl_kontrol ? $resume->tgl_kontrol->format('d-m-Y') : '-' }}</strong> |
                        Jam: <strong>{{ $resume?->jam_kontrol ? $resume->jam_kontrol . ' WIB' : '-' }}</strong>
                    </td>
                </tr>
                <tr>
                    <td><strong>Obat Yang Dibawa Pulang</strong></td>
                    <td colspan="3" class="p-0">
                        <table class="table table-bordered table-sm mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 5%;">No</th>
                                    <th>Nama Obat</th>
                                    <th>Dosis</th>
                                    <th>Aturan Pakai</th>
                                    <th>Jumlah</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($obatItems as $idx => $obat)
                                    <tr>
                                        <td class="text-center">{{ $idx + 1 }}</td>
                                        <td>{{ $obat['nama_obat'] ?? '-' }}</td>
                                        <td>{{ $obat['dosis'] ?? '-' }}</td>
                                        <td>{{ $obat['aturan_pakai'] ?? '-' }}</td>
                                        <td>{{ $obat['jumlah'] ?? '-' }}</td>
                                        <td>{{ $obat['keterangan'] ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Belum ada obat pulang.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        <x-slot name="footerSlot">
            <button type="button" wire:click="bukaModal" class="btn btn-sm btn-primary">
                <i class="fas {{ $resume ? 'fa-edit' : 'fa-plus' }}"></i>
                {{ $resume ? 'Edit Resume Medis' : 'Isi Resume Medis' }}
            </button>
            @if ($kunjungan?->kode)
                <a href="{{ route('print.resumeranap') }}?kode={{ $kunjungan->kode }}" target="_blank"
                    class="btn btn-info btn-sm ml-1">
                    <i class="fas fa-print"></i> Print Resume Medis (PDF)
                </a>
            @endif
            @if (flash()->message)
                <span class="ml-2 text-{{ flash()->class }}" wire:loading.remove>
                    {{ flash()->message }}
                </span>
            @endif
        </x-slot>
    </x-adminlte-card>

    {{-- Modal Form Resume Medis Rawat Inap (RM11.1-RI) --}}
    @if ($showModal)
        <x-modal size="xl" title="Form Resume Medis Rawat Inap (RM11.1-RI)" icon="fas fa-file-medical-alt"
            theme="primary" closeAction="tutupModal">

            {{-- Bagian 1: Identitas Rawat Inap --}}
            <div class="row">
                <div class="col-md-3">
                    <x-adminlte-input wire:model="tgl_masuk" type="date" igroup-size="sm" name="rm11_tgl_masuk"
                        label="Tgl Masuk" />
                </div>
                <div class="col-md-3">
                    <x-adminlte-input wire:model="jam_masuk" igroup-size="sm" name="rm11_jam_masuk"
                        label="Jam Masuk (WIB)" placeholder="cth: 09.00" />
                </div>
                <div class="col-md-3">
                    <x-adminlte-input wire:model="tgl_keluar" type="date" igroup-size="sm" name="rm11_tgl_keluar"
                        label="Tgl Keluar" />
                </div>
                <div class="col-md-3">
                    <x-adminlte-input wire:model="jam_keluar" igroup-size="sm" name="rm11_jam_keluar"
                        label="Jam Keluar (WIB)" placeholder="cth: 16.00" />
                </div>
                <div class="col-md-6">
                    <x-adminlte-input wire:model="ruang_rawat" igroup-size="sm" name="rm11_ruang_rawat"
                        label="Ruang Rawat / Kelas" placeholder="cth: Kelinci 2" />
                </div>
                <div class="col-md-6">
                    <x-adminlte-select wire:model="dokter_dpjp" igroup-size="sm" name="rm11_dokter_dpjp"
                        label="Dokter DPJP">
                        <option value="">-- Pilih Dokter DPJP --</option>
                        @foreach ($dokters as $namaDokter)
                            <option value="{{ $namaDokter }}">{{ $namaDokter }}</option>
                        @endforeach
                    </x-adminlte-select>
                </div>
            </div>

            <hr class="my-2">

            {{-- Bagian 2: Diagnosis Masuk, Anamnesis, Fisik, Penunjang --}}
            <x-adminlte-textarea igroup-size="sm" rows="2" label="Diagnosis Masuk" name="rm11_diagnosis_masuk"
                wire:model="diagnosis_masuk" placeholder="Diagnosis saat masuk rawat inap..." />

            <div class="row">
                <div class="col-md-6">
                    <x-adminlte-textarea igroup-size="sm" rows="3" label="Anamnesis" name="rm11_anamnesis"
                        wire:model="anamnesis" placeholder="Keluhan utama dan riwayat perjalanan penyakit..." />
                </div>
                <div class="col-md-6">
                    <x-adminlte-textarea igroup-size="sm" rows="3" label="Pemeriksaan Fisik"
                        name="rm11_pemeriksaan_fisik" wire:model="pemeriksaan_fisik"
                        placeholder="KU, TTV (TD, N, R, S, SpO2), pemeriksaan fisik..." />
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <x-adminlte-input wire:model="riwayat_alergi" igroup-size="sm" name="rm11_riwayat_alergi"
                        label="Alergi" placeholder="cth: - / Tidak Ada / Nama Obat" />
                </div>
                <div class="col-md-8">
                    <x-adminlte-input wire:model="alasan_dirawat" igroup-size="sm" name="rm11_alasan_dirawat"
                        label="Alasan Pasien Dirawat" placeholder="Alasan indikasi rawat inap..." />
                </div>
            </div>

            <x-adminlte-textarea igroup-size="sm" rows="3" label="Pemeriksaan Penunjang (Lab, Rontgen, dll)"
                name="rm11_pemeriksaan_penunjang" wire:model="pemeriksaan_penunjang"
                placeholder="Hasil Lab (Hb, Ht, Trombo, Leuko, GDS, dll), Echo, USG, Rontgen..." />

            <hr class="my-2">

            {{-- Bagian 3: Diagnosis Akhir / Utama & Sekunder + Kode ICD-10 --}}
            <div class="row">
                <div class="col-md-8">
                    <x-adminlte-input wire:model="diagnosis_primer" igroup-size="sm" name="rm11_diagnosis_primer"
                        label="Diagnosis Akhir / Utama" placeholder="Diagnosis utama mengacu ICD-10..." />
                </div>
                <div class="col-md-4 position-relative">
                    <x-adminlte-input wire:model="kode_icd10_utama" igroup-size="sm" name="rm11_kode_icd10_utama"
                        label="Kode ICD-10 Utama" placeholder="Ketik min 3 huruf untuk cari..."
                        wire:keyup.debounce.300ms="cariIcdUtama" />
                    @if ($searchingIcdUtama && !empty($icdUtamaResults))
                        <x-search-table :isSearching="$searchingIcdUtama" :data="$icdUtamaResults" :columns="['Kode', 'Nama Diagnosa']"
                            clickEvent="pilihIcdUtama" />
                    @endif
                </div>
            </div>

            <label class="d-block text-sm font-weight-bold mb-1">Diagnosis Sekunder</label>
            @foreach ($diagnosis_sekunder_list as $index => $item)
                <div class="row no-gutters mb-2 align-items-start" wire:key="rm11-sekunder-{{ $index }}">
                    <div class="col-md-7 pr-2">
                        <x-adminlte-input wire:model="diagnosis_sekunder_list.{{ $index }}.diagnosa"
                            name="diagnosis_sekunder_list[{{ $index }}][diagnosa]" igroup-size="sm"
                            fgroup-class="mb-0" placeholder="Diagnosis sekunder {{ $index + 1 }}" />
                    </div>
                    <div class="col-md-4 pr-2 position-relative">
                        <x-adminlte-input wire:model="diagnosis_sekunder_list.{{ $index }}.kode_icd10"
                            name="diagnosis_sekunder_list[{{ $index }}][kode_icd10]" igroup-size="sm"
                            fgroup-class="mb-0" placeholder="Kode ICD-10 (cari / ketik)"
                            wire:keyup.debounce.300ms="cariIcdSekunder({{ $index }})" />
                        @if (!empty($searchingIcdSekunder[$index]) && !empty($icdSekunderResults[$index]))
                            <x-search-table :isSearching="$searchingIcdSekunder[$index]" :data="$icdSekunderResults[$index]" :columns="['Kode', 'Nama Diagnosa']"
                                clickEvent="pilihIcdSekunder" :parameter="$index" />
                        @endif
                    </div>
                    <div class="col-md-1">
                        <button type="button" wire:click.prevent="removeDiagnosisSekunder({{ $index }})"
                            class="btn btn-danger btn-sm btn-block" title="Hapus baris">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            @endforeach
            <button type="button" wire:click.prevent="addDiagnosisSekunder" class="btn btn-success btn-xs mb-3">
                <i class="fas fa-plus"></i> Tambah Diagnosis Sekunder
            </button>

            {{-- Bagian 4: Tindakan / Operasi + Tanggal + Kode ICD-9-CM --}}
            <label class="d-block text-sm font-weight-bold mb-1">Tindakan / Operasi</label>
            @foreach ($tindakan_list as $index => $item)
                <div class="row no-gutters mb-2 align-items-start" wire:key="rm11-tindakan-{{ $index }}">
                    <div class="col-md-5 pr-2">
                        <x-adminlte-input wire:model="tindakan_list.{{ $index }}.tindakan"
                            name="tindakan_list[{{ $index }}][tindakan]" igroup-size="sm" fgroup-class="mb-0"
                            placeholder="Nama tindakan / operasi {{ $index + 1 }}" />
                    </div>
                    <div class="col-md-3 pr-2">
                        <x-adminlte-input wire:model="tindakan_list.{{ $index }}.tanggal" type="date"
                            name="tindakan_list[{{ $index }}][tanggal]" igroup-size="sm" fgroup-class="mb-0" />
                    </div>
                    <div class="col-md-3 pr-2 position-relative">
                        <x-adminlte-input wire:model="tindakan_list.{{ $index }}.kode_icd9"
                            name="tindakan_list[{{ $index }}][kode_icd9]" igroup-size="sm"
                            fgroup-class="mb-0" placeholder="Kode ICD-9 CM (cari / ketik)"
                            wire:keyup.debounce.300ms="cariIcd9({{ $index }})" />
                        @if (!empty($searchingIcd9[$index]) && !empty($icd9Results[$index]))
                            <x-search-table :isSearching="$searchingIcd9[$index]" :data="$icd9Results[$index]" :columns="['Kode', 'Nama Prosedur']"
                                clickEvent="pilihIcd9" :parameter="$index" />
                        @endif
                    </div>
                    <div class="col-md-1">
                        <button type="button" wire:click.prevent="removeTindakan({{ $index }})"
                            class="btn btn-danger btn-sm btn-block" title="Hapus baris">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            @endforeach
            <button type="button" wire:click.prevent="addTindakan" class="btn btn-success btn-xs mb-3">
                <i class="fas fa-plus"></i> Tambah Tindakan / Operasi
            </button>

            {{-- Bagian 5: Pengobatan Selama di Klinik --}}
            <x-adminlte-textarea igroup-size="sm" rows="3" label="Pengobatan Selama di Klinik"
                name="rm11_pengobatan" wire:model="pengobatan"
                placeholder="Infus, injeksi, obat oral, oksigen, dll selama dirawat di klinik..." />

            <hr class="my-2">

            {{-- Bagian 6: Kondisi Saat Pulang & Cara Pulang --}}
            <div class="form-group mb-2">
                <label class="d-block font-weight-bold">Kondisi Saat Pulang</label>
                <div class="d-flex flex-wrap">
                    @foreach (\App\Models\ResumeRanap::KONDISI_PULANG_OPTIONS as $num => $label)
                        <div class="custom-control custom-radio mr-4 mb-1">
                            <input class="custom-control-input" type="radio" id="rm11_kondisi_{{ $num }}"
                                wire:model="kondisi_pulang" value="{{ $label }}" name="rm11_kondisi_pulang">
                            <label for="rm11_kondisi_{{ $num }}" class="custom-control-label">
                                {{ $num }}. {{ $label }}
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <x-adminlte-select name="rm11_cara_pulang" label="Cara Pulang" wire:model.live="cara_pulang"
                        igroup-size="sm">
                        <option value="">-- Pilih Cara Pulang --</option>
                        @foreach (\App\Models\ResumeRanap::CARA_PULANG_OPTIONS as $num => $label)
                            <option value="{{ $num }}">{{ $num }}. {{ $label }}</option>
                        @endforeach
                    </x-adminlte-select>
                </div>
                <div class="col-md-6">
                    @if ($cara_pulang == '3')
                        <x-adminlte-input wire:model="dirujukke" name="rm11_dirujukke" label="Dirujuk Ke"
                            igroup-size="sm" placeholder="Nama RS / Faskes rujukan..." />
                    @elseif ($cara_pulang == '6')
                        <x-adminlte-input wire:model="cara_pulang_lainnya" name="rm11_cara_pulang_lainnya"
                            label="Keterangan Cara Pulang (6)" igroup-size="sm" placeholder="Sebutkan..." />
                    @endif
                </div>
            </div>

            {{-- Bagian 7: Anjuran Setelah Pulang --}}
            <div class="row">
                <div class="col-md-5">
                    <x-adminlte-input wire:model="anjuran_kontrol_poli" name="rm11_kontrol_poli"
                        label="Anjuran Kontrol Poliklinik" igroup-size="sm" placeholder="cth: Y. Dalam / Bedah" />
                </div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model="tgl_kontrol_date" type="date" name="rm11_tgl_kontrol"
                        label="Tanggal Kontrol" igroup-size="sm" />
                </div>
                <div class="col-md-3">
                    <x-adminlte-input wire:model="jam_kontrol" name="rm11_jam_kontrol" label="Jam Kontrol (WIB)"
                        igroup-size="sm" placeholder="cth: 13.00" />
                </div>
            </div>

            <hr class="my-2">

            {{-- Bagian 8: Obat Yang Dibawa Pulang --}}
            <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="font-weight-bold mb-0">Obat Yang Dibawa Pulang</label>
                <div>
                    <button type="button" wire:click.prevent="ambilDariResep" class="btn btn-info btn-xs mr-1">
                        <i class="fas fa-prescription-bottle-alt"></i> Ambil dari Resep Farmasi
                    </button>
                    <button type="button" wire:click.prevent="addObatPulang" class="btn btn-success btn-xs">
                        <i class="fas fa-plus"></i> Tambah Baris Obat
                    </button>
                </div>
            </div>
            <div class="table-responsive mb-3">
                <table class="table table-bordered table-sm mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 4%;" class="text-center">No</th>
                            <th style="width: 28%;">Nama Obat</th>
                            <th style="width: 15%;">Dosis</th>
                            <th style="width: 22%;">Aturan Pakai</th>
                            <th style="width: 11%;">Jumlah</th>
                            <th style="width: 15%;">Keterangan</th>
                            <th style="width: 5%;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($obat_pulang as $index => $obat)
                            <tr wire:key="rm11-obat-{{ $index }}">
                                <td class="text-center align-middle">{{ $index + 1 }}</td>
                                <td>
                                    <input type="text" class="form-control form-control-sm"
                                        wire:model="obat_pulang.{{ $index }}.nama_obat"
                                        placeholder="Nama obat">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm"
                                        wire:model="obat_pulang.{{ $index }}.dosis" placeholder="cth: 40 mg">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm"
                                        wire:model="obat_pulang.{{ $index }}.aturan_pakai"
                                        placeholder="cth: 1-0-0 / 1x1">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm"
                                        wire:model="obat_pulang.{{ $index }}.jumlah" placeholder="cth: X / 10">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm"
                                        wire:model="obat_pulang.{{ $index }}.keterangan" placeholder="-">
                                </td>
                                <td class="text-center align-middle">
                                    <button type="button" wire:click.prevent="removeObatPulang({{ $index }})"
                                        class="btn btn-danger btn-xs" title="Hapus">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Bagian 9: Tanggal Resume & Catatan --}}
            <div class="row">
                <div class="col-md-4">
                    <x-adminlte-input wire:model="tgl_resume" type="date" igroup-size="sm" name="rm11_tgl_resume"
                        label="Tanggal Resume ({{ \App\Models\Pengaturan::current()->kotaTtd() }})" />
                </div>
                <div class="col-md-8 d-flex align-items-center">
                    <div class="alert alert-light border text-xs mb-0 w-100 py-2">
                        <strong>Keterangan:</strong> Penulisan diagnosa harus mengacu pada ICD X, penulisan tindakan
                        operasi harus mengacu pada ICD 9 CM. Kode ICD X &amp; ICD 9 CM diisi oleh petugas Rekam Medis.
                    </div>
                </div>
            </div>

            <x-slot name="footerSlot">
                <button type="button" wire:click="tutupModal" class="btn btn-sm btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="button" wire:click="simpan" class="btn btn-sm btn-success">
                    <i class="fas fa-save"></i> Simpan Resume Medis Rawat Inap
                </button>
            </x-slot>
        </x-modal>
    @endif
</div>
