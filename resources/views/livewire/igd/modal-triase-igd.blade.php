<div>
    <x-adminlte-card theme="primary" title="ATS (Australian Triage Scale) - RM2-IGD" icon="fas fa-ambulance">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                @if ($triase)
                    <span class="badge badge-success"><i class="fas fa-check"></i> Sudah Diisi</span>
                    @if ($triase->level_triase && isset($this->levelMeta[$triase->level_triase]))
                        @php $lm = $this->levelMeta[$triase->level_triase]; @endphp
                        <span class="badge ml-1" style="background: {{ $lm['hex'] }}; color: {{ $lm['text'] }}; border: 1px solid #000;">
                            {{ $lm['label'] }} ({{ $lm['title'] }} - {{ $lm['time'] }})
                        </span>
                    @endif
                @else
                    <span class="badge badge-secondary">Belum Diisi</span>
                @endif
            </div>
            <div>
                <button type="button" wire:click="bukaModal" class="btn btn-sm btn-primary">
                    <i class="fas {{ $triase ? 'fa-edit' : 'fa-plus' }}"></i>
                    {{ $triase ? 'Edit Triase IGD' : 'Isi Triase IGD' }}
                </button>
                @if ($kunjungan?->kode)
                    <a href="{{ route('print.triase.igd', $kunjungan->kode) }}" target="_blank"
                        class="btn btn-outline-primary btn-sm ml-1">
                        <i class="fas fa-print"></i> Print PDF
                    </a>
                @endif
            </div>
        </div>

        @php
            $triaseTd = ($triase?->sistole || $triase?->diastole)
                ? trim(($triase->sistole ?? '-') . ' / ' . ($triase->diastole ?? '-'))
                : ($triase?->tekanan_darah ?? '-');
            $triaseAtsSelected = array_keys(array_filter($triase?->ats_items ?? []));
        @endphp

        {{-- Tampilan Text Table Sesuai Cetakan RM2-IGD --}}
        <div class="table-responsive">
            <table class="table table-bordered table-sm text-sm mb-0">
                <tr>
                    <th colspan="4" class="text-center bg-light">ATS (AUSTRALIAN TRIAGE SCALE)</th>
                </tr>
                <tr>
                    <td style="width: 20%;"><strong>Keluhan Utama</strong></td>
                    <td colspan="3">{{ $triase?->keluhan_utama ?: '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Transportasi Datang</strong></td>
                    <td style="width: 30%;">{{ $transportasi ?: '-' }}</td>
                    <td style="width: 20%;"><strong>Pengantar Rujukan</strong></td>
                    <td style="width: 30%;">{{ $rujukan_igd ?: '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Kondisi Pasien Tiba</strong></td>
                    <td>{{ $kondisi_datang ?: '-' }}</td>
                    <td><strong>Waktu Asesmen</strong></td>
                    <td>{{ $triase?->waktu_asesmen ? $triase->waktu_asesmen->format('d-m-Y H:i') : '-' }}</td>
                </tr>
                <tr>
                    <th colspan="4" class="bg-light">Tanda-Tanda Vital (TTV)</th>
                </tr>
                <tr>
                    <td><strong>TD / Nadi / RR</strong></td>
                    <td>TD: {{ $triaseTd }} mmHg | N: {{ $triase?->nadi ?: '-' }} x/mnt | RR: {{ $triase?->pernafasan ?: '-' }} x/mnt</td>
                    <td><strong>Suhu / SpO2</strong></td>
                    <td>Suhu: {{ $triase?->suhu ?: '-' }} °C | SpO2: {{ $triase?->spo2 ?: '-' }} %</td>
                </tr>
                <tr>
                    <td><strong>GCS (E / V / M)</strong></td>
                    <td>E: {{ $triase?->gcs_e ?: '-' }} / V: {{ $triase?->gcs_v ?: '-' }} / M: {{ $triase?->gcs_m ?: '-' }}</td>
                    <td><strong>Pupil / Refleks / Akral</strong></td>
                    <td>Pupil: {{ $triase?->pupil_kanan ?: '-' }} / {{ $triase?->pupil_kiri ?: '-' }} | RC: {{ $triase?->refleks_cahaya ?: '-' }} | Akral: {{ $triase?->akral ?: '-' }}</td>
                </tr>
                <tr>
                    <td><strong>TB / BB</strong></td>
                    <td>{{ $triase?->tinggi_badan ?: '-' }} cm / {{ $triase?->berat_badan ?: '-' }} kg</td>
                    <td><strong>Gol. Darah / Rhesus</strong></td>
                    <td>{{ $triase?->golongan_darah ?: '-' }} / {{ $triase?->rhesus ?: '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Riwayat Alergi</strong></td>
                    <td colspan="3">
                        Obat: {{ $triase?->alergi_obat ?: '-' }} |
                        Makanan: {{ $triase?->alergi_makanan ?: '-' }} |
                        Lainnya: {{ $triase?->alergi_lainnya ?: '-' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Item ATS Terpilih</strong></td>
                    <td colspan="3">
                        @if (!empty($triaseAtsSelected))
                            {{ count($triaseAtsSelected) }} kriteria ATS dipilih
                        @else
                            -
                        @endif
                    </td>
                </tr>
                <tr>
                    <td><strong>Dokter IGD</strong></td>
                    <td>{{ $triase?->dokter_igd ?: '-' }}</td>
                    <td><strong>Perawat IGD</strong></td>
                    <td>{{ $triase?->perawat_igd ?: '-' }}</td>
                </tr>
            </table>
        </div>

        <x-slot name="footerSlot">
            <button type="button" wire:click="bukaModal" class="btn btn-sm btn-primary">
                <i class="fas {{ $triase ? 'fa-edit' : 'fa-plus' }}"></i>
                {{ $triase ? 'Edit Triase IGD' : 'Isi Triase IGD' }}
            </button>
            @if ($kunjungan?->kode)
                <a href="{{ route('print.triase.igd', $kunjungan->kode) }}" target="_blank"
                    class="btn btn-outline-primary btn-sm ml-1">
                    <i class="fas fa-print"></i> Print Triase (PDF)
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
        <x-modal size="xl" title="Form ATS (Australian Triage Scale) - RM2-IGD" icon="fas fa-ambulance"
            theme="primary" closeAction="tutupModal">
        <div class="row mb-2">
            <div class="col-md-4">
                <x-adminlte-select wire:model="transportasi" igroup-size="sm" name="transportasi"
                    label="Sarana Transportasi Kedatangan">
                    <option value="">-- Pilih Transportasi --</option>
                    <option value="Ambulans">Ambulans</option>
                    <option value="Kendaraan Pribadi">Kendaraan Pribadi</option>
                    <option value="Kendaraan Umum">Kendaraan Umum</option>
                    <option value="Jalan Kaki">Jalan Kaki</option>
                    <option value="Lainnya">Lainnya</option>
                </x-adminlte-select>
            </div>
            <div class="col-md-4">
                <x-adminlte-select wire:model="rujukan_igd" igroup-size="sm" name="rujukan_igd"
                    label="Surat Pengantar Rujukan">
                    <option value="">-- Pilih --</option>
                    <option value="Ya">Ya (Ada Rujukan)</option>
                    <option value="Tidak">Tidak (Datang Sendiri)</option>
                </x-adminlte-select>
            </div>
            <div class="col-md-4">
                <x-adminlte-select wire:model="kondisi_datang" igroup-size="sm" name="kondisi_datang"
                    label="Kondisi Pasien Tiba">
                    <option value="">-- Pilih Kondisi Tiba --</option>
                    <option value="Sadar Penuh">Sadar Penuh</option>
                    <option value="Tampak Sakit Ringan">Tampak Sakit Ringan</option>
                    <option value="Tampak Sakit Sedang">Tampak Sakit Sedang</option>
                    <option value="Tampak Sakit Berat">Tampak Sakit Berat</option>
                    <option value="Tidak Sadar / Koma">Tidak Sadar / Koma</option>
                    <option value="Meninggal / DOA">Meninggal / DOA</option>
                </x-adminlte-select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <x-adminlte-textarea igroup-size="sm" rows="3" label="Keluhan Utama" name="keluhan_utama"
                    wire:model="keluhan_utama" placeholder="Tuliskan keluhan utama pasien saat datang..." />
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label class="text-sm">Kesimpulan Level Triase (Otomatis / Manual)</label>
                    <select class="form-control form-control-sm" wire:model.live="level_triase">
                        <option value="">-- Pilih / Otomatis dari ATS --</option>
                        @foreach ($this->levelMeta as $lvl => $meta)
                            <option value="{{ $lvl }}">
                                {{ $meta['label'] }} - {{ $meta['title'] }} ({{ $meta['time'] }})
                            </option>
                        @endforeach
                    </select>
                    @if ($level_triase && isset($this->levelMeta[$level_triase]))
                        @php $activeMeta = $this->levelMeta[$level_triase]; @endphp
                        <div class="mt-2 p-2 rounded text-center font-weight-bold {{ $activeMeta['bg'] }}">
                            {{ $activeMeta['label'] }} : {{ $activeMeta['title'] }} ({{ $activeMeta['time'] }})
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-sm text-sm">
                <thead>
                    <tr>
                        <th class="text-center bg-dark align-middle" style="width: 40px;">KATEGORI</th>
                        @foreach ($this->levelMeta as $lvl => $meta)
                            <th class="text-center {{ $meta['bg'] }} align-middle" style="min-width: 170px;">
                                {{ $meta['label'] }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($this->atsMatrix as $kategori => $levels)
                        <tr>
                            <td class="text-center font-weight-bold align-middle bg-light">{{ $kategori }}</td>
                            @foreach (range(1, 5) as $lvl)
                                @php $cell = $levels[$lvl] ?? []; @endphp
                                <td class="align-top">
                                    @if (!empty($cell['items']))
                                        @foreach ($cell['items'] as $key => $label)
                                            <div class="custom-control custom-checkbox mb-1">
                                                <input class="custom-control-input" type="checkbox"
                                                    id="{{ $key }}"
                                                    wire:model.live="ats_items.{{ $key }}">
                                                <label for="{{ $key }}"
                                                    class="custom-control-label font-weight-normal">
                                                    {{ $label }}
                                                </label>
                                            </div>
                                        @endforeach
                                    @endif

                                    @if (!empty($cell['groups']))
                                        @foreach ($cell['groups'] as $groupTitle => $groupItems)
                                            <div class="mt-2 mb-1 font-weight-bold">{{ $groupTitle }}</div>
                                            @foreach ($groupItems as $key => $label)
                                                <div class="custom-control custom-checkbox mb-1">
                                                    <input class="custom-control-input" type="checkbox"
                                                        id="{{ $key }}"
                                                        wire:model.live="ats_items.{{ $key }}">
                                                    <label for="{{ $key }}"
                                                        class="custom-control-label font-weight-normal">
                                                        {{ $label }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        @endforeach
                                    @endif

                                    @if (!empty($cell['footer']))
                                        <div class="mt-2 pt-1 border-top font-weight-bold text-center">
                                            {!! nl2br(e($cell['footer'])) !!}
                                        </div>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <hr>
        <h6 class="font-weight-bold mb-3"><i class="fas fa-heartbeat text-danger"></i> Tanda-Tanda Vital</h6>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="text-left col-4 col-form-label col-form-label-sm">TD (Sistole / Diastole)</label>
                    <div class="col-8">
                        <div class="input-group input-group-sm">
                            <input type="text" class="form-control" wire:model="sistole" placeholder="Sistole (120)">
                            <div class="input-group-append"><span class="input-group-text">/</span></div>
                            <input type="text" class="form-control" wire:model="diastole" placeholder="Diastole (80)">
                            <div class="input-group-append"><span class="input-group-text">mmHg</span></div>
                        </div>
                    </div>
                </div>
                <x-adminlte-input wire:model="nadi" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="nadi" label="Nadi" placeholder="80">
                    <x-slot name="appendSlot">
                        <div class="input-group-text">x/mnt</div>
                    </x-slot>
                </x-adminlte-input>
                <x-adminlte-input wire:model="pernafasan" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="pernafasan" label="Pernafasan" placeholder="20">
                    <x-slot name="appendSlot">
                        <div class="input-group-text">x/mnt</div>
                    </x-slot>
                </x-adminlte-input>
                <x-adminlte-input wire:model="suhu" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="suhu" label="Suhu" placeholder="36.5">
                    <x-slot name="appendSlot">
                        <div class="input-group-text">&deg;C</div>
                    </x-slot>
                </x-adminlte-input>
                <x-adminlte-input wire:model="spo2" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="spo2" label="Sp.O2" placeholder="98">
                    <x-slot name="appendSlot">
                        <div class="input-group-text">%</div>
                    </x-slot>
                </x-adminlte-input>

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

                <x-adminlte-input wire:model="refleks_cahaya" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="refleks_cahaya" label="Reflek Cahaya"
                    placeholder="+ / +" />
                <x-adminlte-input wire:model="akral" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="akral" label="Akral"
                    placeholder="Hangat / Dingin" />
            </div>

            <div class="col-md-6">
                <x-adminlte-input wire:model="tinggi_badan" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="tinggi_badan" label="TB" placeholder="165">
                    <x-slot name="appendSlot">
                        <div class="input-group-text">cm</div>
                    </x-slot>
                </x-adminlte-input>
                <x-adminlte-input wire:model="berat_badan" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="berat_badan" label="BB" placeholder="60">
                    <x-slot name="appendSlot">
                        <div class="input-group-text">kg</div>
                    </x-slot>
                </x-adminlte-input>
                <x-adminlte-input wire:model="alergi_obat" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="alergi_obat" label="Alergi Obat"
                    placeholder="Tidak / Ya (sebutkan)" />
                <x-adminlte-textarea wire:model="alergi_makanan" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="alergi_makanan" label="Alergi Makanan"
                    rows="2" placeholder="Tidak / Ya (sebutkan)" />
                <x-adminlte-textarea wire:model="alergi_lainnya" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="alergi_lainnya" label="Alergi Lainnya"
                    rows="2" placeholder="Tidak / Ya (sebutkan)" />
                <x-adminlte-select wire:model="golongan_darah" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="golongan_darah" label="Gol. Darah">
                    <option value="">-- Pilih --</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="AB">AB</option>
                    <option value="O">O</option>
                    <option value="-">Tidak Diketahui</option>
                </x-adminlte-select>
                <x-adminlte-select wire:model="rhesus" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="rhesus" label="Rhesus">
                    <option value="">-- Pilih --</option>
                    <option value="+">Positif (+)</option>
                    <option value="-">Negatif (-)</option>
                </x-adminlte-select>
            </div>
        </div>

        <hr>
        <div class="row">
            <div class="col-md-4">
                <x-adminlte-select wire:model="dokter_igd" igroup-size="sm" name="dokter_igd" label="Dokter IGD">
                    <option value="">-- Pilih Dokter IGD --</option>
                    @foreach ($dokters as $namaDokter)
                        <option value="{{ $namaDokter }}">{{ $namaDokter }}</option>
                    @endforeach
                </x-adminlte-select>
            </div>
            <div class="col-md-4">
                <x-adminlte-input wire:model="perawat_igd" igroup-size="sm" name="perawat_igd"
                    label="Perawat IGD" placeholder="Nama Perawat IGD" />
            </div>
            <div class="col-md-4">
                <x-adminlte-input wire:model="waktu_asesmen" type="datetime-local" igroup-size="sm"
                    name="waktu_asesmen" label="Waktu Assessment (Tanggal & Pukul)" />
            </div>
        </div>

            <x-slot name="footerSlot">
                <button type="button" wire:click="tutupModal" class="btn btn-sm btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="button" wire:click="simpanTriase" class="btn btn-sm btn-success">
                    <i class="fas fa-save"></i> Simpan Triase
                </button>
            </x-slot>
        </x-modal>
    @endif
</div>
