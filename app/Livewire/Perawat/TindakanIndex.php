<?php

namespace App\Livewire\Perawat;

use App\Exports\TindakanExport;
use App\Imports\TindakanImport;
use App\Models\Tindakan;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class TindakanIndex extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $tindakan;
    public $id, $nama, $klasifikasi = 'Akomodasi', $jenispasien = 'SEMUA';
    public $jasa_pelayanan = 0, $jasa_dokter = 0, $jasa_rs = 0, $harga = 0;
    public $kode_icd9, $nama_icd9, $kode_snomed, $status = 1;
    public $search = '';
    public $form = false;
    public $formImport = false;
    public $fileTindakanImport;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatedJasaRs()
    {
        $this->recalculateHarga();
    }

    public function updatedJasaPelayanan()
    {
        $this->recalculateHarga();
    }

    public function updatedJasaDokter()
    {
        $this->recalculateHarga();
    }

    protected function recalculateHarga(): void
    {
        $jasaRs = $this->normalizeAmount($this->jasa_rs);
        $jasaPelayanan = $this->normalizeAmount($this->jasa_pelayanan);
        $jasaDokter = $this->normalizeAmount($this->jasa_dokter);

        $this->harga = $jasaRs + $jasaPelayanan + $jasaDokter;
    }

    protected function normalizeAmount($value): int|float
    {
        if (! is_numeric($value)) {
            return 0;
        }

        $num = (float) $value;
        if ($num < 0) {
            return 0;
        }

        return fmod($num, 1.0) === 0.0 ? (int) $num : $num;
    }

    protected function notify(string $type, string $title, string $message): void
    {
        $flashClass = $type === 'error' ? 'danger' : $type;
        flash($message, $flashClass);
        $this->dispatch('app-notify', [
            'type' => $type,
            'title' => $title,
            'message' => $message,
        ]);
    }

    public function resetForm()
    {
        $this->reset([
            'tindakan',
            'id',
            'nama',
            'kode_icd9',
            'nama_icd9',
            'kode_snomed',
        ]);
        $this->klasifikasi = 'Akomodasi';
        $this->jenispasien = 'SEMUA';
        $this->jasa_pelayanan = 0;
        $this->jasa_dokter = 0;
        $this->jasa_rs = 0;
        $this->harga = 0;
        $this->status = 1;
        $this->resetValidation();
    }

    public function create()
    {
        $this->resetForm();
        $this->form = true;
    }

    public function closeForm()
    {
        $this->form = false;
        $this->resetForm();
    }

    public function store()
    {
        try {
            $this->validate([
                'nama' => 'required|string|max:255',
                'klasifikasi' => 'required|string|max:255',
                'jenispasien' => 'required|in:SEMUA,JKN,NON-JKN',
                'jasa_pelayanan' => 'nullable|numeric|min:0',
                'jasa_dokter' => 'nullable|numeric|min:0',
                'jasa_rs' => 'nullable|numeric|min:0',
                'harga' => 'nullable|numeric|min:0',
                'kode_icd9' => 'nullable|string|max:50',
                'nama_icd9' => 'nullable|string|max:255',
                'kode_snomed' => 'nullable|string|max:50',
                'status' => 'required|in:0,1',
            ]);

            $jasaRs = $this->normalizeAmount($this->jasa_rs);
            $jasaPelayanan = $this->normalizeAmount($this->jasa_pelayanan);
            $jasaDokter = $this->normalizeAmount($this->jasa_dokter);
            $totalKomponen = $jasaRs + $jasaPelayanan + $jasaDokter;
            $harga = $totalKomponen > 0 ? $totalKomponen : $this->normalizeAmount($this->harga);

            $tindakan = $this->tindakan ?? new Tindakan();
            $tindakan->nama = trim($this->nama);
            $tindakan->klasifikasi = $this->klasifikasi;
            $tindakan->jenispasien = $this->jenispasien;
            $tindakan->jasa_pelayanan = $jasaPelayanan;
            $tindakan->jasa_dokter = $jasaDokter;
            $tindakan->jasa_rs = $jasaRs;
            $tindakan->harga = $harga;
            $tindakan->kode_icd9 = filled($this->kode_icd9) ? trim($this->kode_icd9) : null;
            $tindakan->nama_icd9 = filled($this->nama_icd9) ? trim($this->nama_icd9) : null;
            $tindakan->kode_snomed = filled($this->kode_snomed) ? trim($this->kode_snomed) : null;
            $tindakan->status = (int) $this->status;
            $tindakan->user = auth()->id();
            $tindakan->pic = auth()->user()?->name;
            $tindakan->save();

            $namaTindakan = $tindakan->nama;
            $this->closeForm();
            $this->notify('success', 'Berhasil', 'Tindakan ' . $namaTindakan . ' berhasil disimpan');
        } catch (ValidationException $e) {
            $firstError = collect($e->validator->errors()->all())->first() ?? 'Periksa kembali input yang belum valid.';
            $this->notify('error', 'Validasi Gagal', $firstError);
            throw $e;
        } catch (\Throwable $th) {
            $this->notify('error', 'Gagal Menyimpan', 'Terjadi kesalahan saat menyimpan tindakan: ' . $th->getMessage());
        }
    }

    public function edit($id)
    {
        $tindakan = Tindakan::findOrFail($id);
        $this->resetValidation();
        $this->tindakan = $tindakan;
        $this->id = $tindakan->id;
        $this->nama = $tindakan->nama;
        $this->klasifikasi = $tindakan->klasifikasi ?: 'Akomodasi';
        $this->jenispasien = $tindakan->jenispasien ?: 'SEMUA';
        $this->jasa_pelayanan = $this->normalizeAmount($tindakan->jasa_pelayanan);
        $this->jasa_dokter = $this->normalizeAmount($tindakan->jasa_dokter);
        $this->jasa_rs = $this->normalizeAmount($tindakan->jasa_rs);
        $this->harga = $this->normalizeAmount($tindakan->harga);
        $this->kode_icd9 = $tindakan->kode_icd9;
        $this->nama_icd9 = $tindakan->nama_icd9;
        $this->kode_snomed = $tindakan->kode_snomed;
        $this->status = (int) $tindakan->status;
        $this->form = true;
    }

    public function destroy($id)
    {
        try {
            $tindakan = Tindakan::findOrFail($id);
            $namaTindakan = $tindakan->nama;
            $tindakan->delete();
            $this->notify('success', 'Berhasil', 'Tindakan ' . $namaTindakan . ' berhasil dihapus');
        } catch (\Throwable $th) {
            $this->notify('error', 'Gagal Menghapus', 'Terjadi kesalahan saat menghapus tindakan: ' . $th->getMessage());
        }
    }

    public function toggleStatus($id)
    {
        try {
            $tindakan = Tindakan::findOrFail($id);
            $tindakan->status = $tindakan->status ? 0 : 1;
            $tindakan->user = auth()->id();
            $tindakan->pic = auth()->user()?->name;
            $tindakan->save();
            $this->notify('success', 'Berhasil', 'Status tindakan ' . $tindakan->nama . ' diperbarui');
        } catch (\Throwable $th) {
            $this->notify('error', 'Gagal Memperbarui Status', 'Terjadi kesalahan: ' . $th->getMessage());
        }
    }

    public function import()
    {
        try {
            $this->validate([
                'fileTindakanImport' => 'required|mimes:xlsx'
            ]);
            Excel::import(new TindakanImport, $this->fileTindakanImport->getRealPath());
            flash('Import Tindakan successfully', 'success');
            $this->formImport = false;
            $this->fileTindakanImport = null;
            return redirect()->route('tindakan.index');
        } catch (\Throwable $th) {
            flash('Mohon maaf ' . $th->getMessage(), 'danger');
        }
    }

    public function export()
    {
        try {
            $time = now()->format('Y-m-d');
            return Excel::download(new TindakanExport, 'tindakan_backup_' . $time . '.xlsx');
        } catch (\Throwable $th) {
            flash('Mohon maaf ' . $th->getMessage(), 'danger');
        }
    }

    public function openFormImport()
    {
        $this->formImport = !$this->formImport;
        if (!$this->formImport) {
            $this->fileTindakanImport = null;
            $this->resetValidation();
        }
    }

    public function openForm()
    {
        if ($this->form) {
            $this->closeForm();
        } else {
            $this->create();
        }
    }

    public function mount()
    {
    }

    public function render()
    {
        $keyword = trim($this->search);
        $tindakans = Tindakan::query()
            ->when($keyword !== '', function ($query) use ($keyword) {
                $like = '%' . $keyword . '%';
                $query->where(function ($q) use ($like) {
                    $q->where('nama', 'like', $like)
                        ->orWhere('klasifikasi', 'like', $like)
                        ->orWhere('jenispasien', 'like', $like)
                        ->orWhere('kode_icd9', 'like', $like)
                        ->orWhere('nama_icd9', 'like', $like)
                        ->orWhere('kode_snomed', 'like', $like)
                        ->orWhere('pic', 'like', $like);
                });
            })
            ->latest('updated_at')
            ->paginate(15);

        return view('livewire.perawat.tindakan-index', compact('tindakans'))->title('Tindakan Pelayanan');
    }
}
