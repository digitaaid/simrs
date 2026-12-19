@php
    $countResults = count($results);
    $hasPrev = $isPageBased ? (($page ?? 1) > 1) : ($offset > 0);
    $hasNext = $total > ($offset + $limit) || ($total === $countResults && $countResults >= $limit);
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
    <small class="text-muted">
        @if ($searched)
            Menampilkan <strong>{{ $countResults }}</strong> hasil
            @if ($total > 0)
                (Total: <strong>{{ $total }}</strong>)
            @endif
        @else
            Masukkan kata kunci dan klik tombol Cari untuk memulai pencarian {{ strtoupper($type) }}.
        @endif
    </small>
</div>

<div class="table-responsive">
    <table class="table table-sm table-hover table-bordered mb-2">
        <thead class="thead-light">
            <tr>
                <th style="width: 50px;" class="text-center">#</th>
                <th style="width: 170px;">Kode</th>
                <th>Nama / Deskripsi</th>
                <th style="width: 180px;">Kategori / Sumber</th>
                <th style="width: 150px;" class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($results as $idx => $row)
                @php
                    $code = (string) (
                        $row['code']
                        ?? $row['concept_id']
                        ?? $row['kfa_code']
                        ?? $row['loinc_num']
                        ?? $row['kode']
                        ?? $row['id']
                        ?? ''
                    );
                    $name = (string) (
                        $row['display']
                        ?? $row['name']
                        ?? $row['term']
                        ?? $row['long_common_name']
                        ?? $row['nama']
                        ?? $row['description']
                        ?? $row['fsn']
                        ?? '-'
                    );
                    $displayId = trim((string) ($row['display_id'] ?? $row['term_id'] ?? ''));
                    $category = (string) (
                        $row['semantic_tag']
                        ?? $row['domain']
                        ?? $row['product_type']
                        ?? $row['scope']
                        ?? $row['class']
                        ?? $row['category']
                        ?? $row['source']
                        ?? $row['system']
                        ?? '-'
                    );
                    $sourceLabel = (string) ($row['source'] ?? '');
                    $subText = (string) (
                        $row['fsn']
                        ?? $row['nama_dagang']
                        ?? $row['component']
                        ?? $row['short_name']
                        ?? $row['keterangan']
                        ?? ''
                    );
                @endphp
                <tr wire:key="terminologi-{{ $type }}-{{ $idx }}-{{ $code }}">
                    <td class="text-center text-muted">{{ $offset + $idx + 1 }}</td>
                    <td>
                        @if ($code !== '')
                            <span class="badge badge-primary font-weight-normal text-monospace" style="font-size: 0.85em;">
                                {{ $code }}
                            </span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if ($displayId !== '')
                            <div class="font-weight-bold">
                                <span class="badge badge-success mr-1" title="Bahasa Indonesia">ID</span>
                                {{ $displayId }}
                            </div>
                            <div class="small text-dark">{{ $name }}</div>
                        @else
                            <div class="font-weight-bold">{{ $name }}</div>
                        @endif
                        @if ($subText !== '' && $subText !== $name)
                            <small class="text-muted d-block">{{ $subText }}</small>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-info">{{ $category }}</span>
                        @if ($sourceLabel !== '' && $sourceLabel !== $category)
                            <span class="badge badge-light border ml-1">{{ $sourceLabel }}</span>
                        @endif
                    </td>
                    <td class="text-center text-nowrap">
                        @if ($code !== '')
                            <button type="button" class="btn btn-xs btn-outline-primary mr-1"
                                x-on:click="copyCode('{{ addslashes($code) }}')" title="Salin Kode">
                                <i class="fas fa-copy"></i>
                                <span x-text="copiedCode === '{{ addslashes($code) }}' ? 'Tersalin' : 'Salin'"></span>
                            </button>
                            <button type="button" class="btn btn-xs btn-info"
                                wire:click="lookupCode('{{ $type }}', '{{ addslashes($code) }}')"
                                wire:loading.attr="disabled" title="Lihat Detail Lookup">
                                <i class="fas fa-eye"></i> Detail
                            </button>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">
                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                        @if ($searched)
                            Tidak ada data {{ strtoupper($type) }} yang ditemukan.
                        @else
                            Belum ada data yang ditampilkan.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($searched && ($hasPrev || $hasNext))
    <div class="d-flex justify-content-between align-items-center mt-2">
        <small class="text-muted">
            @if ($isPageBased)
                Halaman {{ $page ?? 1 }}
            @else
                Offset {{ $offset }} &ndash; {{ $offset + $countResults }}
            @endif
        </small>
        <div class="btn-group btn-group-sm">
            <button type="button" class="btn btn-default" wire:click="{{ $prevAction }}"
                @disabled(! $hasPrev) wire:loading.attr="disabled">
                <i class="fas fa-chevron-left mr-1"></i> Sebelumnya
            </button>
            <button type="button" class="btn btn-default" wire:click="{{ $nextAction }}"
                @disabled(! $hasNext) wire:loading.attr="disabled">
                Berikutnya <i class="fas fa-chevron-right ml-1"></i>
            </button>
        </div>
    </div>
@endif
