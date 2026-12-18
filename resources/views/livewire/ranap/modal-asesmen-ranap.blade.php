<div>
    <x-adminlte-card theme="primary" title="Asesmen Awal Medis Rawat Inap (RM2-RI)" icon="fas fa-user-md">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                @if ($asesmen && ($asesmen->jam_asesmen || $asesmen->keluhan_utama))
                    <span class="badge badge-success"><i class="fas fa-check"></i> Sudah Diisi</span>
                @else
                    <span class="badge badge-secondary">Belum Diisi</span>
                @endif
            </div>
            <div>
                <button type="button" wire:click="bukaModal" class="btn btn-sm btn-primary">
                    <i class="fas {{ $asesmen ? 'fa-edit' : 'fa-plus' }}"></i>
                    {{ $asesmen ? 'Edit Asesmen Awal Medis (RM2-RI)' : 'Isi Asesmen Awal Medis (RM2-RI)' }}
                </button>
                @if ($kunjungan?->kode)
                    <a href="{{ route('print.asesmen.ranap', $kunjungan->kode) }}" target="_blank"
                        class="btn btn-outline-primary btn-sm ml-1">
                        <i class="fas fa-print"></i> Print PDF (RM2-RI)
                    </a>
                @endif
            </div>
        </div>

        @php
            $td = ($asesmen?->sistole || $asesmen?->diastole)
                ? trim(($asesmen->sistole ?? '-') . ' / ' . ($asesmen->diastole ?? '-'))
                : '-';
            $organs = $asesmen?->pemeriksaan_organ ?? [];
        @endphp

        <div class="table-responsive">
            <table class="table table-bordered table-sm text-sm mb-0">
                <tr>
                    <th colspan="4" class="text-center bg-light">ASSESMEN AWAL MEDIS RAWAT INAP (RM2-RI)</th>
                </tr>
                <tr>
                    <td style="width: 22%;"><strong>Tgl Masuk / Jam</strong></td>
                    <td style="width: 28%;">
                        {{ $asesmen?->tgl_masuk ? $asesmen->tgl_masuk->format('d-m-Y') : '-' }} /
                        {{ $asesmen?->jam_asesmen ? $asesmen->jam_asesmen . ' WIB' : '-' }}
                    </td>
                    <td style="width: 20%;"><strong>Ruang Rawat</strong></td>
                    <td style="width: 30%;">{{ $asesmen?->ruang_rawat ?: '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Dokter DPJP</strong></td>
                    <td colspan="3">{{ $asesmen?->dokter_dpjp ?: ($kunjungan?->dokters?->nama ?? '-') }}</td>
                </tr>
                <tr>
                    <th colspan="4" class="bg-light">ANAMNESIS</th>
                </tr>
                <tr>
                    <td><strong>Keluhan Utama</strong></td>
                    <td colspan="3">{!! $asesmen?->keluhan_utama ? nl2br(e($asesmen->keluhan_utama)) : '-' !!}</td>
                </tr>
                <tr>
                    <td><strong>Riwayat Penyakit Sekarang</strong></td>
                    <td colspan="3">{!! $asesmen?->riwayat_penyakit_sekarang ? nl2br(e($asesmen->riwayat_penyakit_sekarang)) : '-' !!}</td>
                </tr>
                <tr>
                    <td><strong>Riwayat Pengobatan Sebelum Masuk</strong></td>
                    <td colspan="3">
                        {{ $asesmen?->status_pengobatan ?: '-' }}
                        {{ $asesmen?->riwayat_pengobatan ? ' — ' . $asesmen->riwayat_pengobatan : '' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Riwayat Penyakit Dahulu</strong></td>
                    <td colspan="3">
                        {{ $asesmen?->status_penyakit_dahulu ?: '-' }}
                        {{ $asesmen?->riwayat_penyakit_terdahulu ? ' — ' . $asesmen->riwayat_penyakit_terdahulu : '' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Riwayat Penyakit Keluarga</strong></td>
                    <td colspan="3">
                        {{ $asesmen?->status_penyakit_keluarga ?: '-' }}
                        {{ $asesmen?->riwayat_penyakit_keluarga ? ' — ' . $asesmen->riwayat_penyakit_keluarga : '' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Riwayat Alergi</strong></td>
                    <td colspan="3">
                        {{ $asesmen?->status_alergi ?: '-' }}
                        {{ $asesmen?->alergi_keterangan ? ' — ' . $asesmen->alergi_keterangan : '' }}
                    </td>
                </tr>
                <tr>
                    <th colspan="4" class="bg-light">PEMERIKSAAN FISIK</th>
                </tr>
                <tr>
                    <td><strong>Keadaan Umum / GCS</strong></td>
                    <td>{{ $asesmen?->keadaan_umum ?: '-' }} | GCS: E{{ $asesmen?->gcs_e ?: '-' }} V{{ $asesmen?->gcs_v ?: '-' }} M{{ $asesmen?->gcs_m ?: '-' }}</td>
                    <td><strong>BB / TB</strong></td>
                    <td>{{ $asesmen?->berat_badan ?: '-' }} kg / {{ $asesmen?->tinggi_badan ?: '-' }} cm</td>
                </tr>
                <tr>
                    <td><strong>Vital Sign</strong></td>
                    <td colspan="3">
                        Kesadaran: {{ $asesmen?->kesadaran ?: '-' }} |
                        TD: {{ $td }} mmHg |
                        HR: {{ $asesmen?->nadi ?: '-' }} x/mnt |
                        RR: {{ $asesmen?->pernafasan ?: '-' }} x/mnt |
                        T: {{ $asesmen?->suhu ?: '-' }} °C |
                        SpO2: {{ $asesmen?->spo2 ?: '-' }}%
                    </td>
                </tr>
                <tr>
                    <td><strong>Pemeriksaan Organ</strong></td>
                    <td colspan="3">
                        @php
                            $kelainanOrgans = [];
                            $normalCount = 0;
                            foreach (array_merge($organKiri, $organKanan) as $k => $lbl) {
                                $val = $organs[$k] ?? '';
                                if ($val === 'Normal') {
                                    $normalCount++;
                                } elseif ($val) {
                                    $kelainanOrgans[] = $lbl . ': ' . $val;
                                }
                            }
                        @endphp
                        Normal: {{ $normalCount }} organ
                        @if (count($kelainanOrgans))
                            | <strong>Kelainan:</strong> {{ implode(', ', $kelainanOrgans) }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <td><strong>Kelainan / Temuan</strong></td>
                    <td colspan="3">{!! $asesmen?->pemeriksaan_fisik ? nl2br(e($asesmen->pemeriksaan_fisik)) : '-' !!}</td>
                </tr>
                <tr>
                    <td><strong>Status Lokalis</strong></td>
                    <td colspan="3">{!! $asesmen?->status_lokalis ? nl2br(e($asesmen->status_lokalis)) : '-' !!}</td>
                </tr>
                <tr>
                    <td><strong>Asesmen Nyeri</strong></td>
                    <td colspan="3">
                        {{ $asesmen?->nyeri_ada ?: 'Tidak' }}
                        @if ($asesmen?->nyeri_ada === 'Ada')
                            | Skala: {{ $asesmen->nyeri_skala ?? '-' }}/10
                            | Frekuensi: {{ $asesmen->nyeri_frekuensi ?: '-' }}
                            | Lama: {{ $asesmen->nyeri_lama ?: '-' }}
                            | Menjalar: {{ $asesmen->nyeri_menjalar ?: '-' }} {{ $asesmen->nyeri_menjalar_ke ? '(' . $asesmen->nyeri_menjalar_ke . ')' : '' }}
                            | Kualitas: {{ $asesmen->nyeri_kualitas ?: '-' }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <th colspan="4" class="bg-light">PENUNJANG, DIAGNOSA, RENCANA ASUHAN &amp; DISCHARGE PLANNING</th>
                </tr>
                <tr>
                    <td><strong>Rencana Penunjang</strong></td>
                    <td colspan="3">
                        Lab: {{ $asesmen?->penunjang_lab ?: '-' }} |
                        Rad: {{ $asesmen?->penunjang_rad ?: '-' }} |
                        Lainnya: {{ $asesmen?->penunjang_lainnya ?: '-' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Diagnosa Kerja</strong></td>
                    <td colspan="3">{!! $asesmen?->diagnosa_masuk ? nl2br(e($asesmen->diagnosa_masuk)) : '-' !!}</td>
                </tr>
                <tr>
                    <td><strong>Diagnosa Banding</strong></td>
                    <td colspan="3">{!! $asesmen?->diagnosa_banding ? nl2br(e($asesmen->diagnosa_banding)) : '-' !!}</td>
                </tr>
                <tr>
                    <td><strong>Rencana Asuhan Medis</strong></td>
                    <td colspan="3">
                        Operatif: {{ $asesmen?->rencana_operatif ?: '-' }} |
                        Non Operatif: {{ $asesmen?->rencana_non_operatif ?: '-' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Pengobatan / Terapi</strong></td>
                    <td colspan="3">{!! $asesmen?->rencana_terapi ? nl2br(e($asesmen->rencana_terapi)) : '-' !!}</td>
                </tr>
                <tr>
                    <td><strong>Discharge Planning</strong></td>
                    <td colspan="3">
                        Info Perkiraan Lama Rawat: {{ $asesmen?->discharge_info_lama_rawat ?: '-' }} |
                        Perawatan Lanjutan: {{ count($asesmen?->discharge_perawatan_lanjutan ?? []) ? implode(', ', $asesmen->discharge_perawatan_lanjutan) : '-' }}
                    </td>
                </tr>
            </table>
        </div>
    </x-adminlte-card>

    @if ($showModal)
        <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background: rgba(0,0,0,0.5); overflow-y: auto;">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title"><i class="fas fa-user-md"></i> Assesmen Awal Medis Rawat Inap (RM2-RI)</h5>
                        <button type="button" class="close text-white" wire:click="tutupModal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="max-height: 78vh; overflow-y: auto;">
                        {{-- Header RM2-RI --}}
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Tgl Masuk <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control form-control-sm" wire:model="tgl_masuk">
                                    @error('tgl_masuk') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Jam (WIB)</label>
                                    <input type="time" class="form-control form-control-sm" wire:model="jam_asesmen">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Ruang Rawat</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="ruang_rawat" placeholder="Contoh: Kerinci">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Dokter DPJP</label>
                                    <select class="form-control form-control-sm" wire:model="dokter_dpjp">
                                        <option value="">-- Pilih Dokter DPJP --</option>
                                        @foreach ($dokters as $namaDokter)
                                            <option value="{{ $namaDokter }}">{{ $namaDokter }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- ANAMNESIS --}}
                        <hr class="my-2">
                        <h6 class="text-primary font-weight-bold">ANAMNESIS</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Keluhan Utama <span class="text-danger">*</span></label>
                                    <textarea class="form-control form-control-sm" rows="2" wire:model="keluhan_utama"></textarea>
                                    @error('keluhan_utama') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Riwayat Penyakit Sekarang</label>
                                    <textarea class="form-control form-control-sm" rows="2" wire:model="riwayat_penyakit_sekarang"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Riwayat Pengobatan Sebelum Masuk</label>
                                    <select class="form-control form-control-sm" wire:model.live="status_pengobatan">
                                        <option value="Tidak Ada">Tidak Ada</option>
                                        <option value="Ada">Ada</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-9">
                                @if ($status_pengobatan === 'Ada')
                                    <div class="form-group">
                                        <label>Bila ada, sebutkan riwayat pengobatan</label>
                                        <input type="text" class="form-control form-control-sm" wire:model="riwayat_pengobatan">
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Riwayat Penyakit Dahulu</label>
                                    <select class="form-control form-control-sm" wire:model.live="status_penyakit_dahulu">
                                        <option value="Tidak Ada">Tidak Ada</option>
                                        <option value="Ada">Ada</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-9">
                                @if ($status_penyakit_dahulu === 'Ada')
                                    <div class="form-group">
                                        <label>Bila ada, sebutkan riwayat penyakit dahulu</label>
                                        <input type="text" class="form-control form-control-sm" wire:model="riwayat_penyakit_terdahulu">
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Riwayat Penyakit Keluarga</label>
                                    <select class="form-control form-control-sm" wire:model.live="status_penyakit_keluarga">
                                        <option value="Tidak Ada">Tidak Ada</option>
                                        <option value="Ada">Ada</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-9">
                                @if ($status_penyakit_keluarga === 'Ada')
                                    <div class="form-group">
                                        <label>Bila ada, sebutkan riwayat penyakit keluarga</label>
                                        <input type="text" class="form-control form-control-sm" wire:model="riwayat_penyakit_keluarga">
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Riwayat Alergi</label>
                                    <select class="form-control form-control-sm" wire:model.live="status_alergi">
                                        <option value="Tidak Ada">Tidak Ada</option>
                                        <option value="Ada">Ada</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-9">
                                @if ($status_alergi === 'Ada')
                                    <div class="form-group">
                                        <label>Bila ada, sebutkan riwayat alergi</label>
                                        <input type="text" class="form-control form-control-sm" wire:model="alergi_keterangan">
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- PEMERIKSAAN FISIK --}}
                        <hr class="my-2">
                        <h6 class="text-primary font-weight-bold">PEMERIKSAAN FISIK</h6>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Keadaan Umum</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="keadaan_umum" placeholder="Contoh: TSS / Baik / Sedang">
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>GCS E</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="gcs_e" placeholder="4">
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>GCS V</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="gcs_v" placeholder="5">
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>GCS M</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="gcs_m" placeholder="6">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Berat Badan (kg)</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="berat_badan">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Tinggi Badan (cm)</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="tinggi_badan">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Kesadaran</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="kesadaran" placeholder="CM">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>TD Sistole (mmHg)</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="sistole" placeholder="120">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>TD Diastole (mmHg)</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="diastole" placeholder="80">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>HR (x/menit)</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="nadi" placeholder="80">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>RR (x/menit)</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="pernafasan" placeholder="20">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>T / Suhu (°C)</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="suhu" placeholder="36.5">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>SpO2 (%)</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="spo2" placeholder="98">
                                </div>
                            </div>
                        </div>

                        {{-- Tabel Sistem Organ --}}
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="mb-0">Pemeriksaan Sistem Organ</label>
                            <button type="button" wire:click="setAllOrganNormal" class="btn btn-xs btn-outline-success">
                                <i class="fas fa-check-double"></i> Tandai Semua Normal
                            </button>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-bordered table-sm text-sm">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Organ</th>
                                            <th style="width: 55%;">Status (Normal / Ada Kelainan)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($organKiri as $key => $label)
                                            <tr>
                                                <td class="align-middle">{{ $label }}</td>
                                                <td>
                                                    <select class="form-control form-control-sm" wire:model="pemeriksaan_organ.{{ $key }}">
                                                        <option value="">-- Pilih --</option>
                                                        <option value="Normal">Normal (√)</option>
                                                        <option value="Ada Kelainan">Ada Kelainan</option>
                                                    </select>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-bordered table-sm text-sm">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Organ</th>
                                            <th style="width: 55%;">Status (Normal / Ada Kelainan)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($organKanan as $key => $label)
                                            <tr>
                                                <td class="align-middle">{{ $label }}</td>
                                                <td>
                                                    <select class="form-control form-control-sm" wire:model="pemeriksaan_organ.{{ $key }}">
                                                        <option value="">-- Pilih --</option>
                                                        <option value="Normal">Normal (√)</option>
                                                        <option value="Ada Kelainan">Ada Kelainan</option>
                                                    </select>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Bila terdapat kelainan / temuan</label>
                                    <textarea class="form-control form-control-sm" rows="3" wire:model="pemeriksaan_fisik" placeholder="Contoh: Th: rh +/+"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Status Lokalis</label>
                                    <textarea class="form-control form-control-sm" rows="3" wire:model="status_lokalis" placeholder="Catatan status lokalis (lokasi & temuan)..."></textarea>
                                </div>
                            </div>
                        </div>

                        {{-- ASSESMEN NYERI --}}
                        <hr class="my-2">
                        <h6 class="text-primary font-weight-bold">ASSESMEN NYERI</h6>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Adakah Nyeri?</label>
                                    <select class="form-control form-control-sm" wire:model.live="nyeri_ada">
                                        <option value="Tidak">Tidak</option>
                                        <option value="Ada">Ada</option>
                                    </select>
                                </div>
                            </div>
                            @if ($nyeri_ada === 'Ada')
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Skala Nyeri (0-10)</label>
                                        <select class="form-control form-control-sm" wire:model="nyeri_skala">
                                            <option value="">-- Pilih --</option>
                                            @for ($i = 0; $i <= 10; $i++)
                                                <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Frekuensi Nyeri</label>
                                        <select class="form-control form-control-sm" wire:model="nyeri_frekuensi">
                                            <option value="">-- Pilih --</option>
                                            <option value="Jarang">Jarang</option>
                                            <option value="Hilang timbul">Hilang timbul</option>
                                            <option value="Terus menerus">Terus menerus</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Lama Nyeri</label>
                                        <input type="text" class="form-control form-control-sm" wire:model="nyeri_lama" placeholder="Contoh: 2 hari / 30 menit">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Menjalar?</label>
                                        <select class="form-control form-control-sm" wire:model.live="nyeri_menjalar">
                                            <option value="Tidak">Tidak</option>
                                            <option value="Ya">Ya</option>
                                        </select>
                                    </div>
                                </div>
                                @if ($nyeri_menjalar === 'Ya')
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label>Menjalar Ke</label>
                                            <input type="text" class="form-control form-control-sm" wire:model="nyeri_menjalar_ke">
                                        </div>
                                    </div>
                                @endif
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Kualitas Nyeri</label>
                                        <select class="form-control form-control-sm" wire:model="nyeri_kualitas">
                                            <option value="">-- Pilih --</option>
                                            <option value="Nyeri Tumpul">Nyeri Tumpul</option>
                                            <option value="Nyeri Tajam">Nyeri Tajam</option>
                                            <option value="Panas / Terbakar">Panas / Terbakar</option>
                                        </select>
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- RENCANA PEMERIKSAAN PENUNJANG --}}
                        <hr class="my-2">
                        <h6 class="text-primary font-weight-bold">RENCANA PEMERIKSAAN PENUNJANG</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>1. Laboratorium</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="penunjang_lab" placeholder="Contoh: DR, GDS">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>2. Radiologi</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="penunjang_rad" placeholder="Contoh: EKG / Thorax">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>3. Pemeriksaan Lainnya</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="penunjang_lainnya">
                                </div>
                            </div>
                        </div>

                        {{-- DIAGNOSA & RENCANA ASUHAN MEDIS --}}
                        <hr class="my-2">
                        <h6 class="text-primary font-weight-bold">DIAGNOSA &amp; RENCANA ASUHAN MEDIS</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Diagnosa Kerja</label>
                                    <textarea class="form-control form-control-sm" rows="2" wire:model="diagnosa_masuk"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Diagnosa Banding</label>
                                    <textarea class="form-control form-control-sm" rows="2" wire:model="diagnosa_banding"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Rencana Asuhan Medis — 1. Operatif</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="rencana_operatif">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Rencana Asuhan Medis — 2. Non Operatif</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="rencana_non_operatif" placeholder="Contoh: rawat inap">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Pengobatan / Terapi</label>
                                    <textarea class="form-control form-control-sm" rows="3" wire:model="rencana_terapi"></textarea>
                                </div>
                            </div>
                        </div>

                        {{-- PERENCANAAN PULANG / DISCHARGE PLANNING --}}
                        <hr class="my-2">
                        <h6 class="text-primary font-weight-bold">PERENCANAAN PULANG / DISCHARGE PLANNING</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>1. Pasien/ Keluarga diberikan informasi tentang perkiraan lama rawat</label>
                                    <select class="form-control form-control-sm" wire:model="discharge_info_lama_rawat">
                                        <option value="Ya">1. Ya</option>
                                        <option value="Tidak">2. Tidak</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Tanggal Tanda Tangan</label>
                                    <input type="date" class="form-control form-control-sm" wire:model="tgl_ttd">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Jam (WIB)</label>
                                    <input type="time" class="form-control form-control-sm" wire:model="jam_ttd">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label>2. Perawatan lanjutan yang diberikan di rumah</label>
                                <div class="row">
                                    @foreach ($dischargeOptions as $idx => $opt)
                                        <div class="col-md-4">
                                            <div class="custom-control custom-checkbox">
                                                <input class="custom-control-input" type="checkbox"
                                                    id="dp_{{ $idx }}"
                                                    value="{{ $opt }}"
                                                    wire:model="discharge_perawatan_lanjutan">
                                                <label class="custom-control-label" for="dp_{{ $idx }}">{{ $opt }}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" wire:click="tutupModal">Tutup</button>
                        <button type="button" class="btn btn-success btn-sm" wire:click="simpan">
                            <i class="fas fa-save"></i> Simpan Asesmen (RM2-RI)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
