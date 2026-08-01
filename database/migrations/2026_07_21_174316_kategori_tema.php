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
        Schema::create('kategori_tema', function (Blueprint $table) {
            $table->id('id_kategori_tema');
            $table->string('nama_kategori_tema', 150);
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['aktif','nonaktif'])->default('aktif');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kategori_tema');
    }
};
