<?php

namespace App\Livewire\Ranap;

use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\PerintahLisanRanap;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class ModalPerintahLisanRanap extends Component
{
    public $kunjungan;
    public $asal;
    public $contextMode = 'RANAP'; // IGD | RANAP
    public $kunjunganAsal;
    public $kunjunganRanap;
    public $items = [];
    public $dokters = [];
    public $showModal = false;

    public $itemId;
    public $tgl_jam;
    public $jenis_komunikasi = 'Melalui Telepon';

    // SBAR
    public $situation;
    public $background;
    public $assessment;
    public $recommendation;

    // Isi Perintah / Hasil Kritis
    public $isi_perintah;

    // TBAK
    public $tbak_tulis = true;
    public $tbak_baca = false;
    public $tbak_konfirmasi = false;
    public $waktu_konfirmasi;

    // Pemberi & Penerima
    public $pemberi_perintah;
    public $penerima_perintah;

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

        $this->dokters = Dokter::orderBy('nama')->pluck('nama', 'nama')->toArray();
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
        if (!Schema::hasTable('perintah_lisan_ranaps')) {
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

        $hasEpisodeCols = Schema::hasColumn('perintah_lisan_ranaps', 'kunjungan_asal_id')
            && Schema::hasColumn('perintah_lisan_ranaps', 'kunjungan_ranap_id');

        $rows = PerintahLisanRanap::query()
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
        $this->reset([
            'itemId',
            'tgl_jam',
            'jenis_komunikasi',
            'situation',
            'background',
            'assessment',
            'recommendation',
            'isi_perintah',
            'tbak_tulis',
            'tbak_baca',
            'tbak_konfirmasi',
            'waktu_konfirmasi',
            'pemberi_perintah',
            'penerima_perintah',
        ]);
        $this->tgl_jam = now()->format('Y-m-d\TH:i');
        $this->jenis_komunikasi = 'Melalui Telepon';
        $this->tbak_tulis = true;
        $this->pemberi_perintah = $this->kunjungan->dokters->nama ?? null;
        $this->penerima_perintah = Auth::user()?->name;
        $this->showModal = true;
    }

    public function edit($id)
    {
        $row = PerintahLisanRanap::findOrFail($id);
        $this->itemId = $row->id;
        $this->tgl_jam = $row->tgl_jam ? $row->tgl_jam->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i');
        $this->jenis_komunikasi = $row->jenis_komunikasi ?: 'Melalui Telepon';
        $this->situation = $row->situation;
        $this->background = $row->background;
        $this->assessment = $row->assessment;
        $this->recommendation = $row->recommendation;
        $this->isi_perintah = $row->isi_perintah;
        $this->tbak_tulis = (bool) $row->tbak_tulis;
        $this->tbak_baca = (bool) $row->tbak_baca;
        $this->tbak_konfirmasi = (bool) $row->tbak_konfirmasi;
        $this->waktu_konfirmasi = $row->waktu_konfirmasi ? $row->waktu_konfirmasi->format('Y-m-d\TH:i') : null;
        $this->pemberi_perintah = $row->pemberi_perintah;
        $this->penerima_perintah = $row->penerima_perintah ?: $row->pic;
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
            'jenis_komunikasi' => 'required|string',
            'isi_perintah' => 'required|string',
        ], [
            'tgl_jam.required' => 'Tanggal dan jam wajib diisi.',
            'isi_perintah.required' => 'Isi perintah / hasil pemeriksaan kritis wajib diisi.',
        ]);

        if (!Schema::hasTable('perintah_lisan_ranaps')) {
            return flash('Tabel perintah_lisan_ranaps belum dimigrasi. Silakan jalankan: php artisan migrate', 'danger');
        }

        [$kunjunganAsal, $kunjunganRanap] = $this->resolveEpisodeKunjungan();
        $hasEpisodeCols = Schema::hasColumn('perintah_lisan_ranaps', 'kunjungan_asal_id')
            && Schema::hasColumn('perintah_lisan_ranaps', 'kunjungan_ranap_id');

        $payload = [
            'tgl_jam' => $this->tgl_jam,
            'jenis_komunikasi' => $this->jenis_komunikasi,
            'situation' => $this->situation,
            'background' => $this->background,
            'assessment' => $this->assessment,
            'recommendation' => $this->recommendation,
            'isi_perintah' => $this->isi_perintah,
            'tbak_tulis' => (bool) $this->tbak_tulis,
            'tbak_baca' => (bool) $this->tbak_baca,
            'tbak_konfirmasi' => (bool) $this->tbak_konfirmasi,
            'waktu_konfirmasi' => $this->tbak_konfirmasi ? ($this->waktu_konfirmasi ?: now()) : null,
            'pemberi_perintah' => $this->pemberi_perintah,
            'penerima_perintah' => $this->penerima_perintah ?: Auth::user()?->name,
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
            $row = PerintahLisanRanap::findOrFail($this->itemId);
            $row->update($payload);
        } else {
            $payload['kunjungan_id'] = $this->kunjungan->id;
            $payload['kodekunjungan'] = $this->kunjungan->kode;
            $payload['norm'] = $this->kunjungan->norm;
            if ($hasEpisodeCols && Schema::hasColumn('perintah_lisan_ranaps', 'asal_input')) {
                $payload['asal_input'] = $this->contextMode;
            }
            PerintahLisanRanap::create($payload);
        }

        $this->showModal = false;
        $this->loadData();
        $this->dispatch('refreshPage');
        flash('Catatan Perintah Lisan / SBAR-TBAK (RM2.1-RI) berhasil disimpan.', 'success');
    }

    public function hapus($id)
    {
        $row = PerintahLisanRanap::find($id);
        if ($row) {
            $row->delete();
        }
        $this->showModal = false;
        $this->loadData();
        $this->dispatch('refreshPage');
        flash('Catatan Perintah Lisan / SBAR-TBAK berhasil dihapus.', 'success');
    }

    public function render()
    {
        return view('livewire.ranap.modal-perintah-lisan-ranap');
    }
}
