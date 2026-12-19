<?php

declare(strict_types=1);

namespace App\Livewire\Bpjs\Antrian;

use App\Http\Controllers\AntrianController;
use App\Models\Antrian;
use App\Traits\WithActionNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Url;
use Livewire\Component;

class ListTaskid extends Component
{
    use WithActionNotification;

    #[Url(as: 'kodebooking')]
    public string $kodebooking = '';

    /** @var array<int, array<string, mixed>> */
    public array $taskid = [];

    /** @var array<string, mixed>|null */
    public ?array $antrianInfo = null;

    public ?string $errorMessage = null;

    public const TASK_LABELS = [
        1 => 'Mulai Waktu Tunggu Admisi',
        2 => 'Mulai Waktu Layan Admisi',
        3 => 'Mulai Waktu Tunggu Poli',
        4 => 'Mulai Waktu Layan Poli',
        5 => 'Selesai Layan Poli / Tunggu Farmasi',
        6 => 'Mulai Waktu Layan Farmasi',
        7 => 'Selesai Pelayanan Obat',
        99 => 'Batal Antrean',
    ];

    public function mount(): void
    {
        $kode = trim($this->kodebooking);
        if ($kode !== '') {
            $this->kodebooking = $kode;
            $this->cari();
        }
    }

    public function cari(): void
    {
        $this->errorMessage = null;
        $this->taskid = [];
        $this->antrianInfo = null;

        try {
            $this->kodebooking = trim($this->kodebooking);
            $this->validate([
                'kodebooking' => 'required|string',
            ], [
                'kodebooking.required' => 'Kode booking wajib diisi.',
            ]);

            $antrian = Antrian::where('kodebooking', $this->kodebooking)->first();
            if ($antrian) {
                $this->antrianInfo = [
                    'kodebooking' => (string) $antrian->kodebooking,
                    'nama' => (string) ($antrian->nama ?? '-'),
                    'norm' => (string) ($antrian->norm ?? '-'),
                    'namapoli' => (string) ($antrian->namapoli ?? $antrian->kodepoli ?? '-'),
                    'namadokter' => (string) ($antrian->namadokter ?? '-'),
                    'jenispasien' => (string) ($antrian->jenispasien ?? '-'),
                    'taskid_lokal' => $antrian->taskid,
                    'lokal' => [
                        1 => $this->formatCarbon($antrian->taskid1),
                        2 => $this->formatCarbon($antrian->taskid2),
                        3 => $this->formatCarbon($antrian->taskid3),
                        4 => $this->formatCarbon($antrian->taskid4),
                        5 => $this->formatCarbon($antrian->taskid5),
                        6 => $this->formatCarbon($antrian->taskid6),
                        7 => $this->formatCarbon($antrian->taskid7),
                    ],
                ];
            }

            $request = new Request([
                'kodebooking' => $this->kodebooking,
            ]);

            $api = new AntrianController();
            $res = $api->taskid_antrean($request);
            $code = data_get($res, 'metadata.code');

            if ((int) $code === 200) {
                $rawList = data_get($res, 'response', []);
                if (!is_iterable($rawList)) {
                    $rawList = [];
                }

                $this->taskid = collect($rawList)
                    ->filter(fn ($item) => is_array($item) || is_object($item))
                    ->map(fn ($item) => [
                        'taskid' => (int) data_get($item, 'taskid', 0),
                        'kodebooking' => (string) data_get($item, 'kodebooking', $this->kodebooking),
                        'taskname' => (string) data_get($item, 'taskname', ''),
                        'wakturs' => (string) data_get($item, 'wakturs', ''),
                        'waktu' => (string) data_get($item, 'waktu', ''),
                    ])
                    ->sortBy('taskid')
                    ->values()
                    ->all();

                if (empty($this->taskid)) {
                    $this->errorMessage = 'Data Task ID dari BPJS kosong untuk kode booking ini.';
                    flash($this->errorMessage, 'warning');
                }
            } else {
                $msg = (string) data_get($res, 'metadata.message', 'Data Task ID tidak ditemukan.');
                $this->errorMessage = $msg;
                flash($msg, 'danger');
                $this->notifyWarning($msg);
            }
        } catch (ValidationException $e) {
            $first = $e->validator->errors()->first();
            flash($first, 'danger');
            $this->notifyWarning($first);
            throw $e;
        } catch (\Throwable $e) {
            $this->errorMessage = 'Gagal mengambil Task ID BPJS: ' . $e->getMessage();
            flash($this->errorMessage, 'danger');
            $this->notifyError($this->errorMessage);
        }
    }

