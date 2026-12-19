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
        Schema::table('asesmen_rajals', function (Blueprint $table) {
            if (! Schema::hasColumn('asesmen_rajals', 'ada_riwayat_pengobatan')) {
                $table->boolean('ada_riwayat_pengobatan')->default(false)->after('riwayat_pengobatan');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'riwayat_pengobatan_status')) {
                $table->string('riwayat_pengobatan_status', 30)->nullable()->after('ada_riwayat_pengobatan');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'riwayat_pengobatan_kfa_code')) {
                $table->string('riwayat_pengobatan_kfa_code', 50)->nullable()->after('riwayat_pengobatan_status');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'riwayat_pengobatan_kfa_name')) {
                $table->text('riwayat_pengobatan_kfa_name')->nullable()->after('riwayat_pengobatan_kfa_code');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asesmen_rajals', function (Blueprint $table) {
            $columns = array_values(array_filter([
                Schema::hasColumn('asesmen_rajals', 'ada_riwayat_pengobatan') ? 'ada_riwayat_pengobatan' : null,
                Schema::hasColumn('asesmen_rajals', 'riwayat_pengobatan_status') ? 'riwayat_pengobatan_status' : null,
                Schema::hasColumn('asesmen_rajals', 'riwayat_pengobatan_kfa_code') ? 'riwayat_pengobatan_kfa_code' : null,
                Schema::hasColumn('asesmen_rajals', 'riwayat_pengobatan_kfa_name') ? 'riwayat_pengobatan_kfa_name' : null,
            ]));

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
