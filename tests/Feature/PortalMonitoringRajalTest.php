<?php

namespace Tests\Feature;

use App\Models\Antrian;
use App\Models\User;
use Illuminate\Auth\Middleware\Authorize;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PortalMonitoringRajalTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (! Schema::hasTable('antrians')) {
            Schema::create('antrians', function (Blueprint $table) {
                $table->id();
                $table->date('tanggalperiksa');
                $table->string('kodebooking');
                $table->string('kodekunjungan')->nullable();
                $table->string('nomorantrean')->nullable();
                $table->string('nama')->nullable();
                $table->string('norm')->nullable();
                $table->string('nik')->nullable();
                $table->string('nomorkartu')->nullable();
                $table->string('sep')->nullable();
                $table->string('namapoli')->nullable();
                $table->string('namadokter')->nullable();
                $table->string('method')->nullable();
                $table->unsignedTinyInteger('taskid')->default(0);
                $table->string('jenispasien')->default('JKN');
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('kunjungans')) {
            Schema::create('kunjungans', function (Blueprint $table) {
                $table->id();
                $table->string('kode')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        Antrian::query()->delete();
    }

    private function makeUser(int $id): User
    {
        $user = new class extends User
        {
            public function getRoleNames(): Collection
            {
                return collect();
            }

            public function getAllPermissions(): Collection
            {
                return collect();
            }
        };

        $user->forceFill([
            'id' => $id,
            'name' => 'Monitoring Tester',
            'email' => "monitoring{$id}@example.com",
            'username' => "monitoring_tester_{$id}",
            'phone' => '081234567890',
            'email_verified_at' => now(),
        ]);

        return $user;
    }

    public function test_monitoring_rajal_renders_expected_inertia_props_and_filters(): void
    {
        Antrian::withoutEvents(function () {
            Antrian::forceCreate([
                'tanggalperiksa' => '2026-12-15',
                'kodebooking' => 'BK-001',
                'nomorantrean' => 'A1',
                'nama' => 'Budi Santoso',
                'norm' => '000123',
                'namapoli' => 'Poli Umum',
                'namadokter' => 'dr. Andi',
                'method' => 'MJKN',
                'taskid' => 7,
                'jenispasien' => 'JKN',
            ]);

            Antrian::forceCreate([
                'tanggalperiksa' => '2026-12-16',
                'kodebooking' => 'BK-002',
                'nomorantrean' => 'B1',
                'nama' => 'Siti Aminah',
                'norm' => '000124',
                'namapoli' => 'Poli Anak',
                'namadokter' => 'dr. Rina',
                'method' => 'ONSITE',
                'taskid' => 3,
                'jenispasien' => 'NON JKN',
            ]);
        });

        $this->withoutMiddleware(Authorize::class)
            ->actingAs($this->makeUser(10))
            ->get(route('rilt.monitoring-rajal', [
                'tgl_awal' => '2026-12-20',
                'tgl_akhir' => '2026-12-10',
                'jenispasien' => 'jkn',
                'status' => 'selesai',
                'search' => 'Budi',
            ]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('portal/MonitoringRajal')
                ->has('rows.data', 1)
                ->where('rows.data.0.kodebooking', 'BK-001')
                ->where('rows.data.0.namapoli', 'Poli Umum')
                ->where('rows.data.0.namadokter', 'dr. Andi')
                ->where('summary.total', 1)
                ->where('summary.selesai', 1)
                ->where('summary.jkn', 1)
                ->where('summary.non_jkn', 0)
                ->where('filters.tgl_awal', '2026-12-10')
                ->where('filters.tgl_akhir', '2026-12-20')
                ->where('filters.jenispasien', 'JKN')
                ->where('filters.status', 'selesai')
                ->where('filters.search', 'Budi'));
    }

    public function test_monitoring_rajal_falls_back_on_invalid_filter_values(): void
    {
        $this->withoutMiddleware(Authorize::class)
            ->actingAs($this->makeUser(11))
            ->get(route('rilt.monitoring-rajal', [
                'tgl_awal' => 'bukan-tanggal',
                'tgl_akhir' => 'invalid',
                'jenispasien' => 'UNKNOWN',
                'status' => 'ngawur',
            ]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('portal/MonitoringRajal')
                ->where('filters.tgl_awal', now()->startOfMonth()->format('Y-m-d'))
                ->where('filters.tgl_akhir', now()->format('Y-m-d'))
                ->where('filters.jenispasien', '')
                ->where('filters.status', ''));
    }
}
