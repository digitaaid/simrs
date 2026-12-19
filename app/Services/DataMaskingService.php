<?php

declare(strict_types=1);

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class DataMaskingService
{
    /**
     * Anonimisasi data PII/PHI dan kredensial pada environment non-produksi.
     *
     * @return array<string, int> Jumlah baris yang dimasking per tabel.
     */
    public function maskAll(): array
    {
        if (app()->isProduction()) {
            throw new RuntimeException('Data masking dilarang dijalankan pada environment production.');
        }

        $summary = [];

        DB::transaction(function () use (&$summary): void {
            foreach ($this->tableResolvers() as $table => $resolver) {
                $summary[$table] = $this->maskTable($table, $resolver);
            }
        });

        $this->logMaskingActivity($summary);

        return $summary;
    }

    /**
     * Pemetaan resolver masking per tabel operasional, master, dan integrasi.
     *
     * @return array<string, callable(int): array<string, mixed>>
     */
    private function tableResolvers(): array
    {
        return [
            'pasiens' => fn (int $id): array => [
                'nama' => "Pasien Demo {$id}",
                'nik' => sprintf('3201%012d', $id),
                'nomorkartu' => sprintf('0001%09d', $id),
                'no_paspor' => null,
                'nik_ibu' => null,
                'idpatient' => null,
                'nohp' => sprintf('0812%08d', $id),
                'no_telp_rumah' => null,
                'email' => "pasien{$id}@masked.simrs.local",
                'tempat_lahir' => 'Kota Demo',
                'tgl_lahir' => $this->syntheticBirthDate($id),
                'alamat' => "Jl. Simulasi Non-Produksi No. {$id}",
                'rt' => '001',
                'rw' => '001',
                'kode_pos' => '10110',
                'nama_ibu_kandung' => "Ibu Demo {$id}",
                'nama_kontak' => "Kontak Demo {$id}",
                'no_hp_kontak' => sprintf('0813%08d', $id),
            ],
            'kunjungans' => fn (int $id): array => [
                'nama' => "Pasien Demo {$id}",
                'nomorkartu' => sprintf('0001%09d', $id),
                'tgl_lahir' => $this->syntheticBirthDate($id),
                'nomorreferensi' => sprintf('REF-MASK-%06d', $id),
                'sep' => sprintf('0000R000000V%06d', $id),
            ],
            'antrians' => fn (int $id): array => [
                'nama' => "Pasien Antrian {$id}",
                'nik' => sprintf('3201%012d', $id),
                'nomorkartu' => sprintf('0001%09d', $id),
                'nohp' => sprintf('0812%08d', $id),
                'nomorreferensi' => sprintf('REF-MASK-%06d', $id),
                'sep' => sprintf('0000R000000V%06d', $id),
                'nomorrujukan' => sprintf('RUJ-MASK-%06d', $id),
                'nomorsuratkontrol' => sprintf('SKDP-MASK-%06d', $id),
            ],
            'seps' => fn (int $id): array => [
                'nama' => "Pasien SEP {$id}",
                'nomorkartu' => sprintf('0001%09d', $id),
                'nohp' => sprintf('0812%08d', $id),
                'tglLahir' => $this->syntheticBirthDate($id),
                'noRujukan' => sprintf('RUJ-MASK-%06d', $id),
                'noSurat' => sprintf('SKDP-MASK-%06d', $id),
                'eSEP' => 'MASKED',
            ],
            'pegawais' => fn (int $id): array => [
                'nik' => sprintf('3202%012d', $id),
                'nohp' => sprintf('0815%08d', $id),
                'alamat' => "Jl. Pegawai Simulasi No. {$id}",
                'sip' => sprintf('SIP-MASK-%05d', $id),
                'str' => sprintf('STR-MASK-%05d', $id),
            ],
            'users' => fn (int $id): array => [
                'name' => "Pengguna Non-Prod {$id}",
                'email' => "user{$id}@masked.simrs.local",
                'phone' => sprintf('0811%08d', $id),
                'google_id' => null,
                'two_factor_secret' => null,
                'two_factor_recovery_codes' => null,
                'remember_token' => null,
            ],
            'integrations' => fn (int $id): array => [
                'user_id' => "MASKED_USER_{$id}",
                'user_key' => "MASKED_USER_KEY_{$id}",
                'secret_key' => "MASKED_SECRET_KEY_{$id}",
            ],
        ];
    }

    /**
     * Terapkan masking pada satu tabel secara bertahap (chunkById).
     *
     * @param  callable(int): array<string, mixed>  $resolver
     */
    private function maskTable(string $table, callable $resolver): int
    {
        if (! Schema::hasTable($table)) {
            return 0;
        }

        $columns = array_flip(Schema::getColumnListing($table));
        if (! isset($columns['id'])) {
            return 0;
        }

        $updated = 0;

        DB::table($table)
            ->select(['id'])
            ->orderBy('id')
            ->chunkById(200, function ($rows) use ($table, $columns, $resolver, &$updated): void {
                foreach ($rows as $row) {
                    $payload = array_intersect_key($resolver((int) $row->id), $columns);
                    if ($payload === []) {
                        continue;
                    }

                    DB::table($table)
                        ->where('id', $row->id)
                        ->update($payload);

                    $updated++;
                }
            });

        return $updated;
    }

    private function syntheticBirthDate(int $id): string
    {
        return CarbonImmutable::create(1980, 1, 1)
            ->addDays($id % 10000)
            ->toDateString();
    }

    /**
     * Catat ringkasan masking ke ActivityLog tanpa menyertakan data sensitif.
     *
     * @param  array<string, int>  $summary
     */
    private function logMaskingActivity(array $summary): void
    {
        if (! Schema::hasTable('activity_log')) {
            return;
        }

        activity('security')
            ->causedByAnonymous()
            ->withProperties([
                'environment' => app()->environment(),
                'masked_counts' => $summary,
            ])
            ->log('Menjalankan data masking non-produksi');
    }
}
