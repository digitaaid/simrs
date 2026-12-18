<?php

namespace App\Livewire\Rajal;

use App\Exports\LaporanPendaftaranExport;
use App\Models\Antrian;
use App\Models\JadwalDokter;
use App\Models\Kunjungan;
use App\Models\SuratKontrol;
use Carbon\Carbon;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class PendaftaranRajal extends Component
{
    public $tanggalperiksa, $jadwal;
    public $search = '';
    public $filterJenis = '';
    public $filterStatus = '';
    public string $sortBy = 'taskid';
    public string $sortDirection = 'asc';
    public bool $showLaporanModal = false;
    public array $laporanData = [];
    public array $analisaDokter = [];
    public array $selectedDokters = [];
    public string $adminJaga = '';
    public string $perawatJaga = '';

    public function mount()
    {
        $this->tanggalperiksa = request('tanggalperiksa', now()->format('Y-m-d'));
        $this->jadwal = request('jadwal');
    }

    public function updatedTanggalperiksa()
    {
        $this->jadwal = null;
    }

    public function setHariIni()
    {
        $this->tanggalperiksa = now()->format('Y-m-d');
        $this->jadwal = null;
    }

    public function prevTanggal()
    {
        $base = $this->tanggalperiksa ? Carbon::parse($this->tanggalperiksa) : now();
        $this->tanggalperiksa = $base->subDay()->format('Y-m-d');
        $this->jadwal = null;
    }

    public function nextTanggal()
    {
        $base = $this->tanggalperiksa ? Carbon::parse($this->tanggalperiksa) : now();
        $this->tanggalperiksa = $base->addDay()->format('Y-m-d');
        $this->jadwal = null;
    }

    public function setFilterJenis(string $jenis = '')
    {
        $this->filterJenis = $this->filterJenis === $jenis ? '' : $jenis;
    }

    public function setFilterStatus(string $status = '')
    {
        $this->filterStatus = $this->filterStatus === $status ? '' : $status;
    }

    public function sort(string $field): void
    {
        if (! in_array($field, ['nomorantrean', 'taskid'], true)) {
            return;
        }

        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function resetFilter()
    {
        $this->tanggalperiksa = now()->format('Y-m-d');
        $this->jadwal = null;
        $this->search = '';
        $this->filterJenis = '';
        $this->filterStatus = '';
        $this->sortBy = 'taskid';
        $this->sortDirection = 'asc';
    }

    public function caritanggal()
    {
        if (trim((string) $this->search) !== '') {
            $this->tanggalperiksa = null;
            $this->jadwal = null;
        } elseif (! $this->tanggalperiksa) {
            $this->tanggalperiksa = now()->format('Y-m-d');
        }
    }

    public function toggleKunjunganFlag(int $kunjunganId, string $field): void
    {
        if (! in_array($field, ['frista', 'fingerprint', 'kessan'], true)) {
            return;
        }

        try {
            $kunjungan = Kunjungan::findOrFail($kunjunganId);
            $newValue = ! (bool) $kunjungan->{$field};
            $kunjungan->update([$field => $newValue]);

            $labelMap = [
                'frista' => 'Frista',
                'fingerprint' => 'Fingerprint',
                'kessan' => 'KESSAN',
            ];
            $statusText = $newValue ? 'ditandai' : 'dibatalkan';
            $this->dispatch('app-notify', type: 'success', title: 'Status Diperbarui', message: ($labelMap[$field] ?? $field) . " {$statusText}.");
        } catch (\Throwable $th) {
            $this->dispatch('app-notify', type: 'error', title: 'Gagal Memperbarui', message: $th->getMessage());
        }
    }

    public function bukaLaporanModal(): void
    {
        $tanggal = $this->tanggalperiksa ?: now()->format('Y-m-d');
        $antrians = Antrian::where('tanggalperiksa', $tanggal)
            ->when($this->jadwal, fn ($q) => $q->where('jadwal_id', $this->jadwal))
            ->where('taskid', '!=', 99)
            ->with([
                'kunjungan.dokters',
                'kunjungan.units',
                'kunjungan.suratKontrol',
                'layanans',
                'asesmenrajal',
                'resepobat',
                'resepfarmasi',
                'pic1',
                'pic2',
            ])
            ->get();

        $tindakanKlasifikasi = [
            'Prosedur Non Bedah',
            'Prosedur Bedah',
            'Keperawatan',
            'Rehabilitasi',
            'Pelayanan Darah',
        ];

        $jadwalInfo = $this->jadwal ? JadwalDokter::find($this->jadwal) : null;
        $byDokter = [];

        foreach ($antrians as $item) {
            $dokterNama = $item->kunjungan?->dokters?->namadokter
                ?? $item->kunjungan?->dokters?->nama
                ?? $item->namadokter
                ?? 'Tanpa Dokter';
            $jamPraktek = trim((string) ($item->jampraktek ?? ''));
            $groupKey = $jamPraktek !== '' ? "{$dokterNama} ({$jamPraktek})" : $dokterNama;

            if (! isset($byDokter[$groupKey])) {
                $byDokter[$groupKey] = [
                    'nama' => $dokterNama,
                    'jampraktek' => $jamPraktek,
                    'total' => 0,
                    'bpjs' => 0,
                    'umum' => 0,
                    'frista' => 0,
                    'finger' => 0,
                    'mjkn' => 0,
                    'prb' => 0,
                    'srb' => 0,
                    'skdp' => 0,
                    'rujuk_rs' => 0,
                    'rujuk_igd' => 0,
                    'rujuk_faskes' => 0,
                    'tindakan' => 0,
                    'post_ranap' => 0,
                    'iterasi' => 0,
                    'kessan' => 0,
                ];
            }

            $kunjungan = $item->kunjungan;
            $sk = $kunjungan?->suratKontrol;
            $asesmen = $item->asesmenrajal;
            $isBpjs = $item->jenispasien === 'JKN';

            $byDokter[$groupKey]['total']++;
            $isBpjs ? $byDokter[$groupKey]['bpjs']++ : $byDokter[$groupKey]['umum']++;

            if ($kunjungan?->frista) {
                $byDokter[$groupKey]['frista']++;
            }
            if ($kunjungan?->fingerprint) {
                $byDokter[$groupKey]['finger']++;
            }
            if ($item->method === 'Mobile JKN') {
                $byDokter[$groupKey]['mjkn']++;
            }
            if ($sk && $sk->isTidakKontrol() && $sk->alasan_tidak_kontrol === 'Rujuk Balik (PRB)') {
                $byDokter[$groupKey]['prb']++;
            }
            if ($sk && $sk->isDibuat()) {
                $byDokter[$groupKey]['skdp']++;
            }
            if ($sk && $sk->isTidakKontrol() && $sk->alasan_tidak_kontrol === 'Dirujuk ke RS Lain') {
                $byDokter[$groupKey]['rujuk_rs']++;
            }
            if ($asesmen?->rujuk_igd) {
                $byDokter[$groupKey]['rujuk_igd']++;
            }
            if ($asesmen?->rujuk_faskes) {
                $byDokter[$groupKey]['rujuk_faskes']++;
            }

            $hasTindakan = $item->layanans->contains(fn ($l) => in_array($l->klasifikasi, $tindakanKlasifikasi, true))
                || trim((string) ($asesmen?->icd9 ?? '')) !== ''
                || trim((string) ($asesmen?->tindakan_medis ?? '')) !== '';
            if ($hasTindakan) {
                $byDokter[$groupKey]['tindakan']++;
            }

            if ($kunjungan?->cara_masuk === 'inp') {
                $byDokter[$groupKey]['post_ranap']++;
            }
            if ((int) ($item->resepobat?->iterasi ?? 0) > 0 || (int) ($item->resepfarmasi?->iterasi ?? 0) > 0) {
                $byDokter[$groupKey]['iterasi']++;
            }
            if ($kunjungan?->kessan) {
                $byDokter[$groupKey]['kessan']++;
            }
        }

        foreach (array_keys($byDokter) as $dokterKey) {
            if (! array_key_exists($dokterKey, $this->analisaDokter)) {
                $this->analisaDokter[$dokterKey] = '';
            }
        }

        $admins = $antrians->pluck('pic1.name')->filter()->unique()->values()->all();
        $perawats = $antrians->map(fn ($a) => $a->asesmenrajal?->pic_perawat ?: $a->pic2?->name)
            ->filter()
            ->unique()
            ->values()
            ->all();

        if ($this->adminJaga === '' && ! empty($admins)) {
            $this->adminJaga = implode(', ', $admins);
        }
        if ($this->perawatJaga === '' && ! empty($perawats)) {
            $this->perawatJaga = implode(', ', $perawats);
        }

        $carbonDate = Carbon::parse($tanggal)->locale('id');
        $this->laporanData = [
            'hari' => $carbonDate->translatedFormat('l'),
            'tanggal' => $carbonDate->format('d/m/Y'),
            'jadwal_label' => $jadwalInfo ? "{$jadwalInfo->namapoli} ({$jadwalInfo->jampraktek})" : null,
            'total' => $antrians->count(),
            'bpjs' => $antrians->where('jenispasien', 'JKN')->count(),
            'umum' => $antrians->where('jenispasien', '!=', 'JKN')->count(),
            'dokters' => $byDokter,
        ];
        $this->selectedDokters = array_keys($byDokter);

        $this->showLaporanModal = true;
    }

    public function tutupLaporanModal(): void
    {
        $this->showLaporanModal = false;
    }

    public function pilihSemuaDokter(): void
    {
        $this->selectedDokters = array_keys($this->laporanData['dokters'] ?? []);
    }

    public function kosongkanPilihanDokter(): void
    {
        $this->selectedDokters = [];
    }

    public function getLaporanSummaryProperty(): array
    {
        $dokters = $this->laporanData['dokters'] ?? [];
        $selectedSet = array_flip($this->selectedDokters);

        $total = 0;
        $bpjs = 0;
        $umum = 0;

        foreach ($dokters as $dokterKey => $d) {
            if (! isset($selectedSet[$dokterKey])) {
                continue;
            }
            $total += (int) ($d['total'] ?? 0);
            $bpjs += (int) ($d['bpjs'] ?? 0);
            $umum += (int) ($d['umum'] ?? 0);
        }

        return [
            'total' => $total,
            'bpjs' => $bpjs,
            'umum' => $umum,
        ];
    }

    public function getLaporanTextProperty(): string
    {
        if (empty($this->laporanData)) {
            return '';
        }

        $fmt = static fn (int $val): string => $val > 0 ? (string) $val : '-';
        $summary = $this->laporanSummary;
        $selectedSet = array_flip($this->selectedDokters);

        $lines = [
            'Laporan POLI RAJAL',
            '',
            'Hari     : ' . ($this->laporanData['hari'] ?? '-'),
            'Tanggal  : ' . ($this->laporanData['tanggal'] ?? '-'),
        ];

        if (! empty($this->laporanData['jadwal_label'])) {
            $lines[] = 'Jadwal   : ' . $this->laporanData['jadwal_label'];
        }

        $lines[] = '';
        $lines[] = 'TOTAL PASIEN : ' . $fmt((int) $summary['total']);
        $lines[] = 'BPJS : ' . $fmt((int) $summary['bpjs']);
        $lines[] = 'UMUM : ' . $fmt((int) $summary['umum']);

        foreach ($this->laporanData['dokters'] ?? [] as $dokterKey => $d) {
            if (! isset($selectedSet[$dokterKey])) {
                continue;
            }
            $analisa = trim((string) ($this->analisaDokter[$dokterKey] ?? ''));
            $lines[] = '';
            $lines[] = $d['nama'];
            if (! empty($d['jampraktek'])) {
                $lines[] = 'Jam Praktek : ' . $d['jampraktek'];
            }
            $lines[] = 'TOTAL PASIEN : ' . $fmt((int) $d['total']);
            $lines[] = 'BPJS : ' . $fmt((int) $d['bpjs']);
            $lines[] = 'UMUM : ' . $fmt((int) $d['umum']);
            $lines[] = '';
            $lines[] = '1. Frista : ' . $fmt((int) $d['frista']);
            $lines[] = '2. Finger : ' . $fmt((int) $d['finger']);
            $lines[] = '3. Mjkn : ' . $fmt((int) $d['mjkn']);
            $lines[] = '4. PRB : ' . $fmt((int) $d['prb']);
            $lines[] = '5. SRB : ' . $fmt((int) $d['srb']);
            $lines[] = '6. SKDP : ' . $fmt((int) $d['skdp']);
            $lines[] = '7. RUJUK RS LAIN : ' . $fmt((int) $d['rujuk_rs']);
            $lines[] = '8. RUJUK KE IGD : ' . $fmt((int) $d['rujuk_igd']);
            $lines[] = '9. RUJUK FASKES : ' . $fmt((int) $d['rujuk_faskes']);
            $lines[] = '10. Tindakan : ' . $fmt((int) $d['tindakan']);
            $lines[] = '11. Post ranap : ' . $fmt((int) $d['post_ranap']);
            $lines[] = '12. Iterasi : ' . $fmt((int) $d['iterasi']);
            $lines[] = '13. KESSAN : ' . $fmt((int) $d['kessan']);
            $lines[] = '14. Analisa : ' . ($analisa !== '' ? $analisa : '-');
        }

        $lines[] = '';
        $lines[] = 'Admin & Perawat Jaga:';
        $lines[] = '1. ' . (trim($this->adminJaga) !== '' ? trim($this->adminJaga) : '-');
        $lines[] = '2. ' . (trim($this->perawatJaga) !== '' ? trim($this->perawatJaga) : '-');
        $lines[] = '';
        $lines[] = 'Demikian disampaikan';
        $lines[] = 'Terimakasih';

        return implode("\n", $lines);
    }

    public function laporanpendaftaran($tanggal = null)
    {
        try {
            if (! $this->tanggalperiksa && trim((string) $this->search) === '') {
                $this->dispatch('app-notify', type: 'warning', title: 'Tanggal Belum Lengkap', message: 'Pilih tanggal periksa terlebih dahulu sebelum mengunduh laporan.');
                return;
            }
            $tglLabel = $this->tanggalperiksa ?: now()->format('Y-m-d');
            $filename = 'laporan-pendaftaran-' . str_replace(['/', ' '], '-', $tglLabel) . '.xlsx';

            return Excel::download(
                new LaporanPendaftaranExport(
                    $this->tanggalperiksa ?: null,
                    $this->jadwal,
                    (string) $this->search,
                    (string) $this->filterJenis,
                    (string) $this->filterStatus
                ),
                $filename
            );
        } catch (\Throwable $th) {
            flash('Mohon maaf ' . $th->getMessage(), 'danger');
            $this->dispatch('app-notify', type: 'error', title: 'Gagal Export Laporan', message: $th->getMessage());
        }
    }

    public function render()
    {
        $baseAntrians = collect();
        $jadwals = collect();
        $trimmedSearch = trim((string) $this->search);
        $direction = $this->sortDirection === 'desc' ? 'DESC' : 'ASC';

        $applySort = function ($query) use ($direction) {
            if ($this->sortBy === 'nomorantrean') {
                return $query->orderBy('angkaantrean', $direction)
                    ->orderBy('nomorantrean', $direction);
            }

            return $query->orderByRaw("CASE WHEN taskid = 0 THEN 98 WHEN taskid = 99 THEN 99 ELSE taskid END {$direction}")
                ->orderBy('angkaantrean', 'ASC');
        };

        if ($this->tanggalperiksa) {
            $jadwals = JadwalDokter::where('hari', Carbon::parse($this->tanggalperiksa)->dayOfWeek)
                ->with(['dokter', 'unit'])
                ->get();
            $query = Antrian::where('tanggalperiksa', $this->tanggalperiksa)
                ->when($this->jadwal, function ($query) {
                    return $query->where('jadwal_id', $this->jadwal);
                })
                ->filterSearchKeyword($trimmedSearch)
                ->with(['kunjungan', 'kunjungan.units', 'kunjungan.dokters', 'kunjungan.suratKontrol', 'layanans', 'asesmenrajal', 'pic1']);
            $baseAntrians = $applySort($query)->get();
        } elseif ($trimmedSearch !== '') {
            $baseAntrians = Antrian::query()
                ->with(['kunjungan', 'kunjungan.units', 'kunjungan.dokters', 'kunjungan.suratKontrol', 'layanans', 'asesmenrajal', 'pic1'])
                ->filterSearchKeyword($trimmedSearch)
                ->orderBy('tanggalperiksa', 'desc')
                ->orderBy('id', 'desc')
                ->limit(100)
                ->get();
        }

        $aktif = $baseAntrians->where('taskid', '!=', 99);
        $selesaiCount = $baseAntrians->where('taskid', 7)->count();
        $mjknSelesaiCount = $baseAntrians->where('taskid', 7)->where('method', 'Mobile JKN')->count();
        $stats = [
            'total' => $aktif->count(),
            'jkn' => $aktif->where('jenispasien', 'JKN')->count(),
            'non_jkn' => $aktif->where('jenispasien', 'NON-JKN')->count(),
            'mjkn_total' => $aktif->where('method', 'Mobile JKN')->count(),
            'mjkn_selesai' => $mjknSelesaiCount,
            'pemanfaatan' => $selesaiCount > 0 ? number_format(($mjknSelesaiCount / $selesaiCount) * 100, 1) : '0.0',
            'belum_proses' => $baseAntrians->whereIn('taskid', [1, 2])->count(),
            'belum_sep' => $aktif->where('taskid', '!=', 0)->where('jenispasien', 'JKN')->filter(fn ($item) => $item->nomorkartu && empty($item->sep))->count(),
        ];

        $antrians = $baseAntrians;

        if ($this->filterJenis === 'JKN') {
            $antrians = $antrians->where('taskid', '!=', 99)->where('jenispasien', 'JKN');
        } elseif ($this->filterJenis === 'NON-JKN') {
            $antrians = $antrians->where('taskid', '!=', 99)->where('jenispasien', 'NON-JKN');
        } elseif ($this->filterJenis === 'MJKN') {
            $antrians = $antrians->where('taskid', '!=', 99)->where('method', 'Mobile JKN');
        }

        if ($this->filterStatus === 'belum_proses') {
            $antrians = $antrians->whereIn('taskid', [1, 2]);
        } elseif ($this->filterStatus === 'poli') {
            $antrians = $antrians->whereIn('taskid', [3, 4]);
        } elseif ($this->filterStatus === 'farmasi') {
            $antrians = $antrians->whereIn('taskid', [5, 6]);
        } elseif ($this->filterStatus === 'selesai') {
            $antrians = $antrians->where('taskid', 7);
        } elseif ($this->filterStatus === 'batal') {
            $antrians = $antrians->where('taskid', 99);
        } elseif ($this->filterStatus === 'belum_sep') {
            $antrians = $antrians->whereNotIn('taskid', [0, 99])
                ->where('jenispasien', 'JKN')
                ->filter(fn ($item) => $item->nomorkartu && empty($item->sep));
        }

        return view('livewire.rajal.pendaftaran-rajal', compact('antrians', 'jadwals', 'stats'))->title('Pendaftaran Rawat Jalan');
    }
}
