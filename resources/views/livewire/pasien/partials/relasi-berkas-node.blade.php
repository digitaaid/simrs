@php
    $type = $node['node_type'] ?? 'sep';
    $children = $node['children'] ?? [];
@endphp

<div class="bpjs-tree-node">
    @if ($type === 'rujukan')
        <div class="bpjs-doc-card" style="background-color: #f0f9ff; border-color: #17a2b8;">
            <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 6px;">
                <div>
                    <span class="badge badge-info">
                        <i class="fas fa-clinic-medical mr-1"></i>Rujukan {{ $node['sumber'] ?? '-' }}
                    </span>
                    <span class="bpjs-doc-number ml-1">{{ $node['noKunjungan'] ?? '-' }}</span>
                </div>
                <div class="d-flex align-items-center" style="gap: 4px;">
                    @if (($node['sisaHari'] ?? null) !== null)
                        <span class="badge {{ $node['sisaHari'] >= 0 ? 'badge-success' : 'badge-danger' }}">
                            {{ $node['sisaHari'] >= 0 ? 'Aktif (' . $node['sisaHari'] . ' hari)' : 'Kedaluwarsa' }}
                        </span>
                    @endif
                </div>
            </div>
            <div class="bpjs-doc-meta">
                <span class="bpjs-doc-meta-item"><strong>Tgl Rujukan:</strong> {{ $node['tglKunjungan'] ?? '-' }}</span>
                @if (!empty($node['tglBerlaku']))
                    <span class="bpjs-doc-meta-item"><strong>Berlaku s.d:</strong> {{ $node['tglBerlaku'] }}</span>
                @endif
                <span class="bpjs-doc-meta-item"><strong>Perujuk:</strong> {{ $node['provPerujuk'] ?? '-' }}</span>
                <span class="bpjs-doc-meta-item"><strong>Poli Tujuan:</strong> {{ $node['poliRujukan'] ?? '-' }}</span>
                <span class="bpjs-doc-meta-item"><strong>Diagnosa:</strong> {{ $node['diagnosa'] ?? '-' }}</span>
                <span class="bpjs-doc-meta-item"><strong>Pelayanan:</strong> {{ $node['pelayanan'] ?? '-' }}</span>
            </div>
        </div>
    @elseif ($type === 'sep')
        @php
            $isActiveSep = !empty($node['is_active_sep']);
        @endphp
        <div class="bpjs-doc-card {{ $isActiveSep ? 'is-active-sep' : '' }}" style="background-color: #f4fbf6; border-color: #28a745;">
            <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 6px;">
                <div>
                    <span class="badge badge-success">
                        <i class="fas fa-file-medical-alt mr-1"></i>SEP ({{ $node['jnsPelayanan'] ?? '-' }})
                    </span>
                    <span class="bpjs-doc-number ml-1">{{ $node['noSep'] ?? '-' }}</span>
                    @if ($isActiveSep)
                        <span class="badge badge-success ml-1">SEP Kunjungan Ini</span>
                    @endif
                </div>
                <div class="d-flex align-items-center" style="gap: 4px;">
                    <span class="badge badge-light border">Kelas {{ $node['kelasRawat'] ?? '-' }}</span>
                </div>
            </div>
            <div class="bpjs-doc-meta">
                <span class="bpjs-doc-meta-item"><strong>Tgl SEP:</strong> {{ $node['tglSep'] ?? '-' }}</span>
                @if (!empty($node['tglPlgSep']) && $node['tglPlgSep'] !== '-')
                    <span class="bpjs-doc-meta-item"><strong>Tgl Pulang:</strong> {{ $node['tglPlgSep'] }}</span>
                @endif
                <span class="bpjs-doc-meta-item"><strong>Poli:</strong> {{ $node['poli'] ?? '-' }}</span>
                <span class="bpjs-doc-meta-item"><strong>Diagnosa:</strong> {{ $node['diagnosa'] ?? '-' }}</span>
                @if (!empty($node['dpjp']) && $node['dpjp'] !== '-')
                    <span class="bpjs-doc-meta-item"><strong>DPJP:</strong> {{ $node['dpjp'] }}</span>
                @endif
                @if (!empty($node['noRujukan']))
                    <span class="bpjs-doc-meta-item"><strong>No Rujukan:</strong> <span class="text-monospace">{{ $node['noRujukan'] }}</span></span>
                @endif
            </div>
        </div>
    @else
        @php
            $isSpri = !empty($node['is_spri']) || $type === 'spri';
        @endphp
        <div class="bpjs-doc-card" style="background-color: {{ $isSpri ? '#f8f5ff' : '#fffdf2' }}; border-color: {{ $isSpri ? '#6f42c1' : '#ffc107' }};">
            <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 6px;">
                <div>
                    <span class="badge {{ $isSpri ? '' : 'badge-warning' }}" @if($isSpri) style="background-color: #6f42c1; color: #fff;" @endif>
                        <i class="fas {{ $isSpri ? 'fa-bed' : 'fa-calendar-check' }} mr-1"></i>{{ $node['namaJnsKontrol'] ?? ($isSpri ? 'SPRI' : 'Surat Kontrol') }}
                    </span>
                    <span class="bpjs-doc-number ml-1">{{ $node['noSuratKontrol'] ?? '-' }}</span>
                </div>
                <div class="d-flex align-items-center" style="gap: 4px;">
                    <span class="badge {{ ($node['terbitSEP'] ?? '') === 'Belum' ? 'badge-success' : 'badge-secondary' }}">
                        Terbit SEP: {{ $node['terbitSEP'] ?? '-' }}
                    </span>
                </div>
            </div>
            <div class="bpjs-doc-meta">
                <span class="bpjs-doc-meta-item"><strong>Tgl Rencana:</strong> {{ $node['tglRencanaKontrol'] ?? '-' }}</span>
                <span class="bpjs-doc-meta-item"><strong>Tgl Terbit:</strong> {{ $node['tglTerbitKontrol'] ?? '-' }}</span>
                <span class="bpjs-doc-meta-item"><strong>Poli Tujuan:</strong> {{ $node['poliTujuan'] ?? '-' }}</span>
                <span class="bpjs-doc-meta-item"><strong>Dokter:</strong> {{ $node['namaDokter'] ?? '-' }}</span>
                @if (!empty($node['noSepAsalKontrol']))
                    <span class="bpjs-doc-meta-item"><strong>SEP Asal:</strong> <span class="text-monospace">{{ $node['noSepAsalKontrol'] }}</span></span>
                @endif
            </div>
        </div>
    @endif

    @if (!empty($children))
        <div class="bpjs-tree-children">
            @foreach ($children as $child)
                <div class="bpjs-tree-child-wrap">
                    @include('livewire.pasien.partials.relasi-berkas-node', ['node' => $child])
                </div>
            @endforeach
        </div>
    @endif
</div>
