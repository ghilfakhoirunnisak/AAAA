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
        Schema::create('penguji_eksternal', function (Blueprint $table) {
            $table->id('id_penguji_eksternal');
            $table->string('nama_penguji_eksternal', 150);
            $table->string('instansi');
            $table->string('no_hp', 20)->nullable();
            $table->string('foto')->nullable();
            $table->string('email')->unique();
            $table->string('password');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penguji_eksternal');
    }
};
