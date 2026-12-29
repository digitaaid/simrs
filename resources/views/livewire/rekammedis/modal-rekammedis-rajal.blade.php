<div>
    @php
        $sudahDiisi = (bool) ($asesmen?->status_asesmen_dokter || $asesmen?->waktu_asesmen_dokter);
        $kesadaranMap = [
            'Composmentis' => 'Composmentis — Sadar penuh, orientasi baik',
            'Somnolens' => 'Somnolens — Mengantuk, respons terhadap suara',
            'Sopor / Stupor' => 'Sopor / Stupor — Hanya respons terhadap rangsang nyeri',
            'Koma' => 'Koma — Tidak ada respons',
            '1' => 'Sadar Baik/Alert',
            '2' => 'Berespon dengan kata-kata/Voice',
            '3' => 'Hanya berespons jika dirangsang nyeri/pain',
            '4' => 'Pasien tidak sadar/unresponsive',
            '5' => 'Gelisah atau bingung',
            '6' => 'Acute Confusional States',
        ];
        $kesadaranLabel = $asesmen?->tingkat_kesadaran
            ? $kesadaranMap[(string) $asesmen->tingkat_kesadaran] ?? $asesmen->tingkat_kesadaran
            : '-';
    @endphp

    <x-adminlte-card theme="primary" title="Rekam Medis Rajal" icon="fas fa-user-md">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                @if ($sudahDiisi)
                    <span class="badge badge-success"><i class="fas fa-check"></i> Sudah Diisi</span>
                    <small class="text-muted ml-2">
                        {{ $asesmen?->waktu_asesmen_dokter ? \Carbon\Carbon::parse($asesmen->waktu_asesmen_dokter)->format('d-m-Y H:i') . ' WIB' : '' }}
                        @if ($asesmen?->pic_dokter)
                            — {{ $asesmen->pic_dokter }}
                        @endif
                    </small>
                @else
                    <span class="badge badge-secondary">Belum Diisi</span>
                @endif
            </div>
            <div>
                <button type="button" wire:click="kirimBundleSatusehat" wire:loading.attr="disabled"
                    wire:target="kirimBundleSatusehat"
                    wire:confirm="Kirim Bundle Rawat Jalan ke SatuSehat? Pastikan data asesmen sudah disimpan terlebih dahulu."
                    class="btn btn-primary btn-sm mr-1">
                    <span wire:loading.remove wire:target="kirimBundleSatusehat">
                        <i class="fas fa-paper-plane mr-1"></i> Kirim Bundle SatuSehat
                    </span>
                    <span wire:loading wire:target="kirimBundleSatusehat">
                        <span class="spinner-border spinner-border-sm mr-1" role="status"></span> Mengirim...
                    </span>
                </button>
                @if ($kodebooking)
                    <a href="{{ route('print.asesmen.medis.rajal', $kodebooking) }}" target="_blank"
                        class="btn btn-info btn-sm">
                        <i class="fas fa-print"></i> Print PDF
                    </a>
                @endif
            </div>
        </div>

        @if (flash()->message && !$errors->any())
            <x-adminlte-alert theme="{{ flash()->class }}" title="{{ ucfirst(flash()->class) }} !" dismissable>
                {{ flash()->message }}
            </x-adminlte-alert>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger py-2">
                <ul class="mb-0 pl-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($terisiDariRiwayat || $resepTerisiDariRiwayat)
            <div class="alert alert-info py-2 px-3 d-flex flex-wrap justify-content-between align-items-center mb-3">
                <div class="small pr-2">
                    <i class="fas fa-history mr-1"></i>
                    <strong>Terisi Otomatis dari Riwayat Sebelumnya</strong>
                    @if ($riwayatSumberTanggal)
                        ({{ $riwayatSumberTanggal }}@if ($riwayatSumberDokter) — {{ $riwayatSumberDokter }}@endif)
                    @elseif ($riwayatResepTanggal)
                        (Resep terakhir: {{ $riwayatResepTanggal }})
                    @endif
                    — termasuk {{ $resepTerisiDariRiwayat ? 'daftar obat/resep terakhir' : 'isian pemeriksaan dokter terakhir' }}.
                    Silakan tinjau dan sesuaikan bila ada perubahan.
                </div>
                <button type="button" wire:click="kosongkanIsianDokter"
                    wire:confirm="Kosongkan isian pemeriksaan dokter dan daftar obat?" wire:loading.attr="disabled"
                    wire:target="kosongkanIsianDokter" class="btn btn-xs btn-outline-light mt-1 mt-md-0">
                    <i class="fas fa-eraser mr-1"></i> Kosongkan Isian Dokter
                </button>
            </div>
        @elseif ($lastAsesmenId || $adaRiwayatResep)
            <div
                class="alert alert-light border py-2 px-3 d-flex flex-wrap justify-content-between align-items-center mb-3">
                <div class="small text-muted pr-2">
                    <i class="fas fa-history mr-1 text-info"></i>
                    Pasien memiliki riwayat pemeriksaan dokter / obat sebelumnya
                    @if ($riwayatSumberTanggal)
                        (terakhir: <strong>{{ $riwayatSumberTanggal }}</strong>@if ($riwayatSumberDokter), {{ $riwayatSumberDokter }}@endif)
                    @elseif ($riwayatResepTanggal)
                        (resep terakhir: <strong>{{ $riwayatResepTanggal }}</strong>)
                    @endif
                    .
                </div>
                <div class="mt-1 mt-md-0">
                    @if ($lastAsesmenId)
                        <button type="button" wire:click="muatDariRiwayat"
                            wire:confirm="Isian pemeriksaan dan daftar obat saat ini akan diisi ulang dari riwayat sebelumnya. Lanjutkan?"
                            wire:loading.attr="disabled" wire:target="muatDariRiwayat"
                            class="btn btn-xs btn-outline-info">
                            <i class="fas fa-copy mr-1"></i> Isi dari Riwayat Sebelumnya
                        </button>
                    @endif
                    @if ($adaRiwayatResep)
                        <button type="button" wire:click="muatResepDariRiwayat"
                            wire:confirm="Daftar obat saat ini akan diganti dengan obat dari riwayat sebelumnya. Lanjutkan?"
                            wire:loading.attr="disabled" wire:target="muatResepDariRiwayat"
                            class="btn btn-xs btn-outline-primary ml-1">
                            <i class="fas fa-pills mr-1"></i> Salin Obat Riwayat
                        </button>
                    @endif
                </div>
            </div>
        @endif

        <input type="hidden" name="kodebooking" wire:model="kodebooking">
        <input type="hidden" name="antrian_id" wire:model="antrian_id">
        <input type="hidden" name="kodekunjungan" wire:model="kodekunjungan">
        <input type="hidden" name="kunjungan_id" wire:model="kunjungan_id">

        <div class="card card-outline card-primary mb-3">
            <div class="card-header py-2 d-flex justify-content-between align-items-center">
                <h6 class="card-title mb-0 font-weight-bold text-primary">
                    <i class="fas fa-hospital-user mr-1"></i> Data Kunjungan (Encounter SatuSehat)
                </h6>
                <div>
                    @if ($ssEncounterId !== '')
                        <span class="badge badge-success">
                            <i class="fas fa-check-circle mr-1"></i> Encounter: {{ $ssEncounterId }}
                        </span>
                    @else
                        <span class="badge badge-warning">
                            <i class="fas fa-clock mr-1"></i> Belum Sync Encounter
                        </span>
                    @endif
                </div>
            </div>
            <div class="card-body py-2">
                <div class="row">
                    <div class="col-md-3 form-group mb-2">
                        <label class="small font-weight-bold mb-1">Kode Kunjungan</label>
                        <input type="text" wire:model="kodekunjungan" class="form-control form-control-sm bg-light" readonly>
                    </div>
                    <div class="col-md-3 form-group mb-2">
                        <label class="small font-weight-bold mb-1">Class Encounter</label>
                        <select wire:model="ssClassCode" class="form-control form-control-sm">
                            <option value="AMB">AMB - Ambulatory (Rawat Jalan)</option>
                            <option value="IMP">IMP - Inpatient (Rawat Inap)</option>
                            <option value="EMER">EMER - Emergency (IGD)</option>
                        </select>
                    </div>
                    <div class="col-md-3 form-group mb-2">
                        <label class="small font-weight-bold mb-1">Status Encounter</label>
                        <select wire:model="ssEncounterStatus" class="form-control form-control-sm">
                            <option value="arrived">arrived</option>
                            <option value="in-progress">in-progress</option>
                            <option value="finished">finished</option>
                        </select>
                    </div>
                    <div class="col-md-3 form-group mb-2">
                        <label class="small font-weight-bold mb-1">Organization ID <span class="text-danger">*</span></label>
                        <input type="text" wire:model="ssOrganizationId"
                            class="form-control form-control-sm @error('ssOrganizationId') is-invalid @enderror"
                            placeholder="Organization ID">
                        @error('ssOrganizationId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4 form-group mb-2">
                        <label class="small font-weight-bold mb-1">Patient ID (IHS) <span class="text-danger">*</span></label>
                        <div class="input-group input-group-sm">
                            <input type="text" wire:model="ssPatientId"
                                class="form-control @error('ssPatientId') is-invalid @enderror"
                                placeholder="Patient ID SatuSehat">
                            <div class="input-group-append">
                                <button type="button" wire:click="syncPatientIhs" wire:loading.attr="disabled"
                                    wire:target="syncPatientIhs" class="btn btn-info"
                                    title="Sync IHS Number dari SatuSehat berdasarkan NIK">
                                    <span wire:loading.remove wire:target="syncPatientIhs">
                                        <i class="fas fa-sync mr-1"></i> Sync IHS
                                    </span>
                                    <span wire:loading wire:target="syncPatientIhs">
                                        <i class="fas fa-spinner fa-spin"></i>
                                    </span>
                                </button>
                                @if ($ssPatientId === '')
                                    <button type="button" wire:click="registerPatientSatuSehat" wire:loading.attr="disabled"
                                        wire:target="registerPatientSatuSehat" class="btn btn-success"
                                        title="Daftarkan pasien baru ke SatuSehat">
                                        <span wire:loading.remove wire:target="registerPatientSatuSehat">
                                            <i class="fas fa-user-plus mr-1"></i> Daftar
                                        </span>
                                        <span wire:loading wire:target="registerPatientSatuSehat">
                                            <i class="fas fa-spinner fa-spin"></i>
                                        </span>
                                    </button>
                                @endif
                            </div>
                        </div>
                        @error('ssPatientId') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 form-group mb-2">
                        <label class="small font-weight-bold mb-1">Nama Pasien</label>
                        <input type="text" wire:model="ssPatientName" class="form-control form-control-sm bg-light" readonly>
                    </div>
                    <div class="col-md-4 form-group mb-2">
                        <label class="small font-weight-bold mb-1">Encounter ID SatuSehat</label>
                        <input type="text" wire:model="ssEncounterId" class="form-control form-control-sm bg-light"
                            placeholder="Otomatis terisi setelah kirim" readonly>
                    </div>

                    <div class="col-md-3 form-group mb-2">
                        <label class="small font-weight-bold mb-1">Practitioner ID (IHS) <span class="text-danger">*</span></label>
                        <input type="text" wire:model="ssPractitionerId"
                            class="form-control form-control-sm @error('ssPractitionerId') is-invalid @enderror"
                            placeholder="Practitioner ID">
                        @error('ssPractitionerId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3 form-group mb-2">
                        <label class="small font-weight-bold mb-1">Nama Dokter (DPJP)</label>
                        <input type="text" wire:model="ssPractitionerName" class="form-control form-control-sm bg-light" readonly>
                    </div>
                    <div class="col-md-3 form-group mb-2">
                        <label class="small font-weight-bold mb-1">Location ID <span class="text-danger">*</span></label>
                        <input type="text" wire:model="ssLocationId"
                            class="form-control form-control-sm @error('ssLocationId') is-invalid @enderror"
                            placeholder="Location ID">
                        @error('ssLocationId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3 form-group mb-2">
                        <label class="small font-weight-bold mb-1">Nama Unit / Lokasi</label>
                        <input type="text" wire:model="ssLocationName" class="form-control form-control-sm bg-light" readonly>
                    </div>

                    <div class="col-md-6 form-group mb-0">
                        <label class="small font-weight-bold mb-1">Waktu Masuk (Period Start) <span class="text-danger">*</span></label>
                        <input type="datetime-local" wire:model="ssPeriodStart"
                            class="form-control form-control-sm @error('ssPeriodStart') is-invalid @enderror">
                        @error('ssPeriodStart') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 form-group mb-0">
                        <label class="small font-weight-bold mb-1">Waktu Pulang (Period End)</label>
                        <input type="datetime-local" wire:model="ssPeriodEnd"
                            class="form-control form-control-sm @error('ssPeriodEnd') is-invalid @enderror">
                        @error('ssPeriodEnd') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                @if ($showRegisterPatientForm)
                    <div class="border rounded bg-light p-3 mt-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="font-weight-bold text-success mb-0 small">
                                <i class="fas fa-user-plus mr-1"></i> Lengkapi Data &amp; Wilayah Pasien untuk Pendaftaran SatuSehat
                            </h6>
                            <button type="button" wire:click="closeRegisterPatientForm" class="btn btn-xs btn-outline-secondary">
                                <i class="fas fa-times"></i> Tutup
                            </button>
                        </div>
                        <div class="row">
                            <div class="col-md-3 form-group mb-2">
                                <label class="small font-weight-bold mb-1">NIK <span class="text-danger">*</span></label>
                                <input type="text" wire:model="regNik"
                                    class="form-control form-control-sm @error('regNik') is-invalid @enderror">
                                @error('regNik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Nama Pasien <span class="text-danger">*</span></label>
                                <input type="text" wire:model="regNama"
                                    class="form-control form-control-sm @error('regNama') is-invalid @enderror">
                                @error('regNama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-2 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Gender <span class="text-danger">*</span></label>
                                <select wire:model="regGender" class="form-control form-control-sm">
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-3 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="date" wire:model="regTglLahir"
                                    class="form-control form-control-sm @error('regTglLahir') is-invalid @enderror">
                                @error('regTglLahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-12 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Alamat Lengkap <span class="text-danger">*</span></label>
                                <input type="text" wire:model="regAlamat"
                                    class="form-control form-control-sm @error('regAlamat') is-invalid @enderror"
                                    placeholder="Alamat domisili pasien">
                                @error('regAlamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-3 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Provinsi <span class="text-danger">*</span></label>
                                <select wire:model.live="regProvinceCode"
                                    class="form-control form-control-sm @error('regProvinceCode') is-invalid @enderror">
                                    <option value="">-- Pilih Provinsi --</option>
                                    @foreach ($provinsis as $prov)
                                        <option value="{{ $prov->code }}">{{ $prov->name }}</option>
                                    @endforeach
                                </select>
                                @error('regProvinceCode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-3 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Kabupaten/Kota <span class="text-danger">*</span></label>
                                <select wire:model.live="regCityCode"
                                    class="form-control form-control-sm @error('regCityCode') is-invalid @enderror">
                                    <option value="">-- Pilih Kabupaten/Kota --</option>
                                    @foreach ($regCities as $city)
                                        <option value="{{ $city->code }}">{{ $city->name }}</option>
                                    @endforeach
                                </select>
                                @error('regCityCode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-3 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Kecamatan <span class="text-danger">*</span></label>
                                <select wire:model.live="regDistrictCode"
                                    class="form-control form-control-sm @error('regDistrictCode') is-invalid @enderror">
                                    <option value="">-- Pilih Kecamatan --</option>
                                    @foreach ($regDistricts as $dist)
                                        <option value="{{ $dist->code }}">{{ $dist->name }}</option>
                                    @endforeach
                                </select>
                                @error('regDistrictCode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-3 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Kelurahan/Desa <span class="text-danger">*</span></label>
                                <select wire:model="regVillageCode"
                                    class="form-control form-control-sm @error('regVillageCode') is-invalid @enderror">
                                    <option value="">-- Pilih Kelurahan/Desa --</option>
                                    @foreach ($regVillages as $vill)
                                        <option value="{{ $vill->code }}">{{ $vill->name }}</option>
                                    @endforeach
                                </select>
                                @error('regVillageCode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="text-right mt-1">
                            <button type="button" wire:click="submitRegisterPatientSatuSehat" wire:loading.attr="disabled"
                                wire:target="submitRegisterPatientSatuSehat" class="btn btn-xs btn-success">
                                <span wire:loading.remove wire:target="submitRegisterPatientSatuSehat">
                                    <i class="fas fa-user-plus mr-1"></i> Daftarkan Pasien ke SatuSehat
                                </span>
                                <span wire:loading wire:target="submitRegisterPatientSatuSehat">
                                    <span class="spinner-border spinner-border-sm mr-1" role="status"></span> Mendaftarkan...
                                </span>
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="card card-outline card-secondary mb-3">
            <div class="card-header py-2">
                <h6 class="card-title mb-0 font-weight-bold">
                    <i class="fas fa-notes-medical mr-1"></i> Anamnesa
                </h6>
            </div>
            <div class="card-body py-2">
                <div class="row">
                    <div class="col-md-6">
                        <x-adminlte-select name="sumber_data" label="Sumber Data" fgroup-class="row"
                            label-class="text-left col-4" igroup-size="sm" igroup-class="col-8"
                            wire:model="sumber_data">
                            <option value="">Pilih Sumber Data</option>
                            <option>Pasien Sendiri / Autoanamase</option>
                            <option>Keluarga / Alloanamnesa</option>
                        </x-adminlte-select>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row align-items-center">
                            <label class="col-4 text-left mb-0">Riwayat Pernah Berobat</label>
                            <div class="col-8 d-flex align-items-center">
                                <div class="custom-control custom-radio mr-4">
                                    <input class="custom-control-input" type="radio" id="dokterpernahberobat1"
                                        name="pernah_berobat" value="Iya" wire:model="pernah_berobat">
                                    <label for="dokterpernahberobat1" class="custom-control-label">Iya</label>
                                </div>
                                <div class="custom-control custom-radio">
                                    <input class="custom-control-input" type="radio" id="dokterpernahberobat2"
                                        name="pernah_berobat" value="Tidak" wire:model="pernah_berobat">
                                    <label for="dokterpernahberobat2" class="custom-control-label">Tidak</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <x-adminlte-textarea igroup-size="sm" rows=4 label="Keluhan Utama" name="keluhan_utama"
                            wire:model="keluhan_utama"
                            placeholder="Mis. Demam menggigil sejak 2 hari yang lalu" />
                        <x-adminlte-textarea igroup-size="sm" rows="3"
                            label="Narasi Perjalanan Penyakit" name="riwayat_perjalanan_penyakit"
                            wire:model="riwayat_perjalanan_penyakit"
                            placeholder="Mis. Demam mendadak tinggi sejak 3 hari yang lalu, disertai nyeri kepala dan nyeri otot..." />
                    </div>
                    <div class="col-md-6">
                        <x-adminlte-input name="keluhan_utama_snomed_code" label="Keluhan Utama (SNOMED CT)"
                            igroup-size="sm" wire:model.live.debounce.600ms="snomedQuery"
                            wire:keydown.enter.prevent="cariSnomed('utama')"
                            placeholder="Ketik min. 3 huruf keluhan (misal: sakit kepala, demam, batuk)...">
                            <x-slot name="appendSlot">
                                <button type="button" class="btn btn-primary btn-sm"
                                    wire:click="cariSnomed('utama')" wire:loading.attr="disabled"
                                    wire:target="cariSnomed('utama'),snomedQuery">
                                    <span wire:loading.remove wire:target="cariSnomed('utama'),snomedQuery">
                                        <i class="fas fa-search"></i> Cari
                                    </span>
                                    <span wire:loading wire:target="cariSnomed('utama'),snomedQuery">
                                        <span class="spinner-border spinner-border-sm" role="status"></span>
                                    </span>
                                </button>
                            </x-slot>
                            @if ($keluhan_utama_snomed_code)
                                <x-slot name="bottomSlot">
                                    <div
                                        class="mt-2 p-2 border rounded bg-light d-flex justify-content-between align-items-center">
                                        <div class="small">
                                            <span class="badge badge-success mr-1">Terpilih</span>
                                            <code>{{ $keluhan_utama_snomed_code }}</code> -
                                            <strong>{{ $keluhan_utama_snomed_term }}</strong>
                                        </div>
                                        <button type="button" class="btn btn-xs btn-outline-danger ml-2"
                                            wire:click="hapusSnomed('utama')" title="Hapus pilihan SNOMED CT">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </x-slot>
                            @elseif (!$errors->has('keluhan_utama_snomed_code'))
                                <x-slot name="bottomSlot">
                                    <small class="form-text text-muted">Belum ada kode SNOMED CT
                                        dipilih.</small>
                                </x-slot>
                            @endif
                        </x-adminlte-input>

                        @if ($snomedError)
                            <div class="alert alert-warning py-1 px-2 mt-2 mb-2 small">
                                {{ $snomedError }}
                            </div>
                        @endif

                        @if (!empty($snomedResults))
                            <div class="table-responsive mt-2 mb-3 border rounded"
                                style="max-height: 180px; overflow-y: auto;">
                                <table class="table table-xs table-sm table-hover mb-0 small">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Concept ID</th>
                                            <th>Term (ID / EN)</th>
                                            <th>Tag</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($snomedResults as $row)
                                            @php
                                                $snomedCode = (string) ($row['concept_id'] ?? '');
                                                $snomedTerm = (string) ($row['term'] ?? '');
                                                $snomedTermId = (string) ($row['term_id'] ?? '');
                                            @endphp
                                            <tr
                                                @if ($snomedCode !== '') style="cursor: pointer;" wire:click="pilihSnomed({{ \Illuminate\Support\Js::from($snomedCode) }}, {{ \Illuminate\Support\Js::from($snomedTerm) }}, {{ \Illuminate\Support\Js::from($snomedTermId) }}, 'utama')" @endif>
                                                <td><code>{{ $snomedCode ?: '-' }}</code></td>
                                                <td>
                                                    <strong>{{ $snomedTermId !== '' ? $snomedTermId : ($snomedTerm ?: '-') }}</strong>
                                                    @if ($snomedTermId !== '' && $snomedTerm !== '')
                                                        <br><span class="text-muted">{{ $snomedTerm }}</span>
                                                    @endif
                                                </td>
                                                <td><span
                                                        class="badge badge-info">{{ $row['semantic_tag'] ?? '-' }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        <x-adminlte-input name="keluhan_penyerta_snomed_code"
                            label="Keluhan Penyerta (SNOMED CT)" igroup-size="sm"
                            wire:model.live.debounce.600ms="snomedPenyertaQuery"
                            wire:keydown.enter.prevent="cariSnomed('penyerta')"
                            placeholder="Ketik min. 3 huruf keluhan penyerta (misal: mual, pusing, lemas)...">
                            <x-slot name="appendSlot">
                                <button type="button" class="btn btn-primary btn-sm"
                                    wire:click="cariSnomed('penyerta')" wire:loading.attr="disabled"
                                    wire:target="cariSnomed('penyerta'),snomedPenyertaQuery">
                                    <span wire:loading.remove wire:target="cariSnomed('penyerta'),snomedPenyertaQuery">
                                        <i class="fas fa-search"></i> Cari
                                    </span>
                                    <span wire:loading wire:target="cariSnomed('penyerta'),snomedPenyertaQuery">
                                        <span class="spinner-border spinner-border-sm" role="status"></span>
                                    </span>
                                </button>
                            </x-slot>
                            @if (!empty($keluhan_penyerta_snomed_items))
                                <x-slot name="bottomSlot">
                                    <div class="mt-2 p-2 border rounded bg-light">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="badge badge-success">Terpilih ({{ count($keluhan_penyerta_snomed_items) }})</span>
                                            @if (count($keluhan_penyerta_snomed_items) > 1)
                                                <button type="button" class="btn btn-xs btn-outline-danger"
                                                    wire:click="hapusSnomed('penyerta')" title="Hapus semua keluhan penyerta">
                                                    <i class="fas fa-trash-alt mr-1"></i> Hapus Semua
                                                </button>
                                            @endif
                                        </div>
                                        <div class="d-flex flex-column" style="gap: 4px;">
                                            @foreach ($keluhan_penyerta_snomed_items as $penyertaIndex => $penyertaItem)
                                                @php
                                                    $itemCode = (string) ($penyertaItem['code'] ?? '');
                                                    $itemTerm = (string) ($penyertaItem['term'] ?? '');
                                                @endphp
                                                <div wire:key="rm-penyerta-selected-{{ $itemCode !== '' ? $itemCode : $penyertaIndex }}"
                                                    class="d-flex justify-content-between align-items-center bg-white border rounded px-2 py-1">
                                                    <div class="small">
                                                        <code>{{ $itemCode }}</code> -
                                                        <strong>{{ $itemTerm ?: $itemCode }}</strong>
                                                    </div>
                                                    <button type="button" class="btn btn-xs btn-outline-danger ml-2"
                                                        wire:click="hapusSnomed('penyerta', {{ \Illuminate\Support\Js::from($itemCode) }})"
                                                        title="Hapus pilihan SNOMED CT">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </x-slot>
                            @elseif (!$errors->has('keluhan_penyerta_snomed_code'))
                                <x-slot name="bottomSlot">
                                    <small class="form-text text-muted">Belum ada kode SNOMED CT
                                        dipilih (bisa memilih lebih dari 1).</small>
                                </x-slot>
                            @endif
                        </x-adminlte-input>

                        @if ($snomedPenyertaError)
                            <div class="alert alert-warning py-1 px-2 mt-2 mb-2 small">
                                {{ $snomedPenyertaError }}
                            </div>
                        @endif

                        @if (!empty($snomedPenyertaResults))
                            @php
                                $selectedPenyertaCodes = collect($keluhan_penyerta_snomed_items)->pluck('code')->all();
                            @endphp
                            <div class="d-flex justify-content-between align-items-center mt-2 mb-1">
                                <small class="text-muted">Klik baris untuk menambahkan keluhan penyerta (bisa lebih dari 1).</small>
                                <button type="button" class="btn btn-xs btn-outline-secondary"
                                    wire:click="tutupHasilSnomed('penyerta')">
                                    <i class="fas fa-times"></i> Tutup
                                </button>
                            </div>
                            <div class="table-responsive mb-3 border rounded"
                                style="max-height: 180px; overflow-y: auto;">
                                <table class="table table-xs table-sm table-hover mb-0 small">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Concept ID</th>
                                            <th>Term (ID / EN)</th>
                                            <th>Tag</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($snomedPenyertaResults as $row)
                                            @php
                                                $snomedCode = (string) ($row['concept_id'] ?? '');
                                                $snomedTerm = (string) ($row['term'] ?? '');
                                                $snomedTermId = (string) ($row['term_id'] ?? '');
                                                $isSelectedPenyerta = $snomedCode !== '' && in_array($snomedCode, $selectedPenyertaCodes, true);
                                            @endphp
                                            <tr class="{{ $isSelectedPenyerta ? 'table-success' : '' }}"
                                                @if ($snomedCode !== '') style="cursor: pointer;" wire:click="pilihSnomed({{ \Illuminate\Support\Js::from($snomedCode) }}, {{ \Illuminate\Support\Js::from($snomedTerm) }}, {{ \Illuminate\Support\Js::from($snomedTermId) }}, 'penyerta')" @endif>
                                                <td>
                                                    <code>{{ $snomedCode ?: '-' }}</code>
                                                    @if ($isSelectedPenyerta)
                                                        <br><span class="badge badge-success">Terpilih</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <strong>{{ $snomedTermId !== '' ? $snomedTermId : ($snomedTerm ?: '-') }}</strong>
                                                    @if ($snomedTermId !== '' && $snomedTerm !== '')
                                                        <br><span class="text-muted">{{ $snomedTerm }}</span>
                                                    @endif
                                                </td>
                                                <td><span
                                                        class="badge badge-info">{{ $row['semantic_tag'] ?? '-' }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                        <div class="col-md-12 mt-2">

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card card-outline card-secondary mb-3">
            <div class="card-header py-2 d-flex align-items-center justify-content-between">
                <h6 class="card-title mb-0 font-weight-bold">
                    <i class="fas fa-allergies mr-1"></i> Riwayat Alergi
                </h6>
            </div>
            <div class="card-body py-2">
                <div class="row mb-2">
                    @php
                        $alergiConfigs = [
                            'makanan' => [
                                'label' => 'Alergi Makanan',
                                'field_label' => 'Alergen (SNOMED CT)',
                                'hint' => 'Tag semantik: substance (zat), organism (organisme)',
                                'col_header' => 'Concept ID',
                                'icon' => 'fas fa-utensils',
                                'placeholder' => 'Cari alergen makanan, mis. peanut, duck meat, shrimp...',
                            ],
                            'obat' => [
                                'label' => 'Alergi Obat',
                                'field_label' => 'Obat Penyebab Alergi (KFA)',
                                'hint' => 'Referensi KFA (Kamus Farmasi dan Alat Kesehatan)',
                                'col_header' => 'Kode KFA',
                                'icon' => 'fas fa-pills',
                                'placeholder' => 'Cari nama obat...',
                            ],
                            'lingkungan' => [
                                'label' => 'Alergi Lingkungan',
                                'field_label' => 'Alergen (SNOMED CT)',
                                'hint' => 'Tag semantik: substance (zat), organism (organisme)',
                                'col_header' => 'Concept ID',
                                'icon' => 'fas fa-wind',
                                'placeholder' => 'Cari alergen lingkungan, mis. house dust, pollen, latex...',
                            ],
                        ];
                    @endphp
                    @foreach ($alergiConfigs as $key => $cfg)
                        <div class="col-md-4">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" type="checkbox" id="dokter_alergi_{{ $key }}"
                                    wire:model.live="alergi_{{ $key }}">
                                <label for="dokter_alergi_{{ $key }}"
                                    class="custom-control-label font-weight-bold">
                                    <i class="{{ $cfg['icon'] }} mr-1 text-info"></i>
                                    {{ $cfg['label'] }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if (!$alergi_makanan && !$alergi_obat && !$alergi_lingkungan)
                    <small class="text-muted d-block">
                        Centang jenis alergi di atas jika pasien memiliki riwayat alergi. Jika
                        tidak dicentang, pasien dicatat <strong>Tidak Ada Alergi</strong>.
                    </small>
                @endif

                @foreach ($alergiConfigs as $key => $cfg)
                    @if ($this->{"alergi_{$key}"})
                        @php
                            $selectedCode = $this->{"alergi_{$key}_snomed_code"};
                            $selectedTerm = $this->{"alergi_{$key}_snomed_term"};
                        @endphp
                        <div class="border rounded p-2 mt-2 bg-white" wire:key="dokter-alergi-box-{{ $key }}">
                            <div class="font-weight-bold text-info mb-2">
                                <i class="{{ $cfg['icon'] }} mr-1"></i> Detail
                                {{ $cfg['label'] }}
                            </div>
                            <div class="row">
                                <div class="col-md-7">
                                    <x-adminlte-input name="alergi_{{ $key }}_snomed_code"
                                        label="{{ $cfg['field_label'] }}" igroup-size="sm"
                                        wire:model.live.debounce.600ms="alergiQuery.{{ $key }}"
                                        wire:keydown.enter.prevent="cariSnomedAlergi('{{ $key }}')"
                                        placeholder="{{ $cfg['placeholder'] }}">
                                        <x-slot name="appendSlot">
                                            <button type="button" class="btn btn-primary btn-sm"
                                                wire:click="cariSnomedAlergi('{{ $key }}')"
                                                wire:loading.attr="disabled"
                                                wire:target="cariSnomedAlergi('{{ $key }}'),alergiQuery.{{ $key }}">
                                                <span wire:loading.remove
                                                    wire:target="cariSnomedAlergi('{{ $key }}'),alergiQuery.{{ $key }}">
                                                    <i class="fas fa-search"></i> Cari
                                                </span>
                                                <span wire:loading
                                                    wire:target="cariSnomedAlergi('{{ $key }}'),alergiQuery.{{ $key }}">
                                                    <span class="spinner-border spinner-border-sm"
                                                        role="status"></span>
                                                </span>
                                            </button>
                                        </x-slot>
                                        @if ($selectedCode)
                                            <x-slot name="bottomSlot">
                                                <div
                                                    class="mt-2 p-2 border rounded bg-light d-flex justify-content-between align-items-center">
                                                    <div class="small">
                                                        <span class="badge badge-success mr-1">Terpilih</span>
                                                        <code>{{ $selectedCode }}</code> -
                                                        <strong>{{ $selectedTerm }}</strong>
                                                    </div>
                                                    <button type="button" class="btn btn-xs btn-outline-danger ml-2"
                                                        wire:click="hapusSnomedAlergi('{{ $key }}')"
                                                        title="Hapus pilihan">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </x-slot>
                                        @elseif (!$errors->has("alergi_{$key}_snomed_code"))
                                            <x-slot name="bottomSlot">
                                                <small class="form-text text-muted">{{ $cfg['hint'] }}</small>
                                            </x-slot>
                                        @endif
                                    </x-adminlte-input>

                                    @if (!empty($alergiError[$key]))
                                        <div class="alert alert-warning py-1 px-2 mt-2 mb-2 small">
                                            {{ $alergiError[$key] }}
                                        </div>
                                    @endif

                                    @if (!empty($alergiResults[$key]))
                                        <div class="table-responsive mt-2 mb-2 border rounded"
                                            style="max-height: 180px; overflow-y: auto;">
                                            <table class="table table-xs table-sm table-hover mb-0 small">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>{{ $cfg['col_header'] }}</th>
                                                        <th>Nama / Term</th>
                                                        <th>Tag</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($alergiResults[$key] as $row)
                                                        @php
                                                            $alergenCode = (string) ($row['code'] ?? '');
                                                            $alergenTerm = (string) ($row['term'] ?? '');
                                                            $alergenTermId = (string) ($row['term_id'] ?? '');
                                                        @endphp
                                                        <tr
                                                            @if ($alergenCode !== '') style="cursor: pointer;" wire:click="pilihSnomedAlergi('{{ $key }}', {{ \Illuminate\Support\Js::from($alergenCode) }}, {{ \Illuminate\Support\Js::from($alergenTerm) }}, {{ \Illuminate\Support\Js::from($alergenTermId) }})" @endif>
                                                            <td><code>{{ $alergenCode ?: '-' }}</code>
                                                            </td>
                                                            <td>
                                                                @if ($key !== 'obat' && $alergenTermId !== '')
                                                                    <strong>{{ $alergenTermId }}</strong>
                                                                    @if ($alergenTerm !== '')
                                                                        <br><span
                                                                            class="text-muted">{{ $alergenTerm }}</span>
                                                                    @endif
                                                                @else
                                                                    <strong>{{ $alergenTerm ?: '-' }}</strong>
                                                                    @if ($alergenTermId !== '')
                                                                        <br><span
                                                                            class="text-muted">{{ $alergenTermId }}</span>
                                                                    @endif
                                                                @endif
                                                            </td>
                                                            <td><span
                                                                    class="badge badge-info">{{ $row['tag'] ?? '-' }}</span>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-5">
                                    <x-adminlte-select name="alergi_{{ $key }}_keparahan"
                                        label="Tingkat Keparahan" igroup-size="sm"
                                        wire:model="alergi_{{ $key }}_keparahan">
                                        <option value="">Pilih...</option>
                                        <option value="low">Ringan</option>
                                        <option value="high">Berat / Berpotensi Mengancam
                                            Jiwa</option>
                                        <option value="unable-to-assess">Belum Dapat Dinilai
                                        </option>
                                    </x-adminlte-select>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="card card-outline card-secondary mb-3">
            <div class="card-header py-2 d-flex align-items-center justify-content-between">
                <h6 class="card-title mb-0 font-weight-bold">
                    <i class="fas fa-notes-medical mr-1"></i> Riwayat Penyakit &amp; Pengobatan
                </h6>
            </div>
            <div class="card-body py-2">
                <div class="row mb-2">
                    <div class="col-md-4">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="dokter_ada_riwayat_penyakit"
                                wire:model.live="ada_riwayat_penyakit">
                            <label class="custom-control-label font-weight-bold" for="dokter_ada_riwayat_penyakit">
                                <i class="fas fa-notes-medical mr-1 text-info"></i> Ada Riwayat Penyakit
                            </label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="dokter_ada_riwayat_penyakit_keluarga"
                                wire:model.live="ada_riwayat_penyakit_keluarga">
                            <label class="custom-control-label font-weight-bold" for="dokter_ada_riwayat_penyakit_keluarga">
                                <i class="fas fa-users mr-1 text-info"></i> Ada Riwayat Penyakit Keluarga
                            </label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="dokter_ada_riwayat_pengobatan"
                                wire:model.live="ada_riwayat_pengobatan">
                            <label class="custom-control-label font-weight-bold" for="dokter_ada_riwayat_pengobatan">
                                <i class="fas fa-pills mr-1 text-info"></i> Ada Riwayat Pengobatan
                            </label>
                        </div>
                    </div>
                </div>

                @if (!$ada_riwayat_penyakit && !$ada_riwayat_penyakit_keluarga && !$ada_riwayat_pengobatan)
                    <small class="text-muted d-block">
                        Centang salah satu atau lebih pilihan di atas jika pasien memiliki riwayat penyakit,
                        riwayat penyakit keluarga, atau riwayat pengobatan.
                    </small>
                @endif

                @if ($ada_riwayat_penyakit)
                    <div class="border rounded p-2 mt-2 bg-white">
                        <div class="font-weight-bold text-info mb-2">
                            <i class="fas fa-notes-medical mr-1"></i> Riwayat Penyakit
                        </div>
                        <div class="form-group mb-2">
                            <label class="mb-1">Jenis Riwayat</label>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label
                                        class="border rounded p-2 d-block mb-0 {{ $riwayat_penyakit_jenis === 'sekarang' ? 'border-primary bg-light' : '' }}"
                                        style="cursor: pointer;">
                                        <div class="custom-control custom-radio">
                                            <input class="custom-control-input" type="radio"
                                                id="dokter_riwayat_jenis_sekarang" name="riwayat_penyakit_jenis"
                                                value="sekarang" wire:model.live="riwayat_penyakit_jenis">
                                            <label class="custom-control-label font-weight-bold"
                                                for="dokter_riwayat_jenis_sekarang">
                                                Sekarang — masih berjalan
                                            </label>
                                        </div>
                                        <small class="text-muted d-block pl-4">Penyakit masih
                                            diderita sampai kunjungan ini (onsetPeriod).</small>
                                    </label>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label
                                        class="border rounded p-2 d-block mb-0 {{ $riwayat_penyakit_jenis === 'terdahulu' ? 'border-primary bg-light' : '' }}"
                                        style="cursor: pointer;">
                                        <div class="custom-control custom-radio">
                                            <input class="custom-control-input" type="radio"
                                                id="dokter_riwayat_jenis_terdahulu" name="riwayat_penyakit_jenis"
                                                value="terdahulu" wire:model.live="riwayat_penyakit_jenis">
                                            <label class="custom-control-label font-weight-bold"
                                                for="dokter_riwayat_jenis_terdahulu">
                                                Terdahulu — sudah sembuh
                                            </label>
                                        </div>
                                        <small class="text-muted d-block pl-4">Penyakit lampau,
                                            dicatat pada usia berapa (onsetAge).</small>
                                    </label>
                                </div>
                            </div>
                            @error('riwayat_penyakit_jenis')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-8">
                                <x-adminlte-input name="riwayat_penyakit_snomed_code" label="Penyakit (SNOMED CT)"
                                    igroup-size="sm" wire:model.live.debounce.600ms="snomedRiwayatQuery"
                                    wire:keydown.enter.prevent="cariSnomed('riwayat_penyakit')"
                                    placeholder="Ketik min. 3 huruf (mis. history of diabetes)...">
                                    <x-slot name="appendSlot">
                                        <button type="button" class="btn btn-primary btn-sm"
                                            wire:click="cariSnomed('riwayat_penyakit')" wire:loading.attr="disabled"
                                            wire:target="cariSnomed('riwayat_penyakit'),snomedRiwayatQuery">
                                            <span wire:loading.remove
                                                wire:target="cariSnomed('riwayat_penyakit'),snomedRiwayatQuery">
                                                <i class="fas fa-search"></i> Cari
                                            </span>
                                            <span wire:loading
                                                wire:target="cariSnomed('riwayat_penyakit'),snomedRiwayatQuery">
                                                <span class="spinner-border spinner-border-sm" role="status"></span>
                                            </span>
                                        </button>
                                    </x-slot>
                                    @if ($riwayat_penyakit_snomed_code)
                                        <x-slot name="bottomSlot">
                                            <div
                                                class="mt-2 p-2 border rounded bg-light d-flex justify-content-between align-items-center">
                                                <div class="small">
                                                    <span class="badge badge-success mr-1">Terpilih</span>
                                                    <code>{{ $riwayat_penyakit_snomed_code }}</code>
                                                    -
                                                    <strong>{{ $riwayat_penyakit_snomed_term }}</strong>
                                                </div>
                                                <button type="button" class="btn btn-xs btn-outline-danger ml-2"
                                                    wire:click="hapusSnomed('riwayat_penyakit')"
                                                    title="Hapus pilihan SNOMED CT">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </x-slot>
                                    @elseif (!$errors->has('riwayat_penyakit_snomed_code'))
                                        <x-slot name="bottomSlot">
                                            <small class="form-text text-muted">Tag semantik:
                                                disorder (penyakit), finding (temuan klinis),
                                                situation (riwayat/konteks)</small>
                                        </x-slot>
                                    @endif
                                </x-adminlte-input>

                                @if ($snomedRiwayatError)
                                    <div class="alert alert-warning py-1 px-2 mt-2 mb-2 small">
                                        {{ $snomedRiwayatError }}
                                    </div>
                                @endif

                                @if (!empty($snomedRiwayatResults))
                                    <div class="table-responsive mt-2 mb-3 border rounded"
                                        style="max-height: 180px; overflow-y: auto;">
                                        <table class="table table-xs table-sm table-hover mb-0 small">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Concept ID</th>
                                                    <th>Term (ID / EN)</th>
                                                    <th>Tag</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($snomedRiwayatResults as $row)
                                                    @php
                                                        $snomedCode = (string) ($row['concept_id'] ?? '');
                                                        $snomedTerm = (string) ($row['term'] ?? '');
                                                        $snomedTermId = (string) ($row['term_id'] ?? '');
                                                    @endphp
                                                    <tr
                                                        @if ($snomedCode !== '') style="cursor: pointer;" wire:click="pilihSnomed({{ \Illuminate\Support\Js::from($snomedCode) }}, {{ \Illuminate\Support\Js::from($snomedTerm) }}, {{ \Illuminate\Support\Js::from($snomedTermId) }}, 'riwayat_penyakit')" @endif>
                                                        <td><code>{{ $snomedCode ?: '-' }}</code>
                                                        </td>
                                                        <td>
                                                            <strong>{{ $snomedTermId !== '' ? $snomedTermId : ($snomedTerm ?: '-') }}</strong>
                                                            @if ($snomedTermId !== '' && $snomedTerm !== '')
                                                                <br><span class="text-muted">{{ $snomedTerm }}</span>
                                                            @endif
                                                        </td>
                                                        <td><span
                                                                class="badge badge-info">{{ $row['semantic_tag'] ?? '-' }}</span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-4">
                                @if ($riwayat_penyakit_jenis === 'terdahulu')
                                    <x-adminlte-input name="riwayat_penyakit_usia" label="Usia Saat Menderita"
                                        type="number" min="0" max="150" igroup-size="sm"
                                        wire:model="riwayat_penyakit_usia" placeholder="Usia dalam tahun">
                                        <x-slot name="appendSlot">
                                            <div class="input-group-text bg-secondary">tahun</div>
                                        </x-slot>
                                    </x-adminlte-input>
                                @else
                                    <x-adminlte-input name="riwayat_penyakit_mulai" label="Mulai Diderita"
                                        type="date" igroup-size="sm" wire:model="riwayat_penyakit_mulai" />
                                @endif
                            </div>
                        </div>

                        <x-adminlte-textarea igroup-size="sm" rows=2 label="Catatan" name="riwayat_penyakit"
                            wire:model="riwayat_penyakit" class="mb-0"
                            placeholder="Mis. Pasien menderita DM sejak 2 tahun yang lalu" />
                    </div>
                @endif

                @if ($ada_riwayat_penyakit_keluarga)
                    <div class="border rounded p-2 mt-2 bg-white">
                        <div class="font-weight-bold text-info mb-2">
                            <i class="fas fa-users mr-1"></i> Riwayat Penyakit Keluarga
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <x-adminlte-select name="riwayat_penyakit_keluarga_hubungan" label="Hubungan Keluarga"
                                    igroup-size="sm" wire:model="riwayat_penyakit_keluarga_hubungan">
                                    <option value="">Pilih hubungan...</option>
                                    <option value="Ibu">Ibu</option>
                                    <option value="Ayah">Ayah</option>
                                    <option value="Saudara Kandung">Saudara Kandung</option>
                                    <option value="Kakek / Nenek">Kakek / Nenek</option>
                                    <option value="Anggota Keluarga Lain">Anggota Keluarga Lain
                                    </option>
                                </x-adminlte-select>
                            </div>
                            <div class="col-md-8">
                                <x-adminlte-input name="riwayat_penyakit_keluarga_snomed_code"
                                    label="Penyakit Keluarga (SNOMED CT)" igroup-size="sm"
                                    wire:model.live.debounce.600ms="snomedKeluargaQuery"
                                    wire:keydown.enter.prevent="cariSnomed('riwayat_keluarga')"
                                    placeholder="Ketik min. 3 huruf (mis. maternal history of diabetes)...">
                                    <x-slot name="appendSlot">
                                        <button type="button" class="btn btn-primary btn-sm"
                                            wire:click="cariSnomed('riwayat_keluarga')" wire:loading.attr="disabled"
                                            wire:target="cariSnomed('riwayat_keluarga'),snomedKeluargaQuery">
                                            <span wire:loading.remove
                                                wire:target="cariSnomed('riwayat_keluarga'),snomedKeluargaQuery">
                                                <i class="fas fa-search"></i> Cari
                                            </span>
                                            <span wire:loading
                                                wire:target="cariSnomed('riwayat_keluarga'),snomedKeluargaQuery">
                                                <span class="spinner-border spinner-border-sm" role="status"></span>
                                            </span>
                                        </button>
                                    </x-slot>
                                    @if ($riwayat_penyakit_keluarga_snomed_code)
                                        <x-slot name="bottomSlot">
                                            <div
                                                class="mt-2 p-2 border rounded bg-light d-flex justify-content-between align-items-center">
                                                <div class="small">
                                                    <span class="badge badge-success mr-1">Terpilih</span>
                                                    <code>{{ $riwayat_penyakit_keluarga_snomed_code }}</code>
                                                    -
                                                    <strong>{{ $riwayat_penyakit_keluarga_snomed_term }}</strong>
                                                </div>
                                                <button type="button" class="btn btn-xs btn-outline-danger ml-2"
                                                    wire:click="hapusSnomed('riwayat_keluarga')"
                                                    title="Hapus pilihan SNOMED CT">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </x-slot>
                                    @elseif (!$errors->has('riwayat_penyakit_keluarga_snomed_code'))
                                        <x-slot name="bottomSlot">
                                            <small class="form-text text-muted">Tag semantik:
                                                disorder (penyakit), situation (riwayat/konteks),
                                                finding (temuan klinis)</small>
                                        </x-slot>
                                    @endif
                                </x-adminlte-input>

                                @if ($snomedKeluargaError)
                                    <div class="alert alert-warning py-1 px-2 mt-2 mb-2 small">
                                        {{ $snomedKeluargaError }}
                                    </div>
                                @endif

                                @if (!empty($snomedKeluargaResults))
                                    <div class="table-responsive mt-2 mb-3 border rounded"
                                        style="max-height: 180px; overflow-y: auto;">
                                        <table class="table table-xs table-sm table-hover mb-0 small">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Concept ID</th>
                                                    <th>Term (ID / EN)</th>
                                                    <th>Tag</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($snomedKeluargaResults as $row)
                                                    @php
                                                        $snomedCode = (string) ($row['concept_id'] ?? '');
                                                        $snomedTerm = (string) ($row['term'] ?? '');
                                                        $snomedTermId = (string) ($row['term_id'] ?? '');
                                                    @endphp
                                                    <tr
                                                        @if ($snomedCode !== '') style="cursor: pointer;" wire:click="pilihSnomed({{ \Illuminate\Support\Js::from($snomedCode) }}, {{ \Illuminate\Support\Js::from($snomedTerm) }}, {{ \Illuminate\Support\Js::from($snomedTermId) }}, 'riwayat_keluarga')" @endif>
                                                        <td><code>{{ $snomedCode ?: '-' }}</code>
                                                        </td>
                                                        <td>
                                                            <strong>{{ $snomedTermId !== '' ? $snomedTermId : ($snomedTerm ?: '-') }}</strong>
                                                            @if ($snomedTermId !== '' && $snomedTerm !== '')
                                                                <br><span class="text-muted">{{ $snomedTerm }}</span>
                                                            @endif
                                                        </td>
                                                        <td><span
                                                                class="badge badge-info">{{ $row['semantic_tag'] ?? '-' }}</span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <x-adminlte-textarea igroup-size="sm" rows=2 label="Keterangan" name="riwayat_penyakit_keluarga"
                            wire:model="riwayat_penyakit_keluarga" class="mb-0"
                            placeholder="Mis. Ibu pasien menderita DM 10 tahun yang lalu, sudah sembuh" />
                    </div>
                @endif

                @if ($ada_riwayat_pengobatan)
                    <div class="border rounded p-2 mt-2 bg-white">
                        <div class="font-weight-bold text-info mb-1">
                            <i class="fas fa-pills mr-1"></i> Riwayat Pengobatan
                        </div>
                        <small class="text-muted d-block mb-2">
                            Obat yang sedang atau pernah dikonsumsi pasien, termasuk obat dari luar
                            fasyankes.
                        </small>
                        <div class="row">
                            <div class="col-md-4">
                                <x-adminlte-select name="riwayat_pengobatan_status" label="Status Konsumsi"
                                    igroup-size="sm" wire:model="riwayat_pengobatan_status">
                                    <option value="">Pilih...</option>
                                    <option value="active">Masih dikonsumsi</option>
                                    <option value="completed">Sudah selesai</option>
                                    <option value="stopped">Dihentikan</option>
                                </x-adminlte-select>
                            </div>
                            <div class="col-md-8">
                                <x-adminlte-input name="riwayat_pengobatan_kfa_code" label="Obat (KFA)"
                                    igroup-size="sm" wire:model.live.debounce.600ms="kfaPengobatanQuery"
                                    wire:keydown.enter.prevent="cariKfaPengobatan"
                                    placeholder="Ketik min. 3 huruf nama obat...">
                                    <x-slot name="appendSlot">
                                        <button type="button" class="btn btn-primary btn-sm"
                                            wire:click="cariKfaPengobatan" wire:loading.attr="disabled"
                                            wire:target="cariKfaPengobatan,kfaPengobatanQuery">
                                            <span wire:loading.remove wire:target="cariKfaPengobatan,kfaPengobatanQuery">
                                                <i class="fas fa-search"></i> Cari
                                            </span>
                                            <span wire:loading wire:target="cariKfaPengobatan,kfaPengobatanQuery">
                                                <span class="spinner-border spinner-border-sm" role="status"></span>
                                            </span>
                                        </button>
                                    </x-slot>
                                    @if ($riwayat_pengobatan_kfa_code)
                                        <x-slot name="bottomSlot">
                                            <div
                                                class="mt-2 p-2 border rounded bg-light d-flex justify-content-between align-items-center">
                                                <div class="small">
                                                    <span class="badge badge-success mr-1">Terpilih</span>
                                                    <code>{{ $riwayat_pengobatan_kfa_code }}</code>
                                                    -
                                                    <strong>{{ $riwayat_pengobatan_kfa_name }}</strong>
                                                </div>
                                                <button type="button" class="btn btn-xs btn-outline-danger ml-2"
                                                    wire:click="hapusKfaPengobatan" title="Hapus pilihan obat KFA">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </x-slot>
                                    @elseif (!$errors->has('riwayat_pengobatan_kfa_code'))
                                        <x-slot name="bottomSlot">
                                            <small class="form-text text-muted">Referensi KFA
                                                (Kamus Farmasi dan Alat Kesehatan)</small>
                                        </x-slot>
                                    @endif
                                </x-adminlte-input>

                                @if ($kfaPengobatanError)
                                    <div class="alert alert-warning py-1 px-2 mt-2 mb-2 small">
                                        {{ $kfaPengobatanError }}
                                    </div>
                                @endif

                                @if (!empty($kfaPengobatanResults))
                                    <div class="table-responsive mt-2 mb-2 border rounded"
                                        style="max-height: 180px; overflow-y: auto;">
                                        <table class="table table-xs table-sm table-hover mb-0 small">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Kode KFA</th>
                                                    <th>Nama / Display Name</th>
                                                    <th>Golongan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($kfaPengobatanResults as $row)
                                                    @php
                                                        $obatCode = (string) ($row['code'] ?? '');
                                                        $obatName = (string) ($row['term'] ?? '');
                                                        $obatSub = (string) ($row['term_id'] ?? '');
                                                    @endphp
                                                    <tr
                                                        @if ($obatCode !== '') style="cursor: pointer;" wire:click="pilihKfaPengobatan({{ \Illuminate\Support\Js::from($obatCode) }}, {{ \Illuminate\Support\Js::from($obatName) }})" @endif>
                                                        <td><code>{{ $obatCode ?: '-' }}</code>
                                                        </td>
                                                        <td>
                                                            <strong>{{ $obatName ?: '-' }}</strong>
                                                            @if ($obatSub !== '')
                                                                <br><span class="text-muted">{{ $obatSub }}</span>
                                                            @endif
                                                        </td>
                                                        <td><span
                                                                class="badge badge-info">{{ $row['tag'] ?? 'KFA' }}</span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <x-adminlte-textarea igroup-size="sm" rows=2 label="Aturan Pakai / Catatan"
                            name="riwayat_pengobatan" wire:model="riwayat_pengobatan" class="mb-0"
                            placeholder="Mis. 1 tablet 3x sehari sesudah makan" />
                    </div>
                @endif
            </div>
        </div>
        <div class="card card-outline card-secondary mb-3">
            <div class="card-header py-2">
                <h6 class="card-title mb-0 font-weight-bold">
                    <i class="fas fa-thermometer-half mr-1"></i> Tanda-Tanda Vital (TTV)
                </h6>
            </div>
            <div class="card-body py-2">
                <div class="row">
                    <div class="col-md-6">
                        <x-adminlte-input name="sistole" label="TD Sistolik" igroup-size="sm" fgroup-class="row"
                            label-class="text-left col-5" igroup-class="col-7" type="number" wire:model="sistole">
                            <x-slot name="appendSlot">
                                <div class="input-group-text bg-secondary">
                                    mm[Hg]
                                </div>
                            </x-slot>
                        </x-adminlte-input>
                        <x-adminlte-input name="distole" label="TD Diastolik" igroup-size="sm" fgroup-class="row"
                            label-class="text-left col-5" igroup-class="col-7" type="number" wire:model="distole">
                            <x-slot name="appendSlot">
                                <div class="input-group-text bg-secondary">
                                    mm[Hg]
                                </div>
                            </x-slot>
                        </x-adminlte-input>
                        <x-adminlte-input name="suhu" label="Suhu Tubuh" igroup-size="sm" fgroup-class="row"
                            label-class="text-left col-5" igroup-class="col-7" type="number" step="0.1"
                            wire:model="suhu">
                            <x-slot name="appendSlot">
                                <div class="input-group-text bg-secondary">
                                    Cel
                                </div>
                            </x-slot>
                        </x-adminlte-input>
                        <x-adminlte-input name="denyut_jantung" label="Denyut Jantung" igroup-size="sm"
                            type="number" fgroup-class="row" label-class="text-left col-5" igroup-class="col-7"
                            wire:model="denyut_jantung">
                            <x-slot name="appendSlot">
                                <div class="input-group-text bg-secondary">
                                    beats/min
                                </div>
                            </x-slot>
                        </x-adminlte-input>
                        <x-adminlte-input name="pernapasan" label="Pernapasan" igroup-size="sm" fgroup-class="row"
                            label-class="text-left col-5" igroup-class="col-7" type="number"
                            wire:model="pernapasan">
                            <x-slot name="appendSlot">
                                <div class="input-group-text bg-secondary">
                                    breaths/min
                                </div>
                            </x-slot>
                        </x-adminlte-input>
                        <x-adminlte-input name="spo2" label="Saturasi Oksigen (SpO2)" igroup-size="sm"
                            fgroup-class="row" label-class="text-left col-5" igroup-class="col-7" type="number"
                            step="0.1" min="0" max="100" wire:model="spo2">
                            <x-slot name="appendSlot">
                                <div class="input-group-text bg-secondary">
                                    %
                                </div>
                            </x-slot>
                        </x-adminlte-input>
                    </div>
                    <div class="col-md-6">
                        <x-adminlte-input name="tinggi_badan" type="number" label="Tinggi Badan" fgroup-class="row"
                            label-class="text-left col-5" igroup-size="sm" igroup-class="col-7"
                            wire:model.live.debounce.300ms="tinggi_badan">
                            <x-slot name="appendSlot">
                                <div class="input-group-text bg-secondary">
                                    cm
                                </div>
                            </x-slot>
                        </x-adminlte-input>
                        <x-adminlte-input name="berat_badan" label="Berat Badan" igroup-size="sm" fgroup-class="row"
                            label-class="text-left col-5" igroup-class="col-7" type="number" step="0.1"
                            wire:model.live.debounce.300ms="berat_badan">
                            <x-slot name="appendSlot">
                                <div class="input-group-text bg-secondary">
                                    kg
                                </div>
                            </x-slot>
                        </x-adminlte-input>
                        <x-adminlte-input name="bsa" label="Luas Permukaan Tubuh" fgroup-class="row"
                            label-class="text-left col-5" igroup-size="sm" igroup-class="col-7" readonly
                            wire:model="bsa" placeholder="Otomatis dari TB & BB">
                            <x-slot name="appendSlot">
                                <div class="input-group-text bg-secondary">
                                    m2
                                </div>
                            </x-slot>
                        </x-adminlte-input>
                        <x-adminlte-input name="bmi" label="Index BMI" fgroup-class="row"
                            label-class="text-left col-5" igroup-size="sm" igroup-class="col-7" readonly
                            wire:model="bmi" placeholder="Otomatis dari TB & BB">
                            <x-slot name="appendSlot">
                                <div class="input-group-text bg-secondary">
                                    kg/m2
                                </div>
                            </x-slot>
                        </x-adminlte-input>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <x-adminlte-select name="tingkat_kesadaran" label="Tingkat Kesadaran" igroup-size="sm"
                            fgroup-class="mb-0" wire:model="tingkat_kesadaran">
                            <option value="">Pilih Tingkat Kesadaran</option>
                            <option value="Composmentis">Composmentis — Sadar penuh, orientasi baik</option>
                            <option value="Somnolens">Somnolens — Mengantuk, respons terhadap suara</option>
                            <option value="Sopor / Stupor">Sopor / Stupor — Hanya respons terhadap rangsang
                                nyeri</option>
                            <option value="Koma">Koma — Tidak ada respons</option>
                        </x-adminlte-select>
                    </div>
                    <div class="col-md-3">
                        <x-adminlte-select name="skala_nyeri" label="Skala Nyeri (0 - 10)" igroup-size="sm"
                            fgroup-class="mb-0" wire:model="skala_nyeri">
                            <option value="">Pilih Skala Nyeri</option>
                            <option value="0">0 — Tidak Nyeri</option>
                            <option value="1">1 — Nyeri Sangat Ringan</option>
                            <option value="2">2 — Nyeri Ringan</option>
                            <option value="3">3 — Nyeri Ringan</option>
                            <option value="4">4 — Nyeri Sedang</option>
                            <option value="5">5 — Nyeri Sedang</option>
                            <option value="6">6 — Nyeri Sedang</option>
                            <option value="7">7 — Nyeri Berat</option>
                            <option value="8">8 — Nyeri Berat</option>
                            <option value="9">9 — Nyeri Sangat Berat</option>
                            <option value="10">10 — Nyeri Tak Tertahankan</option>
                        </x-adminlte-select>
                    </div>
                    <div class="col-md-5">
                        <x-adminlte-input name="keluhan_nyeri" label="Lokasi / Keterangan Nyeri" igroup-size="sm"
                            fgroup-class="mb-0" wire:model="keluhan_nyeri"
                            placeholder="Mis. Nyeri ulu hati, hilang timbul..." />
                    </div>
                </div>
            </div>
        </div>
        <div class="card card-outline card-secondary mb-3">
            <div class="card-header py-2 d-flex align-items-center justify-content-between">
                <h6 class="card-title mb-0 font-weight-bold">
                    <i class="fas fa-stethoscope mr-1"></i> Pemeriksaan Fisik &amp; Status Psikologis
                </h6>
                <button type="button" wire:click="tambahPemeriksaanFisik" wire:loading.attr="disabled"
                    wire:target="tambahPemeriksaanFisik" class="btn btn-xs btn-primary ml-auto">
                    <i class="fas fa-plus mr-1"></i> Tambah Pemeriksaan Fisik
                </button>
            </div>
            <div class="card-body py-2">
                @error('pemeriksaanFisikItems')
                    <div class="alert alert-danger py-1 px-2 mb-2 small">{{ $message }}</div>
                @enderror

                @forelse ($pemeriksaanFisikItems as $index => $item)
                    <div class="border rounded p-2 mb-2 bg-light" wire:key="dokter-fisik-row-{{ $item['id'] ?? $index }}"
                        data-fisik-index="{{ $index }}">
                        <div class="row align-items-start">
                            <div class="col-md-4 mb-2 mb-md-0">
                                <label class="small font-weight-bold mb-1">Bagian Fisik</label>
                                <div wire:ignore class="position-relative" x-ref="selectWrapper"
                                    x-data="{
                                        initSelect() {
                                            if (typeof $ === 'undefined' || !$.fn.select2) return;
                                            const $el = $(this.$refs.select);
                                            if ($el.hasClass('select2-hidden-accessible')) return;
                                            $el.select2({
                                                theme: 'bootstrap4',
                                                width: '100%',
                                                placeholder: '-- Pilih Bagian Fisik --',
                                                allowClear: true,
                                                dropdownParent: $(this.$refs.selectWrapper)
                                            });
                                            const initialVal = @js($item['bagian'] ?? '');
                                            if (initialVal) {
                                                $el.val(initialVal).trigger('change.select2');
                                            }
                                            $el.off('change.pemeriksaanFisik').on('change.pemeriksaanFisik', (e) => {
                                                const idx = this.$el.closest('[data-fisik-index]')?.dataset.fisikIndex;
                                                if (idx !== undefined) {
                                                    $wire.set('pemeriksaanFisikItems.' + idx + '.bagian', e.target.value || '');
                                                }
                                            });
                                        }
                                    }" x-init="$nextTick(() => initSelect())"
                                    @init-dokter-pemeriksaan-fisik-select2.window="$nextTick(() => initSelect())">
                                    <select x-ref="select" class="form-control form-control-sm">
                                        <option value="">-- Pilih Bagian Fisik --</option>
                                        @foreach (\App\Livewire\Perawat\ModalPerawatRajal::BAGIAN_PEMERIKSAAN_FISIK as $bagian)
                                            <option value="{{ $bagian }}">{{ $bagian }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error("pemeriksaanFisikItems.{$index}.bagian")
                                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-7 mb-2 mb-md-0">
                                <label class="small font-weight-bold mb-1">Deskripsi / Keterangan</label>
                                <textarea rows="2"
                                    class="form-control form-control-sm @error("pemeriksaanFisikItems.{$index}.keterangan") is-invalid @enderror"
                                    wire:model="pemeriksaanFisikItems.{{ $index }}.keterangan"
                                    placeholder="Tuliskan hasil pemeriksaan bagian ini..."></textarea>
                                @error("pemeriksaanFisikItems.{$index}.keterangan")
                                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-1 text-right pt-md-4">
                                <button type="button" wire:click="hapusPemeriksaanFisik({{ $index }})"
                                    wire:loading.attr="disabled" class="btn btn-xs btn-danger" title="Hapus baris">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-3 small">
                        Belum ada pemeriksaan fisik ditambahkan. Klik <strong>+ Tambah Pemeriksaan Fisik</strong>
                        untuk menambahkan minimal 1 pemeriksaan bagian tubuh.
                    </div>
                @endforelse

                <div class="mt-2">
                    <x-adminlte-textarea igroup-size="sm" rows="3"
                        label="Ringkasan / Keterangan Pemeriksaan Fisik Dokter *" name="pemeriksaan_fisik_dokter"
                        wire:model="pemeriksaan_fisik_dokter" fgroup-class="mb-2"
                        placeholder="Tuliskan ringkasan hasil pemeriksaan fisik dokter..." />
                </div>

                <div class="border-top pt-2 mt-2">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="dokter_ada_status_psikologis"
                                wire:model.live="ada_status_psikologis">
                            <label class="custom-control-label font-weight-bold" for="dokter_ada_status_psikologis">
                                <i class="fas fa-brain mr-1 text-info"></i> Isi Status Psikologis
                            </label>
                        </div>
                    </div>

                    @if ($ada_status_psikologis)
                        <div class="border rounded p-2 bg-white">
                            <x-adminlte-input name="status_psikologi_snomed_code"
                                label="Status Psikologis (SNOMED CT)" igroup-size="sm"
                                wire:model.live.debounce.600ms="snomedPsikologisQuery"
                                wire:keydown.enter.prevent="cariSnomed('status_psikologi')"
                                placeholder="Ketik min. 3 huruf (mis. normal mental state, anxiety)...">
                                <x-slot name="appendSlot">
                                    <button type="button" class="btn btn-primary btn-sm"
                                        wire:click="cariSnomed('status_psikologi')" wire:loading.attr="disabled"
                                        wire:target="cariSnomed('status_psikologi'),snomedPsikologisQuery">
                                        <span wire:loading.remove
                                            wire:target="cariSnomed('status_psikologi'),snomedPsikologisQuery">
                                            <i class="fas fa-search"></i> Cari
                                        </span>
                                        <span wire:loading
                                            wire:target="cariSnomed('status_psikologi'),snomedPsikologisQuery">
                                            <span class="spinner-border spinner-border-sm" role="status"></span>
                                        </span>
                                    </button>
                                </x-slot>
                                @if ($status_psikologi_snomed_code)
                                    <x-slot name="bottomSlot">
                                        <div
                                            class="mt-2 p-2 border rounded bg-light d-flex justify-content-between align-items-center">
                                            <div class="small">
                                                <span class="badge badge-success mr-1">Terpilih</span>
                                                <code>{{ $status_psikologi_snomed_code }}</code> -
                                                <strong>{{ $status_psikologi_snomed_term }}</strong>
                                            </div>
                                            <button type="button" class="btn btn-xs btn-outline-danger ml-2"
                                                wire:click="hapusSnomed('status_psikologi')"
                                                title="Hapus pilihan SNOMED CT">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </x-slot>
                                @elseif (!$errors->has('status_psikologi_snomed_code'))
                                    <x-slot name="bottomSlot">
                                        <small class="form-text text-muted">Tag semantik: finding (temuan
                                            klinis)</small>
                                    </x-slot>
                                @endif
                            </x-adminlte-input>

                            @if ($snomedPsikologisError)
                                <div class="alert alert-warning py-1 px-2 mt-2 mb-2 small">
                                    {{ $snomedPsikologisError }}
                                </div>
                            @endif

                            @if (!empty($snomedPsikologisResults))
                                <div class="table-responsive mt-2 mb-3 border rounded"
                                    style="max-height: 180px; overflow-y: auto;">
                                    <table class="table table-xs table-sm table-hover mb-0 small">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Concept ID</th>
                                                <th>Term (ID / EN)</th>
                                                <th>Tag</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($snomedPsikologisResults as $row)
                                                @php
                                                    $snomedCode = (string) ($row['concept_id'] ?? '');
                                                    $snomedTerm = (string) ($row['term'] ?? '');
                                                    $snomedTermId = (string) ($row['term_id'] ?? '');
                                                @endphp
                                                <tr
                                                    @if ($snomedCode !== '') style="cursor: pointer;" wire:click="pilihSnomed({{ \Illuminate\Support\Js::from($snomedCode) }}, {{ \Illuminate\Support\Js::from($snomedTerm) }}, {{ \Illuminate\Support\Js::from($snomedTermId) }}, 'status_psikologi')" @endif>
                                                    <td><code>{{ $snomedCode ?: '-' }}</code></td>
                                                    <td>
                                                        <strong>{{ $snomedTermId !== '' ? $snomedTermId : ($snomedTerm ?: '-') }}</strong>
                                                        @if ($snomedTermId !== '' && $snomedTerm !== '')
                                                            <br><span class="text-muted">{{ $snomedTerm }}</span>
                                                        @endif
                                                    </td>
                                                    <td><span
                                                            class="badge badge-info">{{ $row['semantic_tag'] ?? '-' }}</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            <x-adminlte-textarea igroup-size="sm" rows=2 label="Uraian Psikologis"
                                name="status_psikologi" wire:model="status_psikologi" class="mb-0"
                                placeholder="Uraian status psikologis dan penilaian fungsional pasien..." />
                        </div>
                    @else
                        <small class="text-muted d-block">
                            Centang <strong>Isi Status Psikologis</strong> untuk mencatat status
                            psikologis (SNOMED CT) pasien.
                        </small>
                    @endif
                </div>
            </div>
        </div>


        <div class="card card-outline card-secondary mb-3">
            <div class="card-header py-2">
                <h6 class="card-title mb-0 font-weight-bold">
                    <i class="fas fa-bullseye mr-1"></i> Tujuan Perawatan
                </h6>
            </div>
            <div class="card-body py-2">
                <small class="text-muted d-block mb-2">Target yang ingin dicapai dari perawatan pasien
                    pada kunjungan ini.</small>
                <x-adminlte-select name="tujuan_perawatan_status" label="Status Tujuan" igroup-size="sm"
                    wire:model="tujuan_perawatan_status">
                    <option value="planned">Direncanakan</option>
                    <option value="active">Sedang Berjalan</option>
                    <option value="achieved">Tercapai</option>
                </x-adminlte-select>
                <x-adminlte-textarea igroup-size="sm" rows=2 label="Deskripsi Tujuan"
                    name="tujuan_perawatan_deskripsi" wire:model="tujuan_perawatan_deskripsi"
                    placeholder="Mis. Suhu tubuh kembali normal dalam 3 hari" />
                <x-adminlte-textarea igroup-size="sm" rows=2 label="Evaluasi Keperawatan" name="evaluasi_keperawatan"
                    wire:model="evaluasi_keperawatan" />
            </div>
        </div>

        <div class="card card-outline card-secondary mb-3">
            <div class="card-header py-2">
                <h6 class="card-title mb-0 font-weight-bold">
                    <i class="fas fa-clipboard-list mr-1"></i> Rencana Rawat Pasien (Medis &amp; Keperawatan)
                </h6>
            </div>
            <div class="card-body py-2">
                <small class="text-muted d-block mb-2">Rencana medis dokter dan rencana keperawatan untuk pasien pada
                    kunjungan ini.</small>
                <div class="row">
                    <div class="col-md-6">
                        <x-adminlte-textarea igroup-size="sm" rows=3 label="Rencana Medis Dokter" name="rencana_medis"
                            wire:model="rencana_medis" fgroup-class="mb-0"
                            placeholder="Mis. Rawat jalan, terapi simptomatik, evaluasi ulang 3 hari..." />
                    </div>
                    <div class="col-md-6">
                        <x-adminlte-textarea igroup-size="sm" rows=3 label="Rencana Keperawatan" name="rencana_keperawatan"
                            wire:model="rencana_keperawatan" fgroup-class="mb-0"
                            placeholder="Mis. Rawat jalan, kontrol 3 hari lagi, tirah baring di rumah..." />
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-outline card-secondary mb-3">
            <div class="card-header py-2">
                <h6 class="card-title mb-0 font-weight-bold">
                    <i class="fas fa-notes-medical mr-1"></i> Instruksi Medik dan Keperawatan
                </h6>
            </div>
            <div class="card-body py-2">
                <small class="text-muted d-block mb-2">Tindakan medis, instruksi medis dokter, dan instruksi/tindakan keperawatan.</small>
                <div class="row">
                    <div class="col-md-4">
                        <x-adminlte-textarea igroup-size="sm" rows=3 label="Tindakan Medis"
                            name="tindakan_medis" wire:model="tindakan_medis" fgroup-class="mb-0"
                            placeholder="Tindakan medis yang dilakukan..." />
                    </div>
                    <div class="col-md-4">
                        <x-adminlte-textarea igroup-size="sm" rows=3 label="Instruksi Medis"
                            name="instruksi_medis" wire:model="instruksi_medis" fgroup-class="mb-0"
                            placeholder="Instruksi medis dokter..." />
                    </div>
                    <div class="col-md-4">
                        <x-adminlte-textarea igroup-size="sm" rows=3 label="Instruksi / Tindakan Keperawatan"
                            name="instruksi_keperawatan" wire:model="instruksi_keperawatan" fgroup-class="mb-0"
                            placeholder="Mis. Observasi suhu tiap 4 jam, kompres hangat bila demam..." />
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-outline card-secondary mb-3">
            <div class="card-header py-2">
                <h6 class="card-title mb-0 font-weight-bold">
                    <i class="fas fa-microscope mr-1"></i> Pemeriksaan Penunjang (Laboratorium, Radiologi &amp; Lainnya)
                </h6>
            </div>
            <div class="card-body py-2">
                <div class="row">
                    <div class="col-md-4">
                        <x-adminlte-textarea igroup-size="sm" rows="3" label="Hasil Pemeriksaan Laboratorium"
                            name="pemeriksaan_lab" wire:model="pemeriksaan_lab" fgroup-class="mb-0"
                            placeholder="Tuliskan ringkasan hasil laboratorium..." />
                    </div>
                    <div class="col-md-4">
                        <x-adminlte-textarea igroup-size="sm" rows="3" label="Hasil Pemeriksaan Radiologi"
                            name="pemeriksaan_rad" wire:model="pemeriksaan_rad" fgroup-class="mb-0"
                            placeholder="Tuliskan ringkasan hasil radiologi..." />
                    </div>
                    <div class="col-md-4">
                        <x-adminlte-textarea igroup-size="sm" rows="3" label="Hasil Pemeriksaan Penunjang Lainnya"
                            name="pemeriksaan_penunjang" wire:model="pemeriksaan_penunjang" fgroup-class="mb-0"
                            placeholder="Mis. EKG, USG, Spirometri..." />
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-outline card-secondary mb-3">
            <div class="card-header py-2">
                <h6 class="card-title mb-0 font-weight-bold">
                    <i class="fas fa-notes-medical mr-1"></i> Rasional Klinis &amp; Prognosis
                </h6>
            </div>
            <div class="card-body py-2">
                <small class="text-muted d-block mb-2">Alasan klinis di balik diagnosis: kaitan antara keluhan,
                    hasil pemeriksaan, dan kesimpulan dokter.</small>
                <x-adminlte-textarea igroup-size="sm" rows=3 label="Rasional Klinis" name="rasional_klinis"
                    wire:model="rasional_klinis"
                    placeholder="Mis. Pasien datang dengan demam menggigil disertai sakit kepala. Hasil laboratorium mengarah pada Demam Berdarah..." />
                <div class="row">
                    <div class="col-md-5">
                        <x-adminlte-select name="prognosis_snomed_code" label="Prognosis (SNOMED CT)"
                            igroup-size="sm" fgroup-class="mb-0" wire:model="prognosis_snomed_code">
                            <option value="">Pilih Prognosis...</option>
                            <option value="170968001">Baik (Ad Bonam / Prognosis good)</option>
                            <option value="65872000">Sedang (Dubia ad Bonam / Fair prognosis)</option>
                            <option value="170970005">Meragukan (Dubia / Prognosis uncertain)</option>
                            <option value="67334001">Dubia ad Malam (Guarded prognosis)</option>
                            <option value="170969009">Buruk (Ad Malam / Prognosis bad)</option>
                        </x-adminlte-select>
                    </div>
                    <div class="col-md-7">
                        <x-adminlte-input name="prognosis" label="Catatan Prognosis" igroup-size="sm"
                            fgroup-class="mb-0" wire:model="prognosis"
                            placeholder="Mis. Baik bila terapi dilanjutkan teratur..." />
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-outline card-secondary mb-3">
            <div class="card-header py-2">
                <h6 class="card-title mb-0 font-weight-bold">
                    <i class="fas fa-diagnoses mr-1"></i> Diagnosa
                </h6>
            </div>
            <div class="card-body py-2">
                <label class="small font-weight-bold mb-1">Diagnosa</label>
                @foreach ($diagnosa as $index => $diag)
                    <div class="row" wire:key="dokter-diagnosa-field-{{ $index }}">
                        <div class="col-md-6">
                            <x-adminlte-input wire:model="diagnosa.{{ $index }}" list="dokter-diagnosalist"
                                name="diagnosa[]" placeholder="Diagnosa" igroup-size="sm" />
                        </div>
                        <div class="col-md-6">
                            <button type="button" wire:click.prevent="removeDiagnosa({{ $index }})"
                                class="btn btn-danger btn-sm">Hapus</button>
                        </div>
                    </div>
                @endforeach
                <div class="row" wire:key="dokter-diagnosa-field-{{ count($diagnosa) }}">
                    <div class="col-md-6">
                        <x-adminlte-input wire:model="diagnosa.{{ count($diagnosa) }}" list="dokter-diagnosalist"
                            name="diagnosa[]" placeholder="Diagnosa" igroup-size="sm" />
                    </div>
                    <div class="col-md-6">
                        <button type="button" wire:click.prevent="addDiagnosa"
                            class="btn btn-success btn-sm">Tambah</button>
                    </div>
                </div>
                <datalist id="dokter-diagnosalist">
                    @foreach ($diagnosas as $item)
                        <option value="{{ $item }}"></option>
                    @endforeach
                </datalist>

                <x-adminlte-input name="icd1" label="ICD-10 Primer" igroup-size="sm"
                    wire:model.live.debounce.500ms="icd1Query" wire:keydown.enter.prevent="cariIcd('primer')"
                    placeholder="Ketik min. 3 huruf kode atau nama diagnosa (misal: A09, demam, J06)...">
                    <x-slot name="appendSlot">
                        <button type="button" class="btn btn-primary btn-sm" wire:click="cariIcd('primer')"
                            wire:loading.attr="disabled" wire:target="cariIcd('primer'),icd1Query">
                            <span wire:loading.remove wire:target="cariIcd('primer'),icd1Query">
                                <i class="fas fa-search"></i> Cari
                            </span>
                            <span wire:loading wire:target="cariIcd('primer'),icd1Query">
                                <span class="spinner-border spinner-border-sm" role="status"></span>
                            </span>
                        </button>
                    </x-slot>
                    @if ($icd1)
                        <x-slot name="bottomSlot">
                            <div
                                class="mt-2 p-2 border rounded bg-light d-flex justify-content-between align-items-center">
                                <div class="small">
                                    <span class="badge badge-success mr-1">Terpilih</span>
                                    <strong>{{ $icd1 }}</strong>
                                </div>
                                <button type="button" class="btn btn-xs btn-outline-danger ml-2"
                                    wire:click="hapusIcd1" title="Hapus ICD-10 Primer">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </x-slot>
                    @else
                        <x-slot name="bottomSlot">
                            <small class="form-text text-muted">Belum ada ICD-10 Primer dipilih.</small>
                        </x-slot>
                    @endif
                </x-adminlte-input>

                @if ($icd1Error)
                    <div class="alert alert-warning py-1 px-2 mt-2 mb-2 small">
                        {{ $icd1Error }}
                    </div>
                @endif

                @if (!empty($icd1Results))
                    <div class="table-responsive mt-2 mb-3 border rounded" style="max-height: 180px; overflow-y: auto;">
                        <table class="table table-xs table-sm table-hover mb-0 small">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 90px;">Kode</th>
                                    <th>Nama Diagnosa (ICD-10)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($icd1Results as $row)
                                    @php
                                        $icdKode = (string) ($row['kode'] ?? '');
                                        $icdNama = (string) ($row['nama'] ?? '');
                                    @endphp
                                    <tr
                                        @if ($icdKode !== '' || $icdNama !== '') style="cursor: pointer;" wire:click="pilihIcd1({{ \Illuminate\Support\Js::from($icdKode) }}, {{ \Illuminate\Support\Js::from($icdNama) }})" @endif>
                                        <td><code>{{ $icdKode ?: '-' }}</code></td>
                                        <td><strong>{{ $icdNama ?: '-' }}</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <x-adminlte-input name="icd2" label="ICD-10 Sekunder" igroup-size="sm"
                    wire:model.live.debounce.500ms="icd2Query" wire:keydown.enter.prevent="cariIcd('sekunder')"
                    placeholder="Ketik min. 3 huruf kode atau nama diagnosa sekunder...">
                    <x-slot name="appendSlot">
                        <button type="button" class="btn btn-primary btn-sm" wire:click="cariIcd('sekunder')"
                            wire:loading.attr="disabled" wire:target="cariIcd('sekunder'),icd2Query">
                            <span wire:loading.remove wire:target="cariIcd('sekunder'),icd2Query">
                                <i class="fas fa-search"></i> Cari
                            </span>
                            <span wire:loading wire:target="cariIcd('sekunder'),icd2Query">
                                <span class="spinner-border spinner-border-sm" role="status"></span>
                            </span>
                        </button>
                    </x-slot>
                    <x-slot name="bottomSlot">
                        @if (!empty($icd2))
                            <div class="mt-2 d-flex flex-column" style="gap: 6px;">
                                @foreach ($icd2 as $index => $item)
                                    <div wire:key="dokter-icd2-selected-{{ $index }}"
                                        class="p-2 border rounded bg-light d-flex justify-content-between align-items-center">
                                        <div class="small">
                                            <span class="badge badge-success mr-1">Terpilih</span>
                                            <strong>{{ $item }}</strong>
                                        </div>
                                        <button type="button" class="btn btn-xs btn-outline-danger ml-2"
                                            wire:click="removeIcd2({{ $index }})" title="Hapus ICD-10 Sekunder">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <small class="form-text text-muted">Belum ada ICD-10 Sekunder dipilih.</small>
                        @endif
                    </x-slot>
                </x-adminlte-input>

                @if ($icd2Error)
                    <div class="alert alert-warning py-1 px-2 mt-2 mb-2 small">
                        {{ $icd2Error }}
                    </div>
                @endif

                @if (!empty($icd2Results))
                    <div class="table-responsive mt-2 mb-3 border rounded" style="max-height: 180px; overflow-y: auto;">
                        <table class="table table-xs table-sm table-hover mb-0 small">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 90px;">Kode</th>
                                    <th>Nama Diagnosa (ICD-10)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($icd2Results as $row)
                                    @php
                                        $icdKode = (string) ($row['kode'] ?? '');
                                        $icdNama = (string) ($row['nama'] ?? '');
                                    @endphp
                                    <tr
                                        @if ($icdKode !== '' || $icdNama !== '') style="cursor: pointer;" wire:click="pilihIcd2({{ \Illuminate\Support\Js::from($icdKode) }}, {{ \Illuminate\Support\Js::from($icdNama) }})" @endif>
                                        <td><code>{{ $icdKode ?: '-' }}</code></td>
                                        <td><strong>{{ $icdNama ?: '-' }}</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <div class="mt-2">
                    <x-adminlte-input name="icd9" label="ICD-9 Prosedur" igroup-size="sm"
                        wire:model.live.debounce.500ms="icd9Query" wire:keydown.enter.prevent="cariIcd9"
                        placeholder="Ketik min. 3 huruf kode atau nama prosedur ICD-9...">
                        <x-slot name="appendSlot">
                            <button type="button" class="btn btn-primary btn-sm" wire:click="cariIcd9"
                                wire:loading.attr="disabled" wire:target="cariIcd9,icd9Query">
                                <span wire:loading.remove wire:target="cariIcd9,icd9Query">
                                    <i class="fas fa-search"></i> Cari
                                </span>
                                <span wire:loading wire:target="cariIcd9,icd9Query">
                                    <span class="spinner-border spinner-border-sm" role="status"></span>
                                </span>
                            </button>
                        </x-slot>
                        <x-slot name="bottomSlot">
                            @if (!empty($icd9))
                                <div class="mt-2 d-flex flex-column" style="gap: 6px;">
                                    @foreach ($icd9 as $index => $item)
                                        <div wire:key="rm-icd9-selected-{{ $index }}"
                                            class="p-2 border rounded bg-light d-flex justify-content-between align-items-center">
                                            <div class="small">
                                                <span class="badge badge-info mr-1">ICD-9</span>
                                                <strong>{{ $item }}</strong>
                                            </div>
                                            <button type="button" class="btn btn-xs btn-outline-danger ml-2"
                                                wire:click="removeIcd9({{ $index }})" title="Hapus ICD-9 Prosedur">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <small class="form-text text-muted">Belum ada prosedur ICD-9 dipilih.</small>
                            @endif
                        </x-slot>
                    </x-adminlte-input>

                    @if ($icd9Error)
                        <div class="alert alert-warning py-1 px-2 mt-2 mb-2 small">
                            {{ $icd9Error }}
                        </div>
                    @endif

                    @if (!empty($icd9Results))
                        <div class="table-responsive mt-2 mb-3 border rounded" style="max-height: 180px; overflow-y: auto;">
                            <table class="table table-xs table-sm table-hover mb-0 small">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width: 90px;">Kode</th>
                                        <th>Nama Prosedur (ICD-9)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($icd9Results as $row)
                                        @php
                                            $icdKode = (string) ($row['kode'] ?? '');
                                            $icdNama = (string) ($row['nama'] ?? '');
                                        @endphp
                                        <tr
                                            @if ($icdKode !== '' || $icdNama !== '') style="cursor: pointer;" wire:click="pilihIcd9({{ \Illuminate\Support\Js::from($icdKode) }}, {{ \Illuminate\Support\Js::from($icdNama) }})" @endif>
                                            <td><code>{{ $icdKode ?: '-' }}</code></td>
                                            <td><strong>{{ $icdNama ?: '-' }}</strong></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <div class="row mt-2">
                    <div class="col-md-6">
                        <x-adminlte-textarea igroup-size="sm" rows=3 label="Diagnosa Dokter *" name="diagnosa_dokter"
                            wire:model="diagnosa_dokter" fgroup-class="mb-0"
                            placeholder="Uraian diagnosa medis dokter..." />
                    </div>
                    <div class="col-md-6">
                        <x-adminlte-textarea igroup-size="sm" rows=3 label="Diagnosa Keperawatan" name="diagnosa_keperawatan"
                            wire:model="diagnosa_keperawatan" fgroup-class="mb-0"
                            placeholder="Uraian diagnosa keperawatan..." />
                    </div>
                </div>
            </div>
        </div>

        @if ($antrian?->kunjungan)
            <div class="mb-3">
                @livewire('perawat.modal-layanan-tindakan', ['kunjungan' => $antrian->kunjungan, 'embedded' => true, 'lazy' => true], key('dokter-layanan-' . $antrian->kunjungan->id . '-' . $antrian->id))
            </div>
        @endif

        <div class="card card-outline card-secondary mb-3">
            <div class="card-header py-2 d-flex align-items-center justify-content-between">
                <h6 class="card-title mb-0 font-weight-bold">
                    <i class="fas fa-pills mr-1"></i> Obat / Resep Obat Elektronik
                    @if ($resepTerisiDariRiwayat)
                        <span class="badge badge-info ml-1">Terisi dari riwayat{{ $riwayatResepTanggal ? ' (' . $riwayatResepTanggal . ')' : '' }}</span>
                    @endif
                </h6>
                @if ($adaRiwayatResep && !$resepTerisiDariRiwayat)
                    <button type="button" wire:click="muatResepDariRiwayat"
                        wire:confirm="Daftar obat saat ini akan diganti dengan obat dari riwayat sebelumnya. Lanjutkan?"
                        wire:loading.attr="disabled" wire:target="muatResepDariRiwayat"
                        class="btn btn-xs btn-outline-primary ml-auto">
                        <i class="fas fa-pills mr-1"></i> Salin Obat dari Riwayat
                    </button>
                @endif
            </div>
            <div class="card-body py-2">
                <div class="row mb-2">
                    <div class="col-md-3">
                        <x-adminlte-input wire:model="iterasi" type="number" min="0" name="iterasi"
                            label="Iterasi (Pengulangan Resep)" igroup-size="sm" placeholder="0" />
                    </div>
                    <div class="col-md-9">
                        <x-adminlte-input wire:model="catatan_resep" name="catatan_resep"
                            label="Catatan Resep / Alergi ke Farmasi" igroup-size="sm"
                            placeholder="Catatan khusus untuk apoteker" />
                    </div>
                </div>
                <datalist id="dokter-obatlist">
                    @foreach ($obats as $obatOpt)
                        <option value="{{ $obatOpt->nama }}">
                            {{ $obatOpt->satuan ? $obatOpt->satuan . ' | ' : '' }}KFA:
                            {{ $obatOpt->kode_kfa ?: '-' }}
                        </option>
                    @endforeach
                </datalist>
                <datalist id="dokter-frekuensiobatlist">
                    @foreach ($frekuensiObats as $item)
                        <option value="{{ $item }}"></option>
                    @endforeach
                </datalist>
                <datalist id="dokter-waktuobatlist">
                    @foreach ($waktuObats as $item)
                        <option value="{{ $item }}"></option>
                    @endforeach
                </datalist>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center align-middle" style="width: 38px;">
                                    <x-adminlte-button theme="success" icon="fas fa-plus" class="btn-xs"
                                        title="Tambah Obat" wire:click.prevent="addObat" />
                                </th>
                                <th class="align-middle" style="min-width: 240px;">Nama Obat</th>
                                <th class="align-middle" style="width: 85px;">Jumlah</th>
                                <th class="align-middle" style="min-width: 140px;">Dosis / Frekuensi</th>
                                <th class="align-middle" style="min-width: 145px;">Cara Pakai</th>
                                <th class="align-middle" style="min-width: 155px;">Keterangan</th>
                                <th class="text-center align-middle" style="width: 68px;">Racikan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($resepObat as $index => $obat)
                                <tr wire:key="dokter-resep-row-{{ $index }}"
                                    class="{{ !empty($obat['is_racikan']) ? 'table-warning' : '' }}">
                                    <td class="text-center align-middle">
                                        <x-adminlte-button theme="danger" icon="fas fa-times" class="btn-xs"
                                            title="Hapus Obat"
                                            wire:click.prevent="removeObat({{ $index }})" />
                                    </td>
                                    <td class="align-middle">
                                        <x-adminlte-input wire:model="resepObat.{{ $index }}.obat"
                                            list="dokter-obatlist" name="obat[]" igroup-class="input-group-xs"
                                            fgroup-class="form-group-xs mb-0" placeholder="Nama Obat" />
                                        @error('resepObat.' . $index . '.obat')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </td>
                                    <td class="align-middle">
                                        <x-adminlte-input wire:model="resepObat.{{ $index }}.jumlahobat"
                                            name="jumlahobat[]" igroup-class="input-group-xs"
                                            fgroup-class="form-group-xs mb-0" type="number" min="1"
                                            placeholder="Qty" />
                                        @error('resepObat.' . $index . '.jumlahobat')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </td>
                                    <td class="align-middle">
                                        <x-adminlte-input wire:model="resepObat.{{ $index }}.frekuensiobat"
                                            list="dokter-frekuensiobatlist" name="frekuensiobat[]"
                                            igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0"
                                            placeholder="Dosis / Frekuensi" />
                                    </td>
                                    <td class="align-middle">
                                        <x-adminlte-input wire:model="resepObat.{{ $index }}.waktuobat"
                                            list="dokter-waktuobatlist" name="waktuobat[]"
                                            igroup-class="input-group-xs" fgroup-class="form-group-xs mb-0"
                                            placeholder="Cara Pakai" />
                                    </td>
                                    <td class="align-middle">
                                        <x-adminlte-input wire:model="resepObat.{{ $index }}.keterangan"
                                            name="keterangan[]" igroup-class="input-group-xs"
                                            fgroup-class="form-group-xs mb-0" placeholder="Keterangan" />
                                    </td>
                                    <td class="text-center align-middle">
                                        <input type="checkbox" id="isRacikanDokterRajal{{ $index }}"
                                            wire:model.live="resepObat.{{ $index }}.is_racikan"
                                            title="Tandai sebagai obat racikan">
                                    </td>
                                </tr>
                                @if (!empty($obat['is_racikan']))
                                    <tr wire:key="dokter-resep-racikan-{{ $index }}" class="bg-light">
                                        <td colspan="7" class="py-1 px-2">
                                            <div class="row no-gutters align-items-center" style="gap: 6px;">
                                                <div class="col-auto">
                                                    <span class="badge badge-warning">
                                                        <i class="fas fa-mortar-pestle"></i> Detail Racikan
                                                    </span>
                                                </div>
                                                <div class="col-md-2">
                                                    <input type="text" class="form-control form-control-sm"
                                                        wire:model="resepObat.{{ $index }}.kelompok_racikan"
                                                        placeholder="Kode (cth: R1)">
                                                </div>
                                                <div class="col-md-3">
                                                    <input type="text" class="form-control form-control-sm"
                                                        wire:model="resepObat.{{ $index }}.nama_racikan"
                                                        placeholder="Nama Racikan (cth: Racikan Batuk)">
                                                </div>
                                                <div class="col-md-3">
                                                    <select class="form-control form-control-sm"
                                                        wire:model="resepObat.{{ $index }}.bentuk_racikan">
                                                        <option value="Puyer">Puyer (Pulveres)</option>
                                                        <option value="Kapsul">Kapsul</option>
                                                        <option value="Salep/Krim">Salep / Krim</option>
                                                        <option value="Sirup">Sirup Racik</option>
                                                    </select>
                                                </div>
                                                <div class="col">
                                                    <input type="number" class="form-control form-control-sm"
                                                        wire:model="resepObat.{{ $index }}.jumlah_racikan"
                                                        placeholder="Jml Bungkus/Kapsul (dtd)">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-2">
                                        Belum ada obat ditambahkan. Klik tombol <b>+</b> untuk menambah obat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="bg-light">
                                <td colspan="7" class="py-1 px-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button type="button" wire:click.prevent="addObat"
                                            class="btn btn-success btn-xs">
                                            <i class="fas fa-plus"></i> Tambah Obat
                                        </button>
                                        <small class="text-muted">
                                            Total: <b>{{ count($resepObat) }}</b> item obat
                                        </small>
                                    </div>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="card card-outline card-secondary mb-3">
            <div class="card-header py-2 d-flex align-items-center justify-content-between">
                <h6 class="card-title mb-0 font-weight-bold">
                    <i class="fas fa-utensils mr-1"></i> Diet &amp; Edukasi Pasien
                </h6>
            </div>
            <div class="card-body py-2">
                <div class="row mb-2">
                    <div class="col-md-6">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="dokter_ada_diet"
                                wire:model.live="ada_diet">
                            <label class="custom-control-label font-weight-bold" for="dokter_ada_diet">
                                <i class="fas fa-utensils mr-1 text-info"></i> Ada Rekomendasi Diet
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="dokter_ada_edukasi"
                                wire:model.live="ada_edukasi">
                            <label class="custom-control-label font-weight-bold" for="dokter_ada_edukasi">
                                <i class="fas fa-chalkboard-teacher mr-1 text-info"></i> Ada Edukasi Pasien
                            </label>
                        </div>
                    </div>
                </div>

                @if (!$ada_diet && !$ada_edukasi)
                    <small class="text-muted d-block">
                        Centang <strong>Ada Rekomendasi Diet</strong> atau <strong>Ada Edukasi Pasien</strong>
                        di atas untuk mengisi rekomendasi diet (SNOMED CT) dan/atau edukasi pasien.
                    </small>
                @endif

                @if ($ada_diet)
                    <div class="border rounded p-2 mt-2 bg-white">
                        <div class="font-weight-bold text-info mb-1">
                            <i class="fas fa-utensils mr-1"></i> Rekomendasi Diet
                        </div>
                        <small class="text-muted d-block mb-2">Rekomendasi diet pasien (NutritionOrder).</small>
                        <x-adminlte-input name="diet_snomed_code" label="Jenis Diet (SNOMED CT)" igroup-size="sm"
                            wire:model.live.debounce.600ms="snomedDietQuery"
                            wire:keydown.enter.prevent="cariSnomed('diet')"
                            placeholder="Ketik min. 3 huruf (mis. low salt diet, diabetic diet)...">
                            <x-slot name="appendSlot">
                                <button type="button" class="btn btn-primary btn-sm"
                                    wire:click="cariSnomed('diet')" wire:loading.attr="disabled"
                                    wire:target="cariSnomed('diet'),snomedDietQuery">
                                    <span wire:loading.remove wire:target="cariSnomed('diet'),snomedDietQuery">
                                        <i class="fas fa-search"></i> Cari
                                    </span>
                                    <span wire:loading wire:target="cariSnomed('diet'),snomedDietQuery">
                                        <span class="spinner-border spinner-border-sm" role="status"></span>
                                    </span>
                                </button>
                            </x-slot>
                            @if ($diet_snomed_code)
                                <x-slot name="bottomSlot">
                                    <div
                                        class="mt-2 p-2 border rounded bg-light d-flex justify-content-between align-items-center">
                                        <div class="small">
                                            <span class="badge badge-success mr-1">Terpilih</span>
                                            <code>{{ $diet_snomed_code }}</code> -
                                            <strong>{{ $diet_snomed_term }}</strong>
                                        </div>
                                        <button type="button" class="btn btn-xs btn-outline-danger ml-2"
                                            wire:click="hapusSnomed('diet')" title="Hapus pilihan SNOMED CT">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </x-slot>
                            @elseif (!$errors->has('diet_snomed_code'))
                                <x-slot name="bottomSlot">
                                    <small class="form-text text-muted">Tag semantik: finding (temuan klinis),
                                        procedure (tindakan)</small>
                                </x-slot>
                            @endif
                        </x-adminlte-input>

                        @if ($snomedDietError)
                            <div class="alert alert-warning py-1 px-2 mt-2 mb-2 small">
                                {{ $snomedDietError }}
                            </div>
                        @endif

                        @if (!empty($snomedDietResults))
                            <div class="table-responsive mt-2 mb-3 border rounded"
                                style="max-height: 180px; overflow-y: auto;">
                                <table class="table table-xs table-sm table-hover mb-0 small">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Concept ID</th>
                                            <th>Term (ID / EN)</th>
                                            <th>Tag</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($snomedDietResults as $row)
                                            @php
                                                $snomedCode = (string) ($row['concept_id'] ?? '');
                                                $snomedTerm = (string) ($row['term'] ?? '');
                                                $snomedTermId = (string) ($row['term_id'] ?? '');
                                            @endphp
                                            <tr
                                                @if ($snomedCode !== '') style="cursor: pointer;" wire:click="pilihSnomed({{ \Illuminate\Support\Js::from($snomedCode) }}, {{ \Illuminate\Support\Js::from($snomedTerm) }}, {{ \Illuminate\Support\Js::from($snomedTermId) }}, 'diet')" @endif>
                                                <td><code>{{ $snomedCode ?: '-' }}</code></td>
                                                <td>
                                                    <strong>{{ $snomedTermId !== '' ? $snomedTermId : ($snomedTerm ?: '-') }}</strong>
                                                    @if ($snomedTermId !== '' && $snomedTerm !== '')
                                                        <br><span class="text-muted">{{ $snomedTerm }}</span>
                                                    @endif
                                                </td>
                                                <td><span
                                                        class="badge badge-info">{{ $row['semantic_tag'] ?? '-' }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        <x-adminlte-textarea igroup-size="sm" rows=2 label="Instruksi Diet" name="diet_instruksi"
                            wire:model="diet_instruksi" class="mb-0"
                            placeholder="Mis. Diet rendah garam < 2 gram/hari, hindari makanan olahan..." />
                    </div>
                @endif

                @if ($ada_edukasi)
                    <div class="border rounded p-2 mt-2 bg-white">
                        <div class="font-weight-bold text-info mb-1">
                            <i class="fas fa-chalkboard-teacher mr-1"></i> Edukasi Pasien
                        </div>
                        <small class="text-muted d-block mb-2">Edukasi kesehatan yang diberikan kepada pasien atau
                            keluarganya.</small>
                        <x-adminlte-input name="edukasi_snomed_code" label="Jenis Edukasi (SNOMED CT)"
                            igroup-size="sm" wire:model.live.debounce.600ms="snomedEdukasiQuery"
                            wire:keydown.enter.prevent="cariSnomed('edukasi')"
                            placeholder="Cari, mis. nutrition education, patient education...">
                            <x-slot name="appendSlot">
                                <button type="button" class="btn btn-primary btn-sm"
                                    wire:click="cariSnomed('edukasi')" wire:loading.attr="disabled"
                                    wire:target="cariSnomed('edukasi'),snomedEdukasiQuery">
                                    <span wire:loading.remove wire:target="cariSnomed('edukasi'),snomedEdukasiQuery">
                                        <i class="fas fa-search"></i> Cari
                                    </span>
                                    <span wire:loading wire:target="cariSnomed('edukasi'),snomedEdukasiQuery">
                                        <span class="spinner-border spinner-border-sm" role="status"></span>
                                    </span>
                                </button>
                            </x-slot>
                            @if ($edukasi_snomed_code)
                                <x-slot name="bottomSlot">
                                    <div
                                        class="mt-2 p-2 border rounded bg-light d-flex justify-content-between align-items-center">
                                        <div class="small">
                                            <span class="badge badge-success mr-1">Terpilih</span>
                                            <code>{{ $edukasi_snomed_code }}</code> -
                                            <strong>{{ $edukasi_snomed_term }}</strong>
                                        </div>
                                        <button type="button" class="btn btn-xs btn-outline-danger ml-2"
                                            wire:click="hapusSnomed('edukasi')" title="Hapus pilihan SNOMED CT">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </x-slot>
                            @elseif (!$errors->has('edukasi_snomed_code'))
                                <x-slot name="bottomSlot">
                                    <small class="form-text text-muted">Tag semantik: procedure (tindakan)</small>
                                </x-slot>
                            @endif
                        </x-adminlte-input>

                        @if ($snomedEdukasiError)
                            <div class="alert alert-warning py-1 px-2 mt-2 mb-2 small">
                                {{ $snomedEdukasiError }}
                            </div>
                        @endif

                        @if (!empty($snomedEdukasiResults))
                            <div class="table-responsive mt-2 mb-3 border rounded"
                                style="max-height: 180px; overflow-y: auto;">
                                <table class="table table-xs table-sm table-hover mb-0 small">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Concept ID</th>
                                            <th>Term (ID / EN)</th>
                                            <th>Tag</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($snomedEdukasiResults as $row)
                                            @php
                                                $snomedCode = (string) ($row['concept_id'] ?? '');
                                                $snomedTerm = (string) ($row['term'] ?? '');
                                                $snomedTermId = (string) ($row['term_id'] ?? '');
                                            @endphp
                                            <tr
                                                @if ($snomedCode !== '') style="cursor: pointer;" wire:click="pilihSnomed({{ \Illuminate\Support\Js::from($snomedCode) }}, {{ \Illuminate\Support\Js::from($snomedTerm) }}, {{ \Illuminate\Support\Js::from($snomedTermId) }}, 'edukasi')" @endif>
                                                <td><code>{{ $snomedCode ?: '-' }}</code></td>
                                                <td>
                                                    <strong>{{ $snomedTermId !== '' ? $snomedTermId : ($snomedTerm ?: '-') }}</strong>
                                                    @if ($snomedTermId !== '' && $snomedTerm !== '')
                                                        <br><span class="text-muted">{{ $snomedTerm }}</span>
                                                    @endif
                                                </td>
                                                <td><span
                                                        class="badge badge-info">{{ $row['semantic_tag'] ?? '-' }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        <x-adminlte-textarea igroup-size="sm" rows=2 label="Materi Edukasi" name="edukasi"
                            wire:model="edukasi" class="mb-0"
                            placeholder="Mis. Edukasi tanda bahaya demam berdarah dan pentingnya asupan cairan" />
                    </div>
                @endif
            </div>
        </div>

        <div class="card card-outline card-secondary mb-3">
            <div class="card-header py-2 d-flex align-items-center justify-content-between">
                <h6 class="card-title mb-0 font-weight-bold">
                    <i class="fas fa-calendar-check mr-1"></i> Rencana Tindak Lanjut &amp; Rujukan
                </h6>
            </div>
            <div class="card-body py-2">
                <div class="row mb-2">
                    <div class="col-md-6">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="dokter_ada_rencana_tindak_lanjut"
                                wire:model.live="ada_rencana_tindak_lanjut">
                            <label class="custom-control-label font-weight-bold" for="dokter_ada_rencana_tindak_lanjut">
                                <i class="fas fa-calendar-check mr-1 text-info"></i> Kontrol
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="dokter_ada_rujukan_faskes"
                                wire:model.live="ada_rujukan_faskes">
                            <label class="custom-control-label font-weight-bold" for="dokter_ada_rujukan_faskes">
                                <i class="fas fa-ambulance mr-1 text-info"></i> Dirujuk ke Fasyankes Lain
                            </label>
                        </div>
                    </div>
                </div>

                @if (!$ada_rencana_tindak_lanjut && !$ada_rujukan_faskes)
                    <small class="text-muted d-block">
                        Centang <strong>Kontrol</strong> atau <strong>Dirujuk ke Fasyankes Lain</strong> di
                        atas jika pasien memerlukan tindak lanjut atau rujukan eksternal.
                    </small>
                @endif

                @if ($ada_rencana_tindak_lanjut)
                    <div class="border rounded p-2 mt-2 bg-white">
                        <div class="font-weight-bold text-info mb-1">
                            <i class="fas fa-calendar-check mr-1"></i> Rencana Kontrol / Tindak Lanjut
                        </div>
                        <small class="text-muted d-block mb-2">Kontrol kembali, rujukan internal, atau tindak lanjut
                            lain setelah kunjungan ini.</small>
                        <div class="row">
                            <div class="col-md-5">
                                <x-adminlte-input name="jadwal_kontrol" label="Jadwal Kontrol" type="datetime-local"
                                    igroup-size="sm" wire:model="jadwal_kontrol" fgroup-class="mb-0">
                                    <x-slot name="bottomSlot">
                                        <small class="form-text text-muted">Waktu pasien diminta datang
                                            kembali.</small>
                                    </x-slot>
                                </x-adminlte-input>
                            </div>
                            <div class="col-md-7">
                                <x-adminlte-input name="uraian_tindak_lanjut" label="Uraian Tindak Lanjut"
                                    igroup-size="sm" wire:model="uraian_tindak_lanjut" fgroup-class="mb-0"
                                    placeholder="Mis. Kontrol pasca istirahat 1 minggu" />
                            </div>
                        </div>
                    </div>
                @endif

                <div class="border rounded p-2 mt-2 bg-light d-flex flex-wrap align-items-center" style="gap: 16px;">
                    <span class="small font-weight-bold text-secondary mb-0">Tindak Lanjut Rujukan Cepat:</span>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="dokter_rujuk_igd" wire:model="rujuk_igd">
                        <label class="custom-control-label small" for="dokter_rujuk_igd">Rujuk ke IGD</label>
                    </div>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="dokter_rujuk_faskes" wire:model="rujuk_faskes">
                        <label class="custom-control-label small" for="dokter_rujuk_faskes">Rujuk Faskes (FKTP)</label>
                    </div>
                </div>

                @if ($ada_rujukan_faskes)
                    <div class="border rounded p-2 mt-2 bg-white">
                        <div class="font-weight-bold text-info mb-1">
                            <i class="fas fa-ambulance mr-1"></i> Rujukan ke Fasyankes Lain
                        </div>
                        <small class="text-muted d-block mb-2">Rujukan eksternal beserta instruksi dan sarana
                            transportasi bila diperlukan.</small>
                        <div class="row">
                            <div class="col-md-5">
                                <x-adminlte-select name="rujukan_jenis_faskes" label="Jenis Fasyankes Tujuan"
                                    igroup-size="sm" wire:model="rujukan_jenis_faskes">
                                    <option value="">Pilih...</option>
                                    <option value="Puskesmas">Puskesmas</option>
                                    <option value="Klinik Pratama">Klinik Pratama</option>
                                    <option value="Klinik Utama">Klinik Utama</option>
                                    <option value="Rumah Sakit">Rumah Sakit</option>
                                    <option value="Dokter Praktik Mandiri">Dokter Praktik Mandiri</option>
                                    <option value="Laboratorium / Penunjang">Laboratorium / Penunjang</option>
                                    <option value="Lainnya">Lainnya</option>
                                </x-adminlte-select>
                            </div>
                            <div class="col-md-7">
                                <x-adminlte-input name="rujukan_snomed_code"
                                    label="Jenis Layanan yang Dirujuk (SNOMED CT)" igroup-size="sm"
                                    wire:model.live.debounce.600ms="snomedRujukanQuery"
                                    wire:keydown.enter.prevent="cariSnomed('rujukan')"
                                    placeholder="Cari, mis. inpatient care management...">
                                    <x-slot name="appendSlot">
                                        <button type="button" class="btn btn-primary btn-sm"
                                            wire:click="cariSnomed('rujukan')" wire:loading.attr="disabled"
                                            wire:target="cariSnomed('rujukan'),snomedRujukanQuery">
                                            <span wire:loading.remove
                                                wire:target="cariSnomed('rujukan'),snomedRujukanQuery">
                                                <i class="fas fa-search"></i> Cari
                                            </span>
                                            <span wire:loading wire:target="cariSnomed('rujukan'),snomedRujukanQuery">
                                                <span class="spinner-border spinner-border-sm" role="status"></span>
                                            </span>
                                        </button>
                                    </x-slot>
                                    @if ($rujukan_snomed_code)
                                        <x-slot name="bottomSlot">
                                            <div
                                                class="mt-2 p-2 border rounded bg-light d-flex justify-content-between align-items-center">
                                                <div class="small">
                                                    <span class="badge badge-success mr-1">Terpilih</span>
                                                    <code>{{ $rujukan_snomed_code }}</code> -
                                                    <strong>{{ $rujukan_snomed_term }}</strong>
                                                </div>
                                                <button type="button" class="btn btn-xs btn-outline-danger ml-2"
                                                    wire:click="hapusSnomed('rujukan')"
                                                    title="Hapus pilihan SNOMED CT">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </x-slot>
                                    @elseif (!$errors->has('rujukan_snomed_code'))
                                        <x-slot name="bottomSlot">
                                            <small class="form-text text-muted">Tag semantik: procedure
                                                (tindakan)</small>
                                        </x-slot>
                                    @endif
                                </x-adminlte-input>

                                @if ($snomedRujukanError)
                                    <div class="alert alert-warning py-1 px-2 mt-2 mb-2 small">
                                        {{ $snomedRujukanError }}
                                    </div>
                                @endif

                                @if (!empty($snomedRujukanResults))
                                    <div class="table-responsive mt-2 mb-3 border rounded"
                                        style="max-height: 180px; overflow-y: auto;">
                                        <table class="table table-xs table-sm table-hover mb-0 small">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Concept ID</th>
                                                    <th>Term (ID / EN)</th>
                                                    <th>Tag</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($snomedRujukanResults as $row)
                                                    @php
                                                        $snomedCode = (string) ($row['concept_id'] ?? '');
                                                        $snomedTerm = (string) ($row['term'] ?? '');
                                                        $snomedTermId = (string) ($row['term_id'] ?? '');
                                                    @endphp
                                                    <tr
                                                        @if ($snomedCode !== '') style="cursor: pointer;" wire:click="pilihSnomed({{ \Illuminate\Support\Js::from($snomedCode) }}, {{ \Illuminate\Support\Js::from($snomedTerm) }}, {{ \Illuminate\Support\Js::from($snomedTermId) }}, 'rujukan')" @endif>
                                                        <td><code>{{ $snomedCode ?: '-' }}</code></td>
                                                        <td>
                                                            <strong>{{ $snomedTermId !== '' ? $snomedTermId : ($snomedTerm ?: '-') }}</strong>
                                                            @if ($snomedTermId !== '' && $snomedTerm !== '')
                                                                <br><span class="text-muted">{{ $snomedTerm }}</span>
                                                            @endif
                                                        </td>
                                                        <td><span
                                                                class="badge badge-info">{{ $row['semantic_tag'] ?? '-' }}</span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <x-adminlte-input name="rujukan_uraian" label="Uraian Rujukan" igroup-size="sm"
                            fgroup-class="mb-0" wire:model="rujukan_uraian"
                            placeholder="Mis. Rujuk ke RS rujukan untuk rawat inap" />
                    </div>
                @endif
            </div>
        </div>

        <div class="card card-outline card-secondary mb-3">
            <div class="card-header py-2">
                <h6 class="card-title mb-0 font-weight-bold">
                    <i class="fas fa-sign-out-alt mr-1"></i> Kondisi Saat Meninggalkan Fasyankes &amp; Cara Pulang
                </h6>
            </div>
            <div class="card-body py-2">
                <small class="text-muted d-block mb-2">Keadaan umum pasien dan cara keluar ketika meninggalkan fasyankes.</small>
                <div class="row">
                    <div class="col-md-6">
                        <x-adminlte-select name="kondisi_saat_keluar" label="Kondisi Pasien" igroup-size="sm"
                            fgroup-class="mb-0" wire:model="kondisi_saat_keluar">
                            <option value="">Pilih...</option>
                            <option value="Kondisi stabil">Kondisi stabil</option>
                            <option value="Membaik">Membaik</option>
                            <option value="Tidak ada perubahan">Tidak ada perubahan</option>
                            <option value="Memburuk">Memburuk</option>
                            <option value="Meninggal">Meninggal</option>
                        </x-adminlte-select>
                    </div>
                    <div class="col-md-6">
                        <x-adminlte-select name="cara_pulang" label="Cara Keluar" igroup-size="sm"
                            fgroup-class="mb-0" wire:model="cara_pulang">
                            <option value="Pulang ke rumah">Pulang ke rumah</option>
                            <option value="Dirujuk ke faskes lain">Dirujuk ke faskes lain</option>
                            <option value="Pulang atas permintaan sendiri">Pulang atas permintaan sendiri</option>
                            <option value="Rawat Inap">Rawat Inap</option>
                            <option value="Meninggal">Meninggal</option>
                            <option value="Lain-lain">Lain-lain</option>
                        </x-adminlte-select>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-outline card-secondary mb-0">
            <div class="card-header py-2 bg-light">
                <h6 class="card-title mb-0 font-weight-bold text-primary">
                    <i class="fas fa-signature mr-1"></i> Tanda Tangan Dokter Yang Memeriksa
                </h6>
            </div>
            <div class="card-body py-2">
                <div class="row">
                    <div class="col-md-6">
                        <x-adminlte-select name="user_dokter" label="Dokter" fgroup-class="row mb-0"
                            label-class="text-left col-3" igroup-size="sm" igroup-class="col-9"
                            wire:model="user_dokter">
                            <option value="">Pilih Dokter</option>
                            @foreach ($dokters as $id => $item)
                                <option value="{{ $id }}">{{ $item }}</option>
                            @endforeach
                        </x-adminlte-select>
                    </div>
                </div>
            </div>
        </div>
        <x-slot name="footerSlot">
            <button type="button" wire:click="simpanAsesmen" wire:loading.attr="disabled"
                wire:target="simpanAsesmen" wire:confirm="Apakah anda ingin menyimpan asesmen ini ?"
                class="btn btn-sm btn-success">
                <span wire:loading.remove wire:target="simpanAsesmen">
                    <i class="fas fa-save"></i> Simpan Pemeriksaan Dokter
                </span>
                <span wire:loading wire:target="simpanAsesmen">
                    <span class="spinner-border spinner-border-sm" role="status"></span> Menyimpan ...
                </span>
            </button>
            @if ($kodebooking)
                <a href="{{ route('print.asesmen.medis.rajal', $kodebooking) }}" target="_blank"
                    class="btn btn-info btn-sm ml-1">
                    <i class="fas fa-print"></i> Print Pemeriksaan Dokter (PDF)
                </a>
            @endif
            <button type="button" wire:click="kirimBundleSatusehat" wire:loading.attr="disabled"
                wire:target="kirimBundleSatusehat"
                wire:confirm="Kirim Bundle Rawat Jalan ke SatuSehat? Pastikan data asesmen sudah disimpan terlebih dahulu."
                class="btn btn-primary btn-sm ml-1">
                <span wire:loading.remove wire:target="kirimBundleSatusehat">
                    <i class="fas fa-paper-plane mr-1"></i> Kirim Bundle SatuSehat
                </span>
                <span wire:loading wire:target="kirimBundleSatusehat">
                    <span class="spinner-border spinner-border-sm mr-1" role="status"></span> Mengirim...
                </span>
            </button>
        </x-slot>
    </x-adminlte-card>
</div>

