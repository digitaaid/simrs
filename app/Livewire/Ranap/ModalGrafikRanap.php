<?php

namespace App\Livewire\Ranap;

use App\Models\GrafikRanap;
use App\Models\Kunjungan;
use App\Services\GrafikChartService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class ModalGrafikRanap extends Component
{
    public $kunjungan;
    public $asal;
    public $readonly = false;
    public $contextMode = 'RANAP'; // IGD | RANAP
    public $kunjunganAsal;
    public $kunjunganRanap;
    public $items = [];
    public $sheets = [];
    public $activePage = 1;

    public $itemId;
    public $tanggal;
    public $jam_slot = 6;
    public $waktu_observasi;
    public $nadi;
    public $suhu;
    public $pernafasan;
    public $tekanan_darah_sistole;
    public $tekanan_darah_diastole;
    public $berat_badan;
    public $tinggi_badan;
    public $cairan_masuk_oral;
    public $cairan_masuk_enteral;
    public $cairan_masuk_lainnya_label = 'Parenteral / Infus';
    public $cairan_masuk_lainnya;
    public $cairan_keluar_kemih;
    public $cairan_keluar_muntah;
    public $cairan_keluar_lainnya_label = 'Drain / Lainnya';
    public $cairan_keluar_lainnya;
    public $defekasi;
    public $berkemih;
    public $catatan;
    public $nama_perawat;
    public $showModal = false;

    protected $listeners = ['refreshPage' => 'loadData'];

    public function mount(Kunjungan $kunjungan, $asal = null, $readonly = false)
    {
        $this->kunjungan = $kunjungan;
        $this->asal = $asal;
        $this->readonly = (bool) $readonly;

        if ($asal) {
            $this->contextMode = strtoupper($asal);
        } elseif ($kunjungan->jeniskunjungan == 5) {
            $this->contextMode = 'IGD';
        } else {
            $this->contextMode = 'RANAP';
        }

        $this->loadData();
    }

    /**
     * Resolve pasangan kunjungan asal (IGD/Poli) dan kunjungan Ranap dalam 1 episode.
     *
     * @return array{0: ?Kunjungan, 1: ?Kunjungan}
     */
    protected function resolveEpisodeKunjungan(): array
    {
        if (!$this->kunjungan) {
            return [null, null];
        }

        if ($this->contextMode === 'RANAP') {
            $kunjunganRanap = $this->kunjungan;
            $kunjunganAsal = $kunjunganRanap->kode
                ? Kunjungan::where('kode_transfer', $kunjunganRanap->kode)->first()
                : null;

            if (!$kunjunganAsal && $kunjunganRanap->norm && $kunjunganRanap->counter) {
                $kunjunganAsal = Kunjungan::where('norm', $kunjunganRanap->norm)
                    ->where('counter', $kunjunganRanap->counter)
                    ->where('id', '!=', $kunjunganRanap->id)
                    ->where('jeniskunjungan', '!=', 6)
                    ->latest('id')
                    ->first();
            }

            return [$kunjunganAsal, $kunjunganRanap];
        }

        $kunjunganAsal = $this->kunjungan;
        $kunjunganRanap = $kunjunganAsal->kode_transfer
            ? Kunjungan::where('kode', $kunjunganAsal->kode_transfer)->first()
            : null;

        if (!$kunjunganRanap && $kunjunganAsal->norm && $kunjunganAsal->counter) {
            $kunjunganRanap = Kunjungan::where('norm', $kunjunganAsal->norm)
                ->where('counter', $kunjunganAsal->counter)
                ->where('jeniskunjungan', 6)
                ->latest('id')
                ->first();
        }

        return [$kunjunganAsal, $kunjunganRanap];
    }

    public function loadData()
    {
        if (!Schema::hasTable('grafik_ranaps')) {
            $this->items = collect();
            $this->sheets = [];
            return;
        }

        [$kunjunganAsal, $kunjunganRanap] = $this->resolveEpisodeKunjungan();
        $this->kunjunganAsal = $kunjunganAsal;
        $this->kunjunganRanap = $kunjunganRanap;

        $episodeIds = collect([$this->kunjungan?->id, $kunjunganAsal?->id, $kunjunganRanap?->id])
            ->filter()
            ->unique()
            ->values();

        if ($episodeIds->isEmpty()) {
            $this->items = collect();
            $this->sheets = [];
            return;
        }

        $rows = GrafikRanap::query()
            ->where(function ($q) use ($episodeIds) {
                $q->whereIn('kunjungan_id', $episodeIds)
                    ->orWhereIn('kunjungan_asal_id', $episodeIds)
                    ->orWhereIn('kunjungan_ranap_id', $episodeIds);
            })
            ->orderBy('tanggal')
            ->orderBy('jam_slot')
            ->orderBy('id')
            ->get();

        if ($kunjunganAsal || $kunjunganRanap) {
            foreach ($rows as $row) {
                $sync = [];
                if ($kunjunganAsal && !$row->kunjungan_asal_id) {
                    $sync['kunjungan_asal_id'] = $kunjunganAsal->id;
                    $sync['kode_kunjungan_asal'] = $kunjunganAsal->kode;
                }
                if ($kunjunganRanap && !$row->kunjungan_ranap_id) {
                    $sync['kunjungan_ranap_id'] = $kunjunganRanap->id;
                    $sync['kode_kunjungan_ranap'] = $kunjunganRanap->kode;
                }
                if (!empty($sync)) {
                    $row->update($sync);
                }
            }
        }

        $this->items = $rows;
        $this->sheets = GrafikChartService::buildSheets($rows, $this->kunjungan, $kunjunganAsal, $kunjunganRanap);
        if ($this->activePage > count($this->sheets)) {
            $this->activePage = max(1, count($this->sheets));
        }
    }

    public function setPage(int $page)
    {
        $this->activePage = max(1, min($page, max(1, count($this->sheets))));
    }

    protected function defaultJamSlot(): int
    {
        $hour = (int) now()->format('H');
        if ($hour < 9) {
            return 6;
        }
        if ($hour < 15) {
            return 12;
        }
        if ($hour < 21) {
            return 18;
        }
        return 24;
    }

    public function tambah(?string $tanggal = null, ?int $jamSlot = null)
    {
        if ($this->readonly) {
            return;
        }
        $this->resetForm();
        $this->tanggal = $tanggal ?: now()->format('Y-m-d');
        $this->jam_slot = $jamSlot ?: $this->defaultJamSlot();
        $this->waktu_observasi = now()->format('H:i');
        $this->nama_perawat = Auth::user()?->name;

        // If slot already exists in episode, open it for edit seamlessly
        $existing = collect($this->items)->first(function ($item) {
            return $item->tanggal?->format('Y-m-d') === $this->tanggal
                && (int) $item->jam_slot === (int) $this->jam_slot;
        });

        if ($existing) {
            $this->fillFromModel($existing);
        }

        $this->showModal = true;
    }

    public function edit($id)
    {
        if ($this->readonly) {
            return;
        }
        $row = GrafikRanap::findOrFail($id);
        $this->resetForm();
        $this->fillFromModel($row);
        $this->showModal = true;
    }

    protected function fillFromModel(GrafikRanap $row): void
    {
        $this->itemId = $row->id;
        $this->tanggal = $row->tanggal ? $row->tanggal->format('Y-m-d') : now()->format('Y-m-d');
        $this->jam_slot = (int) $row->jam_slot;
        $this->waktu_observasi = $row->waktu_observasi;
        $this->nadi = $row->nadi;
        $this->suhu = $row->suhu;
        $this->pernafasan = $row->pernafasan;
        $this->tekanan_darah_sistole = $row->tekanan_darah_sistole;
        $this->tekanan_darah_diastole = $row->tekanan_darah_diastole;
        $this->berat_badan = $row->berat_badan;
        $this->tinggi_badan = $row->tinggi_badan;
        $this->cairan_masuk_oral = $row->cairan_masuk_oral;
        $this->cairan_masuk_enteral = $row->cairan_masuk_enteral;
        $this->cairan_masuk_lainnya_label = $row->cairan_masuk_lainnya_label ?: 'Parenteral / Infus';
        $this->cairan_masuk_lainnya = $row->cairan_masuk_lainnya;
        $this->cairan_keluar_kemih = $row->cairan_keluar_kemih;
        $this->cairan_keluar_muntah = $row->cairan_keluar_muntah;
        $this->cairan_keluar_lainnya_label = $row->cairan_keluar_lainnya_label ?: 'Drain / Lainnya';
        $this->cairan_keluar_lainnya = $row->cairan_keluar_lainnya;
        $this->defekasi = $row->defekasi;
        $this->berkemih = $row->berkemih;
        $this->catatan = $row->catatan;
        $this->nama_perawat = $row->nama_perawat ?: $row->pic;
    }

    protected function resetForm(): void
    {
        $this->reset([
            'itemId',
            'tanggal',
            'waktu_observasi',
            'nadi',
            'suhu',
            'pernafasan',
            'tekanan_darah_sistole',
            'tekanan_darah_diastole',
            'berat_badan',
            'tinggi_badan',
            'cairan_masuk_oral',
            'cairan_masuk_enteral',
            'cairan_masuk_lainnya',
            'cairan_keluar_kemih',
            'cairan_keluar_muntah',
            'cairan_keluar_lainnya',
            'defekasi',
            'berkemih',
            'catatan',
            'nama_perawat',
        ]);
        $this->jam_slot = 6;
        $this->cairan_masuk_lainnya_label = 'Parenteral / Infus';
        $this->cairan_keluar_lainnya_label = 'Drain / Lainnya';
    }

    public function tutupModal()
    {
        $this->showModal = false;
    }

    public function simpan()
    {
        if ($this->readonly) {
            return;
        }
        $this->validate([
            'tanggal' => 'required|date',
            'jam_slot' => 'required|in:6,12,18,24',
            'nadi' => 'nullable|integer|min:20|max:240',
            'suhu' => 'nullable|numeric|min:32|max:44',
            'pernafasan' => 'nullable|integer|min:5|max:80',
            'tekanan_darah_sistole' => 'nullable|integer|min:30|max:300',
            'tekanan_darah_diastole' => 'nullable|integer|min:20|max:200',
            'berat_badan' => 'nullable|numeric|min:0.5|max:300',
            'tinggi_badan' => 'nullable|numeric|min:20|max:250',
            'cairan_masuk_oral' => 'nullable|integer|min:0',
            'cairan_masuk_enteral' => 'nullable|integer|min:0',
            'cairan_masuk_lainnya' => 'nullable|integer|min:0',
            'cairan_keluar_kemih' => 'nullable|integer|min:0',
            'cairan_keluar_muntah' => 'nullable|integer|min:0',
            'cairan_keluar_lainnya' => 'nullable|integer|min:0',
        ], [
            'tanggal.required' => 'Tanggal wajib diisi.',
            'jam_slot.required' => 'Jam shift wajib dipilih.',
            'jam_slot.in' => 'Jam shift harus 6, 12, 18, atau 24.',
        ]);

        [$kunjunganAsal, $kunjunganRanap] = $this->resolveEpisodeKunjungan();

        $nullableInt = fn ($v) => ($v === '' || $v === null) ? null : (int) $v;
        $nullableFloat = fn ($v) => ($v === '' || $v === null) ? null : (float) $v;

        $payload = [
            'tanggal' => $this->tanggal,
            'jam_slot' => (int) $this->jam_slot,
            'waktu_observasi' => $this->waktu_observasi ?: null,
            'nadi' => $nullableInt($this->nadi),
            'suhu' => $nullableFloat($this->suhu),
            'pernafasan' => $nullableInt($this->pernafasan),
            'tekanan_darah_sistole' => $nullableInt($this->tekanan_darah_sistole),
            'tekanan_darah_diastole' => $nullableInt($this->tekanan_darah_diastole),
            'berat_badan' => $nullableFloat($this->berat_badan),
            'tinggi_badan' => $nullableFloat($this->tinggi_badan),
            'cairan_masuk_oral' => $nullableInt($this->cairan_masuk_oral),
            'cairan_masuk_enteral' => $nullableInt($this->cairan_masuk_enteral),
            'cairan_masuk_lainnya_label' => $this->cairan_masuk_lainnya_label ?: 'Parenteral / Infus',
            'cairan_masuk_lainnya' => $nullableInt($this->cairan_masuk_lainnya),
            'cairan_keluar_kemih' => $nullableInt($this->cairan_keluar_kemih),
            'cairan_keluar_muntah' => $nullableInt($this->cairan_keluar_muntah),
            'cairan_keluar_lainnya_label' => $this->cairan_keluar_lainnya_label ?: 'Drain / Lainnya',
            'cairan_keluar_lainnya' => $nullableInt($this->cairan_keluar_lainnya),
            'defekasi' => $this->defekasi ?: null,
            'berkemih' => $this->berkemih ?: null,
            'catatan' => $this->catatan ?: null,
            'nama_perawat' => $this->nama_perawat ?: Auth::user()?->name,
            'user' => Auth::id(),
            'pic' => Auth::user()?->name,
        ];

        if ($kunjunganAsal) {
            $payload['kunjungan_asal_id'] = $kunjunganAsal->id;
            $payload['kode_kunjungan_asal'] = $kunjunganAsal->kode;
        }
        if ($kunjunganRanap) {
            $payload['kunjungan_ranap_id'] = $kunjunganRanap->id;
            $payload['kode_kunjungan_ranap'] = $kunjunganRanap->kode;
        }

        if ($this->itemId) {
            $row = GrafikRanap::findOrFail($this->itemId);
            $row->update($payload);
        } else {
            // Check if same tanggal + jam_slot already exists in episode; update if found
            $episodeIds = collect([$this->kunjungan?->id, $kunjunganAsal?->id, $kunjunganRanap?->id])
                ->filter()
                ->unique()
                ->values();

            $existing = GrafikRanap::query()
                ->where(function ($q) use ($episodeIds) {
                    $q->whereIn('kunjungan_id', $episodeIds)
                        ->orWhereIn('kunjungan_asal_id', $episodeIds)
                        ->orWhereIn('kunjungan_ranap_id', $episodeIds);
                })
                ->whereDate('tanggal', $this->tanggal)
                ->where('jam_slot', (int) $this->jam_slot)
                ->first();

            if ($existing) {
                $existing->update($payload);
            } else {
                $payload['kunjungan_id'] = $this->kunjungan->id;
                $payload['kodekunjungan'] = $this->kunjungan->kode;
                $payload['norm'] = $this->kunjungan->norm;
                $payload['asal_input'] = $this->contextMode;
                GrafikRanap::create($payload);
            }
        }

        $this->showModal = false;
        $this->resetForm();
        $this->loadData();
        $this->dispatch('refreshPage');
        flash('Data Grafik (RM7.22-RI) berhasil disimpan.', 'success');
    }

    public function hapus($id)
    {
        if ($this->readonly) {
            return;
        }
        $row = GrafikRanap::find($id);
        if ($row) {
            $row->delete();
        }
        $this->showModal = false;
        $this->resetForm();
        $this->loadData();
        $this->dispatch('refreshPage');
        flash('Data Grafik (RM7.22-RI) berhasil dihapus.', 'success');
    }

    public function render()
    {
        return view('livewire.ranap.modal-grafik-ranap');
    }
}
