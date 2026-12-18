<div>
    <x-adminlte-card theme="primary" title="Asesmen Awal Medis Pasien Gawat Darurat (RM3-IGD)" icon="fas fa-user-md">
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
                    {{ $asesmen ? 'Edit Asesmen Awal Medis' : 'Isi Asesmen Awal Medis' }}
                </button>
                @if ($kunjungan?->kode)
                    <a href="{{ route('print.asesmen.igd', $kunjungan->kode) }}" target="_blank"
                        class="btn btn-outline-primary btn-sm ml-1">
                        <i class="fas fa-print"></i> Print PDF
                    </a>
                @endif
            </div>
        </div>

        @php
            $asTd = ($asesmen?->sistole || $asesmen?->diastole)
                ? trim(($asesmen->sistole ?? '-') . ' / ' . ($asesmen->diastole ?? '-'))
                : ($asesmen?->tekanan_darah ?? '-');
            $asKasus = implode(', ', $asesmen?->jenis_kasus ?? []);
            if ($asesmen?->jenis_kasus_lainnya) {
                $asKasus = trim($asKasus . ($asKasus ? ', ' : '') . $asesmen->jenis_kasus_lainnya);
            }
            $asTindakLanjut = implode(', ', $asesmen?->tindak_lanjut ?? []);
        @endphp

        {{-- Tampilan Text Table Sesuai Cetakan RM3-IGD --}}
        <div class="table-responsive">
            <table class="table table-bordered table-sm text-sm mb-0">
                <tr>
                    <th colspan="4" class="text-center bg-light">ASESMEN AWAL MEDIS PASIEN GAWAT DARURAT</th>
                </tr>
                <tr>
                    <td style="width: 22%;"><strong>Tgl Masuk / Jam Asesmen</strong></td>
                    <td style="width: 28%;">
                        {{ $asesmen?->tgl_masuk ? $asesmen->tgl_masuk->format('d-m-Y') : '-' }} /
                        {{ $asesmen?->jam_asesmen ? $asesmen->jam_asesmen->format('H:i') . ' WIB' : '-' }}
                    </td>
                    <td style="width: 20%;"><strong>Dokter Jaga</strong></td>
                    <td style="width: 30%;">{{ $asesmen?->dokter_jaga ?: '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Jenis Kasus</strong></td>
                    <td colspan="3">{{ $asKasus ?: '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Keluhan Utama</strong></td>
                    <td colspan="3">{!! $asesmen?->keluhan_utama ? nl2br(e($asesmen->keluhan_utama)) : '-' !!}</td>
                </tr>
                <tr>
                    <td><strong>Keluhan Penyerta</strong></td>
                    <td colspan="3">{!! $asesmen?->keluhan_penyerta ? nl2br(e($asesmen->keluhan_penyerta)) : '-' !!}</td>
                </tr>
                <tr>
                    <td><strong>Riwayat Penyakit Sekarang</strong></td>
                    <td colspan="3">{!! $asesmen?->riwayat_penyakit_sekarang ? nl2br(e($asesmen->riwayat_penyakit_sekarang)) : '-' !!}</td>
                </tr>
                <tr>
                    <td><strong>RPD / RPK</strong></td>
                    <td colspan="3">
                        RPD: {{ $asesmen?->riwayat_penyakit_terdahulu ?: '-' }} |
                        RPK: {{ $asesmen?->riwayat_penyakit_keluarga ?: '-' }}
                    </td>
                </tr>
                <tr>
                    <th colspan="4" class="bg-light">Tanda-Tanda Vital &amp; Status Alergi</th>
                </tr>
                <tr>
                    <td><strong>TD / Nadi / RR</strong></td>
                    <td>TD: {{ $asTd }} mmHg | N: {{ $asesmen?->nadi ?: '-' }} | RR: {{ $asesmen?->pernafasan ?: '-' }}</td>
                    <td><strong>Suhu / SpO2 / GCS</strong></td>
                    <td>S: {{ $asesmen?->suhu ?: '-' }} °C | SpO2: {{ $asesmen?->spo2 ?: '-' }}% | GCS: E{{ $asesmen?->gcs_e ?: '-' }} V{{ $asesmen?->gcs_v ?: '-' }} M{{ $asesmen?->gcs_m ?: '-' }}</td>
                </tr>
                <tr>
                    <td><strong>BB / TB / Akral</strong></td>
                    <td>{{ $asesmen?->berat_badan ?: '-' }} kg / {{ $asesmen?->tinggi_badan ?: '-' }} cm | Akral: {{ $asesmen?->akral ?: '-' }}</td>
                    <td><strong>Status Alergi</strong></td>
                    <td>{{ $asesmen?->status_alergi ?: '-' }} {{ $asesmen?->alergi_keterangan ? '(' . $asesmen->alergi_keterangan . ')' : '' }}</td>
                </tr>
                <tr>
                    <th colspan="4" class="bg-light">Pemeriksaan Fisik, Penunjang &amp; Diagnosis</th>
                </tr>
                <tr>
                    <td><strong>Subjektif / Objektif</strong></td>
                    <td colspan="3">
                        <strong>S:</strong> {{ $asesmen?->subjektif ?: '-' }}<br>
                        <strong>O:</strong> {{ $asesmen?->objektif ?: '-' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Catatan Pemeriksaan Fisik</strong></td>
                    <td colspan="3">{!! $asesmen?->pemeriksaan_fisik_catatan ? nl2br(e($asesmen->pemeriksaan_fisik_catatan)) : '-' !!}</td>
                </tr>
                <tr>
                    <td><strong>Penunjang</strong></td>
                    <td colspan="3">
                        EKG: {{ $asesmen?->penunjang_ekg ?: '-' }} |
                        Radiologi: {{ $asesmen?->penunjang_radiologi ?: '-' }} |
                        Lab: {{ $asesmen?->penunjang_laboratorium ?: '-' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Diagnosa Kerja / Banding</strong></td>
                    <td colspan="3">
                        <strong>Kerja:</strong> {{ $asesmen?->diagnosa_kerja ?: '-' }}<br>
                        <strong>Banding:</strong> {{ $asesmen?->diagnosa_banding ?: '-' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Rencana Asuhan &amp; Instruksi</strong></td>
                    <td colspan="3">
                        <strong>Rencana:</strong> {{ $asesmen?->rencana_asuhan ?: '-' }}<br>
                        <strong>Instruksi:</strong> {{ $asesmen?->instruksi ?: '-' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Tindak Lanjut &amp; Terapi Pulang</strong></td>
                    <td colspan="3">
                        <strong>Tindak Lanjut:</strong> {{ $asTindakLanjut ?: '-' }}
                        @if ($asesmen?->rujuk_ke) (Rujuk ke: {{ $asesmen->rujuk_ke }}) @endif<br>
                        <strong>Terapi Pulang:</strong> {{ $asesmen?->terapi_pulang ?: '-' }}
                    </td>
                </tr>
            </table>
        </div>

        <x-slot name="footerSlot">
            <button type="button" wire:click="bukaModal" class="btn btn-sm btn-primary">
                <i class="fas {{ $asesmen ? 'fa-edit' : 'fa-plus' }}"></i>
                {{ $asesmen ? 'Edit Asesmen Awal Medis' : 'Isi Asesmen Awal Medis' }}
            </button>
            @if ($kunjungan?->kode)
                <a href="{{ route('print.asesmen.igd', $kunjungan->kode) }}" target="_blank"
                    class="btn btn-outline-primary btn-sm ml-1">
                    <i class="fas fa-print"></i> Print RM3-IGD (PDF)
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
        <x-modal size="xl" title="Form Asesmen Awal Medis Pasien Gawat Darurat (RM3-IGD)" icon="fas fa-user-md"
            theme="primary" closeAction="tutupModal">
        {{-- Identitas Pasien Ringkas --}}
        <div class="alert alert-light border py-2 mb-3 text-sm">
            <div class="row">
                <div class="col-md-3"><strong>No. RM:</strong> {{ $kunjungan->norm ?? ($kunjungan->pasien?->norm ?? '-') }}</div>
                <div class="col-md-3"><strong>Nama:</strong> {{ $kunjungan->nama ?? ($kunjungan->pasien?->nama ?? '-') }}</div>
                <div class="col-md-3"><strong>NIK:</strong> {{ $kunjungan->nik ?? ($kunjungan->pasien?->nik ?? '-') }}</div>
                <div class="col-md-3"><strong>Alamat:</strong> {{ $kunjungan->pasien?->alamat ?? '-' }}</div>
            </div>
        </div>

        {{-- Tanggal Masuk, Jam Asesmen & Jenis Kasus --}}
        <div class="row">
            <div class="col-md-4">
                <x-adminlte-input wire:model="tgl_masuk" type="date" igroup-size="sm" name="tgl_masuk"
                    label="Tanggal Masuk" />
            </div>
            <div class="col-md-4">
                <x-adminlte-input wire:model="jam_asesmen" type="datetime-local" igroup-size="sm" name="jam_asesmen"
                    label="Jam Asesmen (WIB)" />
            </div>
            <div class="col-md-4">
                <x-adminlte-select wire:model="dokter_jaga" igroup-size="sm" name="dokter_jaga" label="Dokter Jaga">
                    <option value="">-- Pilih Dokter Jaga --</option>
                    @foreach ($dokters as $namaDokter)
                        <option value="{{ $namaDokter }}">{{ $namaDokter }}</option>
                    @endforeach
                </x-adminlte-select>
            </div>
        </div>

        <div class="form-group">
            <label class="text-sm font-weight-bold mb-1">Jenis Kasus <small class="text-muted">(Beri tanda &radic; sesuai kondisi pasien)</small></label>
            <div class="d-flex flex-wrap align-items-center border rounded p-2 bg-light">
                @foreach ($this->jenisKasusOptions as $key => $label)
                    <div class="custom-control custom-checkbox mr-3 my-1">
                        <input class="custom-control-input" type="checkbox" id="jk_{{ $loop->index }}"
                            value="{{ $key }}" wire:model.live="jenis_kasus">
                        <label for="jk_{{ $loop->index }}" class="custom-control-label font-weight-normal text-sm">
                            {{ $label }}
                        </label>
                    </div>
                @endforeach
                @if (in_array('Lainnya', $jenis_kasus ?? []))
                    <div class="ml-2" style="min-width: 220px;">
                        <input type="text" class="form-control form-control-sm" wire:model="jenis_kasus_lainnya"
                            placeholder="Sebutkan jenis kasus lainnya...">
                    </div>
                @endif
            </div>
        </div>

        {{-- Keluhan Utama & Anamnesis Terstruktur (SatuSehat) --}}
        <div class="row">
            <div class="col-md-6">
                <x-adminlte-textarea igroup-size="sm" rows="2" label="Keluhan Utama" name="keluhan_utama"
                    wire:model="keluhan_utama" placeholder="Tuliskan keluhan utama pasien saat masuk IGD..." />
            </div>
            <div class="col-md-6">
                <x-adminlte-textarea igroup-size="sm" rows="2" label="Keluhan Penyerta" name="keluhan_penyerta"
                    wire:model="keluhan_penyerta" placeholder="Keluhan penyerta (jika ada)..." />
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <x-adminlte-textarea igroup-size="sm" rows="2" label="Riwayat Penyakit Sekarang"
                    name="riwayat_penyakit_sekarang" wire:model="riwayat_penyakit_sekarang"
                    placeholder="Riwayat penyakit pribadi sekarang..." />
            </div>
            <div class="col-md-4">
                <x-adminlte-textarea igroup-size="sm" rows="2" label="Riwayat Penyakit Terdahulu"
                    name="riwayat_penyakit_terdahulu" wire:model="riwayat_penyakit_terdahulu"
                    placeholder="Riwayat penyakit pribadi terdahulu..." />
            </div>
            <div class="col-md-4">
                <x-adminlte-textarea igroup-size="sm" rows="2" label="Riwayat Penyakit Keluarga"
                    name="riwayat_penyakit_keluarga" wire:model="riwayat_penyakit_keluarga"
                    placeholder="Riwayat penyakit keluarga..." />
            </div>
        </div>

        {{-- Tanda-tanda Vital --}}
        <hr>
        <h6 class="font-weight-bold mb-3"><i class="fas fa-heartbeat text-danger"></i> Tanda-tanda Vital</h6>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="text-left col-4 col-form-label col-form-label-sm">GCS (E / V / M)</label>
                    <div class="col-8">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text">E</span></div>
                            <input type="text" class="form-control" wire:model="gcs_e" placeholder="4">
                            <div class="input-group-prepend"><span class="input-group-text">V</span></div>
                            <input type="text" class="form-control" wire:model="gcs_v" placeholder="5">
                            <div class="input-group-prepend"><span class="input-group-text">M</span></div>
                            <input type="text" class="form-control" wire:model="gcs_m" placeholder="6">
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="text-left col-4 col-form-label col-form-label-sm">TD (Sistole / Diastole)</label>
                    <div class="col-8">
                        <div class="input-group input-group-sm">
                            <input type="text" class="form-control" wire:model="sistole" placeholder="120">
                            <div class="input-group-append"><span class="input-group-text">/</span></div>
                            <input type="text" class="form-control" wire:model="diastole" placeholder="80">
                            <div class="input-group-append"><span class="input-group-text">mmHg</span></div>
                        </div>
                    </div>
                </div>
                <x-adminlte-input wire:model="nadi" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="nadi" label="Nadi" placeholder="80">
                    <x-slot name="appendSlot">
                        <div class="input-group-text">x/menit</div>
                    </x-slot>
                </x-adminlte-input>
                <x-adminlte-input wire:model="pernafasan" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="pernafasan" label="Pernafasan" placeholder="20">
                    <x-slot name="appendSlot">
                        <div class="input-group-text">x/menit</div>
                    </x-slot>
                </x-adminlte-input>
                <x-adminlte-input wire:model="suhu" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="suhu" label="Suhu" placeholder="36.5">
                    <x-slot name="appendSlot">
                        <div class="input-group-text">&deg;C</div>
                    </x-slot>
                </x-adminlte-input>
            </div>
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="text-left col-4 col-form-label col-form-label-sm">BB / TB</label>
                    <div class="col-8">
                        <div class="input-group input-group-sm">
                            <input type="text" class="form-control" wire:model="berat_badan" placeholder="60">
                            <div class="input-group-append"><span class="input-group-text">kg</span></div>
                            <input type="text" class="form-control" wire:model="tinggi_badan" placeholder="165">
                            <div class="input-group-append"><span class="input-group-text">cm</span></div>
                        </div>
                    </div>
                </div>
                <x-adminlte-input wire:model="refleks_cahaya" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="refleks_cahaya" label="Reflex Cahaya"
                    placeholder="+ / +" />
                <x-adminlte-input wire:model="spo2" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="spo2" label="SpO2" placeholder="98">
                    <x-slot name="appendSlot">
                        <div class="input-group-text">%</div>
                    </x-slot>
                </x-adminlte-input>
                <div class="form-group row">
                    <label class="text-left col-4 col-form-label col-form-label-sm">Pupil (Ka / Ki)</label>
                    <div class="col-8">
                        <div class="input-group input-group-sm">
                            <input type="text" class="form-control" wire:model="pupil_kanan" placeholder="3">
                            <div class="input-group-append"><span class="input-group-text">mm /</span></div>
                            <input type="text" class="form-control" wire:model="pupil_kiri" placeholder="3">
                            <div class="input-group-append"><span class="input-group-text">mm</span></div>
                        </div>
                    </div>
                </div>
                <x-adminlte-input wire:model="akral" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="akral" label="Akral"
                    placeholder="Hangat / Dingin" />
            </div>
        </div>

        {{-- Status Alergi & Gangguan Perilaku --}}
        <hr>
        <div class="row">
            <div class="col-md-5">
                <label class="text-sm font-weight-bold mb-1">Status Alergi</label>
                <div class="border rounded p-2 bg-light">
                    <div class="d-flex align-items-center mb-2">
                        <div class="custom-control custom-radio mr-3">
                            <input class="custom-control-input" type="radio" id="alergi_tidak" value="Tidak"
                                wire:model.live="status_alergi">
                            <label for="alergi_tidak" class="custom-control-label font-weight-normal text-sm">Tidak</label>
                        </div>
                        <div class="custom-control custom-radio">
                            <input class="custom-control-input" type="radio" id="alergi_ya" value="Ya"
                                wire:model.live="status_alergi">
                            <label for="alergi_ya" class="custom-control-label font-weight-normal text-sm">Ya, Sebutkan</label>
                        </div>
                    </div>
                    @if ($status_alergi === 'Ya')
                        <div class="row mt-1">
                            <div class="col-md-5 mb-1">
                                <select class="form-control form-control-sm" wire:model="alergi_kategori">
                                    <option value="medication">Alergi Obat</option>
                                    <option value="food">Alergi Makanan</option>
                                    <option value="environment">Alergi Lingkungan</option>
                                </select>
                            </div>
                            <div class="col-md-7 mb-1">
                                <input type="text" class="form-control form-control-sm" wire:model="alergi_kode"
                                    placeholder="Kode KFA / SNOMED (opsional)">
                            </div>
                        </div>
                        <input type="text" class="form-control form-control-sm" wire:model="alergi_keterangan"
                            placeholder="Sebutkan alergi obat / makanan / lainnya...">
                    @endif
                </div>
            </div>
            <div class="col-md-7">
                <label class="text-sm font-weight-bold mb-1">Gangguan Perilaku</label>
                <div class="border rounded p-2 bg-light">
                    <div class="row">
                        @foreach ($this->gangguanPerilakuOptions as $key => $label)
                            <div class="col-sm-6">
                                <div class="custom-control custom-checkbox my-1">
                                    <input class="custom-control-input" type="checkbox" id="gp_{{ $loop->index }}"
                                        value="{{ $key }}" wire:model.live="gangguan_perilaku">
                                    <label for="gp_{{ $loop->index }}" class="custom-control-label font-weight-normal text-sm">
                                        {{ $label }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-1 text-xs font-italic text-danger">
                        * Bila ada, lakukan Pengkajian Restrain
                    </div>
                    @if ($this->perluPengkajianRestrain)
                        <div class="mt-2">
                            <textarea class="form-control form-control-sm" rows="2" wire:model="pengkajian_restrain"
                                placeholder="Tuliskan hasil Pengkajian Restrain..."></textarea>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Pemeriksaan Fisik (Peta Anatomi & Kode Gambar) --}}
        <hr>
        <h6 class="font-weight-bold mb-2"><i class="fas fa-child text-primary"></i> Pemeriksaan Fisik (Status Lokalis)</h6>
        <div class="border rounded p-2 mb-3 bg-light">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                <div class="d-flex flex-wrap align-items-center">
                    <span class="text-sm font-weight-bold mr-2">Pilih Kode Gambar lalu klik pada anatomi:</span>
                    @foreach ($this->kodeGambarOptions as $kode => $meta)
                        <button type="button"
                            wire:click="$set('selected_kode_gambar', '{{ $kode }}')"
                            class="btn btn-xs mr-1 mb-1 {{ $selected_kode_gambar === $kode ? 'btn-dark font-weight-bold' : 'btn-outline-secondary' }}"
                            style="{{ $selected_kode_gambar === $kode ? 'border-color:' . $meta['color'] : '' }}">
                            <span class="badge" style="background-color: {{ $meta['color'] }}; color: #fff;">{{ $kode }}</span>
                            {{ $meta['label'] }}
                        </button>
                    @endforeach
                </div>
                @if (!empty($pemeriksaan_fisik_gambar))
                    <button type="button" wire:click="clearMarkers"
                        wire:confirm="Hapus semua penanda gambar?"
                        class="btn btn-xs btn-outline-danger mb-1">
                        <i class="fas fa-trash"></i> Reset Penanda
                    </button>
                @endif
            </div>

            {{-- Interactive SVG Body Map --}}
            <div class="bg-white border rounded p-2 text-center" style="overflow-x: auto;">
                <svg id="rm3-body-map" viewBox="0 0 820 300" style="max-width: 100%; height: auto; cursor: crosshair;"
                    onclick="
                        const svg = this;
                        const rect = svg.getBoundingClientRect();
                        const x = ((event.clientX - rect.left) / rect.width) * 820;
                        const y = ((event.clientY - rect.top) / rect.height) * 300;
                        let region = 'Tubuh Depan';
                        if (x >= 165 && x < 330) region = 'Tubuh Belakang';
                        else if (x >= 330 && x < 540 && y < 145) region = 'Kepala';
                        else if (x >= 330 && x < 540 && y >= 145) region = 'Kaki';
                        else if (x >= 540) region = 'Tangan';
                        $wire.addMarker(region, x, y);
                    ">
                    {{-- Labels --}}
                    <text x="82" y="16" font-size="11" font-weight="bold" text-anchor="middle" fill="#495057">Tubuh Depan</text>
                    <text x="245" y="16" font-size="11" font-weight="bold" text-anchor="middle" fill="#495057">Tubuh Belakang</text>
                    <text x="435" y="16" font-size="11" font-weight="bold" text-anchor="middle" fill="#495057">Kepala (Ka / Ki)</text>
                    <text x="435" y="158" font-size="11" font-weight="bold" text-anchor="middle" fill="#495057">Kaki (Ka / Ki)</text>
                    <text x="680" y="16" font-size="11" font-weight="bold" text-anchor="middle" fill="#495057">Tangan (Palmar / Dorsal)</text>

                    {{-- Divider lines --}}
                    <line x1="163" y1="8" x2="163" y2="292" stroke="#dee2e6" stroke-dasharray="4,4" />
                    <line x1="328" y1="8" x2="328" y2="292" stroke="#dee2e6" stroke-dasharray="4,4" />
                    <line x1="540" y1="8" x2="540" y2="292" stroke="#dee2e6" stroke-dasharray="4,4" />
                    <line x1="335" y1="145" x2="535" y2="145" stroke="#dee2e6" stroke-dasharray="4,4" />

                    {{-- 1. Tubuh Depan (Anterior) --}}
                    <g fill="#f8f9fa" stroke="#495057" stroke-width="1.5">
                        <ellipse cx="82" cy="48" rx="16" ry="20" />
                        <rect x="75" y="67" width="14" height="10" />
                        <path d="M52,78 L112,78 L124,155 L114,158 L104,102 L104,168 L58,168 L58,102 L48,158 L38,155 Z" />
                        <path d="M58,168 L79,168 L76,282 L63,282 Z" />
                        <path d="M85,168 L104,168 L101,282 L88,282 Z" />
                        {{-- Anatomical landmarks --}}
                        <line x1="82" y1="78" x2="82" y2="165" stroke="#adb5bd" stroke-width="0.8" stroke-dasharray="2,2" />
                        <line x1="59" y1="122" x2="104" y2="122" stroke="#adb5bd" stroke-width="0.8" stroke-dasharray="2,2" />
                    </g>

                    {{-- 2. Tubuh Belakang (Posterior) --}}
                    <g fill="#f8f9fa" stroke="#495057" stroke-width="1.5">
                        <ellipse cx="245" cy="48" rx="16" ry="20" />
                        <rect x="238" y="67" width="14" height="10" />
                        <path d="M215,78 L275,78 L287,155 L277,158 L267,102 L267,168 L221,168 L221,102 L211,158 L201,155 Z" />
                        <path d="M221,168 L242,168 L239,282 L226,282 Z" />
                        <path d="M248,168 L267,168 L264,282 L251,282 Z" />
                        <line x1="245" y1="78" x2="245" y2="168" stroke="#adb5bd" stroke-width="0.8" stroke-dasharray="2,2" />
                    </g>

                    {{-- 3. Kepala Profile Kanan & Kiri --}}
                    <g fill="#f8f9fa" stroke="#495057" stroke-width="1.5">
                        {{-- Profile Kiri --}}
                        <path d="M385,42 C365,42 355,58 357,80 C358,95 366,105 375,110 L375,128 L402,128 L402,108 C410,102 414,90 412,72 C410,50 398,42 385,42 Z" />
                        {{-- Profile Kanan --}}
                        <path d="M485,42 C505,42 515,58 513,80 C512,95 504,105 495,110 L495,128 L468,128 L468,108 C460,102 456,90 458,72 C460,50 472,42 485,42 Z" />
                    </g>

                    {{-- 4. Kaki Kanan & Kiri --}}
                    <g fill="#f8f9fa" stroke="#495057" stroke-width="1.5">
                        {{-- Kaki Kiri --}}
                        <path d="M365,180 C355,195 352,240 358,270 C362,285 378,288 386,278 C394,265 395,220 390,190 C385,175 372,172 365,180 Z" />
                        <ellipse cx="362" cy="182" rx="4" ry="6" />
                        <ellipse cx="371" cy="177" rx="3.5" ry="5" />
                        <ellipse cx="379" cy="179" rx="3" ry="5" />
                        {{-- Kaki Kanan --}}
                        <path d="M505,180 C515,195 518,240 512,270 C508,285 492,288 484,278 C476,265 475,220 480,190 C485,175 498,172 505,180 Z" />
                        <ellipse cx="508" cy="182" rx="4" ry="6" />
                        <ellipse cx="499" cy="177" rx="3.5" ry="5" />
                        <ellipse cx="491" cy="179" rx="3" ry="5" />
                    </g>

                    {{-- 5. Tangan (4 Pandangan) --}}
                    @foreach ([575, 645, 715, 785] as $hx)
                        <g fill="#f8f9fa" stroke="#495057" stroke-width="1.3">
                            {{-- Telapak --}}
                            <rect x="{{ $hx - 15 }}" y="105" width="30" height="45" rx="8" />
                            {{-- Pergelangan --}}
                            <rect x="{{ $hx - 10 }}" y="150" width="20" height="18" />
                            {{-- 4 Jari + Ibu jari --}}
                            <rect x="{{ $hx - 15 }}" y="58" width="6" height="50" rx="3" />
                            <rect x="{{ $hx - 7 }}" y="48" width="6" height="60" rx="3" />
                            <rect x="{{ $hx + 1 }}" y="52" width="6" height="56" rx="3" />
                            <rect x="{{ $hx + 9 }}" y="65" width="6" height="45" rx="3" />
                            <rect x="{{ $hx - 23 }}" y="108" width="8" height="28" rx="3" transform="rotate(-20 {{ $hx - 19 }} 122)" />
                        </g>
                    @endforeach
                    <text x="610" y="185" font-size="10" text-anchor="middle" fill="#6c757d">Tangan Kanan (Palmar / Dorsal)</text>
                    <text x="750" y="185" font-size="10" text-anchor="middle" fill="#6c757d">Tangan Kiri (Palmar / Dorsal)</text>

                    {{-- Render Placed Markers --}}
                    @foreach ($pemeriksaan_fisik_gambar ?? [] as $idx => $marker)
                        @php
                            $kode = $marker['kode'] ?? 'A';
                            $color = $this->kodeGambarOptions[$kode]['color'] ?? '#dc3545';
                        @endphp
                        <g>
                            <circle cx="{{ $marker['x'] }}" cy="{{ $marker['y'] }}" r="10" fill="{{ $color }}" stroke="#ffffff" stroke-width="1.5" />
                            <text x="{{ $marker['x'] }}" y="{{ $marker['y'] + 3.5 }}" font-size="9" font-weight="bold" text-anchor="middle" fill="#ffffff">
                                {{ $kode }}
                            </text>
                        </g>
                    @endforeach
                </svg>
            </div>

            {{-- Tabel Daftar Penanda Pemeriksaan Fisik --}}
            @if (!empty($pemeriksaan_fisik_gambar))
                <div class="table-responsive mt-2">
                    <table class="table table-bordered table-sm text-sm bg-white mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 40px;">#</th>
                                <th style="width: 140px;">Area Anatomi</th>
                                <th style="width: 170px;">Kode Gambar</th>
                                <th>Keterangan Lokasi / Temuan</th>
                                <th style="width: 50px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pemeriksaan_fisik_gambar as $idx => $marker)
                                <tr>
                                    <td class="text-center align-middle">{{ $idx + 1 }}</td>
                                    <td class="align-middle">{{ $marker['region'] ?? '-' }}</td>
                                    <td class="align-middle">
                                        <select class="form-control form-control-sm"
                                            wire:model="pemeriksaan_fisik_gambar.{{ $idx }}.kode">
                                            @foreach ($this->kodeGambarOptions as $k => $m)
                                                <option value="{{ $k }}">{{ $k }} - {{ $m['label'] }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="align-middle">
                                        <input type="text" class="form-control form-control-sm"
                                            wire:model="pemeriksaan_fisik_gambar.{{ $idx }}.keterangan"
                                            placeholder="Keterangan tambahan (misal: regio antebrachii dextra 3 cm)...">
                                    </td>
                                    <td class="text-center align-middle">
                                        <button type="button" wire:click="removeMarker({{ $idx }})"
                                            class="btn btn-xs btn-danger" title="Hapus">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <div class="mt-2">
                <x-adminlte-textarea igroup-size="sm" rows="2" label="Catatan Pemeriksaan Fisik Tambahan"
                    name="pemeriksaan_fisik_catatan" wire:model="pemeriksaan_fisik_catatan"
                    placeholder="Pemeriksaan fisik head-to-toe atau catatan tambahan..." />
            </div>
        </div>

        {{-- HALAMAN 2: SOAP, Penunjang, Diagnosis, Asuhan & Tindak Lanjut --}}
        <hr>
        <h6 class="font-weight-bold mb-3"><i class="fas fa-notes-medical text-success"></i> Asesmen Lanjutan, Diagnosis & Rencana Asuhan</h6>

        <div class="row">
            <div class="col-md-6">
                <x-adminlte-textarea igroup-size="sm" rows="3" label="Subjektif :" name="subjektif"
                    wire:model="subjektif" placeholder="Anamnesis / riwayat penyakit sekarang, dahulu, keluarga..." />
            </div>
            <div class="col-md-6">
                <x-adminlte-textarea igroup-size="sm" rows="3" label="Objektif :" name="objektif"
                    wire:model="objektif" placeholder="Hasil pemeriksaan objektif dokter..." />
            </div>
        </div>

        <div class="card card-outline card-secondary mb-3">
            <div class="card-header py-1">
                <h6 class="card-title text-sm font-weight-bold mb-0">Pemeriksaan Penunjang</h6>
            </div>
            <div class="card-body py-2">
                <x-adminlte-input wire:model="penunjang_ekg" fgroup-class="row mb-2" label-class="text-left col-md-2"
                    igroup-class="col-md-10" igroup-size="sm" name="penunjang_ekg" label="EKG"
                    placeholder="Hasil pemeriksaan EKG (jika dilakukan)..." />
                <x-adminlte-input wire:model="penunjang_radiologi" fgroup-class="row mb-2" label-class="text-left col-md-2"
                    igroup-class="col-md-10" igroup-size="sm" name="penunjang_radiologi" label="Radiologi"
                    placeholder="Hasil pemeriksaan Radiologi (jika dilakukan)..." />
                <x-adminlte-input wire:model="penunjang_laboratorium" fgroup-class="row mb-0" label-class="text-left col-md-2"
                    igroup-class="col-md-10" igroup-size="sm" name="penunjang_laboratorium" label="Laboratorium"
                    placeholder="Hasil pemeriksaan Laboratorium (jika dilakukan)..." />
            </div>
        </div>

        <div class="card card-outline card-secondary mb-3">
            <div class="card-header py-1 d-flex justify-content-between align-items-center">
                <h6 class="card-title text-sm font-weight-bold mb-0">Diagnosis &amp; Kode ICD-10 (SatuSehat)</h6>
                <button type="button" class="btn btn-xs btn-primary" wire:click="tambahDiagnosa">
                    <i class="fas fa-plus"></i> Tambah Diagnosis
                </button>
            </div>
            <div class="card-body py-2">
                <x-adminlte-input wire:model="diagnosa_kerja" fgroup-class="row mb-2" label-class="text-left col-md-2"
                    igroup-class="col-md-10" igroup-size="sm" name="diagnosa_kerja" label="Diagnosa Kerja"
                    placeholder="Diagnosa kerja utama..." />
                <x-adminlte-input wire:model="diagnosa_banding" fgroup-class="row mb-2" label-class="text-left col-md-2"
                    igroup-class="col-md-10" igroup-size="sm" name="diagnosa_banding" label="Diagnosa Banding"
                    placeholder="Diagnosa banding..." />
                <div class="table-responsive">
                    <table class="table table-bordered table-sm mb-0 text-sm">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 16%;">Jenis</th>
                                <th style="width: 18%;">Kode ICD-10</th>
                                <th>Nama Diagnosis (ICD-10)</th>
                                <th style="width: 18%;">Status Verifikasi</th>
                                <th style="width: 40px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($diagnosa_list as $idx => $diag)
                                <tr>
                                    <td>
                                        <select class="form-control form-control-sm" wire:model="diagnosa_list.{{ $idx }}.jenis">
                                            <option value="awal">Awal / Masuk</option>
                                            <option value="kerja">Kerja</option>
                                            <option value="banding">Banding</option>
                                            <option value="sekunder">Sekunder</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm"
                                            wire:model="diagnosa_list.{{ $idx }}.kode_icd10" placeholder="cth: A09">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm"
                                            wire:model="diagnosa_list.{{ $idx }}.nama_icd10" placeholder="Nama diagnosis...">
                                    </td>
                                    <td>
                                        <select class="form-control form-control-sm" wire:model="diagnosa_list.{{ $idx }}.verification_status">
                                            <option value="confirmed">Confirmed</option>
                                            <option value="provisional">Provisional</option>
                                            <option value="differential">Differential</option>
                                        </select>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-xs btn-danger" wire:click="hapusDiagnosa({{ $idx }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <x-adminlte-textarea igroup-size="sm" rows="2" label="Rasional Klinis :" name="rasional_klinis"
                    wire:model="rasional_klinis" placeholder="Rasional klinis (ClinicalImpression)..." />
            </div>
            <div class="col-md-4">
                <x-adminlte-textarea igroup-size="sm" rows="2" label="Riwayat Perjalanan Penyakit :"
                    name="riwayat_perjalanan_penyakit" wire:model="riwayat_perjalanan_penyakit"
                    placeholder="Perjalanan penyakit..." />
            </div>
            <div class="col-md-4">
                <x-adminlte-textarea igroup-size="sm" rows="2" label="Penilaian Risiko :" name="penilaian_risiko"
                    wire:model="penilaian_risiko" placeholder="Penilaian risiko klinis (RiskAssessment)..." />
            </div>
        </div>

        <x-adminlte-textarea igroup-size="sm" rows="2" label="Sasaran :" name="sasaran"
            wire:model="sasaran" placeholder="Sasaran / target terapi..." />
        <x-adminlte-textarea igroup-size="sm" rows="3" label="Rencana Asuhan :" name="rencana_asuhan"
            wire:model="rencana_asuhan" placeholder="Rencana asuhan medis & keperawatan..." />
        <x-adminlte-textarea igroup-size="sm" rows="3" label="Instruksi :" name="instruksi"
            wire:model="instruksi" placeholder="Instruksi medis / tindakan / terapi di IGD..." />

        {{-- Konsul, Pulang & Tindak Lanjut --}}
        <hr>
        <div class="row">
            <div class="col-md-6">
                <x-adminlte-input wire:model="konsul_spesialis" fgroup-class="row" label-class="text-left col-5"
                    igroup-class="col-7" igroup-size="sm" name="konsul_spesialis" label="Dirawat Konsul Spesialis"
                    placeholder="Nama Dokter Spesialis..." />
            </div>
            <div class="col-md-6">
                <x-adminlte-input wire:model="jam_konsul" type="time" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="jam_konsul" label="Jam Konsul" />
            </div>
        </div>

        <div class="form-group row">
            <label class="text-left col-md-2 col-form-label col-form-label-sm font-weight-bold">Pulang :</label>
            <div class="col-md-10 d-flex align-items-center">
                <div class="custom-control custom-radio mr-4">
                    <input class="custom-control-input" type="radio" id="pulang_ijin" value="Ijin Dokter"
                        wire:model="status_pulang">
                    <label for="pulang_ijin" class="custom-control-label font-weight-normal text-sm">Ijin Dokter</label>
                </div>
                <div class="custom-control custom-radio">
                    <input class="custom-control-input" type="radio" id="pulang_aps" value="Permintaan Sendiri"
                        wire:model="status_pulang">
                    <label for="pulang_aps" class="custom-control-label font-weight-normal text-sm">Permintaan Sendiri</label>
                </div>
            </div>
        </div>

        <x-adminlte-textarea igroup-size="sm" rows="2" label="Terapi Pulang :" name="terapi_pulang"
            wire:model="terapi_pulang" placeholder="Obat / terapi yang dibawa pulang..." />

        <div class="form-group">
            <label class="text-sm font-weight-bold mb-1">Tindak Lanjut :</label>
            <div class="border rounded p-2 bg-light">
                <div class="custom-control custom-checkbox mb-2">
                    <input class="custom-control-input" type="checkbox" id="tl_kontrol"
                        value="Kontrol Ke Poli / Puskesmas" wire:model.live="tindak_lanjut">
                    <label for="tl_kontrol" class="custom-control-label font-weight-normal text-sm">
                        Kontrol Ke Poli / Puskesmas
                    </label>
                </div>

                <div class="custom-control custom-checkbox mb-2">
                    <input class="custom-control-input" type="checkbox" id="tl_rujuk"
                        value="Rujuk" wire:model.live="tindak_lanjut">
                    <label for="tl_rujuk" class="custom-control-label font-weight-normal text-sm">
                        Rujuk Ke Rumah Sakit / Faskes Lain
                    </label>
                </div>
                @if (in_array('Rujuk', $tindak_lanjut ?? []))
                    <div class="row ml-3 mb-2">
                        <div class="col-md-4">
                            <input type="text" class="form-control form-control-sm" wire:model="rujuk_ke"
                                placeholder="Rujuk Ke...">
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control form-control-sm" wire:model="sarana_transportasi_rujuk"
                                placeholder="Sarana Transportasi Rujuk (Ambulans/dll)...">
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control form-control-sm" wire:model="alasan_rujuk"
                                placeholder="Alasan Rujuk...">
                        </div>
                    </div>
                @endif

                <div class="custom-control custom-checkbox">
                    <input class="custom-control-input" type="checkbox" id="tl_edukasi"
                        value="Edukasi" wire:model.live="tindak_lanjut">
                    <label for="tl_edukasi" class="custom-control-label font-weight-normal text-sm">
                        Edukasi
                    </label>
                </div>
                @if (in_array('Edukasi', $tindak_lanjut ?? []))
                    <div class="ml-3 mt-2">
                        <textarea class="form-control form-control-sm" rows="2" wire:model="edukasi_tindak_lanjut"
                            placeholder="Materi edukasi yang diberikan kepada pasien / keluarga..."></textarea>
                    </div>
                @endif
            </div>
        </div>

            <x-slot name="footerSlot">
                <button type="button" wire:click="tutupModal" class="btn btn-sm btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="button" wire:click="simpanAsesmen" wire:loading.attr="disabled"
                    wire:target="simpanAsesmen" class="btn btn-sm btn-success">
                    <i class="fas fa-save"></i> Simpan Asesmen Awal Medis
                </button>
            </x-slot>
        </x-modal>
    @endif

    @if ($showErrorModal)
        <div class="modal fade show d-block" tabindex="-1" role="dialog"
            style="background: rgba(0, 0, 0, 0.6); z-index: 1060; overflow-y: auto;">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content shadow-lg border-0">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title font-weight-bold">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            {{ $errorModalTitle ?: 'Gagal Menyimpan Data' }}
                        </h5>
                        <button type="button" class="close text-white" wire:click="tutupErrorModal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-2 font-weight-semibold text-dark">{{ $errorModalMessage }}</p>
                        @if (!empty($errorModalDetails))
                            <div class="alert alert-danger mb-0 py-2 px-3 text-sm" style="max-height: 240px; overflow-y: auto;">
                                <ul class="mb-0 pl-3">
                                    @foreach ($errorModalDetails as $detail)
                                        <li>{{ $detail }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" wire:click="tutupErrorModal" class="btn btn-sm btn-danger">
                            <i class="fas fa-times mr-1"></i> Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
