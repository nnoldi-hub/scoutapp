<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('access_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scout_id')->constrained('users')->cascadeOnDelete();

            $table->string('name', 100);
            $table->string('email', 150);
            $table->string('organization', 150)->nullable();
            $table->string('role', 30);            // club, antrenor, agent, jurnalist, parinte, fan, altul
            $table->string('player_interest', 200)->nullable();
            $table->text('message');

            // new | approved | rejected
            $table->string('status', 20)->default('new')->index();
            $table->string('notes', 1000)->nullable();   // notițe interne
            $table->timestamp('handled_at')->nullable();

            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('access_requests');
    }
};
