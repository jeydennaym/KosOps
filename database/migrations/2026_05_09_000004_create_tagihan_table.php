<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penghuni_id')->constrained('penghuni')->cascadeOnDelete();
            $table->date('bulan'); // YYYY-MM-01 format — represents billing month
            $table->decimal('nominal', 12, 2);
            $table->date('jatuh_tempo');
            $table->enum('status', ['lunas', 'belum_bayar', 'telat'])->default('belum_bayar');
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Prevent duplicate billing for same month per tenant
            $table->unique(['penghuni_id', 'bulan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
