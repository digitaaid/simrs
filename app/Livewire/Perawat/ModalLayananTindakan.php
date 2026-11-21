<?php

namespace App\Livewire\Perawat;

use App\Models\Dokter;
use App\Models\Layanan;
use App\Models\Perawat;
use App\Models\Tindakan;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalLayananTindakan extends Component
{
    public const EKLAIM_TARIF_RS_MAP = [
        'Prosedur Non Bedah' => 'prosedur_non_bedah',
        'Prosedur Bedah' => 'prosedur_bedah',
        'Konsultasi' => 'konsultasi',
        'Tenaga Ahli' => 'tenaga_ahli',
        'Keperawatan' => 'keperawatan',
        'Penunjang' => 'penunjang',
        'Radiologi' => 'radiologi',
        'Laboratorium' => 'laboratorium',
        'Pelayanan Darah' => 'pelayanan_darah',
        'Rehabilitasi' => 'rehabilitasi',
        'Kamar' => 'kamar',
        'Akomodasi' => 'kamar',
        'Rawat Intensif' => 'rawat_intensif',
        'Obat' => 'obat',
        'Obat Kronis' => 'obat_kronis',
        'Obat Kemoterapi' => 'obat_kemoterapi',
        'Alkes' => 'alkes',
        'BMHP' => 'bmhp',
        'Sewa Alat' => 'sewa_alat',
    ];

    public $searchingTindakan = [];
    public $tindakans = [];
    public $kunjungan;
    public $layanans = [];
    public $dokters = [];
    public $perawats = [];

    protected function userHasPrivilegedLayananRole(): bool
    {
        $user = auth()->user();
        if (!$user) {
            return false;
        }

        $privilegedRoles = [
            'admin super',
            'super admin',
            'superadmin',
            'casemix',
            'rekam medis',
            'rekammedis',
        ];

        return $user->getRoleNames()
            ->map(fn ($role) => strtolower(trim((string) $role)))
            ->intersect($privilegedRoles)
            ->isNotEmpty();
    }

    protected function canModifyLayanan(?Layanan $layanan): bool
    {
        if (!$layanan || !auth()->check()) {
            return false;
        }

        if ($this->userHasPrivilegedLayananRole()) {
            return true;
        }

        return (string) $layanan->user === (string) auth()->id();
    }

    protected function denyModify(): void
    {
        flash('Hanya user yang menambahkan layanan ini (atau role Admin Super, Casemix, dan Rekam Medis) yang dapat mengubah atau menghapusnya.', 'danger');
        $this->get_layanans();
    }

    protected function assignAuditUser(Layanan $layanan): void
    {
        // Pertahankan pembuat asli saat diubah oleh role Admin Super/Casemix/Rekam Medis
        if (empty($layanan->user) || (string) $layanan->user === (string) auth()->id()) {
            $layanan->pic = auth()->user()->name;
            $layanan->user = auth()->user()->id;
        }
        $layanan->tgl_input = now();
    }

    protected function normalizeKlasifikasi(?string $klasifikasi): string
    {
        if ($klasifikasi && array_key_exists($klasifikasi, self::EKLAIM_TARIF_RS_MAP)) {
            return $klasifikasi;
        }
        return 'Prosedur Non Bedah';
    }

    protected function resolveDefaultPelaksana(): array
    {
        $userId = auth()->id();

        if ($userId) {
            $perawat = Perawat::where('status', 1)->where('user_id', $userId)->first();
            if ($perawat) {
                return [
                    'type' => 'perawat',
                    'id' => $perawat->id,
                    'user_id' => $perawat->user_id,
                    'nama' => $perawat->nama,
                ];
            }

            $dokter = Dokter::where('status', 1)->where('user_id', $userId)->first();
            if ($dokter) {
                return [
                    'type' => 'dokter',
                    'id' => $dokter->id,
                    'user_id' => $dokter->user_id,
                    'nama' => $dokter->nama,
                ];
            }
        }

        if (!empty($this->kunjungan?->dokter)) {
            $dokterKunjungan = Dokter::where('status', 1)
                ->where('kode', $this->kunjungan->dokter)
                ->first();
            if ($dokterKunjungan) {
                return [
                    'type' => 'dokter',
                    'id' => $dokterKunjungan->id,
                    'user_id' => $dokterKunjungan->user_id,
                    'nama' => $dokterKunjungan->nama,
                ];
            }
        }

        return [
            'type' => null,
            'id' => null,
            'user_id' => $userId,
            'nama' => auth()->user()?->name,
        ];
    }

    public function loadPelaksanaOptions(): void
    {
        $this->dokters = Dokter::where('status', 1)
            ->orderBy('nama')
            ->get(['id', 'kode', 'nama', 'user_id'])
            ->map(fn ($d) => [
                'value' => 'dokter:' . $d->id,
                'id' => $d->id,
                'nama' => $d->nama,
                'user_id' => $d->user_id,
            ])
            ->toArray();

        $this->perawats = Perawat::where('status', 1)
            ->orderBy('nama')
            ->get(['id', 'kode', 'nama', 'user_id'])
            ->map(fn ($p) => [
                'value' => 'perawat:' . $p->id,
                'id' => $p->id,
                'nama' => $p->nama,
                'user_id' => $p->user_id,
            ])
            ->toArray();
    }

    public function cariTindakan($index)
    {
        $layanan = Layanan::find($this->layanans[$index]['id'] ?? null);
        if (!$this->canModifyLayanan($layanan)) {
            $this->searchingTindakan[$index] = false;
            $this->tindakans = [];
            return $this->denyModify();
        }

        $this->searchingTindakan[$index] = true;
        $query = $this->layanans[$index]['nama'] ?? '';
        try {
            $this->tindakans = Tindakan::where('nama', 'like', '%' . $query . '%')
                ->limit(20)
                ->get()
                ->map(function ($tarif) {
                    return [
                        'id' => $tarif->id,
                        'nama' => $tarif->nama,
                        'klasifikasi' => $tarif->klasifikasi,
                        'jenispasien' => $tarif->jenispasien,
                        'harga' => $tarif->harga,
                    ];
                })
                ->toArray();
            if (empty($this->tindakans)) {
                $layanan->nama = $query;
                $layanan->klasifikasi = $this->normalizeKlasifikasi($layanan->klasifikasi);
                $layanan->save();
                return flash('Nama tarif berhasil disimpan.', 'success');
            }
        } catch (\Throwable $th) {
            $this->tindakans = [];
            return flash($th->getMessage(), 'danger');
        }
    }

    public function validateAndUpdate($index, $field, $rules, $messages)
    {
        $layanan = Layanan::find($this->layanans[$index]['id'] ?? null);
        if (!$this->canModifyLayanan($layanan)) {
            return $this->denyModify();
        }

        $this->validate([$field => $rules], $messages);

        $harga = str_replace('.', '', $this->layanans[$index]['harga']);
        $jumlah = str_replace('.', '', $this->layanans[$index]['jumlah']);
        $diskon = str_replace('.', '', $this->layanans[$index]['diskon']);

        $layanan->harga = $harga;
        $layanan->jumlah = $jumlah;
        $layanan->diskon = $diskon;
        $layanan->subtotal = ($harga - ($harga * $diskon / 100)) * $jumlah;
        $this->assignAuditUser($layanan);
        $layanan->save();

        $this->get_layanans();
    }

    public function inputHarga($index)
    {
        $this->validateAndUpdate(
            $index,
            'layanans.' . $index . '.harga',
            'required|numeric|min:0',
            [
                'layanans.' . $index . '.harga.required' => 'Harga tidak boleh kosong.',
                'layanans.' . $index . '.harga.numeric' => 'Harga harus berupa angka.',
                'layanans.' . $index . '.harga.min' => 'Harga minimal 0.',
            ]
        );
        flash('Harga berhasil diubah.', 'success');
    }

    public function inputDiskon($index)
    {
        $this->validateAndUpdate(
            $index,
            'layanans.' . $index . '.diskon',
            'required|numeric|min:0|max:100',
            [
                'layanans.' . $index . '.diskon.required' => 'Diskon tidak boleh kosong.',
                'layanans.' . $index . '.diskon.numeric' => 'Diskon harus berupa angka.',
                'layanans.' . $index . '.diskon.min' => 'Diskon minimal 0.',
                'layanans.' . $index . '.diskon.max' => 'Diskon maksimal 100.',
            ]
        );
        flash('Diskon berhasil diubah.', 'success');
    }

    public function inputJumlah($index)
    {
        $this->validateAndUpdate(
            $index,
            'layanans.' . $index . '.jumlah',
            'required|numeric|min:1',
            [
                'layanans.' . $index . '.jumlah.required' => 'Jumlah tidak boleh kosong.',
                'layanans.' . $index . '.jumlah.numeric' => 'Jumlah harus berupa angka.',
                'layanans.' . $index . '.jumlah.min' => 'Jumlah minimal 1.',
            ]
        );
        flash('Jumlah berhasil diubah.', 'success');
    }

    public function updateKlasifikasi($index)
    {
        $layanan = Layanan::find($this->layanans[$index]['id'] ?? null);
        if (!$this->canModifyLayanan($layanan)) {
            return $this->denyModify();
        }
        $klasifikasi = $this->layanans[$index]['klasifikasi'] ?? 'Prosedur Non Bedah';
        $layanan->klasifikasi = $this->normalizeKlasifikasi($klasifikasi);
        $this->assignAuditUser($layanan);
        $layanan->save();

        $this->get_layanans();
        flash('Kategori E-Klaim berhasil diubah.', 'success');
    }

    public function updateIcd9($index)
    {
        $layanan = Layanan::find($this->layanans[$index]['id'] ?? null);
        if (!$this->canModifyLayanan($layanan)) {
            return $this->denyModify();
        }
        $kodeIcd9 = trim((string) ($this->layanans[$index]['kode_icd9'] ?? ''));
        $layanan->kode_icd9 = $kodeIcd9 !== '' ? $kodeIcd9 : null;
        $this->assignAuditUser($layanan);
        $layanan->save();

        $this->get_layanans();
        flash('Kode ICD-9 berhasil disimpan.', 'success');
    }

    public function updatePelaksana($index)
    {
        $layanan = Layanan::find($this->layanans[$index]['id'] ?? null);
        if (!$this->canModifyLayanan($layanan)) {
            return $this->denyModify();
        }

        $selected = trim((string) ($this->layanans[$index]['pelaksana_key'] ?? ''));
        $type = null;
        $id = null;
        $userId = null;
        $nama = null;

        if ($selected !== '' && str_contains($selected, ':')) {
            [$rawType, $rawId] = explode(':', $selected, 2);
            $id = (int) $rawId;
            if ($rawType === 'dokter') {
                $dokter = Dokter::find($id);
                if ($dokter) {
                    $type = 'dokter';
                    $userId = $dokter->user_id;
                    $nama = $dokter->nama;
                }
            } elseif ($rawType === 'perawat') {
                $perawat = Perawat::find($id);
                if ($perawat) {
                    $type = 'perawat';
                    $userId = $perawat->user_id;
                    $nama = $perawat->nama;
                }
            }
        }

        $layanan->pelaksana = $nama;
        if (Schema::hasColumn('layanans', 'pelaksana_type')) {
            $layanan->pelaksana_type = $type;
            $layanan->pelaksana_id = $type ? $id : null;
            $layanan->pelaksana_user_id = $userId;
        }
        $this->assignAuditUser($layanan);
        $layanan->save();

        $this->get_layanans();
        flash('Pelaksana tindakan berhasil diubah.', 'success');
    }

    public function pilihTindakan($item)
    {
        $tarif = Tindakan::find($item['id']);
        $index = array_search(true, $this->searchingTindakan, true);
        $layanan = Layanan::find($this->layanans[$index]['id'] ?? null);
        if (!$this->canModifyLayanan($layanan)) {
            $this->searchingTindakan[$index] = false;
            $this->tindakans = [];
            return $this->denyModify();
        }
        if ($tarif && $layanan) {
            $layanan->nama = $tarif->nama;
            $layanan->klasifikasi = $this->normalizeKlasifikasi($tarif->klasifikasi);
            $layanan->tarif_id = $tarif->id;
            $layanan->kode_icd9 = $tarif->kode_icd9 ?? null;
            $layanan->kode_snomed = $tarif->kode_snomed ?? null;
            $layanan->harga = $tarif->harga ?? 0;
            $layanan->jumlah = 1;
            $layanan->diskon = 0;
            $layanan->subtotal = $tarif->harga ?? 0;
            if (empty($layanan->pelaksana)) {
                $default = $this->resolveDefaultPelaksana();
                $layanan->pelaksana = $default['nama'];
                if (Schema::hasColumn('layanans', 'pelaksana_type')) {
                    $layanan->pelaksana_type = $default['type'];
                    $layanan->pelaksana_id = $default['id'];
                    $layanan->pelaksana_user_id = $default['user_id'];
                }
            }
            $this->assignAuditUser($layanan);
            $layanan->waktu_mulai = $layanan->waktu_mulai ?? now();
            $layanan->waktu_selesai = now();
            $layanan->save();
            flash('Tindakan atau layanan berhasil ditambahkan.', 'success');
        } else {
            flash('Tindakan atau layanan tidak ditemukan.', 'danger');
        }
        $this->searchingTindakan[$index] = false;
        $this->tindakans = [];
        $this->get_layanans();
    }

    public function hapus($index)
    {
        $layanan = Layanan::find($this->layanans[$index]['id'] ?? null);
        if (!$layanan) {
            flash('Tindakan atau layanan tidak ditemukan.', 'danger');
            return $this->get_layanans();
        }
        if (!$this->canModifyLayanan($layanan)) {
            return $this->denyModify();
        }
        $layanan->delete();
        flash('Tindakan atau layanan berhasil dihapus.', 'danger');
        $this->get_layanans();
    }

    public function tambah()
    {
        $default = $this->resolveDefaultPelaksana();
        $payload = [
            'kodekunjungan' => $this->kunjungan->kode,
            'kunjungan_id' => $this->kunjungan->id,
            'kodebooking' => $this->kunjungan->kode,
            'antrian_id' => $this->kunjungan->id,
            'harga' => 0,
            'jumlah' => 1,
            'diskon' => 0,
            'subtotal' => 0,
            'klasifikasi' => 'Prosedur Non Bedah',
            'jaminan' => $this->kunjungan->jaminan,
            'pelaksana' => $default['nama'],
            'pic' => auth()->user()->name,
            'user' => auth()->user()->id,
            'tgl_input' => now(),
            'waktu_mulai' => now(),
        ];

        if (Schema::hasColumn('layanans', 'pelaksana_type')) {
            $payload['pelaksana_type'] = $default['type'];
            $payload['pelaksana_id'] = $default['id'];
            $payload['pelaksana_user_id'] = $default['user_id'];
        }

        Layanan::create($payload);
        $this->get_layanans();
    }

    public function get_layanans()
    {
        $episodeLayanans = $this->kunjungan->episodeLayanans();
        $this->layanans = [];
        foreach ($episodeLayanans as $value) {
            $pelaksanaKey = '';
            if (!empty($value->pelaksana_type) && !empty($value->pelaksana_id)) {
                $pelaksanaKey = $value->pelaksana_type . ':' . $value->pelaksana_id;
            }
            $asalUnit = $value->kunjungan?->units?->nama;
            if (!$asalUnit) {
                $asalUnit = match ((string) $value->kunjungan?->jeniskunjungan) {
                    '5' => 'IGD',
                    '6' => 'Rawat Inap',
                    default => 'Rawat Jalan',
                };
            }
            $this->layanans[] = [
                'id' => $value->id,
                'kunjungan_id' => $value->kunjungan_id,
                'asal_unit' => $asalUnit,
                'nama' => $value->nama,
                'tarif_id' => $value->tarif_id,
                'klasifikasi' => $value->klasifikasi,
                'kode_icd9' => $value->kode_icd9,
                'harga' => number_format($value->harga, 0, ',', '.'),
                'jumlah' => $value->jumlah,
                'diskon' => $value->diskon,
                'subtotal' => number_format($value->subtotal, 0, ',', '.'),
                'pelaksana' => $value->pelaksana,
                'pelaksana_key' => $pelaksanaKey,
                'pic' => $value->pic,
                'user' => $value->user,
                'can_edit' => $this->canModifyLayanan($value),
                'updated_at' => $value->updated_at,
            ];
        }
    }

    public function mount($kunjungan)
    {
        $this->kunjungan = $kunjungan;
        $this->loadPelaksanaOptions();
        $this->get_layanans();
    }

    public function render()
    {
        return view('livewire.rajal.modal-layanan-tindakan', [
            'klasifikasiOptions' => array_keys(self::EKLAIM_TARIF_RS_MAP),
        ]);
    }

    public function getGrandTotal()
    {
        $total = 0;

        foreach ($this->layanans as $layanan) {
            $subtotal = str_replace('.', '', $layanan['subtotal']);
            $total += (int) $subtotal;
        }

        return number_format($total, 0, ',', '.');
    }
}
