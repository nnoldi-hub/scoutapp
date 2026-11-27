<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('predictions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('analysis_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('player_id')->nullable()->constrained()->nullOnDelete();

            $table->string('statement', 500);
            $table->date('target_date')->nullable();

            // pending | confirmed | failed
            $table->string('status', 20)->default('pending')->index();
            $table->timestamp('resolved_at')->nullable();
            $table->string('resolution_note', 500)->nullable();

            // ai = extrasă de AI Scout din analiză, manual = scrisă de mână
            $table->string('source', 10)->default('manual');

            $table->timestamps();

            $table->index(['user_id', 'status', 'target_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('predictions');
    }
};
