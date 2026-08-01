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
        Schema::create('nilai_history', function (Blueprint $table) {
            $table->id('id_nilai_history');
            $table->foreignId('id_nilai')->constrained('nilai', 'id_nilai')->cascadeOnDelete();
            $table->decimal('actual_mark', 8, 2);
            $table->unsignedTinyInteger('global_rating');
            $table->text('catatan')->nullable();
            $table->json('rubrik_snapshot');
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('archived_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai_history');
    }
};
