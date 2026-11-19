<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('hand_over_ranaps')) {
            return;
        }

        Schema::table('hand_over_ranaps', function (Blueprint $table) {
            if (!Schema::hasColumn('hand_over_ranaps', 'kunjungan_asal_id')) {
                $table->unsignedBigInteger('kunjungan_asal_id')->nullable()->index()->after('kunjungan_id');
            }
            if (!Schema::hasColumn('hand_over_ranaps', 'kode_kunjungan_asal')) {
                $table->string('kode_kunjungan_asal')->nullable()->index()->after('kunjungan_asal_id');
            }
            if (!Schema::hasColumn('hand_over_ranaps', 'kunjungan_ranap_id')) {
                $table->unsignedBigInteger('kunjungan_ranap_id')->nullable()->index()->after('kode_kunjungan_asal');
            }
            if (!Schema::hasColumn('hand_over_ranaps', 'kode_kunjungan_ranap')) {
                $table->string('kode_kunjungan_ranap')->nullable()->index()->after('kunjungan_ranap_id');
            }
            if (!Schema::hasColumn('hand_over_ranaps', 'asal_input')) {
                $table->string('asal_input', 20)->nullable()->index()->after('norm');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('hand_over_ranaps')) {
            return;
        }

        Schema::table('hand_over_ranaps', function (Blueprint $table) {
            $columns = array_filter([
                'kunjungan_asal_id',
                'kode_kunjungan_asal',
                'kunjungan_ranap_id',
                'kode_kunjungan_ranap',
                'asal_input',
            ], fn($col) => Schema::hasColumn('hand_over_ranaps', $col));

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
