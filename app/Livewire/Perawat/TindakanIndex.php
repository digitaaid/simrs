<?php

namespace App\Livewire\Perawat;

use App\Exports\TindakanExport;
use App\Imports\TindakanImport;
use App\Models\Tindakan;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class TindakanIndex extends Component
{
    use WithPagination;
    use WithFileUploads;

    protected $paginationTheme = 'bootstrap';

    public $tindakan;
    public $id, $nama, $klasifikasi = 'Akomodasi', $jenispasien = 'SEMUA';
    public $jasa_pelayanan = 0, $jasa_rs = 0, $harga = 0;
    public $kode_icd9, $nama_icd9, $kode_snomed, $status = 1;
    public $search = '';
    public $form = false;
    public $formImport = false;
    public $fileTindakanImport;

    public function updatingSearch()
    {
        $this->resetPage();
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
        $this->validate([
            'nama' => 'required|string|max:255',
            'klasifikasi' => 'required|string|max:255',
            'jenispasien' => 'required|in:SEMUA,JKN,NON-JKN',
            'jasa_pelayanan' => 'nullable|numeric|min:0',
            'jasa_rs' => 'nullable|numeric|min:0',
            'harga' => 'nullable|numeric|min:0',
            'kode_icd9' => 'nullable|string|max:50',
            'nama_icd9' => 'nullable|string|max:255',
            'kode_snomed' => 'nullable|string|max:50',
            'status' => 'required|in:0,1',
        ]);

        $tindakan = $this->tindakan ?? new Tindakan();
        $tindakan->nama = trim($this->nama);
        $tindakan->klasifikasi = $this->klasifikasi;
        $tindakan->jenispasien = $this->jenispasien;
        $tindakan->jasa_pelayanan = is_numeric($this->jasa_pelayanan) ? $this->jasa_pelayanan : 0;
        $tindakan->jasa_rs = is_numeric($this->jasa_rs) ? $this->jasa_rs : 0;
        $tindakan->harga = is_numeric($this->harga) ? $this->harga : 0;
        $tindakan->kode_icd9 = filled($this->kode_icd9) ? trim($this->kode_icd9) : null;
        $tindakan->nama_icd9 = filled($this->nama_icd9) ? trim($this->nama_icd9) : null;
        $tindakan->kode_snomed = filled($this->kode_snomed) ? trim($this->kode_snomed) : null;
        $tindakan->status = (int) $this->status;
        $tindakan->user = auth()->id();
        $tindakan->pic = auth()->user()?->name;
        $tindakan->save();

        $namaTindakan = $tindakan->nama;
        $this->closeForm();
        flash('Tindakan ' . $namaTindakan . ' berhasil disimpan', 'success');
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
        $this->jasa_pelayanan = is_numeric($tindakan->jasa_pelayanan) ? $tindakan->jasa_pelayanan : 0;
        $this->jasa_rs = is_numeric($tindakan->jasa_rs) ? $tindakan->jasa_rs : 0;
        $this->harga = is_numeric($tindakan->harga) ? $tindakan->harga : 0;
        $this->kode_icd9 = $tindakan->kode_icd9;
        $this->nama_icd9 = $tindakan->nama_icd9;
        $this->kode_snomed = $tindakan->kode_snomed;
        $this->status = (int) $tindakan->status;
        $this->form = true;
    }

    public function destroy($id)
    {
        $tindakan = Tindakan::findOrFail($id);
        $namaTindakan = $tindakan->nama;
        $tindakan->delete();
        flash('Tindakan ' . $namaTindakan . ' berhasil dihapus', 'success');
    }

    public function toggleStatus($id)
    {
        $tindakan = Tindakan::findOrFail($id);
        $tindakan->status = $tindakan->status ? 0 : 1;
        $tindakan->user = auth()->id();
        $tindakan->pic = auth()->user()?->name;
        $tindakan->save();
        flash('Status tindakan ' . $tindakan->nama . ' diperbarui', 'success');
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
