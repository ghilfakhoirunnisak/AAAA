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
        Schema::create('detail_kompetensi', function (Blueprint $table) {
            $table->id('id_detail_kompetensi');
            $table->foreignId('id_soal')->constrained('soal', 'id_soal')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('id_kompetensi')->constrained('kompetensi', 'id_kompetensi')->cascadeOnUpdate()->restrictOnDelete();
            $table->integer('bobot')->default(0);
            $table->longText('skor_0')->nullable();
            $table->longText('skor_1')->nullable();
            $table->longText('skor_2')->nullable();
            $table->longText('skor_3')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_kompetensi');
    }
};
