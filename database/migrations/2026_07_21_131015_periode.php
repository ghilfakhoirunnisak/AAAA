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
        Schema::create('periode', function (Blueprint $table) {
            $table->id('id_periode');
            $table->foreignId('id_program_studi')->constrained('program_studi', 'id_program_studi')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('nama_periode', 100);
            $table->string('tahun_akademik', 20);
            $table->enum('semester', ['ganjil', 'genap'])->default('genap');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('file_tata_tertib')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periode');
    }
};
