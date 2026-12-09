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
        Schema::table('game_sessions', function (Blueprint $table) {
            // De gekozen seed-set (DEC-011) en de puzzel die nu aan de beurt is.
            $table->foreignId('puzzle_set_id')
                ->nullable()
                ->after('code')
                ->constrained()
                ->nullOnDelete();
            $table->foreignId('current_puzzle_id')
                ->nullable()
                ->after('puzzle_set_id')
                ->constrained('puzzles')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('game_sessions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('current_puzzle_id');
            $table->dropConstrainedForeignId('puzzle_set_id');
        });
    }
};
