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
        Schema::create('soal', function (Blueprint $table) {
            $table->id('id_soal');
            $table->foreignId('id_periode')->constrained('periode', 'id_periode')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('id_kategori_tema')->nullable()->constrained('kategori_tema', 'id_kategori_tema')->cascadeOnUpdate()->nullOnDelete();
            $table->string('judul_tema', 150);
            $table->integer('waktu_tema');
            $table->text('tujuan_tema');
            $table->longText('skenario_klinik');
            $table->longText('tugas');
            $table->longText('instruksi_penguji');
            $table->longText('instruksi_klien_standar')->nullable();
            $table->longText('setting_station');
            $table->string('gambar_setting_station')->nullable();
            $table->enum('status_laboran', ['ada', 'tidak_ada']);
            $table->longText('tugas_laboran')->nullable();
            $table->string('penulis', 100)->nullable();
            $table->text('referensi')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soal');
    }
};
