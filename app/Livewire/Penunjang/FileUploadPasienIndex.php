<?php

namespace App\Livewire\Penunjang;

use App\Models\FileUploadPasien;
use App\Models\Kunjungan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class FileUploadPasienIndex extends Component
{
    use WithFileUploads;
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public string $search = '';
    public string $filterType = '';
    public string $filterLabel = '';

    public bool $showModal = false;
    public ?int $editingId = null;

    public string $searchKunjungan = '';
    public ?int $kunjungan_id = null;
    public string $kodekunjungan = '';
    public string $kodebooking = '';
    public ?int $antrian_id = null;
    public string $norm = '';
    public string $namapasien = '';
    public string $nama = '';
    public string $label = '';
    public $file = null;
    public string $existingFileUrl = '';

    public ?int $deleteId = null;
    public string $deleteNama = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterType(): void
    {
        $this->resetPage();
    }

    public function updatingFilterLabel(): void
    {
        $this->resetPage();
    }

    public function resetFilter(): void
    {
        $this->reset(['search', 'filterType', 'filterLabel']);
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEditModal(int $id): void
    {
        $item = FileUploadPasien::findOrFail($id);
        $this->resetForm();
        $this->editingId = $item->id;
        $this->kunjungan_id = $item->kunjungan_id ? (int) $item->kunjungan_id : null;
        $this->kodekunjungan = (string) ($item->kodekunjungan ?? '');
        $this->kodebooking = (string) ($item->kodebooking ?? '');
        $this->antrian_id = $item->antrian_id ? (int) $item->antrian_id : null;
        $this->norm = (string) ($item->norm ?? '');
        $this->namapasien = (string) ($item->namapasien ?? '');
        $this->nama = (string) ($item->nama ?? '');
        $this->label = (string) ($item->label ?? '');
        $this->existingFileUrl = (string) ($item->fileurl ?? '');
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function selectKunjungan(int $kunjunganId): void
    {
        $kunjungan = Kunjungan::with('antrian')->find($kunjunganId);
        if (! $kunjungan) {
            return;
        }

        $this->kunjungan_id = $kunjungan->id;
        $this->kodekunjungan = (string) ($kunjungan->kode ?? '');
        $this->kodebooking = (string) ($kunjungan->antrian?->kodebooking ?? $kunjungan->kode ?? '');
        $this->antrian_id = $kunjungan->antrian?->id;
        $this->norm = (string) ($kunjungan->norm ?? '');
        $this->namapasien = (string) ($kunjungan->nama ?? '');
        $this->searchKunjungan = '';
    }

    public function clearKunjungan(): void
    {
        $this->kunjungan_id = null;
        $this->kodekunjungan = '';
        $this->kodebooking = '';
        $this->antrian_id = null;
    }

    public function save(): void
    {
        try {
            $rules = [
                'norm' => ['nullable', 'string', 'max:50'],
                'namapasien' => ['required', 'string', 'max:255'],
                'nama' => ['required', 'string', 'max:255'],
                'label' => ['nullable', 'string', 'max:100'],
                'file' => [
                    $this->editingId ? 'nullable' : 'required',
                    'file',
                    'mimes:pdf,jpg,jpeg,png,webp,doc,docx',
                    'max:10240',
                ],
            ];

            $validated = $this->validate($rules, [
                'namapasien.required' => 'Nama pasien wajib diisi.',
                'nama.required' => 'Nama berkas wajib diisi.',
                'file.required' => 'File berkas wajib dipilih.',
                'file.mimes' => 'Format file harus PDF, JPG, JPEG, PNG, WEBP, DOC, atau DOCX.',
                'file.max' => 'Ukuran file maksimal 10 MB.',
            ]);

            $fileUrl = $this->existingFileUrl;
            $fileType = null;

            if ($this->file) {
                $ext = strtolower($this->file->getClientOriginalExtension() ?: 'file');
                $safeName = Str::slug(pathinfo($validated['nama'], PATHINFO_FILENAME)) ?: 'berkas';
                $filename = now()->format('YmdHis') . '_' . Str::random(6) . '_' . $safeName . '.' . $ext;
                $storedPath = $this->file->storeAs('file-upload-pasien', $filename, 'public');

                if ($this->editingId && $this->existingFileUrl && ! Str::startsWith($this->existingFileUrl, ['http://', 'https://'])) {
                    Storage::disk('public')->delete($this->existingFileUrl);
                }

                $fileUrl = $storedPath;
                $fileType = $ext;
            }

            $payload = [
                'kunjungan_id' => $this->kunjungan_id,
                'kodekunjungan' => $this->kodekunjungan !== '' ? $this->kodekunjungan : null,
                'kodebooking' => $this->kodebooking !== '' ? $this->kodebooking : null,
                'antrian_id' => $this->antrian_id,
                'norm' => $this->norm !== '' ? $this->norm : null,
                'namapasien' => $validated['namapasien'],
                'nama' => $validated['nama'],
                'label' => $validated['label'] !== '' ? $validated['label'] : null,
                'fileurl' => $fileUrl,
            ];

            if ($fileType !== null) {
                $payload['type'] = $fileType;
            }

            if ($this->editingId) {
                $item = FileUploadPasien::findOrFail($this->editingId);
                $item->update($payload);
                $msg = 'Berkas pasien berhasil diperbarui.';
            } else {
                $payload['type'] = $fileType ?? 'file';
                FileUploadPasien::create($payload);
                $msg = 'Berkas pasien berhasil diunggah.';
            }

            $this->closeModal();
            flash($msg, 'success');
            $this->dispatch('app-notify', type: 'success', title: 'Berhasil', message: $msg);
        } catch (ValidationException $e) {
            $firstError = collect($e->errors())->flatten()->first() ?: 'Periksa kembali isian form.';
            $this->dispatch('app-notify', type: 'warning', title: 'Validasi Gagal', message: $firstError);
            throw $e;
        } catch (\Throwable $th) {
            flash('Gagal menyimpan berkas: ' . $th->getMessage(), 'danger');
            $this->dispatch('app-notify', type: 'error', title: 'Gagal Menyimpan', message: $th->getMessage());
        }
    }

    public function confirmDelete(int $id): void
    {
        $item = FileUploadPasien::findOrFail($id);
        $this->deleteId = $item->id;
        $this->deleteNama = (string) $item->nama;
    }

    public function cancelDelete(): void
    {
        $this->deleteId = null;
        $this->deleteNama = '';
    }

    public function destroy(): void
    {
        if (! $this->deleteId) {
            return;
        }

        try {
            $item = FileUploadPasien::findOrFail($this->deleteId);
            if ($item->fileurl && ! Str::startsWith($item->fileurl, ['http://', 'https://'])) {
                Storage::disk('public')->delete($item->fileurl);
            }
            $item->delete();

            $this->cancelDelete();
            flash('Berkas pasien berhasil dihapus.', 'success');
            $this->dispatch('app-notify', type: 'success', title: 'Dihapus', message: 'Berkas pasien berhasil dihapus.');
        } catch (\Throwable $th) {
            flash('Gagal menghapus berkas: ' . $th->getMessage(), 'danger');
            $this->dispatch('app-notify', type: 'error', title: 'Gagal Menghapus', message: $th->getMessage());
        }
    }

    protected function resetForm(): void
    {
        $this->reset([
            'editingId',
            'searchKunjungan',
            'kunjungan_id',
            'kodekunjungan',
            'kodebooking',
            'antrian_id',
            'norm',
            'namapasien',
            'nama',
            'label',
            'file',
            'existingFileUrl',
        ]);
        $this->resetValidation();
    }

    public function render()
    {
        $trimmedSearch = trim($this->search);
        $query = FileUploadPasien::query()
            ->when($trimmedSearch !== '', function ($q) use ($trimmedSearch) {
                $like = '%' . $trimmedSearch . '%';
                $q->where(function ($sub) use ($like) {
                    $sub->where('namapasien', 'like', $like)
                        ->orWhere('norm', 'like', $like)
                        ->orWhere('kodekunjungan', 'like', $like)
                        ->orWhere('kodebooking', 'like', $like)
                        ->orWhere('nama', 'like', $like)
                        ->orWhere('label', 'like', $like);
                });
            })
            ->when($this->filterLabel !== '', fn ($q) => $q->where('label', $this->filterLabel))
            ->when($this->filterType === 'pdf', fn ($q) => $q->where('type', 'pdf'))
            ->when($this->filterType === 'image', fn ($q) => $q->whereIn('type', ['jpg', 'jpeg', 'png', 'webp']))
            ->when($this->filterType === 'other', fn ($q) => $q->whereNotIn('type', ['pdf', 'jpg', 'jpeg', 'png', 'webp']))
            ->orderByDesc('created_at');

        $items = $query->paginate(15);

        $labels = FileUploadPasien::query()
            ->whereNotNull('label')
            ->where('label', '!=', '')
            ->distinct()
            ->orderBy('label')
            ->pluck('label');

        $kunjunganOptions = collect();
        if ($this->showModal && trim($this->searchKunjungan) !== '') {
            $likeKunjungan = '%' . trim($this->searchKunjungan) . '%';
            $kunjunganOptions = Kunjungan::with('units')
                ->where(function ($q) use ($likeKunjungan) {
                    $q->where('norm', 'like', $likeKunjungan)
                        ->orWhere('nama', 'like', $likeKunjungan)
                        ->orWhere('kode', 'like', $likeKunjungan);
                })
                ->orderByDesc('tgl_masuk')
                ->limit(8)
                ->get();
        }

        return view('livewire.penunjang.file-upload-pasien-index', compact('items', 'labels', 'kunjunganOptions'))
            ->title('Upload Berkas Pasien');
    }
}
