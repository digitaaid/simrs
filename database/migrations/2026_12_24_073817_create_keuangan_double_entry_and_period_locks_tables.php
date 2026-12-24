<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('keuangan_jurnals')) {
            Schema::create('keuangan_jurnals', function (Blueprint $table): void {
                $table->id();
                $table->string('no_jurnal', 50)->unique();
                $table->date('tanggal')->index();
                $table->string('periode', 7)->index(); // YYYY-MM
                $table->string('deskripsi', 255);
                $table->string('referensi_type', 60)->nullable()->index();
                $table->unsignedBigInteger('referensi_id')->nullable()->index();
                $table->decimal('total_debit', 15, 2)->default(0);
                $table->decimal('total_kredit', 15, 2)->default(0);
                $table->enum('status', ['POSTED', 'REVERSED'])->default('POSTED')->index();
                $table->unsignedBigInteger('reversed_from_id')->nullable()->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('pic', 120)->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->index(['referensi_type', 'referensi_id']);
            });
        }

        if (! Schema::hasTable('keuangan_jurnal_details')) {
            Schema::create('keuangan_jurnal_details', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('jurnal_id')->constrained('keuangan_jurnals')->cascadeOnDelete();
                $table->foreignId('akun_id')->constrained('keuangan_akuns');
                $table->decimal('debit', 15, 2)->default(0);
                $table->decimal('kredit', 15, 2)->default(0);
                $table->string('keterangan', 255)->nullable();
                $table->timestamps();

                $table->index(['akun_id', 'jurnal_id']);
            });
        }

        if (! Schema::hasTable('keuangan_periode_locks')) {
            Schema::create('keuangan_periode_locks', function (Blueprint $table): void {
                $table->id();
                $table->string('periode', 7)->unique(); // YYYY-MM
                $table->enum('status', ['OPEN', 'CLOSED'])->default('OPEN')->index();
                $table->dateTime('closed_at')->nullable();
                $table->unsignedBigInteger('closed_by')->nullable();
                $table->string('closed_by_name', 120)->nullable();
                $table->text('catatan')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('keuangan_periode_locks');
        Schema::dropIfExists('keuangan_jurnal_details');
        Schema::dropIfExists('keuangan_jurnals');
    }
};
