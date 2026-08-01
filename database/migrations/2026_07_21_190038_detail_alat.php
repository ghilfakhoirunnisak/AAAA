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
        Schema::create('detail_alat', function (Blueprint $table) {
            $table->id('id_detail_alat');
            $table->foreignId('id_soal')->constrained('soal', 'id_soal')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('id_alat')->constrained('alat', 'id_alat')->cascadeOnUpdate()->restrictOnDelete();
            $table->integer('jumlah');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_alat');
    }
};
