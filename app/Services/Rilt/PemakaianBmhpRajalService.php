<?php

declare(strict_types=1);

namespace App\Services\Rilt;

use App\Models\Kunjungan;
use App\Models\Layanan;
use App\Models\Obat;
use App\Services\KartuStokService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PemakaianBmhpRajalService
{
    public function getRanapIndexData(string $tanggal): array
    {
        $start = Carbon::parse($tanggal)->startOfDay();
        $end = Carbon::parse($tanggal)->endOfDay();

        return [
            'tanggal' => $tanggal,
            'kunjungans' => Kunjungan::with('units:kode,nama')->where('jeniskunjungan', 6)->where(fn ($q) => $q->where('status', 1)->orWhereBetween('tgl_masuk', [$start, $end]))->orderByDesc('tgl_masuk')->limit(150)->get(['id', 'kode', 'norm', 'nama', 'unit']),
            'items' => Obat::where('status', 1)->whereIn('jenisobat', ['BMHP', 'Alkes'])->orderBy('nama')->get(['id', 'nama', 'satuan', 'stok_aktual', 'harga_jual', 'harga_bpjs']),
            'riwayat' => Layanan::with(['kunjungan:id,kode,norm,nama,jeniskunjungan,unit', 'kunjungan.units:kode,nama'])->where('klasifikasi', 'BMHP')->whereBetween('tgl_input', [$start, $end])->whereHas('kunjungan', fn ($q) => $q->where('jeniskunjungan', 6))->latest('tgl_input')->paginate(20)->withQueryString(),
        ];
    }

    public function simpanRanap(array $data, int $userId, ?string $userName): void
    {
        DB::transaction(function () use ($data, $userId, $userName): void {
            $kunjungan = Kunjungan::where('jeniskunjungan', 6)->findOrFail($data['kunjungan_id']);
            $obat = Obat::whereIn('jenisobat', ['BMHP', 'Alkes'])->findOrFail($data['obat_id']);
            $isBpjs = in_array((string) $kunjungan->jaminan, ['00002', 'BPJS', 'JKN'], true);
            $harga = (float) ($isBpjs && $obat->harga_bpjs ? $obat->harga_bpjs : ($obat->harga_jual ?? 0));
            Layanan::create(['kodekunjungan' => $kunjungan->kode, 'kunjungan_id' => $kunjungan->id, 'kodebooking' => $kunjungan->kode, 'antrian_id' => $kunjungan->id, 'obat_id' => $obat->id, 'depo' => 'DEPO RAWAT INAP', 'nama' => $obat->nama, 'harga' => $harga, 'jumlah' => $data['jumlah'], 'diskon' => 0, 'subtotal' => $harga * $data['jumlah'], 'klasifikasi' => 'BMHP', 'jaminan' => $kunjungan->jaminan ?? '00001', 'status' => '1', 'pelaksana' => $userName, 'pic' => $userName ?? 'System', 'user' => (string) $userId, 'keterangan' => trim((string) ($data['keterangan'] ?? '')) ?: 'Pemakaian BMHP (DEPO RAWAT INAP)', 'tgl_input' => now(), 'waktu_mulai' => now(), 'waktu_selesai' => now()]);
        });
    }

    public function hapusRanap(int $id): void
    {
        DB::transaction(function () use ($id): void {
            $layanan = Layanan::where('klasifikasi', 'BMHP')->whereHas('kunjungan', fn ($q) => $q->where('jeniskunjungan', 6))->lockForUpdate()->findOrFail($id);
            if ($layanan->bmhp_ditelaah_at && $layanan->obat_id && (int) $layanan->jumlah > 0) {
                app(KartuStokService::class)->catatMutasi(obatId: (int) $layanan->obat_id, jenisMutasi: 'KOREKSI', masuk: (int) $layanan->jumlah, stokObatId: $layanan->stok_obat_id ? (int) $layanan->stok_obat_id : null, referensiTipe: 'Layanan', referensiId: $layanan->id, referensiKode: $layanan->kodekunjungan, depo: $layanan->depo ?: 'DEPO RAWAT INAP', keterangan: 'Batal pemakaian BMHP ('.$layanan->nama.')', enforceNonNegative: false, adjustBatchSisa: true);
            } $layanan->delete();
        });
    }

    public function getIndexData(string $tanggal, string $search = ''): array
    {
        $start = Carbon::parse($tanggal)->startOfDay();
        $end = Carbon::parse($tanggal)->endOfDay();

        $kunjungans = Kunjungan::query()
            ->with('units:kode,nama')
            ->whereIn('jeniskunjungan', [1, 2, 3, 4])
            ->whereBetween('tgl_masuk', [$start, $end])
            ->orderByDesc('tgl_masuk')
            ->limit(150)
            ->get(['id', 'kode', 'norm', 'nama', 'unit', 'jeniskunjungan']);

        $items = Obat::query()
            ->where('status', 1)
            ->whereIn('jenisobat', ['BMHP', 'Alkes'])
            ->orderBy('nama')
            ->get(['id', 'nama', 'satuan', 'stok_aktual', 'harga_jual', 'harga_bpjs']);

        $riwayat = Layanan::query()
            ->with(['kunjungan:id,kode,norm,nama,jeniskunjungan,unit', 'kunjungan.units:kode,nama'])
            ->where('klasifikasi', 'BMHP')
            ->whereBetween('tgl_input', [$start, $end])
            ->whereHas('kunjungan', fn ($query) => $query->whereIn('jeniskunjungan', [1, 2, 3, 4]))
            ->when(trim($search) !== '', function ($query) use ($search): void {
                $like = '%'.trim($search).'%';
                $query->where(function ($subquery) use ($like): void {
                    $subquery->where('nama', 'like', $like)
                        ->orWhere('kodekunjungan', 'like', $like)
                        ->orWhereHas('kunjungan', fn ($kunjungan) => $kunjungan->where('nama', 'like', $like)->orWhere('norm', 'like', $like));
                });
            })
            ->orderByDesc('tgl_input')
            ->paginate(20)
            ->withQueryString();

        return ['tanggal' => $tanggal, 'search' => $search, 'kunjungans' => $kunjungans, 'items' => $items, 'riwayat' => $riwayat];
    }

    public function simpan(array $data, int $userId, ?string $userName): void
    {
        DB::transaction(function () use ($data, $userId, $userName): void {
            $kunjungan = Kunjungan::query()->whereIn('jeniskunjungan', [1, 2, 3, 4])->findOrFail($data['kunjungan_id']);
            $obat = Obat::query()->whereIn('jenisobat', ['BMHP', 'Alkes'])->findOrFail($data['obat_id']);
            $isBpjs = in_array((string) $kunjungan->jaminan, ['00002', 'BPJS', 'JKN'], true);
            $harga = (float) ($isBpjs && $obat->harga_bpjs ? $obat->harga_bpjs : ($obat->harga_jual ?? 0));

            Layanan::query()->create([
                'kodekunjungan' => $kunjungan->kode, 'kunjungan_id' => $kunjungan->id,
                'kodebooking' => $kunjungan->kode, 'antrian_id' => $kunjungan->id,
                'obat_id' => $obat->id, 'depo' => $data['depo'], 'nama' => $obat->nama,
                'harga' => $harga, 'jumlah' => $data['jumlah'], 'diskon' => 0,
                'subtotal' => $harga * $data['jumlah'], 'klasifikasi' => 'BMHP',
                'jaminan' => $kunjungan->jaminan ?? '00001', 'status' => '1',
                'pelaksana' => $userName, 'pic' => $userName ?? 'System', 'user' => (string) $userId,
                'keterangan' => trim((string) ($data['keterangan'] ?? '')) ?: 'Pemakaian BMHP ('.$data['depo'].')',
                'tgl_input' => now(), 'waktu_mulai' => now(), 'waktu_selesai' => now(),
            ]);
        });
    }

    public function hapus(int $id): void
    {
        DB::transaction(function () use ($id): void {
            $layanan = Layanan::query()->where('klasifikasi', 'BMHP')
                ->whereHas('kunjungan', fn ($query) => $query->whereIn('jeniskunjungan', [1, 2, 3, 4]))
                ->lockForUpdate()->findOrFail($id);

            if ($layanan->bmhp_ditelaah_at && $layanan->obat_id && (int) $layanan->jumlah > 0) {
                app(KartuStokService::class)->catatMutasi(
                    obatId: (int) $layanan->obat_id, jenisMutasi: 'KOREKSI', masuk: (int) $layanan->jumlah,
                    stokObatId: $layanan->stok_obat_id ? (int) $layanan->stok_obat_id : null,
                    referensiTipe: 'Layanan', referensiId: $layanan->id, referensiKode: $layanan->kodekunjungan,
                    depo: $layanan->depo ?: 'FARMASI UTAMA', keterangan: 'Batal pemakaian BMHP ('.$layanan->nama.')',
                    enforceNonNegative: false, adjustBatchSisa: true
                );
            }

            $layanan->delete();
        });
    }
}
