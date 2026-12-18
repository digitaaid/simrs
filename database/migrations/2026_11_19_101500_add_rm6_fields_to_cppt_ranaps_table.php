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
        Schema::table('cppt_ranaps', function (Blueprint $table) {
            $table->text('instruksi')->nullable()->change();

            if (!Schema::hasColumn('cppt_ranaps', 'nama_ppa')) {
                $table->string('nama_ppa')->nullable()->after('profesi');
            }
            if (!Schema::hasColumn('cppt_ranaps', 'sasaran')) {
                $table->text('sasaran')->nullable()->after('plan');
            }
            if (!Schema::hasColumn('cppt_ranaps', 'review_dpjp')) {
                $table->text('review_dpjp')->nullable()->after('dokter_dpjp');
            }
            if (!Schema::hasColumn('cppt_ranaps', 'verifikasi_dpjp_tgl')) {
                $table->dateTime('verifikasi_dpjp_tgl')->nullable()->after('review_dpjp');
            }
            if (!Schema::hasColumn('cppt_ranaps', 'status_verifikasi')) {
                $table->boolean('status_verifikasi')->default(false)->after('verifikasi_dpjp_tgl');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cppt_ranaps', function (Blueprint $table) {
            foreach (['nama_ppa', 'sasaran', 'review_dpjp', 'verifikasi_dpjp_tgl', 'status_verifikasi'] as $column) {
                if (Schema::hasColumn('cppt_ranaps', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
