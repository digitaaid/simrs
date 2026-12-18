<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resep_farmasi_details', function (Blueprint $table) {
            if (!Schema::hasColumn('resep_farmasi_details', 'status_serah')) {
                $table->string('status_serah', 30)->default('diberikan')->index()->after('jumlah');
            }
            if (!Schema::hasColumn('resep_farmasi_details', 'jumlah_diminta')) {
                $table->integer('jumlah_diminta')->nullable()->after('status_serah');
            }
            if (!Schema::hasColumn('resep_farmasi_details', 'alasan_tidak_diberikan')) {
                $table->string('alasan_tidak_diberikan', 255)->nullable()->after('keterangan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('resep_farmasi_details', function (Blueprint $table) {
            foreach (['status_serah', 'jumlah_diminta', 'alasan_tidak_diberikan'] as $col) {
                if (Schema::hasColumn('resep_farmasi_details', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
