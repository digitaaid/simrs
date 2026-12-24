<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('keuangan_pembayaran_details')) {
            Schema::create('keuangan_pembayaran_details', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('pembayaran_id')
                    ->constrained('keuangan_pembayarans')
                    ->cascadeOnDelete();
                $table->string('metode_bayar', 30)->index();
                $table->decimal('nominal', 15, 2)->default(0);
                $table->string('no_referensi', 100)->nullable();
                $table->timestamps();

                $table->index(['pembayaran_id', 'metode_bayar']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('keuangan_pembayaran_details');
    }
};
