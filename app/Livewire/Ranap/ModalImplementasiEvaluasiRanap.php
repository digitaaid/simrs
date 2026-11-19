<?php

namespace App\Livewire\Ranap;

use App\Models\ImplementasiEvaluasiRanap;
use App\Models\Kunjungan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class ModalImplementasiEvaluasiRanap extends Component
{
    public $kunjungan;
    public $asal;
    public $contextMode = 'RANAP'; // IGD | RANAP
    public $kunjunganAsal;
    public $kunjunganRanap;
    public $items = [];
    public $itemId;
    public $tgl_jam;
    public $implementasi_evaluasi;
    public $nama_perawat;
    public $showModal = false;

    protected $listeners = ['refreshPage' => 'loadData'];

    public function mount(Kunjungan $kunjungan, $asal = null)
    {
        $this->kunjungan = $kunjungan;
        $this->asal = $asal;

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
     * @return array{0: ?Kunjungan, 1: ?Kunjungan} [$kunjunganAsal, $kunjunganRanap]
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
        if (!Schema::hasTable('implementasi_evaluasi_ranaps')) {
            $this->items = collect();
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
            return;
        }

        $hasEpisodeCols = Schema::hasColumn('implementasi_evaluasi_ranaps', 'kunjungan_asal_id')
            && Schema::hasColumn('implementasi_evaluasi_ranaps', 'kunjungan_ranap_id');

        $rows = ImplementasiEvaluasiRanap::query()
            ->where(function ($q) use ($episodeIds, $hasEpisodeCols) {
                $q->whereIn('kunjungan_id', $episodeIds);
                if ($hasEpisodeCols) {
                    $q->orWhereIn('kunjungan_asal_id', $episodeIds)
                        ->orWhereIn('kunjungan_ranap_id', $episodeIds);
                }
            })
            ->orderBy('tgl_jam')
            ->orderBy('id')
            ->get();

        if ($hasEpisodeCols && ($kunjunganAsal || $kunjunganRanap)) {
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
    }

    public function tambah()
    {
        $this->reset(['itemId', 'tgl_jam', 'implementasi_evaluasi', 'nama_perawat']);
        $this->tgl_jam = now()->format('Y-m-d\TH:i');
        $this->nama_perawat = Auth::user()?->name;
        $this->showModal = true;
    }

    public function edit($id)
    {
        $row = ImplementasiEvaluasiRanap::findOrFail($id);
        $this->itemId = $row->id;
        $this->tgl_jam = $row->tgl_jam ? $row->tgl_jam->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i');
        $this->implementasi_evaluasi = $row->implementasi_evaluasi;
        $this->nama_perawat = $row->nama_perawat ?: $row->pic;
        $this->showModal = true;
    }

    public function tutupModal()
    {
        $this->showModal = false;
    }

    public function simpan()
    {
        $this->validate([
            'tgl_jam' => 'required|date',
            'implementasi_evaluasi' => 'required|string',
        ], [
            'tgl_jam.required' => 'Tanggal dan jam wajib diisi.',
            'implementasi_evaluasi.required' => 'Catatan implementasi dan evaluasi wajib diisi.',
        ]);

        [$kunjunganAsal, $kunjunganRanap] = $this->resolveEpisodeKunjungan();
        $hasEpisodeCols = Schema::hasColumn('implementasi_evaluasi_ranaps', 'kunjungan_asal_id')
            && Schema::hasColumn('implementasi_evaluasi_ranaps', 'kunjungan_ranap_id');

        $payload = [
            'tgl_jam' => $this->tgl_jam,
            'implementasi_evaluasi' => $this->implementasi_evaluasi,
            'nama_perawat' => $this->nama_perawat ?: Auth::user()?->name,
            'user' => Auth::id(),
            'pic' => Auth::user()?->name,
        ];

        if ($hasEpisodeCols) {
            if ($kunjunganAsal) {
                $payload['kunjungan_asal_id'] = $kunjunganAsal->id;
                $payload['kode_kunjungan_asal'] = $kunjunganAsal->kode;
            }
            if ($kunjunganRanap) {
                $payload['kunjungan_ranap_id'] = $kunjunganRanap->id;
                $payload['kode_kunjungan_ranap'] = $kunjunganRanap->kode;
            }
        }

        if ($this->itemId) {
            $row = ImplementasiEvaluasiRanap::findOrFail($this->itemId);
            $row->update($payload);
        } else {
            $payload['kunjungan_id'] = $this->kunjungan->id;
            $payload['kodekunjungan'] = $this->kunjungan->kode;
            $payload['norm'] = $this->kunjungan->norm;
            if ($hasEpisodeCols && Schema::hasColumn('implementasi_evaluasi_ranaps', 'asal_input')) {
                $payload['asal_input'] = $this->contextMode;
            }
            ImplementasiEvaluasiRanap::create($payload);
        }

        $this->showModal = false;
        $this->reset(['itemId', 'tgl_jam', 'implementasi_evaluasi', 'nama_perawat']);
        $this->loadData();
        $this->dispatch('refreshPage');
        flash('Implementasi & Evaluasi Keperawatan berhasil disimpan.', 'success');
    }

    public function hapus($id)
    {
        $row = ImplementasiEvaluasiRanap::find($id);
        if ($row) {
            $row->delete();
        }
        $this->showModal = false;
        $this->reset(['itemId', 'tgl_jam', 'implementasi_evaluasi', 'nama_perawat']);
        $this->loadData();
        $this->dispatch('refreshPage');
        flash('Catatan Implementasi & Evaluasi Keperawatan berhasil dihapus.', 'success');
    }

    public function render()
    {
        return view('livewire.ranap.modal-implementasi-evaluasi-ranap');
    }
}
