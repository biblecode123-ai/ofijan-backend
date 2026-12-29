<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('short_note_events')) {
            return;
        }
        Schema::create('short_note_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('study_material_id')->nullable()->constrained('study_materials')->nullOnDelete();
            $table->unsignedBigInteger('chapter_id')->nullable();
            $table->unsignedBigInteger('topic_id')->nullable();
            $table->string('event_type', 32); // opened, progress, practice_started, practice_completed
            $table->unsignedTinyInteger('progress_percent')->nullable();
            $table->json('meta')->nullable();
            $table->timestamp('occurred_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'study_material_id', 'event_type'], 'short_note_events_lookup');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('short_note_events');
    }
};
