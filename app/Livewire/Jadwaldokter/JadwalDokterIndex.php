<?php

namespace App\Livewire\Jadwaldokter;

use App\Exports\JadwalDokterExport;
use App\Imports\JadwalDokterImport;
use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\Unit;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class JadwalDokterIndex extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $jadwalId;
    public $hari = '', $dokter = '', $unit = '', $mulai = '', $selesai = '', $kapasitas = '', $kuota_jkn = '', $kuota_nonjkn = '', $huruf = '';
    public $form = false;
    public $formImport = false;
    public $deleteModal = false;
    public $deleteId, $deleteDokter, $deleteUnit, $deleteHari, $deleteJam;
    public $fileImport;

    public $search = '';
    public $filterStatus = 'aktif'; // aktif | terhapus | semua
    public $filterHari = '';
    public $filterLibur = '';
    public $sortBy = 'hari';
    public $sortDirection = 'asc';
    public $perPage = 15;

    public $haris = [
        0 => 'Minggu',
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterHari()
    {
        $this->resetPage();
    }

    public function updatingFilterLibur()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function sort($field)
    {
        $allowed = ['hari', 'namadokter', 'namapoli', 'huruf', 'jampraktek', 'kapasitas', 'libur', 'updated_at', 'deleted_at'];
        if (!in_array($field, $allowed, true)) {
            return;
        }

        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function libur(int $id)
    {
        $jadwal = JadwalDokter::findOrFail($id);
        $jadwal->libur = $jadwal->libur ? 0 : 1;
        $jadwal->user = Auth::id();
        $jadwal->pic = Auth::user()?->name;
        $jadwal->save();

        $statusText = $jadwal->libur ? 'diliburkan' : 'diaktifkan kembali (masuk)';
        flash('Jadwal hari ' . $jadwal->namahari . ' ' . $jadwal->namadokter . ' ' . $statusText . '.', 'success');
    }

    public function confirmDelete(int $id)
    {
        $jadwal = JadwalDokter::findOrFail($id);
        $this->deleteId = $jadwal->id;
        $this->deleteDokter = $jadwal->namadokter;
        $this->deleteUnit = $jadwal->namapoli;
        $this->deleteHari = $jadwal->namahari;
        $this->deleteJam = $jadwal->jampraktek;
        $this->deleteModal = true;
    }

    public function closeDeleteModal()
    {
        $this->deleteModal = false;
        $this->reset(['deleteId', 'deleteDokter', 'deleteUnit', 'deleteHari', 'deleteJam']);
    }

    public function destroy(?int $id = null)
    {
        $targetId = $id ?? $this->deleteId;
        if (!$targetId) {
            return;
        }

        $jadwal = JadwalDokter::findOrFail($targetId);
        $label = $jadwal->namahari . ' - ' . $jadwal->namadokter . ' (' . $jadwal->namapoli . ')';
        $jadwal->user = Auth::id();
        $jadwal->pic = Auth::user()?->name;
        $jadwal->save();
        $jadwal->delete();

        $this->closeDeleteModal();
        $this->form = false;
        flash('Jadwal ' . $label . ' berhasil dihapus (nonaktif). Anda masih dapat melihat dan memulihkannya melalui filter Terhapus.', 'success');
    }

    public function restore(int $id)
    {
        $jadwal = JadwalDokter::onlyTrashed()->findOrFail($id);
        $jadwal->restore();
        $jadwal->user = Auth::id();
        $jadwal->pic = Auth::user()?->name;
        $jadwal->save();

        flash('Jadwal hari ' . $jadwal->namahari . ' ' . $jadwal->namadokter . ' berhasil dipulihkan menjadi aktif.', 'success');
    }

    public function forceDelete(int $id)
    {
        $jadwal = JadwalDokter::onlyTrashed()->findOrFail($id);
        $label = $jadwal->namahari . ' - ' . $jadwal->namadokter;
        $jadwal->forceDelete();

        flash('Jadwal ' . $label . ' berhasil dihapus permanen.', 'success');
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->resetValidation();
        $this->form = true;
    }

    public function edit(int $id)
    {
        $this->resetForm();
        $this->resetValidation();

        $jadwal = JadwalDokter::withTrashed()->findOrFail($id);
        $parts = array_map('trim', explode('-', (string) $jadwal->jampraktek));

        $this->jadwalId = $jadwal->id;
        $this->hari = (string) $jadwal->hari;
        $this->dokter = (string) $jadwal->kodedokter;
        $this->unit = (string) $jadwal->kodepoli;
        $this->mulai = $parts[0] ?? '';
        $this->selesai = $parts[1] ?? '';
        $this->kuota_jkn = $jadwal->getEffectiveKuotaJkn();
        $this->kuota_nonjkn = $jadwal->getEffectiveKuotaNonJkn();
        $this->kapasitas = (int) $this->kuota_jkn + (int) $this->kuota_nonjkn;
        $this->huruf = $jadwal->huruf;
        $this->form = true;
    }

    public function updatedKuotaJkn()
    {
        $this->syncKapasitasFromKuota();
    }

    public function updatedKuotaNonjkn()
    {
        $this->syncKapasitasFromKuota();
    }

    protected function syncKapasitasFromKuota(): void
    {
        if ($this->kuota_jkn === '' && $this->kuota_nonjkn === '') {
            $this->kapasitas = '';
            return;
        }

        $this->kapasitas = (int) ($this->kuota_jkn ?: 0) + (int) ($this->kuota_nonjkn ?: 0);
    }

    public function closeForm()
    {
        $this->form = false;
        $this->resetForm();
        $this->resetValidation();
    }

    public function formJadwal()
    {
        if ($this->form) {
            $this->closeForm();
        } else {
            $this->openCreate();
        }
    }

    public function store()
    {
        $this->validate([
            'hari' => 'required|in:0,1,2,3,4,5,6',
            'dokter' => 'required',
            'unit' => 'required',
            'mulai' => 'required',
            'selesai' => 'required',
            'kuota_jkn' => 'required|integer|min:0',
            'kuota_nonjkn' => 'required|integer|min:0',
            'huruf' => 'required|string|max:10',
        ], [
            'hari.required' => 'Hari wajib dipilih.',
            'dokter.required' => 'Dokter wajib dipilih.',
            'unit.required' => 'Unit / Poliklinik wajib dipilih.',
            'mulai.required' => 'Jam mulai wajib diisi.',
            'selesai.required' => 'Jam selesai wajib diisi.',
            'kuota_jkn.required' => 'Kuota JKN wajib diisi.',
            'kuota_jkn.integer' => 'Kuota JKN harus berupa angka.',
            'kuota_jkn.min' => 'Kuota JKN minimal 0.',
            'kuota_nonjkn.required' => 'Kuota Non-JKN wajib diisi.',
            'kuota_nonjkn.integer' => 'Kuota Non-JKN harus berupa angka.',
            'kuota_nonjkn.min' => 'Kuota Non-JKN minimal 0.',
            'huruf.required' => 'Huruf antrean wajib diisi.',
        ]);

        $kuotaJkn = (int) $this->kuota_jkn;
        $kuotaNonJkn = (int) $this->kuota_nonjkn;
        $kapasitas = $kuotaJkn + $kuotaNonJkn;
        $this->kapasitas = $kapasitas;

        if ($kapasitas < 1) {
            $this->addError('kapasitas', 'Total kapasitas (Kuota JKN + Kuota Non-JKN) minimal 1.');
            return;
        }

        $namaDokter = Dokter::withTrashed()->where('kode', $this->dokter)->value('nama');
        $namaUnit = Unit::withTrashed()->where('kode', $this->unit)->value('nama');

        if (!$namaDokter) {
            $this->addError('dokter', 'Data dokter tidak ditemukan.');
            return;
        }
        if (!$namaUnit) {
            $this->addError('unit', 'Data unit tidak ditemukan.');
            return;
        }

        $payload = [
            'hari' => (string) $this->hari,
            'kodedokter' => $this->dokter,
            'jampraktek' => trim($this->mulai) . '-' . trim($this->selesai),
            'kodepoli' => $this->unit,
            'kodesubspesialis' => $this->unit,
            'namahari' => $this->haris[(int) $this->hari],
            'namapoli' => $namaUnit,
            'namasubspesialis' => $namaUnit,
            'namadokter' => $namaDokter,
            'kapasitas' => $kapasitas,
            'kuota_jkn' => $kuotaJkn,
            'kuota_nonjkn' => $kuotaNonJkn,
            'huruf' => strtoupper(trim((string) $this->huruf)),
            'user' => Auth::id(),
            'pic' => Auth::user()?->name,
        ];

        if ($this->jadwalId) {
            $jadwal = JadwalDokter::withTrashed()->findOrFail($this->jadwalId);
            $jadwal->update($payload);
        } else {
            $jadwal = JadwalDokter::updateOrCreate(
                [
                    'hari' => $payload['hari'],
                    'kodedokter' => $payload['kodedokter'],
                    'kodepoli' => $payload['kodepoli'],
                    'jampraktek' => $payload['jampraktek'],
                ],
                $payload
            );
        }

        flash('Jadwal Hari ' . $jadwal->namahari . ' ' . $jadwal->namadokter . ' berhasil disimpan.', 'success');
        $this->closeForm();
    }

    public function import()
    {
        try {
            $this->validate([
                'fileImport' => 'required|mimes:xlsx'
            ]);
            Excel::import(new JadwalDokterImport, $this->fileImport->getRealPath());
            $this->formImport = false;
            $this->fileImport = null;
            return flash('Import Jadwal Dokter successfully', 'success');
        } catch (\Throwable $th) {
            flash('Mohon maaf ' . $th->getMessage(), 'danger');
        }
    }

    public function export()
    {
        try {
            $time = now()->format('Y-m-d');
            return Excel::download(new JadwalDokterExport, 'jadwaldokter_backup_' . $time . '.xlsx');
        } catch (\Throwable $th) {
            flash('Mohon maaf ' . $th->getMessage(), 'danger');
        }
    }

    public function openFormImport()
    {
        $this->formImport = !$this->formImport;
        $this->resetValidation();
    }

    protected function resetForm()
    {
        $this->reset(['jadwalId', 'hari', 'dokter', 'unit', 'mulai', 'selesai', 'kapasitas', 'kuota_jkn', 'kuota_nonjkn', 'huruf']);
    }

    public function render()
    {
        $search = '%' . trim($this->search) . '%';
        $dokters = Dokter::orderBy('nama')->pluck('nama', 'kode');
        $units = Unit::orderBy('nama')->pluck('nama', 'kode');

        $query = JadwalDokter::with(['dokter', 'unit']);

        if ($this->filterStatus === 'terhapus') {
            $query->onlyTrashed();
        } elseif ($this->filterStatus === 'semua') {
            $query->withTrashed();
        }

        $jadwals = $query
            ->when(trim($this->search) !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('namadokter', 'like', $search)
                        ->orWhere('namapoli', 'like', $search)
                        ->orWhere('namahari', 'like', $search)
                        ->orWhere('kodedokter', 'like', $search)
                        ->orWhere('kodepoli', 'like', $search)
                        ->orWhere('huruf', 'like', $search)
                        ->orWhere('jampraktek', 'like', $search);
                });
            })
            ->when($this->filterHari !== '', function ($q) {
                $q->where('hari', $this->filterHari);
            })
            ->when($this->filterLibur !== '', function ($q) {
                $q->where('libur', (int) $this->filterLibur);
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate($this->perPage);

        $countAktif = JadwalDokter::count();
        $countTerhapus = JadwalDokter::onlyTrashed()->count();

        return view('livewire.jadwaldokter.jadwal-dokter-index', compact(
            'jadwals',
            'dokters',
            'units',
            'countAktif',
            'countTerhapus'
        ))->title('Jadwal Dokter Rawat Jalan');
    }
}
