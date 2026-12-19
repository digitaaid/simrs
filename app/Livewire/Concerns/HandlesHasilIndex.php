<?php

namespace App\Livewire\Concerns;

use App\Exports\HasilExport;
use App\Imports\HasilImport;
use App\Models\Pasien;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

trait HandlesHasilIndex
{
    use WithFileUploads;
    use WithPagination;

    public $search = '';

    public $filterTanggal = '';

    public $sortBy = 'tanggal';

    public $sortDirection = 'desc';

    // Modal flags
    public $formImport = false;

    public $fileImport;

    public $formModal = false;

    public $deleteModal = false;

    public $lihat = false;

    public $idLihat = null;

    // Delete target
    public $deleteId;

    public $deleteNama;

    public $deleteNorm;

    public $deletePemeriksaan;

    public $deleteTanggal;

    // Form fields
    public $id;

    public $norm;

    public $nama;

    public $nik;

    public $nomorkartu;

    public $tanggal;

    public $pemeriksaan;

    public $hasil;

    public $file;

    public $filename;

    public $fileurl;

    public $searchPasienResults = [];

    abstract protected function hasilModelClass(): string;

    abstract protected function hasilStorageFolder(): string;

    abstract protected function hasilFilePrefix(): string;

    abstract protected function hasilLabel(): string;

