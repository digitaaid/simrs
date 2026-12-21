<?php

declare(strict_types=1);

namespace App\Livewire\Farmasi;

use App\Exports\ObatExport;
use App\Imports\ObatImport;
use App\Models\Obat;
use App\Models\SatuanKemasan;
use App\Services\TerminologiService;
use App\Traits\WithActionNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class ObatIndex extends Component
{
    use WithActionNotification;
    use WithFileUploads;
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public $obat;

    public $satuans = [];

    // Filter, pencarian, sorting, dan pagination
    public $search = '';

    public $filter = ''; // '', 'minimum', 'minus', 'near_ed'

    public $filterJenis = '';

    public $filterStatus = '1'; // '1' (default Aktif), '0' (Nonaktif), '' (Semua)

    public $filterKfa = ''; // '', 'mapped', 'unmapped'

    public $sortBy = 'nama';

    public $sortDirection = 'asc';

    public $perPage = 15;

    // Modal / Form state
    public $form = false;

    public $formImport = false;

    public $fileObatImport;

    // Form fields
    public $id;

    public $nama;

    public $zat_aktif;

    public $kode_kfa_zat_aktif;

    public $kekuatan;

    public $dosis_numerator_nilai;

    public $dosis_numerator_satuan;

    public $dosis_denominator_nilai;

    public $dosis_denominator_satuan;

    public $kemasan;

    public $konversi_satuan = 1;

    public $satuan;

    public $stok_minimum = 0;

    public $jenisobat = 'Obat';

    public $tipeobat;

    public $harga_beli = 0;

    public $diskon_beli = 0;

    public $ppn = 11;

    public $margin = 30;

    public $harga_jual = 0;

    public $harga_klinik;

    public $harga_bpjs = 0;

    public bool $is_double_ppn = false;

    public $merk;

    public $distributor;

    public $bpom;

    public $barcode;

    public $kode_kfa;

    public $nama_kfa;

    public $bentuk_sediaan_kode;

    public $bentuk_sediaan_nama;

    public $rute_kode;

    public $rute_nama;

    public string $kfaSearchQuery = '';

    public array $kfaSearchResults = [];

    public ?string $kfaSearchError = null;

    // Kalkulasi harga
    public $hargabelippn = 0;

    public $hargabelisatuan = 0;

    public $hargabelisatuanppn = 0;

    public $hargabelimargin = 0;

    public $hargajualppn = 0;

    protected array $queryString = [
        'filter' => ['except' => ''],
        'filterJenis' => ['except' => ''],
        'filterStatus' => ['except' => '1'],
        'filterKfa' => ['except' => ''],
        'search' => ['except' => ''],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilter(): void
    {
        $this->resetPage();
    }

    public function updatingFilterJenis(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatingFilterKfa(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'filter', 'filterJenis', 'filterKfa']);
        $this->filterStatus = '1';
        $this->resetPage();
    }

    public function sort(string $field): void
    {
        $allowed = ['nama', 'kode_kfa', 'real_stok', 'stok_minimum', 'harga_beli', 'harga_jual', 'harga_bpjs', 'jenisobat', 'status', 'updated_at'];
        if (! in_array($field, $allowed, true)) {
            return;
        }

        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function hitungKalkulasiHarga(): void
    {
        $hargaBeli = is_numeric($this->harga_beli) ? (float) $this->harga_beli : 0.0;
        $konversi = is_numeric($this->konversi_satuan) && (int) $this->konversi_satuan > 0
            ? (int) $this->konversi_satuan
            : 1;
        $ppn = is_numeric($this->ppn) && (float) $this->ppn >= 0 ? (float) $this->ppn : 0.0;
        $margin = is_numeric($this->margin) && (float) $this->margin >= 0 ? (float) $this->margin : 0.0;

        if ($hargaBeli <= 0) {
            $this->hargabelippn = 0;
            $this->hargabelisatuan = 0;
            $this->hargabelisatuanppn = 0;
            $this->hargabelimargin = 0;
            $this->hargajualppn = 0;

            return;
        }

        $this->hargabelippn = $this->applyPpn($hargaBeli, $ppn, $this->is_double_ppn);
        $this->hargabelisatuan = $hargaBeli / $konversi;
        $this->hargabelisatuanppn = $this->hargabelippn / $konversi;
        $this->hargabelimargin = $this->hargabelisatuanppn + ($this->hargabelisatuanppn * $margin / 100);
        $this->hargajualppn = $this->applyPpn($this->hargabelimargin, $ppn, $this->is_double_ppn);
    }

    /**
     * Terapkan PPN satu kali atau dua kali (bertingkat: nilai + PPN, lalu hasilnya + PPN lagi).
     */
    private function applyPpn(float $amount, float $ppn, bool $isDoublePpn): float
    {
        $afterFirst = $amount + ($amount * $ppn / 100);
        if ($isDoublePpn) {
            return round($afterFirst + ($afterFirst * $ppn / 100), 4);
        }

        return round($afterFirst, 4);
    }

    public function updatedHargaBeli(): void
    {
        $this->hitungKalkulasiHarga();
    }

    public function updatedKonversiSatuan(): void
    {
        $this->hitungKalkulasiHarga();
    }

    public function updatedPpn(): void
    {
        $this->hitungKalkulasiHarga();
    }

    public function updatedIsDoublePpn(): void
    {
        $this->hitungKalkulasiHarga();
    }

    public function updatedMargin(): void
    {
        $this->hitungKalkulasiHarga();
    }

    public function updatedKfaSearchQuery($value): void
    {
        if (mb_strlen(trim((string) $value)) >= 3) {
            $this->cariKfaTerminologi();
        } else {
            $this->kfaSearchResults = [];
            $this->kfaSearchError = null;
        }
    }

    public function cariKfaTerminologi(): void
    {
        $this->kfaSearchError = null;
        $this->kfaSearchResults = [];

        $query = trim($this->kfaSearchQuery);
        if (mb_strlen($query) < 3) {
            $this->kfaSearchError = 'Masukkan minimal 3 huruf nama obat untuk mencari kode KFA.';

            return;
        }

        try {
            $service = app(TerminologiService::class);
            $res = $service->search('kfa', [
                'q' => $query,
                'source' => 'all',
                'product_type' => 'all',
                'page' => 1,
                'size' => 20,
            ]);

            if (! ($res['ok'] ?? false)) {
                $this->kfaSearchError = $res['message'] ?? 'Gagal mengambil data produk KFA dari API Terminologi.';

                return;
            }

            $results = $service->extractItems($res['data']);
            if (empty($results)) {
                $this->kfaSearchError = 'Tidak ditemukan produk obat KFA yang sesuai.';

                return;
            }

            $this->kfaSearchResults = array_values(array_map(function ($row) {
                $row = is_array($row) ? $row : (array) $row;
                $subParts = array_filter([
                    $row['active_ingredients'] ?? $row['nama_dagang'] ?? null,
                    $row['dosage_form_name'] ?? null,
                    $row['manufacturer'] ?? null,
                ]);

                return [
                    'code' => (string) ($row['kfa_code'] ?? $row['code'] ?? $row['kode_kfa'] ?? ''),
                    'term' => (string) ($row['name'] ?? $row['display_name'] ?? $row['display'] ?? ''),
                    'term_id' => implode(' • ', $subParts),
                    'tag' => (string) ($row['product_type'] ?? $row['golongan_obat'] ?? 'KFA'),
                    'dosage_form_code' => (string) ($row['dosage_form_code'] ?? ''),
                    'dosage_form_name' => (string) ($row['dosage_form_name'] ?? ''),
                ];
            }, $results));
        } catch (\Throwable $e) {
            $this->kfaSearchError = 'Gagal mencari produk KFA: '.$e->getMessage();
        }
    }

    public function pilihKfaTerminologi(string $code, string $name, string $dosageFormCode = '', string $dosageFormName = ''): void
    {
        $this->kode_kfa = $code;
        $this->nama_kfa = $name;

        if (blank($this->bentuk_sediaan_kode) && $dosageFormCode !== '') {
            $this->bentuk_sediaan_kode = $dosageFormCode;
        }
        if (blank($this->bentuk_sediaan_nama) && $dosageFormName !== '') {
            $this->bentuk_sediaan_nama = $dosageFormName;
        }

        $this->kfaSearchResults = [];
        $this->kfaSearchQuery = '';
        $this->kfaSearchError = null;
    }

    public function hapusKfaTerminologi(): void
    {
        $this->kode_kfa = null;
        $this->nama_kfa = null;
    }

    public function terapkanHargaJualRekomendasi(): void
    {
        $this->hitungKalkulasiHarga();
        if ($this->hargajualppn > 0) {
            $this->harga_jual = (int) ceil($this->hargajualppn);
        }
    }

    public function store()
    {
        $this->validateWithNotify([
            'nama' => 'required|string|max:255',
            'kemasan' => 'nullable|string|max:100',
            'konversi_satuan' => 'required|integer|min:1',
            'satuan' => 'nullable|string|max:100',
            'stok_minimum' => 'nullable|integer|min:0',
            'jenisobat' => 'required|string|max:100',
            'harga_beli' => 'required|numeric|min:0',
            'ppn' => 'required|numeric|min:0|max:100',
            'is_double_ppn' => 'boolean',
            'margin' => 'required|numeric|min:0|max:1000',
            'harga_jual' => 'required|numeric|min:0',
            'harga_bpjs' => 'nullable|numeric|min:0',
        ], [
            'nama.required' => 'Nama obat wajib diisi.',
            'konversi_satuan.required' => 'Konversi satuan per kemasan wajib diisi.',
            'konversi_satuan.min' => 'Konversi satuan minimal 1.',
            'jenisobat.required' => 'Jenis obat wajib dipilih.',
            'harga_beli.required' => 'Harga beli wajib diisi.',
            'ppn.required' => 'PPN wajib diisi.',
            'ppn.numeric' => 'PPN harus berupa angka.',
            'ppn.min' => 'PPN minimal 0%.',
            'ppn.max' => 'PPN maksimal 100%.',
            'margin.required' => 'Margin wajib diisi.',
            'margin.numeric' => 'Margin harus berupa angka.',
            'margin.min' => 'Margin minimal 0%.',
            'harga_jual.required' => 'Harga jual wajib diisi.',
        ]);

        try {
            $obat = $this->obat ?: new Obat;
            $obat->nama = trim((string) $this->nama);
            $obat->kemasan = $this->kemasan ? trim((string) $this->kemasan) : null;
            $obat->konversi_satuan = (int) $this->konversi_satuan;
            $obat->satuan = $this->satuan ? trim((string) $this->satuan) : null;
            $obat->stok_minimum = $this->stok_minimum !== '' && $this->stok_minimum !== null ? (int) $this->stok_minimum : 0;
            $obat->jenisobat = $this->jenisobat;
            $obat->tipeobat = $this->tipeobat;
            $obat->harga_beli = (float) $this->harga_beli;
            $obat->diskon_beli = $this->diskon_beli !== '' && $this->diskon_beli !== null ? (float) $this->diskon_beli : 0;
            $obat->ppn = (float) $this->ppn;
            $obat->is_double_ppn = (bool) $this->is_double_ppn;
            $obat->margin = (float) $this->margin;
            $obat->harga_jual = (float) $this->harga_jual;
            $obat->harga_klinik = $this->harga_klinik !== '' && $this->harga_klinik !== null ? (float) $this->harga_klinik : (float) $this->harga_jual;
            $obat->harga_bpjs = $this->harga_bpjs !== '' && $this->harga_bpjs !== null ? (float) $this->harga_bpjs : 0;
            $obat->merk = $this->merk;
            $obat->distributor = $this->distributor;
            $obat->bpom = $this->bpom;
            $obat->barcode = $this->barcode;
            $obat->zat_aktif = $this->zat_aktif;
            $obat->kode_kfa_zat_aktif = $this->kode_kfa_zat_aktif ? trim((string) $this->kode_kfa_zat_aktif) : null;
            $obat->kekuatan = $this->kekuatan;
            $obat->dosis_numerator_nilai = $this->dosis_numerator_nilai;
            $obat->dosis_numerator_satuan = $this->dosis_numerator_satuan;
            $obat->dosis_denominator_nilai = $this->dosis_denominator_nilai;
            $obat->dosis_denominator_satuan = $this->dosis_denominator_satuan;
            $obat->kode_kfa = $this->kode_kfa ? trim((string) $this->kode_kfa) : null;
            $obat->nama_kfa = $this->nama_kfa ? trim((string) $this->nama_kfa) : null;
            $obat->bentuk_sediaan_kode = $this->bentuk_sediaan_kode ? trim((string) $this->bentuk_sediaan_kode) : null;
            $obat->bentuk_sediaan_nama = $this->bentuk_sediaan_nama ? trim((string) $this->bentuk_sediaan_nama) : null;
            $obat->rute_kode = $this->rute_kode ? trim((string) $this->rute_kode) : null;
            $obat->rute_nama = $this->rute_nama ? trim((string) $this->rute_nama) : null;
            $obat->status = $this->obat ? (int) $obat->status : 1;
            $obat->user = (string) auth()->id();
            $obat->pic = auth()->user()?->name ?? 'System';
            $obat->save();

            if (! empty($obat->satuan)) {
                SatuanKemasan::firstOrCreate(['nama' => $obat->satuan]);
            }
            if (! empty($obat->kemasan)) {
                SatuanKemasan::firstOrCreate(['nama' => $obat->kemasan]);
            }

            $namaObat = $obat->nama;
            $this->closeForm();
            $this->dispatch('refreshStokWidget');

            return $this->notifySuccess('Data obat '.$namaObat.' berhasil disimpan.');
        } catch (\Throwable $th) {
            return $this->notifyError('Gagal menyimpan data obat: '.$th->getMessage());
        }
    }

    public function nonaktif(Obat $obat)
    {
        try {
            $obat->status = $obat->status ? 0 : 1;
            $obat->user = (string) auth()->id();
            $obat->pic = auth()->user()?->name ?? 'System';
            $obat->save();

            $label = $obat->status ? 'diaktifkan kembali' : 'dinonaktifkan';
            if ($this->form) {
                $this->closeForm();
            }
            $this->dispatch('refreshStokWidget');

            return $this->notifySuccess('Obat '.$obat->nama.' berhasil '.$label.'.');
        } catch (\Throwable $th) {
            return $this->notifyError('Gagal mengubah status obat: '.$th->getMessage());
        }
    }

    public function edit(Obat $obat): void
    {
        $this->resetFormFields();
        $this->resetValidation();

        $this->obat = $obat;
        $this->id = $obat->id;
        $this->nama = $obat->nama;
        $this->kemasan = $obat->kemasan;
        $this->konversi_satuan = $obat->konversi_satuan ?: 1;
        $this->satuan = $obat->satuan;
        $this->stok_minimum = $obat->stok_minimum ?? 0;
        $this->zat_aktif = $obat->zat_aktif;
        $this->kode_kfa_zat_aktif = $obat->kode_kfa_zat_aktif;
        $this->kekuatan = $obat->kekuatan;
        $this->dosis_numerator_nilai = $obat->dosis_numerator_nilai;
        $this->dosis_numerator_satuan = $obat->dosis_numerator_satuan;
        $this->dosis_denominator_nilai = $obat->dosis_denominator_nilai;
        $this->dosis_denominator_satuan = $obat->dosis_denominator_satuan;
        $this->kode_kfa = $obat->kode_kfa;
        $this->nama_kfa = $obat->nama_kfa;
        $this->bentuk_sediaan_kode = $obat->bentuk_sediaan_kode;
        $this->bentuk_sediaan_nama = $obat->bentuk_sediaan_nama;
        $this->rute_kode = $obat->rute_kode;
        $this->rute_nama = $obat->rute_nama;
        $this->jenisobat = $obat->jenisobat ?: 'Obat';
        $this->tipeobat = $obat->tipeobat;
        $this->harga_beli = $obat->harga_beli;
        $this->diskon_beli = $obat->diskon_beli;
        $this->ppn = $obat->ppn !== null ? (float) $obat->ppn : 11;
        $this->is_double_ppn = (bool) ($obat->is_double_ppn ?? false);
        $this->margin = $obat->margin !== null ? (float) $obat->margin : 30;
        $this->harga_jual = $obat->harga_jual;
        $this->harga_klinik = $obat->harga_klinik;
        $this->harga_bpjs = $obat->harga_bpjs;
        $this->merk = $obat->merk;
        $this->distributor = $obat->distributor;
        $this->bpom = $obat->bpom;
        $this->barcode = $obat->barcode;
        $this->hitungKalkulasiHarga();
        $this->satuans = SatuanKemasan::orderBy('nama')->pluck('nama')->toArray();
        $this->form = true;
    }

    public function import()
    {
        $this->validateWithNotify([
            'fileObatImport' => 'required|mimes:xlsx,xls',
        ], [
            'fileObatImport.required' => 'Pilih file Excel terlebih dahulu.',
            'fileObatImport.mimes' => 'Format file harus .xlsx atau .xls.',
        ]);

        try {
            Excel::import(new ObatImport, $this->fileObatImport->getRealPath());
            $this->formImport = false;
            $this->fileObatImport = null;
            $this->dispatch('refreshStokWidget');

            return $this->notifySuccess('Import data obat berhasil diproses.');
        } catch (\Throwable $th) {
            return $this->notifyError('Gagal import obat: '.$th->getMessage());
        }
    }

    public function export()
    {
        try {
            $time = now()->format('Y-m-d');

            return Excel::download(new ObatExport, 'obat_backup_'.$time.'.xlsx');
        } catch (\Throwable $th) {
            return $this->notifyError('Gagal export obat: '.$th->getMessage());
        }
    }

    public function openFormImport(): void
    {
        $this->formImport = ! $this->formImport;
        $this->resetValidation();
    }

    public function openForm(): void
    {
        if ($this->form) {
            $this->closeForm();

            return;
        }

        $this->resetFormFields();
        $this->resetValidation();
        $this->satuans = SatuanKemasan::orderBy('nama')->pluck('nama')->toArray();
        $this->form = true;
    }

    public function closeForm(): void
    {
        $this->form = false;
        $this->resetFormFields();
        $this->resetValidation();
    }

    protected function resetFormFields(): void
    {
        $this->reset([
            'obat', 'id', 'nama', 'kemasan', 'satuan', 'tipeobat',
            'diskon_beli', 'harga_klinik', 'merk', 'distributor',
            'bpom', 'barcode', 'zat_aktif', 'kode_kfa_zat_aktif', 'kekuatan',
            'dosis_numerator_nilai', 'dosis_numerator_satuan', 'dosis_denominator_nilai', 'dosis_denominator_satuan',
            'kode_kfa', 'nama_kfa', 'bentuk_sediaan_kode', 'bentuk_sediaan_nama', 'rute_kode', 'rute_nama',
            'hargabelippn', 'hargabelisatuan', 'hargabelisatuanppn', 'hargabelimargin', 'hargajualppn',
        ]);
        $this->konversi_satuan = 1;
        $this->stok_minimum = 0;
        $this->jenisobat = 'Obat';
        $this->harga_beli = 0;
        $this->ppn = 11;
        $this->is_double_ppn = false;
        $this->margin = 30;
        $this->harga_jual = 0;
        $this->harga_bpjs = 0;
        $this->kfaSearchQuery = '';
        $this->kfaSearchResults = [];
        $this->kfaSearchError = null;
    }

    public function mount(Request $request): void
    {
        if ($request->filled('filter')) {
            $this->filter = (string) $request->filter;
        }
    }

    public function render()
    {
        // Menggunakan saldo instan obats.stok_aktual (O(1)) hasil pemeliharaan Kartu Stok
        $query = Obat::query()
            ->select('obats.*')
            ->selectRaw('COALESCE(obats.stok_aktual, 0) AS computed_real_stok');

        $keyword = trim((string) $this->search);
        if ($keyword !== '') {
            $like = '%'.$keyword.'%';
            $query->where(function ($q) use ($like) {
                $q->where('obats.nama', 'like', $like)
                    ->orWhere('obats.kode_kfa', 'like', $like)
                    ->orWhere('obats.nama_kfa', 'like', $like)
                    ->orWhere('obats.zat_aktif', 'like', $like)
                    ->orWhere('obats.merk', 'like', $like)
                    ->orWhere('obats.barcode', 'like', $like)
                    ->orWhere('obats.bpom', 'like', $like);
            });
        }

        if ($this->filter === 'minus') {
            $query->where('obats.stok_aktual', '<', 0);
        } elseif ($this->filter === 'minimum') {
            $query->whereRaw('COALESCE(obats.stok_aktual, 0) < COALESCE(obats.stok_minimum, 0)');
        } elseif ($this->filter === 'near_ed') {
            $threeMonths = now()->addDays(90)->format('Y-m-d');
            $query->whereExists(function ($sub) use ($threeMonths) {
                $sub->select(DB::raw(1))
                    ->from('stok_obats')
                    ->whereColumn('stok_obats.obat_id', 'obats.id')
                    ->whereNotNull('stok_obats.tgl_expire')
                    ->where('stok_obats.sisa_stok', '>', 0)
                    ->whereDate('stok_obats.tgl_expire', '<=', $threeMonths);
            });
        }

        if ($this->filterJenis !== '') {
            $query->where('obats.jenisobat', $this->filterJenis);
        }

        if ($this->filterStatus !== '') {
            $query->where('obats.status', (int) $this->filterStatus);
        }

        if ($this->filterKfa === 'mapped') {
            $query->whereNotNull('obats.kode_kfa')->where('obats.kode_kfa', '!=', '');
        } elseif ($this->filterKfa === 'unmapped') {
            $query->where(function ($q) {
                $q->whereNull('obats.kode_kfa')->orWhere('obats.kode_kfa', '');
            });
        }

        if ($this->sortBy === 'real_stok') {
            $query->orderBy('obats.stok_aktual', $this->sortDirection);
        } else {
            $query->orderBy('obats.'.$this->sortBy, $this->sortDirection);
        }

        if ($this->sortBy !== 'nama') {
            $query->orderBy('obats.nama', 'asc');
        }

        $obats = $query->paginate((int) $this->perPage);

        return view('livewire.farmasi.obat-index', compact('obats'))->title('Data Obat');
    }
}
