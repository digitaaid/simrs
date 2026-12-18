<div>
    <x-adminlte-card theme="primary" title="Resume Keperawatan Pasien Pulang Rawat Inap (RM12-RI)" icon="fas fa-file-medical">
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
                    {{ $resume ? 'Edit Resume Keperawatan (RM12-RI)' : 'Isi Resume Keperawatan (RM12-RI)' }}
                </button>
                @if ($resume)
                    <button type="button" wire:click="hapus"
                        wire:confirm="Yakin ingin menghapus Resume Keperawatan ini?"
                        class="btn btn-sm btn-danger ml-1">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                @endif
                @if ($kunjungan?->kode)
                    <a href="{{ route('print.resume.keperawatan.ranap', $kunjungan->kode) }}" target="_blank"
                        class="btn btn-outline-primary btn-sm ml-1">
                        <i class="fas fa-print"></i> Print PDF (RM12-RI)
                    </a>
                @endif
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-sm text-sm mb-0">
                <tr>
                    <td style="width: 22%;"><strong>Tgl Keluar / Jam</strong></td>
                    <td style="width: 28%;">
                        {{ $resume?->tgl_keluar ? $resume->tgl_keluar->format('d-m-Y') : '-' }} /
                        {{ $resume?->jam_keluar ? $resume->jam_keluar . ' WIB' : '-' }}
                    </td>
                    <td style="width: 20%;"><strong>Ruang Rawat / DPJP</strong></td>
                    <td style="width: 30%;">
                        {{ $resume?->ruang_rawat ?: '-' }} / {{ $resume?->dokter_dpjp ?: ($kunjungan?->dokters?->nama ?? '-') }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Keadaan Saat Pulang</strong></td>
                    <td colspan="3">
                        Suhu: {{ $resume?->suhu ?: '-' }} °C |
                        Nadi: {{ $resume?->nadi ?: '-' }} x/mnt |
                        RR: {{ $resume?->rr ?: '-' }} x/mnt |
                        TD: {{ $resume?->td ?: '-' }} mmHg
                    </td>
                </tr>
                <tr>
                    <td><strong>Diet / BAB / BAK</strong></td>
                    <td colspan="3">
                        Diet: {{ count($resume?->diet_nutrisi ?? []) ? implode(', ', $resume->diet_nutrisi) : '-' }} |
                        BAB: {{ count($resume?->bab ?? []) ? implode(', ', $resume->bab) : '-' }} |
                        BAK: {{ count($resume?->bak ?? []) ? implode(', ', $resume->bak) : '-' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Luka / Mobilisasi / Alat</strong></td>
                    <td colspan="3">
                        Luka: {{ count($resume?->luka_operasi ?? []) ? implode(', ', $resume->luka_operasi) : '-' }} |
                        Mobilisasi: {{ count($resume?->transfer_mobilisasi ?? []) ? implode(', ', $resume->transfer_mobilisasi) : '-' }} |
                        Alat Bantu: {{ count($resume?->alat_bantu ?? []) ? implode(', ', $resume->alat_bantu) : '-' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Edukasi Diberikan</strong></td>
                    <td colspan="3">{{ count($resume?->edukasi ?? []) ? implode(', ', $resume->edukasi) : '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Diagnosa Keperawatan</strong></td>
                    <td colspan="3">
                        @php $diag = array_filter($resume?->diagnosa_keperawatan ?? []); @endphp
                        {{ count($diag) ? implode('; ', $diag) : '-' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Anjuran Perawatan Khusus</strong></td>
                    <td colspan="3">
                        @php $anj = array_filter($resume?->anjuran_perawatan ?? []); @endphp
                        {{ count($anj) ? implode('; ', $anj) : '-' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Perawat/Bidan &amp; Penerima</strong></td>
                    <td colspan="3">
                        Diserahkan: {{ $resume?->perawat_bidan ?: '-' }} |
                        Diterima: {{ $resume?->penerima_keluarga ?: '-' }}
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
                        <h5 class="modal-title"><i class="fas fa-file-medical"></i> Resume Keperawatan Pasien Pulang Rawat Inap (RM12-RI)</h5>
                        <button type="button" class="close text-white" wire:click="tutupModal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="max-height: 78vh; overflow-y: auto;">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Tgl Keluar <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control form-control-sm" wire:model="tgl_keluar">
                                    @error('tgl_keluar') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Jam Keluar</label>
                                    <input type="time" class="form-control form-control-sm" wire:model="jam_keluar">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Ruang Rawat / Kelas</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="ruang_rawat">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Dokter DPJP</label>
                                    <select class="form-control form-control-sm" wire:model="dokter_dpjp">
                                        <option value="">-- Pilih Dokter --</option>
                                        @foreach ($dokters as $namaDokter)
                                            <option value="{{ $namaDokter }}">{{ $namaDokter }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- 1. KEADAAN UMUM --}}
                        <hr class="my-2">
                        <h6 class="text-primary font-weight-bold">1. KEADAAN UMUM</h6>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group"><label>Suhu (°C)</label><input type="text" class="form-control form-control-sm" wire:model="suhu"></div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group"><label>Nadi (x/mnt)</label><input type="text" class="form-control form-control-sm" wire:model="nadi"></div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group"><label>RR (x/mnt)</label><input type="text" class="form-control form-control-sm" wire:model="rr"></div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group"><label>TD (mmHg)</label><input type="text" class="form-control form-control-sm" wire:model="td" placeholder="120/80"></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <label class="mb-1">Diet / Nutrisi</label>
                                <div class="d-flex flex-wrap">
                                    @foreach (['Oral', 'NGT', 'Diet Khusus', 'Batasan Cairan'] as $opt)
                                        <div class="custom-control custom-checkbox mr-3">
                                            <input class="custom-control-input" type="checkbox" id="diet_{{ $loop->index }}" value="{{ $opt }}" wire:model="diet_nutrisi">
                                            <label class="custom-control-label" for="diet_{{ $loop->index }}">{{ $opt }}</label>
                                        </div>
                                    @endforeach
                                </div>
                                <input type="text" class="form-control form-control-sm mt-1" wire:model="diet_khusus_ket" placeholder="Jelaskan diet khusus (jika ada)">
                            </div>
                            <div class="col-md-6">
                                <label class="mb-1">BAB</label>
                                <div class="d-flex flex-wrap">
                                    @foreach (['Normal', 'Ileostomy/Colostomy', 'Inkotensia Urine', 'Inkotensia Alvi'] as $opt)
                                        <div class="custom-control custom-checkbox mr-3">
                                            <input class="custom-control-input" type="checkbox" id="bab_{{ $loop->index }}" value="{{ $opt }}" wire:model="bab">
                                            <label class="custom-control-label" for="bab_{{ $loop->index }}">{{ $opt }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="mb-1">BAK</label>
                                <div class="d-flex flex-wrap">
                                    @foreach (['Normal', 'Kateter'] as $opt)
                                        <div class="custom-control custom-checkbox mr-3">
                                            <input class="custom-control-input" type="checkbox" id="bak_{{ $loop->index }}" value="{{ $opt }}" wire:model="bak">
                                            <label class="custom-control-label" for="bak_{{ $loop->index }}">{{ $opt }}</label>
                                        </div>
                                    @endforeach
                                </div>
                                <input type="text" class="form-control form-control-sm mt-1" wire:model="kateter_tgl" placeholder="Tanggal pemasangan terakhir kateter (jika ada)">
                            </div>
                            <div class="col-md-6">
                                <label class="mb-1">Luka / Luka Operasi</label>
                                <div class="d-flex flex-wrap">
                                    @foreach (['Bersih', 'Kering', 'Ada cairan luka'] as $opt)
                                        <div class="custom-control custom-checkbox mr-3">
                                            <input class="custom-control-input" type="checkbox" id="luka_{{ $loop->index }}" value="{{ $opt }}" wire:model="luka_operasi">
                                            <label class="custom-control-label" for="luka_{{ $loop->index }}">{{ $opt }}</label>
                                        </div>
                                    @endforeach
                                </div>
                                <input type="text" class="form-control form-control-sm mt-1" wire:model="luka_cairan_ket" placeholder="Jelaskan cairan luka (jika ada)">
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="mb-1">Transfer &amp; Mobilisasi</label>
                                <div class="d-flex flex-wrap">
                                    @foreach (['Mandiri', 'Dibantu sebagian', 'Dibantu penuh'] as $opt)
                                        <div class="custom-control custom-checkbox mr-3">
                                            <input class="custom-control-input" type="checkbox" id="mob_{{ $loop->index }}" value="{{ $opt }}" wire:model="transfer_mobilisasi">
                                            <label class="custom-control-label" for="mob_{{ $loop->index }}">{{ $opt }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="mb-1">Alat Bantu</label>
                                <div class="d-flex flex-wrap">
                                    @foreach (['Tongkat', 'Kursi Roda', 'Trolley/kereta dorong', 'Lain-lain'] as $opt)
                                        <div class="custom-control custom-checkbox mr-3">
                                            <input class="custom-control-input" type="checkbox" id="alat_{{ $loop->index }}" value="{{ $opt }}" wire:model="alat_bantu">
                                            <label class="custom-control-label" for="alat_{{ $loop->index }}">{{ $opt }}</label>
                                        </div>
                                    @endforeach
                                </div>
                                <input type="text" class="form-control form-control-sm mt-1" wire:model="alat_bantu_lain" placeholder="Sebutkan alat bantu lain (jika ada)">
                            </div>
                        </div>

                        {{-- Khusus Kebidanan --}}
                        <hr class="my-2">
                        <h6 class="text-primary font-weight-bold">Diisi oleh Bidan (Khusus Pasien Kebidanan - Opsional)</h6>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Kontra Uterus</label>
                                    <select class="form-control form-control-sm" wire:model="kontra_uterus">
                                        <option value="Tidak">Tidak</option>
                                        <option value="Ya">Ya</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group"><label>Tinggi Fundus Uteri</label><input type="text" class="form-control form-control-sm" wire:model="tinggi_fundus_uteri"></div>
                            </div>
                            <div class="col-md-3">
                                <label class="mb-1">Vulva</label>
                                <div class="d-flex flex-wrap">
                                    @foreach (['Bersih', 'Kotor', 'Bengkak'] as $opt)
                                        <div class="custom-control custom-checkbox mr-2">
                                            <input class="custom-control-input" type="checkbox" id="vulva_{{ $loop->index }}" value="{{ $opt }}" wire:model="vulva">
                                            <label class="custom-control-label" for="vulva_{{ $loop->index }}">{{ $opt }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Luka Perineum</label>
                                    <select class="form-control form-control-sm" wire:model="luka_perineum">
                                        <option value="">-- Pilih --</option>
                                        <option value="Kering">Kering</option>
                                        <option value="Basah">Basah</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Lochea</label>
                                    <select class="form-control form-control-sm" wire:model="lochea_jumlah">
                                        <option value="">-- Pilih --</option>
                                        <option value="Banyak">Banyak</option>
                                        <option value="Sedikit">Sedikit</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group"><label>Warna Lochea</label><input type="text" class="form-control form-control-sm" wire:model="lochea_warna"></div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group"><label>Bau Lochea</label><input type="text" class="form-control form-control-sm" wire:model="lochea_bau"></div>
                            </div>
                        </div>

                        {{-- 2. EDUKASI --}}
                        <hr class="my-2">
                        <h6 class="text-primary font-weight-bold">2. EDUKASI / PENYULUHAN KESEHATAN YANG DIBERIKAN</h6>
                        <div class="row">
                            @foreach ($edukasiOptions as $idx => $opt)
                                <div class="col-md-4">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="edu_{{ $idx }}" value="{{ $opt }}" wire:model="edukasi">
                                        <label class="custom-control-label" for="edu_{{ $idx }}">{{ $opt }}</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- 3. DIAGNOSA & 4. ANJURAN --}}
                        <hr class="my-2">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-primary font-weight-bold">3. DIAGNOSA KEPERAWATAN SELAMA DIRAWAT</h6>
                                @foreach (['a', 'b', 'c', 'd'] as $k)
                                    <div class="input-group input-group-sm mb-1">
                                        <div class="input-group-prepend"><span class="input-group-text">{{ $k }}.</span></div>
                                        <input type="text" class="form-control" wire:model="diagnosa_keperawatan.{{ $k }}">
                                    </div>
                                @endforeach
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-primary font-weight-bold">4. ANJURAN PERAWATAN KHUSUS SETELAH PULANG</h6>
                                @foreach (['a', 'b', 'c', 'd'] as $k)
                                    <div class="input-group input-group-sm mb-1">
                                        <div class="input-group-prepend"><span class="input-group-text">{{ $k }}.</span></div>
                                        <input type="text" class="form-control" wire:model="anjuran_perawatan.{{ $k }}">
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- 5. MANAJEMEN NYERI --}}
                        <hr class="my-2">
                        <h6 class="text-primary font-weight-bold">5. MANAJEMEN NYERI</h6>
                        <div class="row">
                            <div class="col-md-4"><div class="form-group"><label>Obat yang diminum / anti nyeri</label><input type="text" class="form-control form-control-sm" wire:model="nyeri_obat"></div></div>
                            <div class="col-md-4"><div class="form-group"><label>Efek samping yang mungkin timbul</label><input type="text" class="form-control form-control-sm" wire:model="nyeri_efek_samping"></div></div>
                            <div class="col-md-4"><div class="form-group"><label>Bila nyeri bertambah berat segera ke RS</label><input type="text" class="form-control form-control-sm" wire:model="nyeri_bertambah"></div></div>
                        </div>

                        {{-- 6. BARANG & HASIL PEMERIKSAAN --}}
                        <hr class="my-2">
                        <h6 class="text-primary font-weight-bold">6. BARANG DAN HASIL PEMERIKSAAN YANG DISERAHKAN</h6>
                        <div class="row">
                            <div class="col-md-6">
                                @foreach ([
                                    'lab' => 'a. Hasil Lab (Lembar)',
                                    'rontgen' => 'b. Foto Rontgen (Lembar)',
                                    'ct_scan' => 'CT Scan (Lembar)',
                                    'mri_mra' => 'MRI / MRA (Lembar)',
                                    'usg' => 'c. Hasil USG (Lembar)',
                                    'surat_sakit' => 'd. Surat Keterangan Sakit (Lembar)',
                                    'lainnya' => 'e. Lainnya',
                                ] as $field => $lbl)
                                    <div class="form-group row mb-1">
                                        <label class="col-sm-6 col-form-label col-form-label-sm">{{ $lbl }}</label>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control form-control-sm" wire:model="barang_diserahkan.{{ $field }}">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="col-md-6">
                                @foreach ([
                                    'surat_asuransi' => 'f. Surat Asuransi',
                                    'resume_pulang' => 'g. Resume Pasien Pulang',
                                    'buku_bayi' => 'h. Buku Bayi',
                                    'kartu_gol_darah_bayi' => 'i. Kartu Gol. Darah Bayi',
                                    'surat_lahir' => 'j. Surat Keterangan Lahir',
                                ] as $field => $lbl)
                                    <div class="form-group row mb-1">
                                        <label class="col-sm-6 col-form-label col-form-label-sm">{{ $lbl }}</label>
                                        <div class="col-sm-6">
                                            <select class="form-control form-control-sm" wire:model="barang_diserahkan.{{ $field }}">
                                                <option value="Tidak">Tidak</option>
                                                <option value="Ya">Ya</option>
                                            </select>
                                        </div>
                                    </div>
                                @endforeach
                                <div class="form-group row mb-1">
                                    <label class="col-sm-6 col-form-label col-form-label-sm">k. Bayi diserahkan oleh</label>
                                    <div class="col-sm-6">
                                        <input type="text" class="form-control form-control-sm" wire:model="barang_diserahkan.bayi_diserahkan_oleh">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 7. RENCANA KONTROL --}}
                        <hr class="my-2">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <h6 class="text-primary font-weight-bold mb-0">7. RENCANA KONTROL SELANJUTNYA</h6>
                            <button type="button" wire:click="tambahBarisKontrol" class="btn btn-xs btn-outline-primary">
                                <i class="fas fa-plus"></i> Tambah Baris
                            </button>
                        </div>
                        <table class="table table-bordered table-sm text-sm">
                            <thead class="bg-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Hari</th>
                                    <th>Jam</th>
                                    <th>Poliklinik yang dituju</th>
                                    <th>Bagian</th>
                                    <th style="width: 5%;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rencana_kontrol as $i => $rk)
                                    <tr>
                                        <td><input type="date" class="form-control form-control-sm" wire:model="rencana_kontrol.{{ $i }}.tanggal"></td>
                                        <td><input type="text" class="form-control form-control-sm" wire:model="rencana_kontrol.{{ $i }}.hari" placeholder="Senin"></td>
                                        <td><input type="time" class="form-control form-control-sm" wire:model="rencana_kontrol.{{ $i }}.jam"></td>
                                        <td><input type="text" class="form-control form-control-sm" wire:model="rencana_kontrol.{{ $i }}.poliklinik"></td>
                                        <td><input type="text" class="form-control form-control-sm" wire:model="rencana_kontrol.{{ $i }}.bagian"></td>
                                        <td class="text-center">
                                            <button type="button" wire:click="hapusBarisKontrol({{ $i }})" class="btn btn-xs btn-danger"><i class="fas fa-times"></i></button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        {{-- PENYERAHAN --}}
                        <hr class="my-2">
                        <div class="row">
                            <div class="col-md-3"><div class="form-group"><label>Tanggal Penyerahan</label><input type="date" class="form-control form-control-sm" wire:model="tgl_penyerahan"></div></div>
                            <div class="col-md-2"><div class="form-group"><label>Jam</label><input type="time" class="form-control form-control-sm" wire:model="jam_penyerahan"></div></div>
                            <div class="col-md-3"><div class="form-group"><label>Diserahkan (Perawat / Bidan)</label><input type="text" class="form-control form-control-sm" wire:model="perawat_bidan"></div></div>
                            <div class="col-md-4"><div class="form-group"><label>Diterima (Pasien / Penanggung Jawab)</label><input type="text" class="form-control form-control-sm" wire:model="penerima_keluarga"></div></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" wire:click="tutupModal">Tutup</button>
                        <button type="button" class="btn btn-success btn-sm" wire:click="simpan">
                            <i class="fas fa-save"></i> Simpan Resume Keperawatan (RM12-RI)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
