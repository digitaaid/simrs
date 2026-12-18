<?php

namespace App\Livewire\Kemoterapi;

use App\Models\ResepKemoterapi;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class ModalKemoterapiRajal extends Component
{
    public $antrian;
    public $kunjungan;
    public $showForm = false;

    public $editingId = null;
    public $regimen;
    public $siklus_ke;
    public $diagnosa;
    public $diagnosa_icd10;
    public $berat_badan;
    public $tinggi_badan;
    public $bsa;
    public $premedikasi;
    public $protokol_obat;
    public $instruksi_pemberian;
    public $catatan;

    public function mount($antrian, $kunjungan = null): void
    {
        $this->antrian = $antrian;
        $this->kunjungan = $kunjungan ?? $antrian->kunjungan;
    }

    public function updatedBeratBadan(): void
    {
        $this->bsa = ResepKemoterapi::hitungBsa($this->berat_badan, $this->tinggi_badan) ?? $this->bsa;
    }

    public function updatedTinggiBadan(): void
    {
        $this->bsa = ResepKemoterapi::hitungBsa($this->berat_badan, $this->tinggi_badan) ?? $this->bsa;
    }

    public function openCreate(): void
    {
        $this->editingId = null;
        $asesmen = $this->antrian?->asesmenrajal;
        $this->diagnosa = $asesmen?->diagnosa ?: $this->kunjungan?->diagnosa_awal;
        $this->diagnosa_icd10 = $asesmen?->icd1 ?: $this->kunjungan?->diagnosa1;
        $this->berat_badan = $asesmen?->berat_badan;
        $this->tinggi_badan = $asesmen?->tinggi_badan;
        $this->bsa = $asesmen?->bsa ?: ResepKemoterapi::hitungBsa($this->berat_badan, $this->tinggi_badan);
        $this->regimen = null;
        $this->siklus_ke = null;
        $this->premedikasi = null;
        $this->protokol_obat = null;
        $this->instruksi_pemberian = null;
        $this->catatan = null;
        $this->showForm = true;
    }

    public function openEdit(int $id): void
    {
        $resep = ResepKemoterapi::findOrFail($id);
        $this->editingId = $resep->id;
        $this->diagnosa = $resep->diagnosa;
        $this->diagnosa_icd10 = $resep->diagnosa_icd10;
        $this->regimen = $resep->regimen;
        $this->siklus_ke = $resep->siklus_ke;
        $this->berat_badan = $resep->berat_badan;
        $this->tinggi_badan = $resep->tinggi_badan;
        $this->bsa = $resep->bsa;
        $this->premedikasi = $resep->premedikasi;
        $this->protokol_obat = $resep->protokol_obat;
        $this->instruksi_pemberian = $resep->instruksi_pemberian;
        $this->catatan = $resep->catatan;
        $this->showForm = true;
    }

    public function closeForm(): void
    {
        $this->showForm = false;
        $this->resetValidation();
    }

    public function save(): void
    {
        try {
            $this->validate([
                'regimen' => 'required|string|max:255',
                'diagnosa' => 'nullable|string|max:255',
                'diagnosa_icd10' => 'nullable|string|max:255',
                'siklus_ke' => 'nullable|string|max:50',
                'berat_badan' => 'nullable|string|max:50',
                'tinggi_badan' => 'nullable|string|max:50',
                'bsa' => 'nullable|string|max:50',
            ]);

            $payload = [
                'waktu' => now(),
                'norm' => $this->antrian->norm ?? $this->kunjungan?->norm ?? '-',
                'nama' => $this->antrian->nama ?? $this->kunjungan?->nama ?? '-',
                'kunjungan_id' => $this->kunjungan ? (string) $this->kunjungan->id : null,
                'kodekunjungan' => $this->kunjungan?->kode,
                'diagnosa' => $this->diagnosa,
                'diagnosa_icd10' => $this->diagnosa_icd10,
                'regimen' => $this->regimen,
                'siklus_ke' => $this->siklus_ke,
                'berat_badan' => $this->berat_badan,
                'tinggi_badan' => $this->tinggi_badan,
                'bsa' => $this->bsa ?: ResepKemoterapi::hitungBsa($this->berat_badan, $this->tinggi_badan),
                'premedikasi' => $this->premedikasi,
                'protokol_obat' => $this->protokol_obat,
                'instruksi_pemberian' => $this->instruksi_pemberian,
                'catatan' => $this->catatan,
                'dpjp' => $this->antrian->dokters?->nama ?? $this->antrian->namadokter ?? $this->kunjungan?->dokters?->nama,
                'user' => (string) (auth()->id() ?? '1'),
                'pic' => auth()->user()?->name,
                'status' => '1',
            ];

            if ($this->editingId) {
                $resep = ResepKemoterapi::findOrFail($this->editingId);
                unset($payload['waktu'], $payload['status']);
                $resep->update($payload);
                $msg = 'Resep kemoterapi berhasil diperbarui.';
            } else {
                $payload['kode'] = ResepKemoterapi::generateKode();
                ResepKemoterapi::create($payload);
                $msg = 'Order resep kemoterapi berhasil ditambahkan.';
            }

            $this->showForm = false;
            flash($msg, 'success');
            $this->dispatch('notify', type: 'success', message: $msg);
        } catch (ValidationException $e) {
            $msg = collect($e->errors())->flatten()->first() ?: 'Periksa input resep kemoterapi.';
            flash($msg, 'danger');
            $this->dispatch('notify', type: 'error', message: $msg);
            throw $e;
        } catch (\Throwable $th) {
            flash('Gagal menyimpan resep kemoterapi: ' . $th->getMessage(), 'danger');
            $this->dispatch('notify', type: 'error', message: 'Gagal menyimpan resep kemoterapi.');
        }
    }

    public function delete(int $id): void
    {
        try {
            ResepKemoterapi::findOrFail($id)->delete();
            flash('Resep kemoterapi dihapus.', 'success');
            $this->dispatch('notify', type: 'success', message: 'Resep kemoterapi dihapus.');
        } catch (\Throwable $th) {
            flash('Gagal menghapus resep kemoterapi.', 'danger');
        }
    }

    public function render()
    {
        $reseps = ResepKemoterapi::query()
            ->when($this->kunjungan?->id, fn ($q) => $q->where('kunjungan_id', (string) $this->kunjungan->id))
            ->when(! $this->kunjungan?->id && $this->antrian?->norm, fn ($q) => $q->where('norm', $this->antrian->norm))
            ->latest('waktu')
            ->get();

        return view('livewire.kemoterapi.modal-kemoterapi-rajal', [
            'reseps' => $reseps,
        ]);
    }
}
