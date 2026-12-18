<?php

declare(strict_types=1);

namespace App\Livewire\Farmasi;

use App\Models\MutasiObat;
use App\Models\Obat;
use App\Models\StokObat;
use App\Services\MutasiObatService;
use App\Traits\WithActionNotification;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithPagination;

class MutasiObatIndex extends Component
{
    use WithActionNotification;
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public $search = '';
    public $filterDepo = '';
    public $filterStatus = '';

    // Modal Request Mutasi
    public $showRequestModal = false;
    public $depo_asal = StokObat::DEPO_FARMASI;
    public $depo_tujuan = StokObat::DEPO_IGD;
    public $keterangan = '';
    public $items = [];
    public $searchingObat = [];
    public $obatResults = [];

    // Modal Proses / Approval Mutasi
    public $showApproveModal = false;
    public $selectedMutasiId = null;
    public $selectedMutasi = null;
    public $approvalInputs = [];
    public $stokAsalPreview = [];
    public $catatan_approval = '';

    // Tab Stok Per Depo
    public $activeTab = 'mutasi'; // 'mutasi' | 'stok_depo'
    public $searchStokDepo = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterDepo(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatingSearchStokDepo(): void
    {
        $this->resetPage();
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function openRequestModal(): void
    {
        $this->depo_asal = StokObat::DEPO_FARMASI;
        $this->depo_tujuan = StokObat::DEPO_IGD;
        $this->keterangan = '';
        $this->items = [
            ['obat_id' => '', 'nama_obat' => '', 'satuan' => '', 'stok_asal' => 0, 'stok_tujuan' => 0, 'qty_request' => 1, 'keterangan' => ''],
        ];
        $this->searchingObat = [];
        $this->obatResults = [];
        $this->resetValidation();
        $this->showRequestModal = true;
    }

    public function closeRequestModal(): void
    {
        $this->showRequestModal = false;
        $this->resetValidation();
    }

    public function updatedDepoAsal(): void
    {
        $this->refreshItemStocks();
    }

    public function updatedDepoTujuan(): void
    {
        $this->refreshItemStocks();
    }

    protected function refreshItemStocks(): void
    {
        $ids = array_values(array_filter(array_map(fn ($r) => (int) ($r['obat_id'] ?? 0), $this->items)));
        if ($ids === []) {
            return;
        }
        $asalMap = Obat::stokMapByDepo($ids, (string) $this->depo_asal);
        $tujuanMap = Obat::stokMapByDepo($ids, (string) $this->depo_tujuan);
        foreach ($this->items as $idx => $row) {
            $oid = (int) ($row['obat_id'] ?? 0);
            if ($oid > 0) {
                $this->items[$idx]['stok_asal'] = $asalMap[$oid] ?? 0;
                $this->items[$idx]['stok_tujuan'] = $tujuanMap[$oid] ?? 0;
            }
        }
    }

    public function addItem(): void
    {
        $this->items[] = [
            'obat_id' => '',
            'nama_obat' => '',
            'satuan' => '',
            'stok_asal' => 0,
            'stok_tujuan' => 0,
            'qty_request' => 1,
            'keterangan' => '',
        ];
    }

    public function removeItem(int $index): void
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
        if ($this->items === []) {
            $this->addItem();
        }
    }

    public function cariObat(int $index): void
    {
        $keyword = trim((string) ($this->items[$index]['nama_obat'] ?? ''));
        $this->searchingObat = [$index => true];

        $obats = Obat::query()
            ->when($keyword !== '', fn ($q) => $q->where('nama', 'like', '%' . $keyword . '%'))
            ->orderBy('nama')
            ->limit(15)
            ->get(['id', 'nama', 'satuan', 'kemasan']);

        $ids = $obats->pluck('id')->all();
        $asalMap = Obat::stokMapByDepo($ids, (string) $this->depo_asal);
        $tujuanMap = Obat::stokMapByDepo($ids, (string) $this->depo_tujuan);

        $this->obatResults = $obats->map(fn ($o) => [
            'id' => $o->id,
            'nama' => $o->nama,
            'satuan' => $o->satuan ?: $o->kemasan,
            'stok_asal' => $asalMap[$o->id] ?? 0,
            'stok_tujuan' => $tujuanMap[$o->id] ?? 0,
        ])->all();
    }

    public function pilihObat(int $index, int $obatId): void
    {
        $obat = Obat::find($obatId);
        if (! $obat) {
            return;
        }

        $this->items[$index]['obat_id'] = $obat->id;
        $this->items[$index]['nama_obat'] = $obat->nama;
        $this->items[$index]['satuan'] = $obat->satuan ?: $obat->kemasan;
        $this->items[$index]['stok_asal'] = $obat->getStokByDepo((string) $this->depo_asal);
        $this->items[$index]['stok_tujuan'] = $obat->getStokByDepo((string) $this->depo_tujuan);
        $this->searchingObat = [];
        $this->obatResults = [];
    }

    public function submitRequest(MutasiObatService $service)
    {
        try {
            $this->validate([
                'depo_asal' => 'required|in:FARMASI,IGD,RANAP',
                'depo_tujuan' => 'required|in:FARMASI,IGD,RANAP|different:depo_asal',
                'items' => 'required|array|min:1',
                'items.*.obat_id' => 'required|integer|exists:obats,id',
                'items.*.qty_request' => 'required|integer|min:1',
            ], [
                'depo_tujuan.different' => 'Depo tujuan harus berbeda dari depo asal.',
                'items.*.obat_id.required' => 'Pilih obat dari daftar pencarian.',
                'items.*.qty_request.min' => 'Jumlah request minimal 1.',
            ]);

            $mutasi = $service->createRequest(
                (string) $this->depo_asal,
                (string) $this->depo_tujuan,
                $this->items,
                $this->keterangan ?: null,
                auth()->id(),
                auth()->user()?->name
            );

            $this->showRequestModal = false;

            return $this->notifySuccess('Request mutasi ' . $mutasi->kode . ' berhasil dibuat dan menunggu approval Depo Asal.');
        } catch (ValidationException $e) {
            $msg = collect($e->errors())->flatten()->first() ?: 'Periksa kembali data request mutasi.';
            $this->notifyError($msg);
            throw $e;
        } catch (\Throwable $th) {
            return $this->notifyError($th->getMessage());
        }
    }

    public function openApproveModal(int $id): void
    {
        $mutasi = MutasiObat::with('details')->findOrFail($id);
        $this->selectedMutasiId = $mutasi->id;
        $this->selectedMutasi = $mutasi;
        $this->catatan_approval = (string) ($mutasi->catatan_approval ?? '');

        $obatIds = $mutasi->details->pluck('obat_id')->all();
        $this->stokAsalPreview = Obat::stokMapByDepo($obatIds, $mutasi->depo_asal);

        $this->approvalInputs = [];
        foreach ($mutasi->details as $d) {
            $this->approvalInputs[$d->id] = [
                'qty_approved' => $d->qty_approved > 0 ? $d->qty_approved : $d->qty_request,
                'no_batch' => (string) ($d->no_batch ?? ''),
                'tgl_expire' => $d->tgl_expire ? $d->tgl_expire->format('Y-m-d') : '',
            ];
        }

        $this->showApproveModal = true;
    }

    public function closeApproveModal(): void
    {
        $this->showApproveModal = false;
        $this->selectedMutasiId = null;
        $this->selectedMutasi = null;
        $this->approvalInputs = [];
    }

    public function approveMutasi(MutasiObatService $service)
    {
        try {
            $mutasi = MutasiObat::findOrFail($this->selectedMutasiId);
            $service->approve(
                $mutasi,
                $this->approvalInputs,
                $this->catatan_approval ?: null,
                auth()->id(),
                auth()->user()?->name
            );

            $this->closeApproveModal();

            return $this->notifySuccess('Mutasi ' . $mutasi->kode . ' disetujui. Stok berhasil dipindahkan dari ' . StokObat::depoLabel($mutasi->depo_asal) . ' ke ' . StokObat::depoLabel($mutasi->depo_tujuan) . '.');
        } catch (\Throwable $th) {
            return $this->notifyError($th->getMessage());
        }
    }

    public function rejectMutasi(MutasiObatService $service)
    {
        try {
            $mutasi = MutasiObat::findOrFail($this->selectedMutasiId);
            $service->reject(
                $mutasi,
                $this->catatan_approval ?: null,
                auth()->id(),
                auth()->user()?->name
            );

            $this->closeApproveModal();

            return $this->notifyWarning('Mutasi ' . $mutasi->kode . ' ditolak.');
        } catch (\Throwable $th) {
            return $this->notifyError($th->getMessage());
        }
    }

    public function deleteRequest(int $id)
    {
        try {
            $mutasi = MutasiObat::findOrFail($id);
            if ($mutasi->status !== MutasiObat::STATUS_REQUEST) {
                return $this->notifyError('Hanya request berstatus Menunggu Approval yang dapat dihapus.');
            }
            $kode = $mutasi->kode;
            $mutasi->delete();

            return $this->notifySuccess('Request mutasi ' . $kode . ' berhasil dihapus.');
        } catch (\Throwable $th) {
            return $this->notifyError($th->getMessage());
        }
    }

    public function render()
    {
        $mutasis = MutasiObat::query()
            ->withCount('details')
            ->when($this->filterDepo !== '', fn ($q) => $q->where('depo_tujuan', $this->filterDepo))
            ->when($this->filterStatus !== '', fn ($q) => $q->where('status', $this->filterStatus))
            ->when(trim((string) $this->search) !== '', function ($q) {
                $term = '%' . trim((string) $this->search) . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('kode', 'like', $term)
                        ->orWhere('requested_by_name', 'like', $term)
                        ->orWhere('keterangan', 'like', $term);
                });
            })
            ->latest('tanggal_request')
            ->paginate(15, ['*'], 'mutasiPage');

        $pendingCount = MutasiObat::where('status', MutasiObat::STATUS_REQUEST)->count();

        $stokDepoList = collect();
        $stokMaps = [
            StokObat::DEPO_FARMASI => [],
            StokObat::DEPO_IGD => [],
            StokObat::DEPO_RANAP => [],
        ];

        if ($this->activeTab === 'stok_depo') {
            $stokDepoList = Obat::query()
                ->when(trim((string) $this->searchStokDepo) !== '', fn ($q) => $q->where('nama', 'like', '%' . trim((string) $this->searchStokDepo) . '%'))
                ->orderBy('nama')
                ->paginate(20, ['id', 'nama', 'satuan', 'kemasan', 'stok_minimum'], 'stokPage');

            $ids = $stokDepoList->pluck('id')->all();
            foreach (array_keys($stokMaps) as $depoKey) {
                $stokMaps[$depoKey] = Obat::stokMapByDepo($ids, $depoKey);
            }
        }

        return view('livewire.farmasi.mutasi-obat-index', [
            'mutasis' => $mutasis,
            'pendingCount' => $pendingCount,
            'stokDepoList' => $stokDepoList,
            'stokMaps' => $stokMaps,
        ])->title('Mutasi & Stok Obat Antar Depo');
    }
}
