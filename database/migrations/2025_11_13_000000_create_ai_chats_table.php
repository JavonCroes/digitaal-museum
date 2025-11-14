<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('ai_chats')) {
            return; // Table already exists (e.g., created manually)
        }
        Schema::create('ai_chats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exposition_id')->constrained('expositions')->cascadeOnDelete();
            $table->text('question');
            $table->text('answer');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_chats');
    }
};
