<div>
    <x-adminlte-card title="ERM SatuSehat Rawat Jalan" theme="primary" icon="fas fa-file-medical-alt">
        <x-slot name="toolsSlot">
            @if ($asesmen?->status_asesmen_perawat)
                <span class="badge badge-success mr-1">
                    <i class="fas fa-check mr-1"></i> Perawat: Sudah
                </span>
            @else
                <span class="badge badge-warning mr-1">
                    <i class="fas fa-clock mr-1"></i> Perawat: Belum
                </span>
            @endif

            @if ($asesmen?->status_asesmen_dokter)
                <span class="badge badge-success">
                    <i class="fas fa-check mr-1"></i> Dokter: Sudah
                </span>
            @else
                <span class="badge badge-warning">
                    <i class="fas fa-clock mr-1"></i> Dokter: Belum
                </span>
            @endif
        </x-slot>

        @if (!$kunjungan)
            <div class="alert alert-warning mb-0">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                Data kunjungan tidak ditemukan.
            </div>
        @else
            <form wire:submit.prevent="simpanErm">
                {{-- 1. Anamnesis, Keluhan Utama (SNOMED-CT) & Riwayat --}}
                <div class="card card-outline card-info mb-3">
                    <div class="card-header py-2">
                        <h6 class="card-title font-weight-bold mb-0">
                            <i class="fas fa-comment-medical mr-1 text-info"></i>
                            1. Anamnesis, Keluhan Utama (SNOMED-CT) &amp; Riwayat
                        </h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="row">
                            <div class="col-md-6 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Keluhan Utama <span class="text-danger">*</span></label>
                                <textarea wire:model="keluhan_utama" rows="2"
                                    class="form-control form-control-sm @error('keluhan_utama') is-invalid @enderror"
                                    placeholder="Contoh: Demam dan batuk sejak 3 hari"></textarea>
                                @error('keluhan_utama')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-3 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Kode SNOMED Keluhan</label>
                                <input type="text" wire:model="keluhan_utama_snomed_code"
                                    class="form-control form-control-sm" placeholder="Contoh: 386661006">
                            </div>
                            <div class="col-md-3 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Term SNOMED Keluhan</label>
                                <input type="text" wire:model="keluhan_utama_snomed_term"
                                    class="form-control form-control-sm" placeholder="Contoh: Fever">
                            </div>

                            <div class="col-md-6 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Riwayat Penyakit</label>
                                <textarea wire:model="riwayat_penyakit" rows="2"
                                    class="form-control form-control-sm"
                                    placeholder="Riwayat penyakit sekarang / dahulu"></textarea>
                            </div>
                            <div class="col-md-3 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Kode SNOMED Penyakit</label>
                                <input type="text" wire:model="riwayat_penyakit_snomed_code"
                                    class="form-control form-control-sm" placeholder="Kode SNOMED">
                            </div>
                            <div class="col-md-3 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Term SNOMED Penyakit</label>
                                <input type="text" wire:model="riwayat_penyakit_snomed_term"
                                    class="form-control form-control-sm" placeholder="Display SNOMED">
                            </div>

                            <div class="col-md-4 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Riwayat Alergi (AllergyIntolerance)</label>
                                <input type="text" wire:model="riwayat_alergi"
                                    class="form-control form-control-sm" placeholder="Contoh: Tidak ada / Alergi Amoxicillin">
                            </div>
                            <div class="col-md-4 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Riwayat Pengobatan</label>
                                <input type="text" wire:model="riwayat_pengobatan"
                                    class="form-control form-control-sm" placeholder="Obat yang sedang dikonsumsi">
                            </div>
                            <div class="col-md-4 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Status Psikologis</label>
                                <input type="text" wire:model="status_psikologi"
                                    class="form-control form-control-sm" placeholder="Contoh: Tenang / Cemas">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. Tanda Vital, Kesadaran & Antropometri (Observation LOINC) --}}
                <div class="card card-outline card-success mb-3">
                    <div class="card-header py-2">
                        <h6 class="card-title font-weight-bold mb-0">
                            <i class="fas fa-heartbeat mr-1 text-success"></i>
                            2. Tanda Vital, Kesadaran &amp; Antropometri (Observation LOINC)
                        </h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="row">
                            <div class="col-md-3 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Tingkat Kesadaran</label>
                                <select wire:model="tingkat_kesadaran" class="form-control form-control-sm">
                                    <option value="">-- Pilih Kesadaran --</option>
                                    <option value="Composmentis">Composmentis</option>
                                    <option value="Somnolens">Somnolens</option>
                                    <option value="Sopor / Stupor">Sopor / Stupor</option>
                                    <option value="Koma">Koma</option>
                                </select>
                            </div>
                            <div class="col-md-2 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Sistole (mmHg)</label>
                                <input type="number" step="any" wire:model="sistole" class="form-control form-control-sm" placeholder="120">
                            </div>
                            <div class="col-md-2 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Diastole (mmHg)</label>
                                <input type="number" step="any" wire:model="distole" class="form-control form-control-sm" placeholder="80">
                            </div>
                            <div class="col-md-2 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Nadi (x/mnt)</label>
                                <input type="number" step="any" wire:model="denyut_jantung" class="form-control form-control-sm" placeholder="80">
                            </div>
                            <div class="col-md-3 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Pernapasan / RR (x/mnt)</label>
                                <input type="number" step="any" wire:model="pernapasan" class="form-control form-control-sm" placeholder="20">
                            </div>

                            <div class="col-md-2 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Suhu (°C)</label>
                                <input type="number" step="0.1" wire:model="suhu" class="form-control form-control-sm" placeholder="36.5">
                            </div>
                            <div class="col-md-2 form-group mb-2">
                                <label class="small font-weight-bold mb-1">SpO2 (%)</label>
                                <input type="number" step="0.1" wire:model="spo2" class="form-control form-control-sm" placeholder="98">
                            </div>
                            <div class="col-md-2 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Berat Badan (kg)</label>
                                <input type="number" step="0.1" wire:model.live.debounce.300ms="berat_badan" class="form-control form-control-sm" placeholder="60">
                            </div>
                            <div class="col-md-3 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Tinggi Badan (cm)</label>
                                <input type="number" step="0.1" wire:model.live.debounce.300ms="tinggi_badan" class="form-control form-control-sm" placeholder="165">
                            </div>
                            <div class="col-md-3 form-group mb-2">
                                <label class="small font-weight-bold mb-1">BMI (kg/m²)</label>
                                <input type="text" wire:model="bmi" class="form-control form-control-sm bg-light" readonly placeholder="Otomatis">
                            </div>

                            <div class="col-md-6 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Pemeriksaan Fisik Perawat</label>
                                <textarea wire:model="pemeriksaan_fisik_perawat" rows="2" class="form-control form-control-sm"
                                    placeholder="Catatan pemeriksaan fisik keperawatan"></textarea>
                            </div>
                            <div class="col-md-6 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Pemeriksaan Fisik Dokter</label>
                                <textarea wire:model="pemeriksaan_fisik_dokter" rows="2" class="form-control form-control-sm"
                                    placeholder="Catatan pemeriksaan fisik dokter"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 3. Diagnosis (Condition ICD-10), Rasional Klinis & Prognosis --}}
                <div class="card card-outline card-warning mb-3">
                    <div class="card-header py-2">
                        <h6 class="card-title font-weight-bold mb-0">
                            <i class="fas fa-notes-medical mr-1 text-warning"></i>
                            3. Diagnosis (Condition ICD-10), Rasional Klinis &amp; Prognosis
                        </h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="row">
                            <div class="col-md-2 form-group mb-2">
                                <label class="small font-weight-bold mb-1">ICD-10 Primer</label>
                                <input type="text" wire:model="icd1" class="form-control form-control-sm" placeholder="Contoh: J06.9">
                            </div>
                            <div class="col-md-4 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Nama Diagnosis Primer</label>
                                <input type="text" wire:model="idc1_text" class="form-control form-control-sm" placeholder="Acute upper respiratory infection">
                            </div>
                            <div class="col-md-2 form-group mb-2">
                                <label class="small font-weight-bold mb-1">ICD-10 Sekunder</label>
                                <input type="text" wire:model="icd2" class="form-control form-control-sm" placeholder="Opsional">
                            </div>
                            <div class="col-md-4 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Nama Diagnosis Sekunder</label>
                                <input type="text" wire:model="icd2_text" class="form-control form-control-sm" placeholder="Opsional">
                            </div>

                            <div class="col-md-6 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Rasional Klinis (ClinicalImpression)</label>
                                <textarea wire:model="rasional_klinis" rows="2" class="form-control form-control-sm"
                                    placeholder="Ringkasan rasional klinis / asesmen dokter"></textarea>
                            </div>
                            <div class="col-md-2 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Prognosis</label>
                                <input type="text" wire:model="prognosis" class="form-control form-control-sm" placeholder="Contoh: Baik">
                            </div>
                            <div class="col-md-2 form-group mb-2">
                                <label class="small font-weight-bold mb-1">SNOMED Prognosis</label>
                                <input type="text" wire:model="prognosis_snomed_code" class="form-control form-control-sm" placeholder="Kode SNOMED">
                            </div>
                            <div class="col-md-2 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Term Prognosis</label>
                                <input type="text" wire:model="prognosis_snomed_term" class="form-control form-control-sm" placeholder="Display SNOMED">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 4. Tindakan (ICD-9), Rencana, Diet, Edukasi & Tindak Lanjut --}}
                <div class="card card-outline card-primary mb-3">
                    <div class="card-header py-2">
                        <h6 class="card-title font-weight-bold mb-0">
                            <i class="fas fa-clipboard-list mr-1 text-primary"></i>
                            4. Tindakan (Procedure ICD-9), Rencana, Diet, Edukasi &amp; Tindak Lanjut (CarePlan)
                        </h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="row">
                            <div class="col-md-2 form-group mb-2">
                                <label class="small font-weight-bold mb-1">ICD-9-CM</label>
                                <input type="text" wire:model="icd9" class="form-control form-control-sm" placeholder="Contoh: 89.03">
                            </div>
                            <div class="col-md-4 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Nama Tindakan (ICD-9)</label>
                                <input type="text" wire:model="icd9_text" class="form-control form-control-sm" placeholder="Interview and evaluation">
                            </div>
                            <div class="col-md-6 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Rencana Medis</label>
                                <input type="text" wire:model="rencana_medis" class="form-control form-control-sm" placeholder="Rencana terapi / tindak lanjut medis">
                            </div>

                            <div class="col-md-4 form-group mb-2">
                                <div class="custom-control custom-checkbox mb-1">
                                    <input type="checkbox" class="custom-control-input" id="ss_ada_diet" wire:model.live="ada_diet">
                                    <label class="custom-control-label small font-weight-bold" for="ss_ada_diet">Ada Instruksi Diet</label>
                                </div>
                                <input type="text" wire:model="diet_instruksi" class="form-control form-control-sm mb-1" placeholder="Instruksi diet pasien">
                                <div class="input-group input-group-sm">
                                    <input type="text" wire:model="diet_snomed_code" class="form-control" placeholder="SNOMED Diet">
                                    <input type="text" wire:model="diet_snomed_term" class="form-control" placeholder="Term Diet">
                                </div>
                            </div>

                            <div class="col-md-4 form-group mb-2">
                                <div class="custom-control custom-checkbox mb-1">
                                    <input type="checkbox" class="custom-control-input" id="ss_ada_edukasi" wire:model.live="ada_edukasi">
                                    <label class="custom-control-label small font-weight-bold" for="ss_ada_edukasi">Ada Edukasi Pasien</label>
                                </div>
                                <input type="text" wire:model="edukasi" class="form-control form-control-sm mb-1" placeholder="Materi edukasi pasien">
                                <div class="input-group input-group-sm">
                                    <input type="text" wire:model="edukasi_snomed_code" class="form-control" placeholder="SNOMED Edukasi">
                                    <input type="text" wire:model="edukasi_snomed_term" class="form-control" placeholder="Term Edukasi">
                                </div>
                            </div>

                            <div class="col-md-4 form-group mb-2">
                                <div class="custom-control custom-checkbox mb-1">
                                    <input type="checkbox" class="custom-control-input" id="ss_ada_tl" wire:model.live="ada_rencana_tindak_lanjut">
                                    <label class="custom-control-label small font-weight-bold" for="ss_ada_tl">Ada Rencana Tindak Lanjut / Kontrol</label>
                                </div>
                                <input type="date" wire:model="jadwal_kontrol" class="form-control form-control-sm mb-1">
                                <input type="text" wire:model="uraian_tindak_lanjut" class="form-control form-control-sm" placeholder="Uraian tindak lanjut / kontrol">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 5. Pemulangan & Kondisi Keluar (Encounter Finished) --}}
                <div class="card card-outline card-secondary mb-3">
                    <div class="card-header py-2">
                        <h6 class="card-title font-weight-bold mb-0">
                            <i class="fas fa-door-open mr-1 text-secondary"></i>
                            5. Pemulangan &amp; Kondisi Keluar Pasien (Encounter Finished)
                        </h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="row">
                            <div class="col-md-3 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Waktu Pulang</label>
                                <input type="datetime-local" wire:model="waktu_pulang" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-3 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Cara Pulang</label>
                                <select wire:model="cara_pulang" class="form-control form-control-sm">
                                    <option value="">-- Pilih Cara Pulang --</option>
                                    <option value="Atas Persetujuan Dokter">Atas Persetujuan Dokter</option>
                                    <option value="Dirujuk">Dirujuk</option>
                                    <option value="Atas Permintaan Sendiri">Atas Permintaan Sendiri</option>
                                    <option value="Meninggal">Meninggal</option>
                                    <option value="Lain-lain">Lain-lain</option>
                                </select>
                            </div>
                            <div class="col-md-3 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Kondisi Saat Keluar</label>
                                <select wire:model="kondisi_saat_keluar" class="form-control form-control-sm">
                                    <option value="">-- Pilih Kondisi --</option>
                                    <option value="Membaik">Membaik</option>
                                    <option value="Sembuh">Sembuh</option>
                                    <option value="Belum Sembuh">Belum Sembuh</option>
                                    <option value="Meninggal">Meninggal</option>
                                </select>
                            </div>
                            <div class="col-md-3 form-group mb-2">
                                <label class="small font-weight-bold mb-1">Keterangan Pulang</label>
                                <input type="text" wire:model="keterangan_pulang" class="form-control form-control-sm" placeholder="Catatan pemulangan">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tombol Simpan & Kirim Bundle Rawat Jalan --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center pt-2 border-top">
                    <div class="small text-muted mb-2 mb-md-0">
                        <i class="fas fa-info-circle mr-1"></i>
                        Simpan isian terlebih dahulu sebelum mengirim <strong>Bundle Rawat Jalan</strong> ke SatuSehat.
                    </div>
                    <div>
                        <button type="submit" wire:loading.attr="disabled" wire:target="simpanErm,kirimBundleRajal"
                            class="btn btn-sm btn-success mr-2">
                            <span wire:loading.remove wire:target="simpanErm">
                                <i class="fas fa-save mr-1"></i> Simpan Form ERM SatuSehat
                            </span>
                            <span wire:loading wire:target="simpanErm">
                                <i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...
                            </span>
                        </button>

                        <button type="button" wire:click="kirimBundleRajal" wire:loading.attr="disabled"
                            wire:target="simpanErm,kirimBundleRajal" class="btn btn-sm btn-primary">
                            <span wire:loading.remove wire:target="kirimBundleRajal">
                                <i class="fas fa-paper-plane mr-1"></i> Kirim Bundle Rawat Jalan
                            </span>
                            <span wire:loading wire:target="kirimBundleRajal">
                                <i class="fas fa-spinner fa-spin mr-1"></i> Mengirim Bundle...
                            </span>
                        </button>
                    </div>
                </div>
            </form>
        @endif
    </x-adminlte-card>
</div>
