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
        Schema::create('attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->foreignId('puzzle_id')->constrained()->cascadeOnDelete();
            // Het antwoord verschilt per puzzeltype; JSON houdt A, B en C
            // in één tabel zonder het juiste antwoord te dupliceren.
            $table->json('answer');
            $table->boolean('is_correct')->default(false);
            $table->timestamp('created_at')->useCurrent();

            // Eén poging per speler per puzzel, ook bij een dubbelklik of
            // twee gelijktijdige requests (SPEC-003 AC-2/AC-9).
            $table->unique(['player_id', 'puzzle_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attempts');
    }
};
