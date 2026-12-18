<?php

declare(strict_types=1);

namespace App\Livewire\Farmasi;

use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\ResepFarmasi;
use App\Models\ResepFarmasiDetail;
use App\Models\ResepObatDetail;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class LaporanObatPasienIndex extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    #[Url]
    public string $tanggal = '';

    #[Url]
    public string $pencarian = '';

    public int $perPage = 25;

    public function mount(): void
    {
        $user = Auth::user();
        if (! $user || ! $user->hasAnyPermission(['farmasi', 'apotek'])) {
            abort(403, 'Anda tidak memiliki akses ke halaman Laporan Obat Pasien.');
        }

        if ($this->tanggal === '') {
            $this->tanggal = now()->format('Y-m-d');
        }
    }

    public function updatingTanggal(): void
    {
        $this->resetPage();
    }

    public function updatingPencarian(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function resetFilter(): void
    {
        $this->pencarian = '';
        $this->tanggal = now()->format('Y-m-d');
        $this->perPage = 25;
        $this->resetPage();
    }

    public function render(): View
    {
        $search = trim($this->pencarian);
        $hasSearch = mb_strlen($search) >= 2;
        $tanggalSafe = preg_match('/^\d{4}-\d{2}-\d{2}$/', $this->tanggal)
            ? $this->tanggal
            : now()->format('Y-m-d');

        $resepObatQuery = DB::table('resep_obats')
            ->select([
                'id',
                DB::raw("'resep_obat' as source"),
                'kunjungan_id',
                'kodekunjungan',
                'kodebooking',
                'norm',
                'nama',
                'kode',
                'waktu',
                'dokter',
                'namadokter',
                'unit',
                'namaunit',
                'status',
            ])
            ->whereNull('deleted_at');

        $resepFarmasiOnlyQuery = DB::table('resep_farmasis')
            ->select([
                'id',
                DB::raw("'resep_farmasi' as source"),
                'kunjungan_id',
                'kodekunjungan',
                'kodebooking',
                'norm',
                'nama',
                'kode',
                'waktu',
                'dokter',
                'namadokter',
                'unit',
                'namaunit',
                'status',
            ])
            ->whereNull('deleted_at')
            ->whereNotExists(function ($sub): void {
                $sub->select(DB::raw(1))
                    ->from('resep_obats')
                    ->whereColumn('resep_obats.kode', 'resep_farmasis.kode')
                    ->whereNull('resep_obats.deleted_at');
            });

        $unionQuery = $resepObatQuery->unionAll($resepFarmasiOnlyQuery);

        $reseps = DB::query()
            ->fromSub($unionQuery, 'riwayat_resep')
            ->when($hasSearch, function ($q) use ($search): void {
                $like = '%' . $search . '%';
                $q->where(function ($sub) use ($like): void {
                    $sub->where('norm', 'like', $like)
                        ->orWhere('nama', 'like', $like)
                        ->orWhere('kode', 'like', $like)
                        ->orWhere('kodekunjungan', 'like', $like)
                        ->orWhere('kodebooking', 'like', $like);
                });
            }, function ($q) use ($tanggalSafe): void {
                $q->whereDate('waktu', $tanggalSafe);
            })
            ->orderByDesc('waktu')
            ->orderByDesc('id')
            ->paginate($this->perPage);

        $items = $reseps->getCollection();
        $kodes = $items->pluck('kode')->filter()->unique()->values();
        $resepObatIds = $items->where('source', 'resep_obat')->pluck('id')->filter()->unique()->values();
        $resepFarmasiIds = $items->where('source', 'resep_farmasi')->pluck('id')->filter()->unique()->values();
        $kunjunganIds = $items->pluck('kunjungan_id')->filter()->unique()->values();

        $resepFarmasiByKode = $kodes->isNotEmpty()
            ? ResepFarmasi::whereIn('kode', $kodes)->get()->keyBy('kode')
            : collect();

        $farmasiDetailsByKode = $kodes->isNotEmpty()
            ? ResepFarmasiDetail::whereIn('koderesep', $kodes)->get()->groupBy('koderesep')
            : collect();

        $farmasiDetailsByResepId = $resepFarmasiIds->isNotEmpty()
            ? ResepFarmasiDetail::whereIn('resep_id', $resepFarmasiIds)->get()->groupBy('resep_id')
            : collect();

        $obatDetailsByResepId = $resepObatIds->isNotEmpty()
            ? ResepObatDetail::whereIn('resep_id', $resepObatIds)->get()->groupBy('resep_id')
            : collect();

        $kunjungansById = $kunjunganIds->isNotEmpty()
            ? Kunjungan::with(['units', 'jaminans', 'dokters'])
                ->whereIn('id', $kunjunganIds)
                ->get()
                ->keyBy('id')
            : collect();

        $dokterCodes = $items->pluck('dokter')->filter()->unique()->values();
        $dokterByKode = $dokterCodes->isNotEmpty()
            ? Dokter::whereIn('kode', $dokterCodes)->get()->keyBy('kode')
            : collect();

        return view('livewire.farmasi.laporan-obat-pasien-index', [
            'reseps' => $reseps,
            'hasSearch' => $hasSearch,
            'tanggalSafe' => $tanggalSafe,
            'resepFarmasiByKode' => $resepFarmasiByKode,
            'farmasiDetailsByKode' => $farmasiDetailsByKode,
            'farmasiDetailsByResepId' => $farmasiDetailsByResepId,
            'obatDetailsByResepId' => $obatDetailsByResepId,
            'kunjungansById' => $kunjungansById,
            'dokterByKode' => $dokterByKode,
        ])->title('Laporan Obat Pasien');
    }
}
