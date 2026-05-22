<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama_kos');
            $table->text('alamat');
            $table->text('deskripsi')->nullable();
            $table->json('fasilitas')->nullable();
            $table->text('peraturan')->nullable();
            $table->string('foto')->nullable();
            $table->unsignedInteger('jumlah_kamar')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kos');
    }
};
