<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Tabelul players vine în Etapa 3; atunci adăugăm și cheia străină.
            $table->foreignId('player_id')->nullable()->index();

            $table->string('title', 150);

            // Fișierul audio
            $table->string('audio_path');
            $table->string('audio_mime', 100)->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();

            // Completate în Etapa 2 (transcriere) și Etapa 4 (AI)
            $table->longText('transcript')->nullable();
            $table->text('summary')->nullable();
            $table->json('ai_data')->nullable();

            // uploaded | transcribing | analyzing | ready | failed
            $table->string('status', 20)->default('uploaded')->index();

            $table->boolean('is_public')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analyses');
    }
};
