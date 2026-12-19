<div class="row">
    @if (flash()->message)
        <div class="col-md-12">
            <x-adminlte-alert theme="{{ flash()->class }}" title="{{ flash()->class }} !" dismissable>
                {{ flash()->message }}
            </x-adminlte-alert>
        </div>
    @endif
    <div class="col-md-12">
        <x-adminlte-card title="Cetak Label Pasien" theme="secondary" icon="fas fa-tag">
            <div class="row">
                <div class="col-md-6">
                    <x-adminlte-select wire:model='identitas' igroup-size="sm" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" name="identitas" label="Identitas">
                        <option value="norm">No RM</option>
                        <option value="nik">NIK</option>
                        <option value="noka">Nomor Kartu BPJS</option>
                    </x-adminlte-select>
                    <x-adminlte-input wire:model='noidentitas' wire:keydown.enter='cari' name="noidentitas" fgroup-class="row"
                        label-class="text-left col-4" igroup-class="col-8" label="No Identitas" igroup-size="sm"
                        placeholder="Masukkan No RM / NIK / Nomor Kartu">
                        <x-slot name="appendSlot">
                            <button type="button" wire:click='cari' class="btn btn-primary btn-sm"
                                wire:loading.attr="disabled" wire:target="cari">
                                <span wire:loading.remove wire:target="cari"><i class="fas fa-search mr-1"></i> Cari</span>
                                <span wire:loading wire:target="cari"><i class="fas fa-spinner fa-spin mr-1"></i> Mencari...</span>
                            </button>
                        </x-slot>
                    </x-adminlte-input>
                </div>
                <div class="col-md-6">
                    <div wire:loading class="col-md-12">
                        <div class="row">
                            <p class="card-text placeholder-glow col-6"></p>
                            <p class="card-text placeholder-glow col-7"></p>
                            <p class="card-text placeholder-glow col-4"></p>
                            <p class="card-text placeholder-glow col-4"></p>
                            <p class="card-text placeholder-glow col-6"></p>
                            <p class="card-text placeholder-glow col-8"></p>
                            <br>
                        </div>
                        <style>
                            .placeholder {
                                display: inline-block;
                                width: 100%;
                                height: 1em;
                                background-color: #e9ecef;
                                border-radius: 0.2rem;
                            }

                            .placeholder-glow::before {
                                content: "\00a0";
                                display: inline-block;
                                width: 100%;
                                height: 100%;
                                background-color: #e9ecef;
                                border-radius: inherit;
                                animation: glow 1.5s infinite linear;
                            }

                            @keyframes glow {
                                0% {
                                    opacity: 1;
                                }

                                50% {
                                    opacity: 0.4;
                                }

                                100% {
                                    opacity: 1;
                                }
                            }
                        </style>
                    </div>
                    <div wire:loading.remove>
                        @if ($pasien)
                            <b>Nama :</b> {{ $pasien->nama ?? '-' }} <br>
                            <b>Tgl Lahir :</b>
                            @if ($pasien->tgl_lahir)
                                {{ $pasien->tgl_lahir->locale('id')->translatedFormat('j F Y') }} ({{ $pasien->tgl_lahir->age }} th)
                            @else
                                -
                            @endif
                            <br>
                            <b>No RM :</b> {{ $pasien->norm ?? '-' }} <br>
                            <b>NIK :</b> {{ $pasien->nik ?? '-' }} <br>
                            @php
                                $rtrw = [];
                                if (filled($pasien->rt)) {
                                    $rtrw[] = 'RT ' . $pasien->rt;
                                }
                                if (filled($pasien->rw)) {
                                    $rtrw[] = 'RW ' . $pasien->rw;
                                }
                                $strAlamat = array_filter([
                                    $pasien->alamat,
                                    implode(' / ', $rtrw),
                                ], fn ($item) => filled($item));
                                $strWilayah = array_filter([
                                    $pasien->desa_id,
                                    $pasien->kecamatan_id,
                                    $pasien->kabupaten_id,
                                    $pasien->provinsi_id,
                                ], fn ($item) => filled($item));
                            @endphp
                            <b>Alamat :</b> {{ !empty($strAlamat) ? implode(', ', $strAlamat) : '-' }} <br>
                            @if (!empty($strWilayah))
                                <b>Wilayah :</b> {{ implode(', ', $strWilayah) }} <br>
                            @endif
                        @endif
                    </div>
                </div>
                @if ($pasien)
                    <div class="col-md-12">
                        <iframe src="{{ route('print.label.pasien') }}?norm={{ $pasien->norm }}"
                            frameborder="0" width="100%" height="500px"></iframe>
                    </div>
                @endif



            </div>
        </x-adminlte-card>
    </div>
</div>
