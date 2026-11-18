<?php

namespace App\Livewire\Dokter;

use App\Exports\DokterExport;
use App\Http\Controllers\PractitionerController;
use App\Imports\DokterImport;
use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class DokterIndex extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $search = '';
    public $filterStatus = '';
    public $filterSatuSehat = '';
    public $sortBy = 'nama';
    public $sortDirection = 'asc';
    public $perPage = 15;

    // Modal flags
    public $formModal = false;
    public $formImport = false;
    public $deleteModal = false;

    // Delete target
    public $deleteId, $deleteNama, $deleteKode, $deleteNik;

    // Form fields
    public $dokterId;
    public $nama, $kode, $kodejkn, $nik, $idpractitioner, $title, $gender = 'L', $sip, $status = 1;
    public $fileImport;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterSatuSehat()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function sort($field)
    {
        $allowed = ['kode', 'nama', 'kodejkn', 'nik', 'idpractitioner', 'status', 'updated_at'];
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

    public function render()
    {
        $search = '%' . trim($this->search) . '%';

        $dokters = Dokter::query()
            ->when(trim($this->search) !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', $search)
                        ->orWhere('kode', 'like', $search)
                        ->orWhere('kodejkn', 'like', $search)
                        ->orWhere('nik', 'like', $search)
                        ->orWhere('idpractitioner', 'like', $search)
                        ->orWhere('sip', 'like', $search);
                });
            })
            ->when($this->filterStatus !== '', function ($q) {
                $q->where('status', (int) $this->filterStatus);
            })
            ->when($this->filterSatuSehat === 'synced', function ($q) {
                $q->whereNotNull('idpractitioner')->where('idpractitioner', '!=', '');
            })
            ->when($this->filterSatuSehat === 'unsynced', function ($q) {
                $q->where(function ($sub) {
                    $sub->whereNull('idpractitioner')->orWhere('idpractitioner', '');
                });
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.dokter.dokter-index', compact('dokters'))->title('Dokter');
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->resetValidation();
        $this->formModal = true;
    }

    public function openEdit(int $id)
    {
        $this->resetForm();
        $this->resetValidation();

        $dokter = Dokter::findOrFail($id);
        $this->dokterId = $dokter->id;
        $this->nama = $dokter->nama;
        $this->kode = $dokter->kode;
        $this->kodejkn = $dokter->kodejkn;
        $this->nik = $dokter->nik;
        $this->idpractitioner = $dokter->idpractitioner;
        $this->title = $dokter->title;
        $this->gender = $dokter->gender ?: 'L';
        $this->sip = $dokter->sip;
        $this->status = (int) $dokter->status;

        $this->formModal = true;
    }

    public function closeFormModal()
    {
        $this->formModal = false;
        $this->resetForm();
        $this->resetValidation();
    }

    public function store()
    {
        $this->validate([
            'nama' => 'required|string|max:255',
            'kode' => [
                'required',
                'string',
                'max:50',
                Rule::unique('dokters', 'kode')->ignore($this->dokterId),
            ],
            'kodejkn' => 'nullable|string|max:50',
            'nik' => 'nullable|string|max:20',
            'idpractitioner' => 'nullable|string|max:100',
            'title' => 'nullable|string|max:100',
            'gender' => 'required|in:L,P',
            'sip' => 'nullable|string|max:100',
        ], [
            'nama.required' => 'Nama dokter wajib diisi.',
            'kode.required' => 'Kode dokter wajib diisi.',
            'kode.unique' => 'Kode dokter sudah digunakan.',
            'gender.required' => 'Jenis kelamin wajib dipilih.',
            'gender.in' => 'Jenis kelamin harus L atau P.',
        ]);

        $dokter = $this->dokterId ? Dokter::findOrFail($this->dokterId) : new Dokter();
        $dokter->kode = trim($this->kode);
        $dokter->nama = trim($this->nama);
        $dokter->kodejkn = $this->kodejkn ? trim($this->kodejkn) : null;
        $dokter->nik = $this->nik ? trim($this->nik) : null;
        $dokter->idpractitioner = $this->idpractitioner ? trim($this->idpractitioner) : null;
        $dokter->title = $this->title ?: null;
        $dokter->gender = $this->gender ?: 'L';
        $dokter->sip = $this->sip ? trim($this->sip) : null;
        $dokter->status = $this->dokterId ? (int) $this->status : 1;
        $dokter->user = Auth::id();
        $dokter->pic = Auth::user()?->name ?? 'System';
        $dokter->save();

        $nama = $dokter->nama;
        $this->closeFormModal();
        flash('Data dokter ' . $nama . ' berhasil disimpan.', 'success');
    }

    public function confirmDelete(int $id)
    {
        $dokter = Dokter::findOrFail($id);
        $this->deleteId = $dokter->id;
        $this->deleteNama = $dokter->nama;
        $this->deleteKode = $dokter->kode;
        $this->deleteNik = $dokter->nik;
        $this->deleteModal = true;
    }

    public function closeDeleteModal()
    {
        $this->deleteModal = false;
        $this->reset(['deleteId', 'deleteNama', 'deleteKode', 'deleteNik']);
    }

    public function destroy()
    {
        $dokter = Dokter::findOrFail($this->deleteId);
        $nama = $dokter->nama;
        $dokter->delete();

        $this->closeDeleteModal();
        flash('Data dokter ' . $nama . ' berhasil dihapus.', 'success');
    }

    public function toggleStatus(int $id)
    {
        $dokter = Dokter::findOrFail($id);
        $dokter->status = $dokter->status ? 0 : 1;
        $dokter->user = Auth::id();
        $dokter->pic = Auth::user()?->name ?? 'System';
        $dokter->save();

        $label = $dokter->status ? 'Aktif' : 'Nonaktif';
        flash('Status dokter ' . $dokter->nama . ' diubah menjadi ' . $label . '.', 'success');
    }

    /**
     * Ambil dan normalisasi data Practitioner dari SatuSehat berdasarkan NIK.
     */
    private function fetchPractitionerByNik(string $nik): array
    {
        $api = new PractitionerController();
        $res = $api->practitioner_by_nik(new Request(['nik' => $nik]));
        dd($res); // Debugging line, can be removed in production
        if (($res->metadata->code ?? 500) != 200) {
            return [
                'ok' => false,
                'found' => false,
                'message' => $res->metadata->message ?? 'Gagal menghubungi server SatuSehat.',
            ];
        }

        if (empty($res->response->entry)) {
            return [
                'ok' => true,
                'found' => false,
                'message' => 'Data Practitioner tidak ditemukan di SatuSehat.',
            ];
        }

        $resource = $res->response->entry[0]->resource ?? null;
        $practitionerId = $resource->id ?? null;

        if (!$practitionerId) {
            return [
                'ok' => true,
                'found' => false,
                'message' => 'ID Practitioner tidak tersedia pada response SatuSehat.',
            ];
        }

        return [
            'ok' => true,
            'found' => true,
            'id' => $practitionerId,
            'resource' => $resource,
        ];
    }

    /**
     * Cari Practitioner ID dari SatuSehat berdasarkan NIK yang sedang diinput di modal.
     */
    public function cariIdPractitioner()
    {
        $nik = trim((string) $this->nik);
        if ($nik === '') {
            flash('NIK harus diisi terlebih dahulu untuk mencari IdPractitioner SatuSehat.', 'danger');
            return;
        }

        try {
            $result = $this->fetchPractitionerByNik($nik);

            if ($result['found']) {
                $resource = $result['resource'];
                $practitionerId = $result['id'];
                $this->idpractitioner = $practitionerId;

                if (empty($this->nama) && !empty($resource->name[0]->text)) {
                    $this->nama = $resource->name[0]->text;
                }
                if (!empty($resource->gender)) {
                    $this->gender = $resource->gender === 'female' ? 'P' : 'L';
                }

                if ($this->dokterId) {
                    Dokter::whereKey($this->dokterId)->update([
                        'idpractitioner' => $practitionerId,
                        'user' => Auth::id(),
                        'pic' => Auth::user()?->name ?? 'System',
                    ]);
                }

                flash('IdPractitioner SatuSehat berhasil disinkronkan: ' . $practitionerId, 'success');
                return;
            }

            if (!$result['ok']) {
                flash($result['message'], 'danger');
                return;
            }

            flash("Data Practitioner untuk NIK {$nik} tidak ditemukan di SatuSehat.", 'warning');
        } catch (\Throwable $th) {
            flash('Gagal sinkronisasi SatuSehat: ' . $th->getMessage(), 'danger');
        }
    }

    /**
     * Sinkronisasi Practitioner ID SatuSehat untuk satu baris dokter berdasarkan ID.
     */
    public function syncSatuSehat(int $id)
    {
        $dokter = Dokter::findOrFail($id);
        $nik = trim((string) $dokter->nik);

        if ($nik === '') {
            flash('NIK dokter ' . $dokter->nama . ' belum diisi.', 'danger');
            return;
        }

        try {
            $result = $this->fetchPractitionerByNik($nik);

            if ($result['found']) {
                $practitionerId = $result['id'];
                $dokter->update([
                    'idpractitioner' => $practitionerId,
                    'user' => Auth::id(),
                    'pic' => Auth::user()?->name ?? 'System',
                ]);
                flash('Dokter ' . $dokter->nama . ' berhasil disinkronkan SatuSehat (ID: ' . $practitionerId . ').', 'success');
                return;
            }

            if (!$result['ok']) {
                flash($result['message'] . ' (' . $dokter->nama . ')', 'danger');
                return;
            }

            flash("Data Practitioner untuk {$dokter->nama} (NIK: {$nik}) tidak ditemukan di SatuSehat.", 'warning');
        } catch (\Throwable $th) {
            flash('Gagal sinkronisasi SatuSehat (' . $dokter->nama . '): ' . $th->getMessage(), 'danger');
        }
    }

    /**
     * Sinkronisasi massal semua dokter yang memiliki NIK tetapi belum memiliki IdPractitioner.
     */
    public function syncAllSatuSehat()
    {
        $dokters = Dokter::query()
            ->whereNotNull('nik')
            ->where('nik', '!=', '')
            ->where(function ($q) {
                $q->whereNull('idpractitioner')->orWhere('idpractitioner', '');
            })
            ->get();

        if ($dokters->isEmpty()) {
            flash('Semua dokter yang memiliki NIK sudah tersinkronisasi dengan SatuSehat.', 'info');
            return;
        }

        $synced = 0;
        $notFound = 0;
        $failed = 0;
        $userId = Auth::id();
        $picName = Auth::user()?->name ?? 'System';

        foreach ($dokters as $dokter) {
            try {
                $result = $this->fetchPractitionerByNik(trim($dokter->nik));
                if ($result['found']) {
                    $dokter->update([
                        'idpractitioner' => $result['id'],
                        'user' => $userId,
                        'pic' => $picName,
                    ]);
                    $synced++;
                } elseif ($result['ok']) {
                    $notFound++;
                } else {
                    $failed++;
                }
            } catch (\Throwable $th) {
                $failed++;
            }
        }

        $theme = $synced > 0 ? 'success' : ($notFound > 0 && $failed === 0 ? 'warning' : 'danger');
        flash("Sinkronisasi SatuSehat selesai: {$synced} berhasil, {$notFound} tidak ditemukan, {$failed} gagal.", $theme);
    }

    public function resetForm()
    {
        $this->reset([
            'dokterId',
            'nama',
            'kode',
            'kodejkn',
            'nik',
            'idpractitioner',
            'title',
            'sip',
        ]);
        $this->gender = 'L';
        $this->status = 1;
    }

    public function openFormImport()
    {
        $this->resetValidation();
        $this->fileImport = null;
        $this->formImport = true;
    }

    public function closeFormImport()
    {
        $this->formImport = false;
        $this->fileImport = null;
        $this->resetValidation();
    }

    public function import()
    {
        try {
            $this->validate([
                'fileImport' => 'required|mimes:xlsx|max:10240',
            ], [
                'fileImport.required' => 'File Excel wajib dipilih.',
                'fileImport.mimes' => 'Format file harus .xlsx.',
            ]);

            Excel::import(new DokterImport, $this->fileImport->getRealPath());
            $this->closeFormImport();
            flash('Import data dokter berhasil.', 'success');
        } catch (\Throwable $th) {
            flash('Mohon maaf, import gagal: ' . $th->getMessage(), 'danger');
        }
    }

    public function export()
    {
        try {
            $time = now()->format('Y-m-d');
            return Excel::download(new DokterExport, 'dokter_backup_' . $time . '.xlsx');
        } catch (\Throwable $th) {
            flash('Mohon maaf, export gagal: ' . $th->getMessage(), 'danger');
        }
    }

    public function placeholder()
    {
        return view('components.placeholder.placeholder-text');
    }
}
