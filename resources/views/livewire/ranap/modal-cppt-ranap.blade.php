<div>
    <x-loading-overlay />
    <x-adminlte-card theme="primary" title="Catatan Perkembangan Pasien Terintegrasi (RM6-RI)" icon="fas fa-notes-medical">
        @if ($feedbackMessage && !$showModal)
            <div class="alert alert-{{ $feedbackType }} alert-dismissible fade show py-2 px-3 mb-2" role="alert">
                <i class="fas {{ $feedbackType === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle' }} mr-1"></i>
                {{ $feedbackMessage }}
                <button type="button" class="close py-1" wire:click="clearFeedback" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                <span class="badge badge-info">{{ $inputs?->count() ?? 0 }} Catatan CPPT</span>
            </div>
            <div>
                <button type="button" wire:click="inputCppt" wire:loading.attr="disabled" wire:target="inputCppt"
                    class="btn btn-sm btn-warning">
                    <span wire:loading.remove wire:target="inputCppt">
                        <i class="fas fa-plus"></i> Input CPPT
                    </span>
                    <span wire:loading wire:target="inputCppt">
                        <i class="fas fa-spinner fa-spin"></i> Membuka...
                    </span>
                </button>
                @if ($kunjungan?->kode)
                    <a href="{{ route('print.cpptranap') }}?kode={{ $kunjungan->kode }}" target="_blank"
                        class="btn btn-primary btn-sm ml-1">
                        <i class="fas fa-print"></i> Print PDF
                    </a>
                @endif
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-sm table-bordered text-sm mb-0">
                <thead class="bg-light text-center">
                    <tr>
                        <th style="width: 11%;">Tanggal, Jam</th>
                        <th style="width: 13%;">Profesional Pemberi Asuhan</th>
                        <th style="width: 32%;">
                            Hasil Asesmen Pasien dan Pemberian Pelayanan
                            <div class="font-weight-normal text-xs text-muted">
                                (SOAP, Sasaran, Nama &amp; Paraf PPA)
                            </div>
                        </th>
                        <th style="width: 20%;">
                            Instruksi PPA Termasuk Pasca Bedah / Prosedur
                        </th>
                        <th style="width: 15%;">
                            Review &amp; Verifikasi DPJP
                            <div class="font-weight-normal text-xs text-muted">
                                (Nama, Paraf, Tanggal, Jam)
                            </div>
                        </th>
                        <th style="width: 9%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($inputs as $cppt)
                        <tr wire:key="cppt-row-{{ $cppt->id }}">
                            <td class="text-center">
                                @if ($cppt->tgl_input)
                                    <div><strong>{{ \Carbon\Carbon::parse($cppt->tgl_input)->format('d-m-Y') }}</strong></div>
                                    <div class="text-xs text-muted">{{ \Carbon\Carbon::parse($cppt->tgl_input)->format('H:i') }} WIB</div>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <div><strong>{{ $cppt->profesi }}</strong></div>
                                <div class="text-xs text-muted">{{ $cppt->nama_ppa ?: $cppt->pic }}</div>
                            </td>
                            <td>
                                @if ($cppt->subjective)
                                    <div><strong>S:</strong> {!! nl2br(e($cppt->subjective)) !!}</div>
                                @endif
                                @if ($cppt->objective)
                                    <div><strong>O:</strong> {!! nl2br(e($cppt->objective)) !!}</div>
                                @endif
                                @if ($cppt->assessment)
                                    <div><strong>A:</strong> {!! nl2br(e($cppt->assessment)) !!}</div>
                                @endif
                                @if ($cppt->plan)
                                    <div><strong>P:</strong> {!! nl2br(e($cppt->plan)) !!}</div>
                                @endif
                                @if ($cppt->sasaran)
                                    <div class="mt-1"><strong>Sasaran:</strong> {!! nl2br(e($cppt->sasaran)) !!}</div>
                                @endif
                                <div class="mt-1 pt-1 border-top text-xs text-muted">
                                    PPA: <strong>{{ $cppt->nama_ppa ?: $cppt->pic }}</strong>
                                </div>
                            </td>
                            <td>{!! $cppt->instruksi ? nl2br(e($cppt->instruksi)) : '-' !!}</td>
                            <td>
                                @if ($cppt->dokter_dpjp)
                                    <div><strong>{{ $cppt->dokter_dpjp }}</strong></div>
                                @endif
                                @if ($cppt->review_dpjp)
                                    <div class="text-xs mt-1">{!! nl2br(e($cppt->review_dpjp)) !!}</div>
                                @endif
                                @if ($cppt->status_verifikasi || $cppt->verifikasi_dpjp_tgl)
                                    <span class="badge badge-success mt-1">
                                        <i class="fas fa-check"></i> Terverifikasi
                                    </span>
                                    @if ($cppt->verifikasi_dpjp_tgl)
                                        <div class="text-xs text-muted">
                                            {{ \Carbon\Carbon::parse($cppt->verifikasi_dpjp_tgl)->format('d-m-Y H:i') }} WIB
                                        </div>
                                    @endif
                                @else
                                    <span class="badge badge-secondary mt-1">Belum Verifikasi</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-warning btn-xs mb-1"
                                    wire:click="editCppt('{{ $cppt->id }}')" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                @if (!$cppt->status_verifikasi)
                                    <button type="button" class="btn btn-success btn-xs mb-1"
                                        wire:click="verifikasiDpjp('{{ $cppt->id }}')"
                                        wire:confirm="Verifikasi catatan CPPT ini sebagai DPJP?"
                                        title="Verifikasi DPJP">
                                        <i class="fas fa-check-double"></i>
                                    </button>
                                @endif
                                <button type="button" class="btn btn-danger btn-xs mb-1"
                                    wire:click="hapusCppt('{{ $cppt->id }}')"
                                    wire:confirm="Apakah anda yakin ingin menghapus data CPPT ini?" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">
                                Belum ada catatan CPPT Rawat Inap.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-slot name="footerSlot">
            <button type="button" wire:click="inputCppt" wire:loading.attr="disabled" wire:target="inputCppt"
                class="btn btn-sm btn-warning">
                <span wire:loading.remove wire:target="inputCppt">
                    <i class="fas fa-plus"></i> Input CPPT
                </span>
                <span wire:loading wire:target="inputCppt">
                    <i class="fas fa-spinner fa-spin"></i> Membuka...
                </span>
            </button>
            @if ($kunjungan?->kode)
                <a href="{{ route('print.cpptranap') }}?kode={{ $kunjungan->kode }}" target="_blank"
                    class="btn btn-primary btn-sm ml-1">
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

    {{-- Modal Input / Edit CPPT Rawat Inap (RM6-RI) --}}
    @if ($showModal)
        <x-modal size="xl" title="Form CPPT Rawat Inap (RM6-RI)" icon="fas fa-notes-medical"
            theme="warning" closeAction="tutupModal">
            @if ($errors->any())
                <div class="alert alert-danger py-2 px-3 mb-2">
                    <strong><i class="fas fa-exclamation-triangle mr-1"></i> Gagal menyimpan, periksa input berikut:</strong>
                    <ul class="mb-0 pl-3 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($feedbackMessage)
                <div class="alert alert-{{ $feedbackType }} py-2 px-3 mb-2">
                    <i class="fas {{ $feedbackType === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle' }} mr-1"></i>
                    {{ $feedbackMessage }}
                </div>
            @endif

            <div class="row">
                <div class="col-md-4">
                    <x-adminlte-input wire:model="tgl_input" type="datetime-local" igroup-size="sm"
                        id="cppt_tgl_input" name="tgl_input" label="Tanggal & Jam" />
                </div>
                <div class="col-md-4">
                    <x-adminlte-select wire:model="profesi" igroup-size="sm" id="cppt_profesi" name="profesi"
                        label="Profesional Pemberi Asuhan (PPA)">
                        <option value="">-- Pilih Profesi PPA --</option>
                        @foreach (\App\Models\CpptRanap::PROFESI_OPTIONS as $opt)
                            <option value="{{ $opt }}">{{ $opt }}</option>
                        @endforeach
                    </x-adminlte-select>
                </div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model="nama_ppa" igroup-size="sm" id="cppt_nama_ppa" name="nama_ppa"
                        label="Nama PPA (Paraf)" placeholder="Nama lengkap petugas PPA" />
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <x-adminlte-textarea igroup-size="sm" rows="3" label="Subjective (S)"
                        name="cppt_subjective" wire:model="subjective"
                        placeholder="Keluhan / data subjektif pasien..." />
                </div>
                <div class="col-md-6">
                    <x-adminlte-textarea igroup-size="sm" rows="3" label="Objective (O)"
                        name="cppt_objective" wire:model="objective"
                        placeholder="Hasil pemeriksaan fisik, TTV, penunjang..." />
                </div>
                <div class="col-md-6">
                    <x-adminlte-textarea igroup-size="sm" rows="3" label="Assessment (A)"
                        name="cppt_assessment" wire:model="assessment"
                        placeholder="Analisis / diagnosa / masalah keperawatan..." />
                </div>
                <div class="col-md-6">
                    <x-adminlte-textarea igroup-size="sm" rows="3" label="Plan (P)"
                        name="cppt_plan" wire:model="plan"
                        placeholder="Rencana asuhan / terapi / tindakan..." />
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <x-adminlte-textarea igroup-size="sm" rows="2" label="Sasaran"
                        name="cppt_sasaran" wire:model="sasaran"
                        placeholder="Sasaran asuhan yang diharapkan..." />
                </div>
                <div class="col-md-6">
                    <x-adminlte-textarea igroup-size="sm" rows="2"
                        label="Instruksi PPA Termasuk Pasca Bedah / Prosedur"
                        name="cppt_instruksi" wire:model="instruksi"
                        placeholder="Instruksi ditulis dengan rinci dan jelas..." />
                </div>
            </div>

            <hr class="my-2">
            <h6 class="font-weight-bold mb-2">Review &amp; Verifikasi DPJP</h6>
            <div class="row">
                <div class="col-md-4">
                    <x-adminlte-select wire:model="dokter_dpjp" igroup-size="sm" name="cppt_dokter_dpjp"
                        label="Dokter DPJP">
                        <option value="">-- Pilih Dokter DPJP --</option>
                        @foreach ($dokters as $namaDokter)
                            <option value="{{ $namaDokter }}">{{ $namaDokter }}</option>
                        @endforeach
                    </x-adminlte-select>
                </div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model="verifikasi_dpjp_tgl" type="datetime-local" igroup-size="sm"
                        name="cppt_verifikasi_dpjp_tgl" label="Tanggal & Jam Verifikasi DPJP" />
                </div>
                <div class="col-md-4 d-flex align-items-center">
                    <div class="custom-control custom-checkbox mt-3">
                        <input type="checkbox" class="custom-control-input" id="cppt_status_verifikasi"
                            wire:model="status_verifikasi">
                        <label class="custom-control-label" for="cppt_status_verifikasi">
                            Sudah Diverifikasi DPJP
                        </label>
                    </div>
                </div>
                <div class="col-md-12">
                    <x-adminlte-textarea igroup-size="sm" rows="2" label="Catatan Review DPJP"
                        name="cppt_review_dpjp" wire:model="review_dpjp"
                        placeholder="Catatan review / verifikasi DPJP (opsional)..." />
                </div>
            </div>

            <x-slot name="footerSlot">
                <button type="button" wire:click="tutupModal" wire:loading.attr="disabled" wire:target="simpan,tutupModal"
                    class="btn btn-sm btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="button" wire:click="simpan" wire:loading.attr="disabled" wire:target="simpan"
                    class="btn btn-sm btn-success">
                    <span wire:loading.remove wire:target="simpan">
                        <i class="fas fa-save"></i> Simpan CPPT
                    </span>
                    <span wire:loading wire:target="simpan">
                        <i class="fas fa-spinner fa-spin"></i> Menyimpan...
                    </span>
                </button>
            </x-slot>
        </x-modal>
    @endif
</div>
