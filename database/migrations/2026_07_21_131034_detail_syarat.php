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
        Schema::create('detail_syarat', function (Blueprint $table) {
            $table->id('id_detail_syarat');
            $table->foreignId('id_periode')->constrained('periode', 'id_periode')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('id_syarat')->constrained('syarat', 'id_syarat')->cascadeOnUpdate()->restrictOnDelete();
            $table->unique(['id_syarat', 'id_periode']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_syarat');
    }
};
