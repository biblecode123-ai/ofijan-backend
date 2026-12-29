<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('short_note_sections')) {
            return;
        }
        Schema::create('short_note_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_material_id')->nullable()->constrained('study_materials')->cascadeOnDelete();
            $table->unsignedBigInteger('chapter_id');
            $table->unsignedBigInteger('topic_id')->nullable();
            $table->unsignedBigInteger('subtopic_id')->nullable();
            $table->string('section_type', 16); // overview, topic, subtopic, summary
            $table->unsignedInteger('position')->default(0);
            $table->json('content'); // array of blocks
            $table->string('status', 16)->default('draft'); // draft, published, archived
            $table->unsignedInteger('version')->default(1);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->index(['chapter_id', 'topic_id', 'subtopic_id', 'section_type'], 'short_note_sections_lookup');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('short_note_sections');
    }
};
