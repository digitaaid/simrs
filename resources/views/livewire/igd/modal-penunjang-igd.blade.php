<div>
    <x-adminlte-card theme="primary" title="Order & Hasil Penunjang IGD (Lab / Radiologi - SatuSehat)" icon="fas fa-x-ray">
        <div class="row">
            <div class="col-md-2">
                <x-adminlte-select wire:model.live="jenis" igroup-size="sm" name="penunjang_jenis" label="Jenis">
                    <option value="LAB">Laboratorium</option>
                    <option value="RAD">Radiologi</option>
                </x-adminlte-select>
            </div>
            <div class="col-md-4">
                <x-adminlte-input wire:model="nama_pemeriksaan" igroup-size="sm" name="penunjang_nama"
                    label="Nama Pemeriksaan" placeholder="cth: Darah Lengkap / Foto Thorax" />
            </div>
            <div class="col-md-2">
                <x-adminlte-input wire:model="kode_loinc" igroup-size="sm" name="penunjang_loinc"
                    label="Kode LOINC" placeholder="cth: 58410-2" />
            </div>
            <div class="col-md-2">
                <x-adminlte-select wire:model="prioritas" igroup-size="sm" name="penunjang_prioritas" label="Prioritas">
                    <option value="routine">Non CITO</option>
                    <option value="urgent">CITO</option>
                </x-adminlte-select>
            </div>
            <div class="col-md-2">
                <x-adminlte-select wire:model="status_puasa" igroup-size="sm" name="penunjang_puasa" label="Puasa">
                    <option value="">--</option>
                    <option value="Ya">Puasa</option>
                    <option value="Tidak">Tidak Puasa</option>
                </x-adminlte-select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <x-adminlte-select wire:model="dokter_pengirim" igroup-size="sm" name="penunjang_dokter" label="Dokter Pengirim">
                    <option value="">-- Pilih Dokter --</option>
                    @foreach ($dokters as $namaDokter)
                        <option value="{{ $namaDokter }}">{{ $namaDokter }}</option>
                    @endforeach
                </x-adminlte-select>
            </div>
            <div class="col-md-4">
                <x-adminlte-input wire:model="diagnosa_klinis" igroup-size="sm" name="penunjang_diagnosa"
                    label="Diagnosis Klinis" placeholder="Diagnosis kerja / indikasi..." />
            </div>
            <div class="col-md-4">
                <x-adminlte-input wire:model="catatan" igroup-size="sm" name="penunjang_catatan"
                    label="Catatan Permintaan" placeholder="Catatan tambahan..." />
            </div>
        </div>

        @if ($jenis === 'RAD')
            <div class="row">
                <div class="col-md-3">
                    <x-adminlte-input wire:model="modalitas" igroup-size="sm" name="penunjang_modalitas"
                        label="Modalitas Radiologi" placeholder="cth: CR / CT / USG" />
                </div>
                <div class="col-md-3">
                    <x-adminlte-input wire:model="ae_title" igroup-size="sm" name="penunjang_aetitle"
                        label="AE Title" placeholder="Kode Modalitas" />
                </div>
                <div class="col-md-3">
                    <x-adminlte-select wire:model="alergi_kontras" igroup-size="sm" name="penunjang_kontras" label="Alergi Kontras">
                        <option value="">-- Pilih --</option>
                        <option value="Tidak">Tidak Ada</option>
                        <option value="Ya">Ada Alergi Kontras</option>
                    </x-adminlte-select>
                </div>
                <div class="col-md-3">
                    <x-adminlte-select wire:model="status_kehamilan" igroup-size="sm" name="penunjang_hamil" label="Status Kehamilan">
                        <option value="">-- Pilih --</option>
                        <option value="Tidak Hamil">Tidak Hamil</option>
                        <option value="Hamil">Hamil</option>
                    </x-adminlte-select>
                </div>
            </div>
        @endif

        <div class="row align-items-end">
            <div class="col-md-3">
                <x-adminlte-input wire:model="nilai_hasil" igroup-size="sm" name="penunjang_hasil"
                    label="Nilai / Ringkasan Hasil" placeholder="cth: Hb 12.5 g/dL" />
            </div>
            <div class="col-md-3">
                <x-adminlte-input wire:model="nilai_rujukan" igroup-size="sm" name="penunjang_rujukan"
                    label="Nilai Rujukan" placeholder="cth: 12 - 16 g/dL" />
            </div>
            <div class="col-md-3">
                <x-adminlte-input wire:model="interpretasi" igroup-size="sm" name="penunjang_interpretasi"
                    label="Interpretasi" placeholder="Normal / Tinggi / Kesan..." />
            </div>
            <div class="col-md-3 mb-3">
                <div class="custom-control custom-checkbox mb-2">
                    <input class="custom-control-input" type="checkbox" id="penunjang_kritis" wire:model="is_kritis">
                    <label for="penunjang_kritis" class="custom-control-label font-weight-normal text-sm">Nilai Kritis</label>
                </div>
                <button type="button" class="btn btn-sm btn-success btn-block" wire:click="tambahOrder" wire:loading.attr="disabled" wire:target="tambahOrder">
                    <span wire:loading.remove wire:target="tambahOrder"><i class="fas fa-plus"></i> Simpan Order Penunjang</span>
                    <span wire:loading wire:target="tambahOrder"><i class="fas fa-spinner fa-spin"></i> Menyimpan...</span>
                </button>
            </div>
        </div>

        @if (flash()->message)
            <div class="alert alert-{{ flash()->class }} py-1 text-sm">{{ flash()->message }}</div>
        @endif

        @if (!empty($orders))
            <div class="table-responsive mt-2">
                <table class="table table-bordered table-sm text-sm mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>No. Permintaan</th>
                            <th>Jenis</th>
                            <th>Pemeriksaan (LOINC)</th>
                            <th>Prioritas</th>
                            <th>Hasil &amp; Rujukan</th>
                            <th>Interpretasi</th>
                            <th style="width: 45px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $ord)
                            <tr>
                                <td>{{ $ord['no_permintaan'] }}</td>
                                <td><span class="badge badge-{{ $ord['jenis'] === 'LAB' ? 'info' : 'purple' }}">{{ $ord['jenis'] }}</span></td>
                                <td>
                                    <strong>{{ $ord['nama_pemeriksaan'] }}</strong>
                                    @if (!empty($ord['kode_loinc']))
                                        <br><small class="text-muted">LOINC: {{ $ord['kode_loinc'] }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-{{ $ord['prioritas'] === 'urgent' ? 'danger' : 'secondary' }}">
                                        {{ $ord['prioritas'] === 'urgent' ? 'CITO' : 'Non CITO' }}
                                    </span>
                                </td>
                                <td>
                                    {{ $ord['nilai_hasil'] ?? '-' }}
                                    @if (!empty($ord['nilai_rujukan']))
                                        <br><small class="text-muted">Rujukan: {{ $ord['nilai_rujukan'] }}</small>
                                    @endif
                                </td>
                                <td>
                                    {{ $ord['interpretasi'] ?? '-' }}
                                    @if (!empty($ord['is_kritis']))
                                        <span class="badge badge-danger">KRITIS</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-xs btn-danger" wire:click="hapusOrder({{ $ord['id'] }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-adminlte-card>
</div>
