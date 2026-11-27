<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->date('birth_date')->nullable();
            $table->string('nationality', 60)->nullable();
            $table->string('position', 40)->nullable();
            $table->string('club', 100)->nullable();
            $table->string('league', 100)->nullable();
            $table->string('foot', 10)->nullable(); // drept | stâng | ambele
            $table->unsignedSmallInteger('height_cm')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('name');
        });

        // Legăm analizele de jucători (coloana player_id există din Etapa 1)
        Schema::table('analyses', function (Blueprint $table) {
            $table->foreign('player_id')->references('id')->on('players')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('analyses', function (Blueprint $table) {
            $table->dropForeign(['player_id']);
        });

        Schema::dropIfExists('players');
    }
};
