<div>
    <x-adminlte-card theme="primary" title="Grafik Observasi (RM7.22-RI)" icon="fas fa-chart-line">
        @if ($kunjunganAsal && $kunjunganRanap)
            <div class="alert alert-info py-1 px-2 mb-2 text-xs">
                <i class="fas fa-link"></i>
                Terhubung dalam 1 episode:
                <b>IGD ({{ $kunjunganAsal->kode }})</b> &harr; <b>Rawat Inap ({{ $kunjunganRanap->kode }})</b>
            </div>
        @endif

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2" style="gap: 6px;">
            <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
                @if (!$readonly)
                    <button type="button" wire:click="tambah()" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Input Data Grafik
                    </button>
                @endif
                @if (count($sheets) > 1)
                    <div class="btn-group btn-group-sm" role="group">
                        @foreach ($sheets as $sheet)
                            <button type="button" wire:click="setPage({{ $sheet['page'] }})"
                                class="btn {{ $activePage === $sheet['page'] ? 'btn-dark' : 'btn-outline-secondary' }}">
                                Lembar {{ $sheet['page'] }}
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="d-flex align-items-center" style="gap: 10px;">
                <span class="text-xs">
                    <span style="color: #dc2626; font-weight: bold;">&#9679; Nadi (N)</span>
                    &nbsp;|&nbsp;
                    <span style="color: #2563eb; font-weight: bold;">&#9670; Suhu (S)</span>
                </span>
                @if ($kunjungan?->kode)
                    <a href="{{ route('print.grafik.ranap', $kunjungan->kode) }}" target="_blank"
                        class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-print"></i> Print PDF (RM7.22-RI)
                    </a>
                @endif
            </div>
        </div>

        @php
            $currentSheet = collect($sheets)->firstWhere('page', $activePage) ?? ($sheets[0] ?? null);
        @endphp

        @if ($currentSheet)
            @php
                $days = $currentSheet['days'];
                $slotMap = $currentSheet['slotMap'];
                $dayRows = $currentSheet['dayRows'];
                $slots = [6, 12, 18, 24];

                // SVG geometry (28 columns x 35 rows)
                $svgW = 840; // 28 * 30
                $svgH = 280; // 35 * 8
                $colW = 30;
                $rowH = 8;

                $nadiPts = [];
                $suhuPts = [];
                foreach ($days as $dIdx => $day) {
                    foreach ($slots as $sIdx => $slot) {
                        $cx = ($dIdx * 4 + $sIdx + 0.5) * $colW;
                        $row = $slotMap[$day . '|' . $slot] ?? null;
                        if (!$row) {
                            continue;
                        }
                        if ($row->nadi !== null) {
                            $clamped = max(40, min(180, (float) $row->nadi));
                            $cy = $svgH - (($clamped - 40) / 140) * $svgH;
                            $nadiPts[] = ['x' => $cx, 'y' => $cy, 'val' => $row->nadi, 'id' => $row->id];
                        }
                        if ($row->suhu !== null) {
                            $clamped = max(35.0, min(42.0, (float) $row->suhu));
                            $cy = $svgH - (($clamped - 35.0) / 7.0) * $svgH;
                            $suhuPts[] = ['x' => $cx, 'y' => $cy, 'val' => $row->suhu, 'id' => $row->id];
                        }
                    }
                }
            @endphp

            <div class="table-responsive mb-3">
                <table class="table table-bordered table-sm mb-0" style="min-width: 920px; font-size: 11px; border-color: #333;">
                    <thead class="bg-light">
                        <tr>
                            <th colspan="2" class="text-center align-middle" style="width: 110px;">TANGGAL</th>
                            @foreach ($days as $day)
                                <th colspan="4" class="text-center align-middle" style="min-width: 108px;">
                                    {{ \Carbon\Carbon::parse($day)->format('d/m/Y') }}
                                </th>
                            @endforeach
                        </tr>
                        <tr>
                            <th class="text-center" style="width: 55px;">N</th>
                            <th class="text-center" style="width: 55px;">S</th>
                            @foreach ($days as $day)
                                @foreach ($slots as $slot)
                                    @php $hasSlot = isset($slotMap[$day . '|' . $slot]); @endphp
                                    <th class="text-center p-0" style="width: 27px; {{ !$readonly ? 'cursor: pointer;' : '' }}"
                                        @if (!$readonly)
                                            wire:click="tambah('{{ $day }}', {{ $slot }})"
                                            title="Klik untuk input/edit {{ \Carbon\Carbon::parse($day)->format('d/m') }} jam {{ $slot }}"
                                        @endif>
                                        <span class="d-block py-1 {{ $hasSlot ? 'bg-info text-white font-weight-bold' : '' }}">
                                            {{ $slot }}
                                        </span>
                                    </th>
                                @endforeach
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Grafik Grid Row --}}
                        <tr>
                            <td class="p-0 align-top text-center bg-white" style="position: relative; height: {{ $svgH }}px;">
                                @foreach ([180, 160, 140, 120, 100, 80, 60, 40] as $idx => $nVal)
                                    <div style="position: absolute; left: 0; right: 0; top: {{ $idx * 40 }}px; transform: translateY({{ $idx === 0 ? '0' : ($idx === 7 ? '-100%' : '-50%') }}); font-size: 10px; font-weight: bold;">
                                        {{ $nVal }}
                                    </div>
                                @endforeach
                            </td>
                            <td class="p-0 align-top text-center bg-white" style="position: relative; height: {{ $svgH }}px;">
                                @foreach ([42, 41, 40, 39, 38, 37, 36, 35] as $idx => $sVal)
                                    <div style="position: absolute; left: 0; right: 0; top: {{ $idx * 40 }}px; transform: translateY({{ $idx === 0 ? '0' : ($idx === 7 ? '-100%' : '-50%') }}); font-size: 10px; font-weight: bold;">
                                        {{ $sVal }}
                                    </div>
                                @endforeach
                            </td>
                            <td colspan="28" class="p-0 bg-white" style="height: {{ $svgH }}px;">
                                <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" preserveAspectRatio="none"
                                    style="width: 100%; height: {{ $svgH }}px; display: block;">
                                    {{-- Horizontal grid lines --}}
                                    @for ($r = 0; $r <= 35; $r++)
                                        @php $y = $r * $rowH; $isMaj = ($r % 5 === 0); @endphp
                                        <line x1="0" y1="{{ $y }}" x2="{{ $svgW }}" y2="{{ $y }}"
                                            stroke="{{ $isMaj ? '#666' : '#ddd' }}" stroke-width="{{ $isMaj ? '1.2' : '0.7' }}" />
                                    @endfor
                                    {{-- Vertical grid lines --}}
                                    @for ($c = 0; $c <= 28; $c++)
                                        @php $x = $c * $colW; $isDay = ($c % 4 === 0); @endphp
                                        <line x1="{{ $x }}" y1="0" x2="{{ $x }}" y2="{{ $svgH }}"
                                            stroke="{{ $isDay ? '#444' : '#ddd' }}" stroke-width="{{ $isDay ? '1.3' : '0.7' }}" />
                                    @endfor

                                    {{-- Nadi Polyline (Red) --}}
                                    @if (count($nadiPts) > 1)
                                        <polyline fill="none" stroke="#dc2626" stroke-width="2.2"
                                            points="{{ collect($nadiPts)->map(fn($p) => $p['x'] . ',' . $p['y'])->implode(' ') }}" />
                                    @endif

                                    {{-- Suhu Polyline (Blue) --}}
                                    @if (count($suhuPts) > 1)
                                        <polyline fill="none" stroke="#2563eb" stroke-width="2.2"
                                            points="{{ collect($suhuPts)->map(fn($p) => $p['x'] . ',' . $p['y'])->implode(' ') }}" />
                                    @endif

                                    {{-- Nadi Points --}}
                                    @foreach ($nadiPts as $pt)
                                        <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="4.5" fill="#dc2626" stroke="#fff" stroke-width="1"
                                            style="{{ !$readonly ? 'cursor: pointer;' : '' }}"
                                            @if (!$readonly) wire:click="edit({{ $pt['id'] }})" @endif>
                                            <title>Nadi: {{ $pt['val'] }} x/mnt</title>
                                        </circle>
                                    @endforeach

                                    {{-- Suhu Points --}}
                                    @foreach ($suhuPts as $pt)
                                        <polygon points="{{ $pt['x'] }},{{ $pt['y'] - 5 }} {{ $pt['x'] + 5 }},{{ $pt['y'] }} {{ $pt['x'] }},{{ $pt['y'] + 5 }} {{ $pt['x'] - 5 }},{{ $pt['y'] }}"
                                            fill="#2563eb" stroke="#fff" stroke-width="1"
                                            style="{{ !$readonly ? 'cursor: pointer;' : '' }}"
                                            @if (!$readonly) wire:click="edit({{ $pt['id'] }})" @endif>
                                            <title>Suhu: {{ $pt['val'] }} °C</title>
                                        </polygon>
                                    @endforeach
                                </svg>
                            </td>
                        </tr>

                        {{-- Pernafasan --}}
                        <tr>
                            <td colspan="2" class="font-weight-bold bg-light">Pernafasan</td>
                            @foreach ($days as $day)
                                @foreach ($slots as $slot)
                                    @php $row = $slotMap[$day . '|' . $slot] ?? null; @endphp
                                    <td class="text-center p-1" style="{{ !$readonly ? 'cursor: pointer;' : '' }}"
                                        @if (!$readonly) wire:click="tambah('{{ $day }}', {{ $slot }})" @endif>
                                        {{ $row?->pernafasan ?? '' }}
                                    </td>
                                @endforeach
                            @endforeach
                        </tr>

                        {{-- Tekanan Darah (2 cells per day with diagonal) --}}
                        <tr>
                            <td colspan="2" class="font-weight-bold bg-light">Tekanan Darah</td>
                            @foreach ($days as $day)
                                @php [$bpPagi, $bpSore] = \App\Services\GrafikChartService::getDailyBpPairs($day, $slotMap); @endphp
                                <td colspan="2" class="text-center p-1"
                                    style="background: linear-gradient(to top left, transparent 49%, #999 49.5%, #999 50.5%, transparent 51%);">
                                    @if ($bpPagi['s'] || $bpPagi['d'])
                                        <div class="text-left pl-1" style="line-height: 1;"><b>{{ $bpPagi['s'] ?? '-' }}</b></div>
                                        <div class="text-right pr-1" style="line-height: 1;"><b>{{ $bpPagi['d'] ?? '-' }}</b></div>
                                    @else
                                        &nbsp;<br>&nbsp;
                                    @endif
                                </td>
                                <td colspan="2" class="text-center p-1"
                                    style="background: linear-gradient(to top left, transparent 49%, #999 49.5%, #999 50.5%, transparent 51%);">
                                    @if ($bpSore['s'] || $bpSore['d'])
                                        <div class="text-left pl-1" style="line-height: 1;"><b>{{ $bpSore['s'] ?? '-' }}</b></div>
                                        <div class="text-right pr-1" style="line-height: 1;"><b>{{ $bpSore['d'] ?? '-' }}</b></div>
                                    @else
                                        &nbsp;<br>&nbsp;
                                    @endif
                                </td>
                            @endforeach
                        </tr>

                        {{-- BB & TB --}}
                        <tr>
                            <td colspan="2" class="font-weight-bold bg-light">BB. &amp; TB</td>
                            @foreach ($days as $day)
                                @php
                                    $rowsDay = $dayRows[$day] ?? collect();
                                    $bb = $rowsDay->pluck('berat_badan')->filter(fn($v) => $v !== null)->last();
                                    $tb = $rowsDay->pluck('tinggi_badan')->filter(fn($v) => $v !== null)->last();
                                @endphp
                                <td colspan="4" class="text-center p-1">
                                    @if ($bb !== null || $tb !== null)
                                        {{ $bb !== null ? $bb . ' kg' : '-' }} / {{ $tb !== null ? $tb . ' cm' : '-' }}
                                    @endif
                                </td>
                            @endforeach
                        </tr>

                        {{-- Cairan Masuk --}}
                        <tr>
                            <td rowspan="3" class="text-center align-middle font-weight-bold bg-light">Masuk</td>
                            <td class="font-weight-bold bg-light">Per Oral</td>
                            @foreach ($days as $day)
                                @php $sumOral = ($dayRows[$day] ?? collect())->sum('cairan_masuk_oral'); @endphp
                                <td colspan="4" class="text-center p-1">{{ $sumOral > 0 ? $sumOral . ' ml' : '' }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="font-weight-bold bg-light">Per Enteral</td>
                            @foreach ($days as $day)
                                @php $sumEnteral = ($dayRows[$day] ?? collect())->sum('cairan_masuk_enteral'); @endphp
                                <td colspan="4" class="text-center p-1">{{ $sumEnteral > 0 ? $sumEnteral . ' ml' : '' }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="font-weight-bold bg-light">Lainnya</td>
                            @foreach ($days as $day)
                                @php $sumMasukLain = ($dayRows[$day] ?? collect())->sum('cairan_masuk_lainnya'); @endphp
                                <td colspan="4" class="text-center p-1">{{ $sumMasukLain > 0 ? $sumMasukLain . ' ml' : '' }}</td>
                            @endforeach
                        </tr>

                        {{-- Cairan Keluar --}}
                        <tr>
                            <td rowspan="3" class="text-center align-middle font-weight-bold bg-light">Keluar</td>
                            <td class="font-weight-bold bg-light">Kemih</td>
                            @foreach ($days as $day)
                                @php $sumKemih = ($dayRows[$day] ?? collect())->sum('cairan_keluar_kemih'); @endphp
                                <td colspan="4" class="text-center p-1">{{ $sumKemih > 0 ? $sumKemih . ' ml' : '' }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="font-weight-bold bg-light">Muntah</td>
                            @foreach ($days as $day)
                                @php $sumMuntah = ($dayRows[$day] ?? collect())->sum('cairan_keluar_muntah'); @endphp
                                <td colspan="4" class="text-center p-1">{{ $sumMuntah > 0 ? $sumMuntah . ' ml' : '' }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="font-weight-bold bg-light">Lainnya</td>
                            @foreach ($days as $day)
                                @php $sumKeluarLain = ($dayRows[$day] ?? collect())->sum('cairan_keluar_lainnya'); @endphp
                                <td colspan="4" class="text-center p-1">{{ $sumKeluarLain > 0 ? $sumKeluarLain . ' ml' : '' }}</td>
                            @endforeach
                        </tr>

                        {{-- Defekasi & Berkemih --}}
                        <tr>
                            <td colspan="2" class="font-weight-bold bg-light">Defekasi</td>
                            @foreach ($days as $day)
                                @php $def = ($dayRows[$day] ?? collect())->pluck('defekasi')->filter()->implode(', '); @endphp
                                <td colspan="4" class="text-center p-1">{{ $def }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td colspan="2" class="font-weight-bold bg-light">Berkemih</td>
                            @foreach ($days as $day)
                                @php $berk = ($dayRows[$day] ?? collect())->pluck('berkemih')->filter()->implode(', '); @endphp
                                <td colspan="4" class="text-center p-1">{{ $berk }}</td>
                            @endforeach
                        </tr>

                        {{-- Catatan --}}
                        <tr>
                            <td colspan="2" class="font-weight-bold bg-light align-top">Catatan</td>
                            @foreach ($days as $day)
                                @php
                                    $notes = ($dayRows[$day] ?? collect())
                                        ->filter(fn($r) => !empty($r->catatan))
                                        ->map(fn($r) => '[' . $r->jam_slot . ':00] ' . $r->catatan)
                                        ->implode("\n");
                                @endphp
                                <td colspan="4" class="p-1 align-top" style="white-space: pre-line; min-height: 40px;">{{ $notes }}</td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        @endif

        {{-- Riwayat Input Data --}}
        <div class="table-responsive">
            <table class="table table-bordered table-sm table-hover text-xs mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="text-center" style="width: 4%;">No</th>
                        <th>Tanggal &amp; Jam</th>
                        <th class="text-center">Nadi</th>
                        <th class="text-center">Suhu</th>
                        <th class="text-center">RR</th>
                        <th class="text-center">TD</th>
                        <th class="text-center">BB/TB</th>
                        <th>Cairan Masuk</th>
                        <th>Cairan Keluar</th>
                        <th>Catatan</th>
                        <th>Perawat</th>
                        @if (!$readonly)
                            <th class="text-center" style="width: 9%;">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $row)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>
                                <b>{{ $row->tanggal ? $row->tanggal->format('d-m-Y') : '-' }}</b>
                                (Jam {{ $row->jam_slot }})
                                @if ($row->waktu_observasi)
                                    <span class="text-muted">[{{ $row->waktu_observasi }}]</span>
                                @endif
                                @if ($row->asal_input)
                                    <span class="badge {{ $row->asal_input === 'IGD' ? 'badge-warning' : 'badge-info' }}">
                                        {{ $row->asal_input }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">{{ $row->nadi ?? '-' }}</td>
                            <td class="text-center">{{ $row->suhu !== null ? $row->suhu . '°C' : '-' }}</td>
                            <td class="text-center">{{ $row->pernafasan ?? '-' }}</td>
                            <td class="text-center">
                                {{ ($row->tekanan_darah_sistole || $row->tekanan_darah_diastole) ? ($row->tekanan_darah_sistole ?? '-') . '/' . ($row->tekanan_darah_diastole ?? '-') : '-' }}
                            </td>
                            <td class="text-center">
                                {{ ($row->berat_badan || $row->tinggi_badan) ? ($row->berat_badan ?? '-') . '/' . ($row->tinggi_badan ?? '-') : '-' }}
                            </td>
                            <td>
                                @php
                                    $inParts = [];
                                    if ($row->cairan_masuk_oral) $inParts[] = 'Oral: ' . $row->cairan_masuk_oral . 'ml';
                                    if ($row->cairan_masuk_enteral) $inParts[] = 'Enteral: ' . $row->cairan_masuk_enteral . 'ml';
                                    if ($row->cairan_masuk_lainnya) $inParts[] = ($row->cairan_masuk_lainnya_label ?: 'Lain') . ': ' . $row->cairan_masuk_lainnya . 'ml';
                                @endphp
                                {{ !empty($inParts) ? implode(', ', $inParts) : '-' }}
                            </td>
                            <td>
                                @php
                                    $outParts = [];
                                    if ($row->cairan_keluar_kemih) $outParts[] = 'Kemih: ' . $row->cairan_keluar_kemih . 'ml';
                                    if ($row->cairan_keluar_muntah) $outParts[] = 'Muntah: ' . $row->cairan_keluar_muntah . 'ml';
                                    if ($row->cairan_keluar_lainnya) $outParts[] = ($row->cairan_keluar_lainnya_label ?: 'Lain') . ': ' . $row->cairan_keluar_lainnya . 'ml';
                                @endphp
                                {{ !empty($outParts) ? implode(', ', $outParts) : '-' }}
                            </td>
                            <td>{{ $row->catatan ?: '-' }}</td>
                            <td>{{ $row->nama_perawat ?: ($row->pic ?? '-') }}</td>
                            @if (!$readonly)
                                <td class="text-center">
                                    <button type="button" wire:click="edit({{ $row->id }})" class="btn btn-xs btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" wire:click="hapus({{ $row->id }})"
                                        wire:confirm="Yakin ingin menghapus data grafik ini?"
                                        class="btn btn-xs btn-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $readonly ? 11 : 12 }}" class="text-center text-muted">Belum ada data grafik observasi pada episode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-adminlte-card>

    @if (!$readonly && $showModal)
        <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background: rgba(0,0,0,0.5); overflow-y: auto;">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-chart-line"></i>
                            {{ $itemId ? 'Edit Data Grafik (RM7.22-RI)' : 'Input Data Grafik (RM7.22-RI)' }}
                        </h5>
                        <button type="button" class="close text-white" wire:click="tutupModal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Tanggal <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control form-control-sm" wire:model="tanggal">
                                    @error('tanggal') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Jam Slot Grafik <span class="text-danger">*</span></label>
                                    <select class="form-control form-control-sm" wire:model="jam_slot">
                                        <option value="6">06:00 (Slot 6)</option>
                                        <option value="12">12:00 (Slot 12)</option>
                                        <option value="18">18:00 (Slot 18)</option>
                                        <option value="24">24:00 (Slot 24)</option>
                                    </select>
                                    @error('jam_slot') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Waktu Aktual (Opsional)</label>
                                    <input type="time" class="form-control form-control-sm" wire:model="waktu_observasi">
                                </div>
                            </div>

                            <div class="col-12"><hr class="my-1"><b class="text-xs text-primary">TANDA VITAL</b></div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Nadi (N) <small class="text-muted">(40-180)</small></label>
                                    <input type="number" class="form-control form-control-sm" wire:model="nadi" placeholder="x/mnt">
                                    @error('nadi') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Suhu (S) <small class="text-muted">(35-42 °C)</small></label>
                                    <input type="number" step="0.1" class="form-control form-control-sm" wire:model="suhu" placeholder="°C">
                                    @error('suhu') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Pernafasan (RR)</label>
                                    <input type="number" class="form-control form-control-sm" wire:model="pernafasan" placeholder="x/mnt">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Tekanan Darah (mmHg)</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control" wire:model="tekanan_darah_sistole" placeholder="Sis">
                                        <div class="input-group-prepend input-group-append"><span class="input-group-text">/</span></div>
                                        <input type="number" class="form-control" wire:model="tekanan_darah_diastole" placeholder="Dia">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Berat Badan (kg)</label>
                                    <input type="number" step="0.1" class="form-control form-control-sm" wire:model="berat_badan" placeholder="kg">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Tinggi Badan (cm)</label>
                                    <input type="number" step="0.1" class="form-control form-control-sm" wire:model="tinggi_badan" placeholder="cm">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Defekasi (BAB)</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="defekasi" placeholder="Misal: 1x">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Berkemih (BAK)</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="berkemih" placeholder="Misal: 3x / DC">
                                </div>
                            </div>

                            <div class="col-12"><hr class="my-1"><b class="text-xs text-success">CAIRAN MASUK (ml)</b></div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Per Oral (ml)</label>
                                    <input type="number" class="form-control form-control-sm" wire:model="cairan_masuk_oral" placeholder="ml">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Per Enteral (ml)</label>
                                    <input type="number" class="form-control form-control-sm" wire:model="cairan_masuk_enteral" placeholder="ml">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Label Masuk Lainnya</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="cairan_masuk_lainnya_label">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Jumlah Lainnya (ml)</label>
                                    <input type="number" class="form-control form-control-sm" wire:model="cairan_masuk_lainnya" placeholder="ml">
                                </div>
                            </div>

                            <div class="col-12"><hr class="my-1"><b class="text-xs text-danger">CAIRAN KELUAR (ml)</b></div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Kemih (ml)</label>
                                    <input type="number" class="form-control form-control-sm" wire:model="cairan_keluar_kemih" placeholder="ml">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Muntah (ml)</label>
                                    <input type="number" class="form-control form-control-sm" wire:model="cairan_keluar_muntah" placeholder="ml">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Label Keluar Lainnya</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="cairan_keluar_lainnya_label">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Jumlah Lainnya (ml)</label>
                                    <input type="number" class="form-control form-control-sm" wire:model="cairan_keluar_lainnya" placeholder="ml">
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="form-group mb-0">
                                    <label>Catatan</label>
                                    <textarea class="form-control form-control-sm" rows="2" wire:model="catatan"
                                        placeholder="Catatan tambahan observasi..."></textarea>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-0">
                                    <label>Nama Perawat</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="nama_perawat">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" wire:click="tutupModal">Tutup</button>
                        <button type="button" class="btn btn-success btn-sm" wire:click="simpan">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
