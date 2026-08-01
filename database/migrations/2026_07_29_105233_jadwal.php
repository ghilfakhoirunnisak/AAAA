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
        Schema::create('jadwal', function (Blueprint $table) {
            $table->id('id_jadwal');
            $table->foreignId('id_pendaftaran')->constrained('pendaftaran', 'id_pendaftaran')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('id_ruangan')->nullable()->constrained('ruangan', 'id_ruangan')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('id_sesi')->constrained('sesi', 'id_sesi')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('id_soal')->nullable()->constrained('soal', 'id_soal')->cascadeOnUpdate()->restrictOnDelete();
            $table->enum('jenis_penguji', ['internal','eksternal']);
            $table->foreignId('id_dosen')->nullable()->constrained('dosen', 'id_dosen')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('id_penguji_eksternal')->nullable()->constrained('penguji_eksternal', 'id_penguji_eksternal')->cascadeOnUpdate()->restrictOnDelete();
            $table->date('tanggal_ujian');
            $table->unsignedTinyInteger('nomor_station');
            $table->unsignedTinyInteger('putaran');
            $table->enum('jenis_station', ['ujian', 'istirahat'])->default('ujian');
            $table->enum('status', ['draft', 'terjadwal', 'selesai'])->default('draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal');
    }
};
