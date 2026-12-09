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
        Schema::create('puzzles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('puzzle_set_id')->constrained()->cascadeOnDelete();
            // A, B of C. De UI en de antwoordcontrole hangen hiervan af.
            $table->string('type', 1);
            $table->string('question', 255);
            // Paden zijn relatief aan resources/audio en resources/img.
            // De client levert nooit een pad aan (TO §7).
            $table->string('audio_path', 255)->nullable();
            $table->string('image_path', 255)->nullable();
            $table->unsignedSmallInteger('position');
            $table->timestamps();

            $table->index(['puzzle_set_id', 'position']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('puzzles');
    }
};