    /**
     * Bangun ringkasan Task ID 1-7 (plus 99 bila ada) secara null-safe untuk pemantauan waktu.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function buildRingkasan(): array
    {
        $byTask = Collection::make($this->taskid)->keyBy(fn ($row) => (int) ($row['taskid'] ?? 0));
        $lokalMap = is_array($this->antrianInfo['lokal'] ?? null) ? $this->antrianInfo['lokal'] : [];

        $tasksToShow = [1, 2, 3, 4, 5, 6, 7];
        if ($byTask->has(99)) {
            $tasksToShow[] = 99;
        }

        $ringkasan = [];
        $prevCarbon = null;

        foreach ($tasksToShow as $taskNo) {
            $row = $byTask->get($taskNo);
            $hasRow = is_array($row);
            $waktuRs = $hasRow ? trim((string) ($row['wakturs'] ?? '')) : '';
            $waktuServer = $hasRow ? trim((string) ($row['waktu'] ?? '')) : '';
            $waktuLokal = trim((string) ($lokalMap[$taskNo] ?? ''));

            $currentCarbon = $this->parseBpjsDate($waktuRs) ?? $this->parseBpjsDate($waktuLokal);
            $durasiDariPrev = null;
            if ($taskNo !== 99 && $currentCarbon && $prevCarbon && $currentCarbon->greaterThanOrEqualTo($prevCarbon)) {
                $durasiDariPrev = $this->formatDiff($prevCarbon, $currentCarbon);
            }
            if ($taskNo !== 99 && $currentCarbon) {
                $prevCarbon = $currentCarbon;
            }

            $ringkasan[$taskNo] = [
                'taskid' => $taskNo,
                'label' => self::TASK_LABELS[$taskNo] ?? 'Task ' . $taskNo,
                'taskname' => $hasRow && !empty($row['taskname']) ? (string) $row['taskname'] : (self::TASK_LABELS[$taskNo] ?? '-'),
                'ada' => $hasRow,
                'wakturs' => $waktuRs !== '' ? $waktuRs : null,
                'waktu_server' => $waktuServer !== '' ? $waktuServer : null,
                'waktu_lokal' => $waktuLokal !== '' ? $waktuLokal : null,
                'durasi_prev' => $durasiDariPrev,
            ];
        }

        return $ringkasan;
    }

    protected function formatCarbon(mixed $value): ?string
    {
        if (empty($value)) {
            return null;
        }
        try {
            return Carbon::parse($value)->format('d-m-Y H:i:s');
        } catch (\Throwable) {
            return (string) $value;
        }
    }

    protected function parseBpjsDate(?string $value): ?Carbon
    {
        if (empty($value)) {
            return null;
        }
        $clean = trim((string) preg_replace('/\s*(WIB|WITA|WIT)\s*$/i', '', $value));
        if ($clean === '') {
            return null;
        }
        try {
            return Carbon::parse($clean);
        } catch (\Throwable) {
            return null;
        }
    }

    protected function formatDiff(Carbon $start, Carbon $end): string
    {
        $seconds = (int) $start->diffInSeconds($end);
        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $secs = $seconds % 60;

        $parts = [];
        if ($hours > 0) {
            $parts[] = $hours . ' jam';
        }
        if ($minutes > 0 || $hours > 0) {
            $parts[] = $minutes . ' mnt';
        }
        $parts[] = $secs . ' dtk';

        return implode(' ', $parts);
    }

    public function render()
    {
        $ringkasan = $this->buildRingkasan();

        return view('livewire.bpjs.antrian.list-taskid', [
            'ringkasan' => $ringkasan,
        ])->title('List Taskid');
    }
}
