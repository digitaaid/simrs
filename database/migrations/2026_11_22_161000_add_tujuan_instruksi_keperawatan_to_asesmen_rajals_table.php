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
            if (! Schema::hasColumn('asesmen_rajals', 'tujuan_perawatan_status')) {
                $table->string('tujuan_perawatan_status', 30)->nullable()->after('rencana_keperawatan');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'tujuan_perawatan_deskripsi')) {
                $table->text('tujuan_perawatan_deskripsi')->nullable()->after('tujuan_perawatan_status');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'instruksi_keperawatan')) {
                $table->text('instruksi_keperawatan')->nullable()->after('tindakan_keperawatan');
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
                Schema::hasColumn('asesmen_rajals', 'tujuan_perawatan_status') ? 'tujuan_perawatan_status' : null,
                Schema::hasColumn('asesmen_rajals', 'tujuan_perawatan_deskripsi') ? 'tujuan_perawatan_deskripsi' : null,
                Schema::hasColumn('asesmen_rajals', 'instruksi_keperawatan') ? 'instruksi_keperawatan' : null,
            ]));

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
