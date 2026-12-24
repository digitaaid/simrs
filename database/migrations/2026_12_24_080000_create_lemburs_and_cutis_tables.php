<?php

declare(strict_types=1);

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
        if (! Schema::hasTable('lemburs')) {
            Schema::create('lemburs', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->date('tanggal')->index();
                $table->time('jam_mulai');
                $table->time('jam_selesai');
                $table->unsignedInteger('durasi_menit')->default(0);
                $table->text('alasan');
                $table->string('status', 20)->default('MENUNGGU');
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->text('catatan_approval')->nullable();
                $table->timestamps();

                $table->index(['user_id', 'tanggal']);
                $table->index(['status', 'tanggal']);
            });
        }

        if (! Schema::hasTable('cutis')) {
            Schema::create('cutis', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('jenis_cuti', 40)->default('TAHUNAN');
                $table->date('tanggal_mulai')->index();
                $table->date('tanggal_selesai');
                $table->unsignedSmallInteger('jumlah_hari')->default(1);
                $table->text('alasan');
                $table->string('status', 20)->default('MENUNGGU');
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->text('catatan_approval')->nullable();
                $table->timestamps();

                $table->index(['user_id', 'tanggal_mulai']);
                $table->index(['status', 'tanggal_mulai']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cutis');
        Schema::dropIfExists('lemburs');
    }
};
