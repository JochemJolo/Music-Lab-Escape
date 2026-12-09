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
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_session_id')->constrained()->cascadeOnDelete();
            $table->string('name', 20);
            // `name_key` is de getrimde, kleine-letterversie van de naam.
            // Zo botsen "Anna" en "anna" ook echt in de database.
            $table->string('name_key', 20);
            // Alleen een hash bewaren; het token zelf staat in de PHP-sessie
            // van de speler en komt nooit in de database of in props.
            $table->string('token_hash', 64)->unique();
            $table->timestamp('joined_at');
            $table->timestamp('removed_at')->nullable();
            $table->timestamps();

            $table->unique(['game_session_id', 'name_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
