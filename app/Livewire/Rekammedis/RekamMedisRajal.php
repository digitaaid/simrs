<?php

declare(strict_types=1);

namespace App\Livewire\Rekammedis;

use App\Http\Controllers\AntrianController;
use App\Models\Antrian;
use App\Models\JadwalDokter;
use App\Traits\WithActionNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class RekamMedisRajal extends Component
{
    use WithActionNotification;
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public $tanggalperiksa;
    public $search = '';
    public $filterJenisPasien = ''; // '', 'JKN', 'NON-JKN'
    public $filterSync = ''; // '', 'synced', 'unsynced'
    public $filterTaskid = ''; // '', '7', 'proses'
    public $filterJadwal = '';
    public $perPage = 15;

    // Modal Monitoring & Edit TaskId + Audit Proses
    public bool $formTaskId = false;
    public $taskMonitorAntrian = null;

    // Modal Preview & Cetak Resep (Dokter / Farmasi)
    public bool $formPreviewResep = false;
    public $resepPreview = null;
    public array $bpjsTaskList = [];
    public ?string $bpjsTaskMessage = null;
    public ?int $bpjsTaskCode = null;
    public array $taskForm = [
        'taskid' => '',
        'taskid1' => '',
        'taskid2' => '',
        'taskid3' => '',
        'taskid4' => '',
        'taskid5' => '',
        'taskid6' => '',
        'taskid7' => '',
        'keterangan' => '',
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingTanggalperiksa(): void
    {
        $this->filterJadwal = '';
        $this->resetPage();
    }

    public function updatingFilterJadwal(): void
    {
        $this->resetPage();
    }

    public function updatingFilterJenisPasien(): void
    {
        $this->resetPage();
    }

    public function updatingFilterSync(): void
    {
        $this->resetPage();
    }

    public function updatingFilterTaskid(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function setQuickJenisPasien(string $jenis): void
    {
        $this->filterJenisPasien = $this->filterJenisPasien === $jenis ? '' : $jenis;
        $this->resetPage();
    }

    public function setQuickSync(string $status): void
    {
        $this->filterSync = $this->filterSync === $status ? '' : $status;
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'filterJenisPasien', 'filterSync', 'filterTaskid', 'filterJadwal']);
        if (empty($this->tanggalperiksa)) {
            $this->tanggalperiksa = now()->format('Y-m-d');
        }
        $this->resetPage();
    }

    public function clearTanggal(): void
    {
        $this->tanggalperiksa = '';
        $this->filterJadwal = '';
        $this->resetPage();
    }

    public function mount(Request $request): void
    {
        $this->tanggalperiksa = $request->tanggalperiksa ?? now()->format('Y-m-d');
    }

    public function openModalResep(string $kodebooking): void
    {
        $antrian = Antrian::with([
            'resepobat',
            'resepfarmasi',
            'kunjungan.resepobat',
            'kunjungan.resepfarmasi',
        ])->where('kodebooking', $kodebooking)->first();

        if (!$antrian) {
            $this->notifyError('Data antrian tidak ditemukan.');
            return;
        }

        $resep = $antrian->resepobat ?? $antrian->kunjungan?->resepobat;
        if ($resep) {
            $resep->load([
                'resepobatdetails',
                'resepfarmasi.resepfarmasidetails',
                'resepfarmasidetails',
                'kunjungan.dokters',
                'kunjungan.units',
                'kunjungan.jaminans',
                'kunjungan.pasien',
            ]);
            $this->resepPreview = $resep;
            $this->formPreviewResep = true;
            return;
        }

        $resepFarmasi = $antrian->resepfarmasi ?? $antrian->kunjungan?->resepfarmasi;
        if ($resepFarmasi) {
            $resepFarmasi->load([
                'resepfarmasidetails',
                'kunjungan.dokters',
                'kunjungan.units',
                'kunjungan.jaminans',
                'kunjungan.pasien',
            ]);
            $this->resepPreview = $resepFarmasi;
            $this->formPreviewResep = true;
            return;
        }

        $this->notifyWarning('Pasien ini belum memiliki data resep obat.');
    }

    public function closeModalResep(): void
    {
        $this->formPreviewResep = false;
        $this->resepPreview = null;
    }

    public function openTaskModal(string $kodebooking): void
    {
        $antrian = Antrian::with([
            'kunjungan.units:kode,nama',
            'kunjungan.dokters:kode,nama',
            'kunjungan.jaminans:kode,nama',
            'kunjungan.pic1:id,name',
            'kunjungan.pic4:id,name',
            'kunjungan.layanans',
            'kunjungan.resepobat',
            'kunjungan.resepfarmasi',
            'asesmenrajal',
            'resepobat',
            'resepfarmasi',
            'pic1:id,name',
            'pic2:id,name',
            'pic3:id,name',
            'pic4:id,name',
            'pic5:id,name',
            'pic6:id,name',
        ])->where('kodebooking', $kodebooking)->first();

        if (!$antrian) {
            $this->notifyError('Data antrian tidak ditemukan.');
            return;
        }

        $fmt = static function ($val): string {
            if (empty($val)) {
                return '';
            }
            try {
                return Carbon::parse($val)->format('Y-m-d\TH:i:s');
            } catch (\Throwable $e) {
                return '';
            }
        };

        $this->taskMonitorAntrian = $antrian;
        $this->bpjsTaskList = [];
        $this->bpjsTaskMessage = null;
        $this->bpjsTaskCode = null;
        $this->taskForm = [
            'taskid' => (string) ($antrian->taskid ?? ''),
            'taskid1' => $fmt($antrian->taskid1),
            'taskid2' => $fmt($antrian->taskid2),
            'taskid3' => $fmt($antrian->taskid3),
            'taskid4' => $fmt($antrian->taskid4),
            'taskid5' => $fmt($antrian->taskid5),
            'taskid6' => $fmt($antrian->taskid6),
            'taskid7' => $fmt($antrian->taskid7),
            'keterangan' => (string) ($antrian->keterangan ?? ''),
        ];
        $this->formTaskId = true;
    }

    public function closeTaskModal(): void
    {
        $this->formTaskId = false;
        $this->taskMonitorAntrian = null;
        $this->bpjsTaskList = [];
        $this->bpjsTaskMessage = null;
        $this->bpjsTaskCode = null;
    }

    public function cekListTaskIdBpjs(): void
    {
        if (!$this->taskMonitorAntrian) {
            $this->notifyError('Data antrian tidak ditemukan.');
            return;
        }

        try {
            $api = new AntrianController();
            $res = $api->taskid_antrean(new Request([
                'kodebooking' => $this->taskMonitorAntrian->kodebooking,
            ]));

            $code = (int) ($res->metadata->code ?? 500);
            $message = (string) ($res->metadata->message ?? 'Tidak ada respons dari BPJS.');
            $this->bpjsTaskCode = $code;
            $this->bpjsTaskMessage = $message;

            if ($code === 200 && isset($res->response)) {
                $raw = json_decode(json_encode($res->response), true);
                $this->bpjsTaskList = is_array($raw) ? array_values($raw) : [];
                $this->notifySuccess('Berhasil mengambil ' . count($this->bpjsTaskList) . ' data TaskId dari BPJS.');
            } else {
                $this->bpjsTaskList = [];
                $this->notifyWarning('BPJS merespons (' . $code . '): ' . $message);
            }
        } catch (\Throwable $e) {
            $this->bpjsTaskList = [];
            $this->bpjsTaskCode = 500;
            $this->bpjsTaskMessage = $e->getMessage();
            $this->notifyError('Gagal cek List TaskId BPJS: ' . $e->getMessage());
        }
    }

    public function saveTaskId(bool $andSync = false)
    {
        if (!$this->taskMonitorAntrian) {
            return $this->notifyError('Data antrian tidak ditemukan.');
        }

        $this->validateWithNotify([
            'taskForm.taskid' => 'required|integer|in:0,1,2,3,4,5,6,7,99',
            'taskForm.taskid1' => 'nullable|date',
            'taskForm.taskid2' => 'nullable|date',
            'taskForm.taskid3' => 'nullable|date',
            'taskForm.taskid4' => 'nullable|date',
            'taskForm.taskid5' => 'nullable|date',
            'taskForm.taskid6' => 'nullable|date',
            'taskForm.taskid7' => 'nullable|date',
            'taskForm.keterangan' => 'nullable|string|max:255',
        ]);

        try {
            $antrian = Antrian::findOrFail($this->taskMonitorAntrian->id);
            $antrian->taskid = (int) $this->taskForm['taskid'];
            foreach ([1, 2, 3, 4, 5, 6, 7] as $num) {
                $field = 'taskid' . $num;
                $raw = trim((string) ($this->taskForm[$field] ?? ''));
                $antrian->{$field} = $raw !== '' ? Carbon::parse($raw) : null;
            }
            $antrian->keterangan = $this->taskForm['keterangan'] !== '' ? $this->taskForm['keterangan'] : null;
            $antrian->user5 = auth()->id();
            $antrian->save();

            $kodebooking = (string) $antrian->kodebooking;
            $this->openTaskModal($kodebooking);

            if ($andSync) {
                return $this->syncantrian($kodebooking);
            }

            return $this->notifySuccess('Data TaskId BPJS untuk pasien ' . $antrian->nama . ' berhasil diperbarui.');
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal menyimpan perubahan TaskId: ' . $e->getMessage());
        }
    }

    public function saveAndSyncTaskId()
    {
        return $this->saveTaskId(true);
    }

    /**
     * Isi otomatis kolom TaskId yang masih kosong secara berurutan (1 < 2 < 3 < 4 < 5 < 6 < 7)
     * menggunakan jangkar waktu yang tersedia (pendaftaran, e-resep dokter, terima/serah farmasi).
     */
    public function autoFillMissingTaskIds(): void
    {
        if (!$this->taskMonitorAntrian) {
            $this->notifyError('Data antrian tidak ditemukan.');
            return;
        }

        $parse = static function ($val): ?Carbon {
            $s = trim((string) $val);
            if ($s === '') {
                return null;
            }
            try {
                return Carbon::parse($s);
            } catch (\Throwable $e) {
                return null;
            }
        };

        $tm = $this->taskMonitorAntrian;
        $times = [];
        for ($i = 1; $i <= 7; $i++) {
            $times[$i] = $parse($this->taskForm['taskid' . $i] ?? '');
        }

        // Jangkar dari e-Resep dokter untuk TaskId 5 bila masih kosong dan valid di antara TaskId 3 & 6
        $resepWaktu = $parse($tm->resepobat?->waktu ?? $tm->kunjungan?->resepobat?->waktu);
        if (!$times[5] && $resepWaktu) {
            $afterT3 = !$times[3] || $resepWaktu->greaterThan($times[3]);
            $beforeT6 = !$times[6] || $resepWaktu->lessThan($times[6]);
            if ($afterT3 && $beforeT6) {
                $times[5] = $resepWaktu;
            }
        }

        // Tentukan batas atas taskid yang perlu dilengkapi (maksimal sampai taskid tertinggi yang sudah terisi / status taskid)
        $maxIdx = max(3, min(7, (int) ($this->taskForm['taskid'] ?: 0)));
        for ($i = 7; $i >= 1; $i--) {
            if ($times[$i]) {
                $maxIdx = max($maxIdx, $i);
                break;
            }
        }

        // Jika TaskId 1-3 ada yang kosong tapi ada yang terisi, lengkapi mundur/maju dengan selisih 30 detik
        $firstFilled = null;
        for ($i = 1; $i <= $maxIdx; $i++) {
            if ($times[$i]) {
                $firstFilled = $i;
                break;
            }
        }
        if ($firstFilled === null) {
            $base = $parse($tm->kunjungan?->tgl_masuk) ?? now();
            for ($i = 1; $i <= $maxIdx; $i++) {
                $times[$i] = $base->copy()->addMinutes(($i - 1) * 2);
            }
        } else {
            for ($i = $firstFilled - 1; $i >= 1; $i--) {
                $times[$i] = $times[$i + 1]->copy()->subSeconds(30);
            }
            // Interpolasi celah kosong di antara 2 taskid yang sudah terisi
            $i = 1;
            while ($i <= $maxIdx) {
                if ($times[$i]) {
                    $i++;
                    continue;
                }
                $prevIdx = $i - 1;
                $nextIdx = $i;
                while ($nextIdx <= $maxIdx && !$times[$nextIdx]) {
                    $nextIdx++;
                }
                $gapCount = $nextIdx - $prevIdx;
                if ($nextIdx <= $maxIdx && $times[$nextIdx] && $times[$nextIdx]->greaterThan($times[$prevIdx])) {
                    $totalSec = (int) $times[$prevIdx]->diffInSeconds($times[$nextIdx]);
                    $stepSec = max(1, (int) floor($totalSec / $gapCount));
                    for ($k = $prevIdx + 1; $k < $nextIdx; $k++) {
                        $times[$k] = $times[$prevIdx]->copy()->addSeconds($stepSec * ($k - $prevIdx));
                    }
                } else {
                    for ($k = $prevIdx + 1; $k <= min($nextIdx - 1, $maxIdx); $k++) {
                        $times[$k] = $times[$k - 1]->copy()->addMinutes(2);
                    }
                }
                $i = $nextIdx;
            }
        }

        for ($i = 1; $i <= 7; $i++) {
            if ($times[$i]) {
                $this->taskForm['taskid' . $i] = $times[$i]->format('Y-m-d\TH:i:s');
            }
        }

        $this->notifySuccess('TaskId yang kosong berhasil diestimasi secara berurutan. Silakan periksa lalu klik "Simpan & Sync BPJS".');
    }

    public function syncantrian(string $kodebooking)
    {
        try {
            $antrian = Antrian::where('kodebooking', $kodebooking)->first();
            if (!$antrian) {
                return $this->notifyError('Data antrian tidak ditemukan.');
            }

            $api = new AntrianController();
            $lastRes = null;

            foreach ([3, 4, 5, 6, 7] as $taskId) {
                $waktuField = 'taskid' . $taskId;
                if (empty($antrian->{$waktuField})) {
                    continue;
                }

                $request = new Request([
                    'kodebooking' => $antrian->kodebooking,
                    'taskid' => $taskId,
                    'waktu' => Carbon::parse($antrian->{$waktuField}),
                ]);
                $lastRes = $api->update_antrean($request);
            }

            $code = (int) ($lastRes->metadata->code ?? 500);
            $message = (string) ($lastRes->metadata->message ?? 'Tidak ada timestamp taskid (3-7) yang siap disinkronkan.');
            $isTask7AlreadyExists = $lastRes && str_contains(strtolower(trim($message)), 'taskid=7 sudah ada');

            if ($lastRes && ($code === 200 || $isTask7AlreadyExists)) {
                $antrian->sync_antrian = 1;
                $antrian->user5 = auth()->id();
                $antrian->save();

                if ($this->taskMonitorAntrian && $this->taskMonitorAntrian->id === $antrian->id) {
                    $this->taskMonitorAntrian->sync_antrian = 1;
                    $this->taskMonitorAntrian->user5 = $antrian->user5;
                }

                $successMsg = $isTask7AlreadyExists
                    ? 'Sync antrian BPJS untuk pasien ' . $antrian->nama . ' berhasil (TaskId=7 sudah ada di BPJS, status diubah menjadi sudah sync).'
                    : 'Sync antrian BPJS untuk pasien ' . $antrian->nama . ' berhasil.';

                return $this->notifySuccess($successMsg);
            }

            return $this->notifyError('Gagal sync antrian BPJS: ' . $message);
        } catch (\Throwable $e) {
            return $this->notifyError('Terjadi kesalahan saat sync antrian: ' . $e->getMessage());
        }
    }

    public function caritanggal(): void
    {
        if (trim((string) $this->search) !== '') {
            $this->tanggalperiksa = '';
            $this->filterJadwal = '';
        } elseif ($this->tanggalperiksa) {
            $this->validateWithNotify([
                'tanggalperiksa' => 'date',
            ]);
        } else {
            $this->tanggalperiksa = now()->format('Y-m-d');
        }
        $this->resetPage();
    }

    public function render()
    {
        $summary = [
            'total' => 0,
            'jkn' => 0,
            'non_jkn' => 0,
            'synced' => 0,
        ];

        $hasDate = !empty($this->tanggalperiksa);
        $keyword = trim((string) $this->search);
        $jadwals = collect();

        if ($hasDate) {
            try {
                $jadwals = JadwalDokter::where('hari', Carbon::parse($this->tanggalperiksa)->dayOfWeek)
                    ->orderBy('namapoli')
                    ->orderBy('namadokter')
                    ->orderBy('jampraktek')
                    ->get();
            } catch (\Throwable $e) {
                $jadwals = collect();
            }
        }

        if ($hasDate || $keyword !== '') {
            $baseQuery = Antrian::query()
                ->where('antrians.taskid', '>=', 3)
                ->where('antrians.taskid', '!=', 99)
                ->when($hasDate, fn ($q) => $q->where('antrians.tanggalperiksa', $this->tanggalperiksa));

            // 1 query SQL agregasi untuk 4 kartu ringkasan KPI
            $statRow = (clone $baseQuery)
                ->selectRaw('COUNT(*) AS total')
                ->selectRaw("SUM(CASE WHEN antrians.jenispasien = 'JKN' THEN 1 ELSE 0 END) AS jkn")
                ->selectRaw("SUM(CASE WHEN antrians.jenispasien = 'NON-JKN' THEN 1 ELSE 0 END) AS non_jkn")
                ->selectRaw('SUM(CASE WHEN antrians.sync_antrian = 1 THEN 1 ELSE 0 END) AS synced')
                ->first();

            $summary = [
                'total' => (int) ($statRow->total ?? 0),
                'jkn' => (int) ($statRow->jkn ?? 0),
                'non_jkn' => (int) ($statRow->non_jkn ?? 0),
                'synced' => (int) ($statRow->synced ?? 0),
            ];

            $query = (clone $baseQuery)
                ->leftJoin('asesmen_rajals', 'antrians.id', '=', 'asesmen_rajals.antrian_id')
                ->select('antrians.*')
                ->with([
                    'kunjungan:id,kode,sep,unit,dokter',
                    'kunjungan.units:kode,nama',
                    'kunjungan.dokters:kode,nama',
                    'kunjungan.resepobat:id,kode,kodebooking,kunjungan_id,status',
                    'kunjungan.resepfarmasi:id,kode,kodebooking,kunjungan_id',
                    'resepobat:id,kode,kodebooking,kunjungan_id,status',
                    'resepfarmasi:id,kode,kodebooking,kunjungan_id',
                    'asesmenrajal:id,antrian_id,status_asesmen_perawat,status_asesmen_dokter,icd1',
                    'pic1:id,name',
                ])
                ->withSum('layanans', 'subtotal')
                ->withSum('layanans', 'harga');

            if ($keyword !== '') {
                $like = '%' . $keyword . '%';
                $query->where(function ($q) use ($keyword, $like) {
                    $q->filterSearchKeyword($keyword)
                        ->orWhereHas('kunjungan', fn ($k) => $k->where('sep', 'like', $like));
                });
            }

            if ($this->filterJenisPasien !== '') {
                $query->where('antrians.jenispasien', $this->filterJenisPasien);
            }

            if ($this->filterSync === 'synced') {
                $query->where('antrians.sync_antrian', 1);
            } elseif ($this->filterSync === 'unsynced') {
                $query->where(function ($q) {
                    $q->whereNull('antrians.sync_antrian')->orWhere('antrians.sync_antrian', 0);
                });
            }

            if ($this->filterTaskid === '7') {
                $query->where('antrians.taskid', 7);
            } elseif ($this->filterTaskid === 'proses') {
                $query->whereBetween('antrians.taskid', [3, 6]);
            }

            if ($this->filterJadwal !== '') {
                $query->where('antrians.jadwal_id', $this->filterJadwal);
            }

            $antrians = $query
                ->orderBy('asesmen_rajals.status_asesmen_perawat', 'asc')
                ->orderByDesc('antrians.tanggalperiksa')
                ->orderBy('antrians.angkaantrean', 'asc')
                ->paginate((int) $this->perPage);
        } else {
            $antrians = Antrian::whereRaw('1 = 0')->paginate((int) $this->perPage);
        }

        return view('livewire.rekammedis.rekam-medis-rajal', compact('antrians', 'summary', 'jadwals'))
            ->title('Rekam Medis Rajal');
    }
}
