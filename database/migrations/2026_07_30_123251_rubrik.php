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
        Schema::create('rubrik', function (Blueprint $table) {
            $table->id('id_rubrik');
            $table->foreignId('id_nilai')->constrained('nilai', 'id_nilai')->onDelete('cascade');
            $table->foreignId('id_detail_kompetensi')->constrained('detail_kompetensi', 'id_detail_kompetensi')->onDelete('cascade');
            $table->tinyInteger('skor');
            $table->decimal('nilai_kompetensi', 8, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rubrik');
    }
};