    abstract protected function hasilExportSlug(): string;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterTanggal()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'filterTanggal']);
        $this->resetPage();
    }

    public function sort($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->tanggal = now()->format('Y-m-d');
        $this->formModal = true;
    }

    public function openEdit($id)
    {
        $this->resetForm();
        $modelClass = $this->hasilModelClass();
        $record = $modelClass::findOrFail($id);
        $this->id = $record->id;
        $this->norm = $record->norm;
        $this->nama = $record->nama;
        $this->nik = $record->nik;
        $this->nomorkartu = $record->nomorkartu;
        $this->tanggal = $record->tanggal ? Carbon::parse($record->tanggal)->format('Y-m-d') : null;
        $this->pemeriksaan = $record->pemeriksaan;
        $this->hasil = $record->hasil;
        $this->filename = $record->filename;
        $this->fileurl = $record->fileurl;
        $this->formModal = true;
    }

    public function closeFormModal()
    {
        $this->formModal = false;
        $this->resetForm();
        $this->resetValidation();
    }

    private function resetForm()
    {
        $this->reset([
            'id',
            'norm',
            'nama',
            'nik',
            'nomorkartu',
            'tanggal',
            'pemeriksaan',
            'hasil',
            'file',
            'filename',
            'fileurl',
            'searchPasienResults',
        ]);
    }

    public function cariPasien()
    {
        $keyword = trim((string) $this->norm);
        if ($keyword === '') {
            flash('Masukkan No RM, NIK, atau Nama pasien terlebih dahulu.', 'warning');

            return;
        }

        $pasien = Pasien::where('norm', $keyword)->first();
        if ($pasien) {
            $this->pilihPasien($pasien->id);

            return;
        }

        $this->searchPasienResults = Pasien::where('norm', 'like', '%'.$keyword.'%')
            ->orWhere('nama', 'like', '%'.$keyword.'%')
            ->orWhere('nik', 'like', '%'.$keyword.'%')
            ->orWhere('nomorkartu', 'like', '%'.$keyword.'%')
            ->limit(10)
            ->get(['id', 'norm', 'nama', 'nik', 'nomorkartu'])
            ->toArray();

        if (empty($this->searchPasienResults)) {
            flash('Pasien dengan kata kunci "'.$keyword.'" tidak ditemukan.', 'danger');
        }
    }

    public function pilihPasien($pasienId)
    {
        $pasien = Pasien::find($pasienId);
        if (! $pasien) {
            return;
        }

        $this->norm = $pasien->norm;
        $this->nama = $pasien->nama;
        $this->nik = $pasien->nik;
        $this->nomorkartu = $pasien->nomorkartu;
        $this->searchPasienResults = [];
    }

    public function store()
    {
        $this->validate([
            'tanggal' => 'required|date',
            'norm' => 'required|string|max:50',
            'nama' => 'required|string|max:255',
            'nik' => 'nullable|string|max:50',
            'nomorkartu' => 'nullable|string|max:50',
            'pemeriksaan' => 'required|string',
            'hasil' => 'required|string',
            'file' => 'nullable|file|max:10240',
        ]);

        $folder = $this->hasilStorageFolder();
        $prefix = $this->hasilFilePrefix();

        if ($this->file && is_object($this->file)) {
            $safeNama = str_replace(['/', '\\', '?', '#', '%'], '_', (string) $this->nama);
            $ext = $this->file->getClientOriginalExtension();
            $filename = $this->norm.'_'.$safeNama.'_'.$prefix.'_'.$this->tanggal.now()->format('dmY_His').($ext ? '.'.$ext : '');
            $this->file->storeAs($folder, $filename, 'public');
            $this->filename = $filename;
            $this->fileurl = asset('storage/'.$folder.'/'.rawurlencode($filename));
        }

        $payload = [
            'nama' => $this->nama,
            'norm' => $this->norm,
            'nik' => $this->nik ?: null,
            'nomorkartu' => $this->nomorkartu ?: null,
            'tanggal' => $this->tanggal,
            'filename' => $this->filename ?? '',
            'fileurl' => $this->fileurl ?? '',
            'pemeriksaan' => $this->pemeriksaan,
            'hasil' => $this->hasil,
            'user' => Auth::id(),
            'pic' => Auth::user()->name,
        ];

        $modelClass = $this->hasilModelClass();
        if ($this->id) {
            $record = $modelClass::findOrFail($this->id);
            $record->update($payload);
        } else {
            $record = $modelClass::create($payload);
        }

        $this->closeFormModal();
        flash('Data '.strtolower($this->hasilLabel()).' '.$record->nama.' berhasil disimpan.', 'success');
    }

    public function lihatFile($id)
    {
        if ($this->lihat && (string) $this->idLihat === (string) $id) {
            $this->lihat = false;
            $this->idLihat = null;

            return;
        }

        $this->lihat = true;
        $this->idLihat = $id;
    }

    public function resolveFileUrl($item): ?string
    {
        $folder = $this->hasilStorageFolder();
        $filename = ltrim(trim((string) ($item->filename ?? '')), '/');
        $rawFileUrl = trim((string) ($item->fileurl ?? ''));

        if ($filename !== '' && Storage::disk('public')->exists($folder.'/'.$filename)) {
            return asset('storage/'.$folder.'/'.rawurlencode($filename));
        }

        if ($filename !== '' && Storage::disk('public')->exists('public/'.$folder.'/'.$filename)) {
            return asset('storage/public/'.$folder.'/'.rawurlencode($filename));
        }

        if ($rawFileUrl !== '') {
            $normalizedUrl = str_replace('/public/storage/', '/storage/', $rawFileUrl);
            $normalizedUrl = str_replace(' ', '%20', $normalizedUrl);

            if (! app()->runningInConsole() && request()) {
                $parsed = parse_url($normalizedUrl);
                $reqHost = preg_replace('/^www\./i', '', (string) request()->getHost());
                $urlHost = preg_replace('/^www\./i', '', (string) ($parsed['host'] ?? ''));

                if ($urlHost !== '' && strcasecmp($reqHost, $urlHost) === 0) {
                    $path = $parsed['path'] ?? '';
                    $query = isset($parsed['query']) ? '?'.$parsed['query'] : '';

                    return request()->getSchemeAndHttpHost().$path.$query;
                }
            }

            return $normalizedUrl;
        }

        if ($filename !== '') {
            return asset('storage/'.$folder.'/'.rawurlencode($filename));
        }

        return null;
    }

    public function isImageFile($item, ?string $url = null): bool
    {
        $source = (string) ($item->filename ?: parse_url((string) $url, PHP_URL_PATH));
        $ext = strtolower(pathinfo($source, PATHINFO_EXTENSION));

        return in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'], true);
    }

    public function confirmDelete($id)
    {
        $modelClass = $this->hasilModelClass();
        $record = $modelClass::findOrFail($id);
        $this->deleteId = $record->id;
        $this->deleteNama = $record->nama;
        $this->deleteNorm = $record->norm;
        $this->deletePemeriksaan = $record->pemeriksaan;
        $this->deleteTanggal = $record->tanggal;
        $this->deleteModal = true;
    }

    public function closeDeleteModal()
    {
        $this->deleteModal = false;
        $this->reset(['deleteId', 'deleteNama', 'deleteNorm', 'deletePemeriksaan', 'deleteTanggal']);
    }

    public function destroy()
    {
        $modelClass = $this->hasilModelClass();
        $record = $modelClass::findOrFail($this->deleteId);
        $nama = $record->nama;
        $record->delete();

        if ((string) $this->idLihat === (string) $this->deleteId) {
            $this->lihat = false;
            $this->idLihat = null;
        }

        $this->closeDeleteModal();
        flash('Data '.strtolower($this->hasilLabel()).' '.$nama.' berhasil dihapus.', 'success');
    }

    public function export()
    {
        try {
            $time = now()->format('Y-m-d');

            return Excel::download(
                new HasilExport($this->hasilModelClass()),
                $this->hasilExportSlug().'_backup_'.$time.'.xlsx'
            );
        } catch (\Throwable $th) {
            flash('Mohon maaf '.$th->getMessage(), 'danger');
        }
    }

    public function openFormImport()
    {
        $this->formImport = true;
    }

    public function closeFormImport()
    {
        $this->formImport = false;
        $this->fileImport = null;
        $this->resetValidation('fileImport');
    }

    public function import()
    {
        $this->validate([
            'fileImport' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            Excel::import(new HasilImport($this->hasilModelClass()), $this->fileImport->getRealPath());
            $this->closeFormImport();
            flash('Import '.strtolower($this->hasilLabel()).' berhasil.', 'success');
        } catch (\Throwable $th) {
            flash('Mohon maaf '.$th->getMessage(), 'danger');
        }
    }

    protected function fetchPaginatedHasil()
    {
        $modelClass = $this->hasilModelClass();
        $search = '%'.trim($this->search).'%';

        return $modelClass::when(trim($this->search) !== '', function ($q) use ($search) {
            $q->where(function ($sub) use ($search) {
                $sub->where('norm', 'like', $search)
                    ->orWhere('nama', 'like', $search)
                    ->orWhere('nik', 'like', $search)
                    ->orWhere('nomorkartu', 'like', $search)
                    ->orWhere('pemeriksaan', 'like', $search)
                    ->orWhere('hasil', 'like', $search)
                    ->orWhere('pic', 'like', $search);
            });
        })
            ->when($this->filterTanggal !== '', function ($q) {
                $q->whereDate('tanggal', $this->filterTanggal);
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->orderByDesc('id')
            ->paginate(15);
    }
}
