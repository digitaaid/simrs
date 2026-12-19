<div class="row">
    <x-flash-message />
    <div class="col-md-12">
        <div class="row">
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ $antrians->where('taskid', '!=', 99)->count() }}" text="Total Antrian (TaskID 0-7)"
                    theme="success" icon="fas fa-user-injured" />
            </div>
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box title="{{ $antrians->where('asesmenrajal.status_asesmen_perawat', 1)->count() }}"
                    text="Sudah Asesmen" theme="warning" icon="fas fa-user-injured" />
            </div>
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box
                    title="{{ $antrians->filter(fn($item) => $item->taskid >= 3 && $item->taskid != 99 && $item->kunjungan_id && $item->kunjungan && !($item->asesmenrajal?->status_asesmen_perawat))->count() }}"
                    text="Belum Asesmen" theme="danger" icon="fas fa-user-injured" />
            </div>
            <div class="col-lg-3 col-6">
                <x-adminlte-small-box
                    title="{{ $antrians->filter(fn($item) => $item->taskid < 3 || !$item->kunjungan_id || !$item->kunjungan)->count() }}"
                    text="Belum Kunjungan / Check-in" theme="secondary" icon="fas fa-clock" />
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <x-adminlte-card title="Data Antrian Keperawatan" theme="secondary" icon="fas fa-user-injured">
            <div class="row mb-2">
                <div class="col-md-3">
                    <x-adminlte-input wire:model.live='tanggalperiksa' type="date" name="tanggalperiksa"
                        igroup-size="sm">
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input>
                </div>
                <div class="col-md-4">
                    <x-adminlte-select wire:model.live="jadwal" name="jadwal" igroup-size="sm">
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-user-md"></i>
                            </div>
                        </x-slot>
                        <option value="">Semua Jadwal</option>
                        @foreach ($jadwals as $item)
                            <option value="{{ $item->id }}">{{ $item->namadokter }} {{ $item->namapoli }}
                                {{ $item->jampraktek }}</option>
                        @endforeach
                        <x-slot name="appendSlot">
                            <x-adminlte-button wire:click='cariantrian' wire:loading.attr="disabled"
                                wire:target="cariantrian,tanggalperiksa,jadwal,search" theme="primary" label="Pilih" />
                        </x-slot>
                    </x-adminlte-select>
                </div>
                <div class="col-md-1">
                </div>
                <div class="col-md-4">
                    <x-adminlte-input wire:model.live.debounce.500ms="search" wire:keydown.enter="caritanggal"
                        name="search" placeholder="Cari Nama / No RM / NIK / No Kartu / Kode Booking" igroup-size="sm">
                        <x-slot name="prependSlot">
                            <div class="input-group-text text-primary">
                                <i class="fas fa-search"></i>
                            </div>
                        </x-slot>
                        <x-slot name="appendSlot">
                            <x-adminlte-button wire:click='caritanggal' wire:loading.attr="disabled"
                                wire:target="caritanggal,search,tanggalperiksa,jadwal,resetFilter" theme="primary" label="Cari" />
                        </x-slot>
                    </x-adminlte-input>
                </div>
            </div>

            @if (!$tanggalperiksa && trim((string) $search) !== '')
                <div class="alert alert-info py-1 px-2 mb-2 d-flex justify-content-between align-items-center">
                    <span>
                        <i class="fas fa-history mr-1"></i>
                        Menampilkan riwayat kunjungan pasien semua waktu (maks. 100 data terbaru) untuk pencarian:
                        <strong>{{ $search }}</strong>
                    </span>
                    <button type="button" wire:click="resetFilter" wire:loading.attr="disabled"
                        class="btn btn-xs btn-light border">
                        <i class="fas fa-calendar-day mr-1"></i> Kembali ke Hari Ini
                    </button>
                </div>
            @endif

            <div wire:loading wire:target="search,tanggalperiksa,jadwal,cariantrian,caritanggal,resetFilter" class="mb-2">
                <div class="alert alert-info py-2 px-3 mb-2 d-flex align-items-center">
                    <div class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></div>
                    <span>Sedang mencari data pasien, mohon tunggu...</span>
                </div>
                @include('components.placeholder.placeholder-text')
            </div>

            <div wire:loading.remove wire:target="search,tanggalperiksa,jadwal,cariantrian,caritanggal,resetFilter">
                <div class="table-responsive">
                    <table class="table text-nowrap table-sm table-hover table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Antrian</th>
                                <th>Kodebooking</th>
                                <th>Tgl Periksa</th>
                                <th class="text-center">Aksi</th>
                                <th>Asesmen Perawat</th>
                                <th>No RM</th>
                                <th>Nama Pasien</th>
                                <th>Taskid</th>
                                <th>Jenis Pasien</th>
                                <th>Surat Kontrol</th>
                                <th class="text-right">Layanan</th>
                                <th>Unit</th>
                                <th>Dokter</th>
                                <th>PIC</th>
                                <th>Kartu BPJS</th>
                                <th>NIK</th>
                                <th>Method</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($antrians as $item)
                                @php
                                    $bisaProses = $item->kunjungan_id && $item->kunjungan && (int) $item->taskid >= 3;
                                @endphp
                                <tr wire:key="keperawatan-rajal-{{ $item->id }}"
                                    class="{{ $bisaProses ? '' : 'table-secondary text-muted' }}">
                                    <td>{{ $item->angkaantrean }}</td>
                                    <td><strong>{{ $item->nomorantrean }}</strong></td>
                                    <td>
                                        <strong>{{ $item->kodebooking }}</strong>
                                    </td>
                                    <td>{{ $item->tanggalperiksa ? \Carbon\Carbon::parse($item->tanggalperiksa)->translatedFormat('d M Y') : '-' }}</td>
                                    <td class="text-center text-nowrap align-middle">
                                        @if ($bisaProses)
                                            @if ($item->asesmenrajal?->status_asesmen_perawat)
                                                <a href="{{ route('keperawatan.rajal.proses', $item->kodebooking) }}"
                                                    class="btn btn-xs btn-success"
                                                    title="Lihat asesmen keperawatan {{ $item->kodebooking }}">
                                                    <i class="fas fa-eye mr-1"></i> Lihat
                                                </a>
                                            @else
                                                <a href="{{ route('keperawatan.rajal.proses', $item->kodebooking) }}"
                                                    class="btn btn-xs btn-primary"
                                                    title="Proses asesmen keperawatan {{ $item->kodebooking }}">
                                                    <i class="fas fa-edit mr-1"></i> Proses
                                                </a>
                                            @endif
                                        @else
                                            <span class="badge badge-secondary"
                                                title="Hanya untuk pantau estimasi pasien (belum memiliki kunjungan / masih di pendaftaran)">
                                                <i class="fas fa-eye mr-1"></i> Pantau
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if (!$bisaProses)
                                            <span class="badge badge-secondary">Belum Kunjungan</span>
                                        @elseif ($item->asesmenrajal?->status_asesmen_perawat)
                                            <span class="badge badge-success">1. Sudah</span>
                                        @else
                                            <span class="badge badge-danger">0. Belum</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->norm }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>
                                        @switch($item->taskid)
                                            @case(0)
                                                <span class="badge badge-secondary">0. Belum Checkin</span>
                                            @break

                                            @case(1)
                                                <span class="badge badge-warning">1. Menunggu Pendaftaran</span>
                                            @break

                                            @case(2)
                                                <span class="badge badge-primary">2. Proses Pendaftaran</span>
                                            @break

                                            @case(3)
                                                <span class="badge badge-warning">3. Menunggu Poliklinik</span>
                                            @break

                                            @case(4)
                                                <span class="badge badge-primary">4. Pelayanan Poliklinik</span>
                                            @break

                                            @case(5)
                                                <span class="badge badge-warning">5. Tunggu Farmasi</span>
                                            @break

                                            @case(6)
                                                <span class="badge badge-primary">6. Racik Obat</span>
                                            @break

                                            @case(7)
                                                <span class="badge badge-success">7. Selesai</span>
                                            @break

                                            @case(99)
                                                <span class="badge badge-danger">99. Batal</span>
                                            @break

                                            @default
                                                {{ $item->taskid }}
                                        @endswitch
                                    </td>
                                    <td>{{ $item->jenispasien }}</td>
                                    <td>
                                        @include('livewire.partials.surat-kontrol-status-cell', [
                                            'kunjungan' => $item->kunjungan,
                                            'isJkn' => $item->jenispasien == 'JKN',
                                        ])
                                    </td>
                                    <td class="text-right">{{ money($item->layanans->sum('harga'), 'IDR') }}</td>
                                    <td>{{ $item->kunjungan->units->nama ?? $item->namapoli }}</td>
                                    <td>{{ $item->kunjungan->dokters->namadokter ?? $item->namadokter }}</td>
                                    <td>{{ $item->pic2->name ?? 'Belum Diperiksa' }}</td>
                                    <td>{{ $item->nomorkartu }}</td>
                                    <td>{{ $item->nik }}</td>
                                    <td>{{ $item->method }}</td>
                                    <td>{{ $item->status }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="19" class="text-center text-muted py-3">
                                        Tidak ada data antrian keperawatan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </x-adminlte-card>
    </div>
</div>
