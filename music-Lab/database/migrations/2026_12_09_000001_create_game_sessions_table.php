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
        // `sessions` is al in gebruik voor de PHP-sessies; het speldomein
        // gebruikt daarom `game_sessions`.
        Schema::create('game_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 12)->unique();
            $table->string('status', 20)->default('waiting');
            $table->string('phase', 20)->default('question');
            $table->string('host_token_hash', 64)->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_sessions');
    }
};
