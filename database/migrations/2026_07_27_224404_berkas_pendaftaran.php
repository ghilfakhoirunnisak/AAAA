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
        Schema::create('berkas_pendaftaran', function (Blueprint $table) {
            $table->id('id_berkas_pendaftaran');
            $table->foreignId('id_pendaftaran')->constrained('pendaftaran', 'id_pendaftaran')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('id_syarat')->constrained('syarat', 'id_syarat')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('file');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berkas_pendaftaran');
    }
};
