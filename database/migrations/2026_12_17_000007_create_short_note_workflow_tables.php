<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Short Notes workflow: review fields on study_materials, a revision history
 * and the curriculum places a note covers. Nothing existing is changed or
 * removed; the note's own course/chapter/topic/subtopic columns stay as its
 * primary place so older screens keep working.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('study_materials', function (Blueprint $table) {
            if (! Schema::hasColumn('study_materials', 'learning_objectives')) {
                $table->text('learning_objectives')->nullable();
            }
            if (! Schema::hasColumn('study_materials', 'revision_number')) {
                $table->unsignedInteger('revision_number')->default(0);
            }
            if (! Schema::hasColumn('study_materials', 'submitted_by')) {
                $table->unsignedBigInteger('submitted_by')->nullable();
            }
            if (! Schema::hasColumn('study_materials', 'submitted_at')) {
                $table->timestamp('submitted_at')->nullable();
            }
            if (! Schema::hasColumn('study_materials', 'reviewed_by')) {
                $table->unsignedBigInteger('reviewed_by')->nullable();
            }
            if (! Schema::hasColumn('study_materials', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable();
            }
            if (! Schema::hasColumn('study_materials', 'review_note')) {
                $table->text('review_note')->nullable();
            }
        });

        if (! Schema::hasTable('study_material_revisions')) {
            Schema::create('study_material_revisions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('study_material_id');
                $table->unsignedInteger('revision_number');
                // applied: what the note said at that point; proposed: waiting for
                // an admin (an import into a published note); rejected: turned down.
                $table->string('status', 20)->default('applied');
                $table->string('note_status', 20)->nullable();
                $table->string('title')->nullable();
                $table->text('description')->nullable();
                $table->longText('content')->nullable();
                $table->text('learning_objectives')->nullable();
                $table->json('places')->nullable();
                $table->char('content_hash', 64)->nullable();
                $table->string('source', 20)->default('manual');
                $table->string('reason')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('decided_by')->nullable();
                $table->timestamp('decided_at')->nullable();
                $table->timestamp('created_at')->nullable();

                $table->unique(['study_material_id', 'revision_number'], 'smr_material_number_unique');
                $table->index(['study_material_id', 'status'], 'smr_material_status_idx');
            });
        }

        if (! Schema::hasTable('study_material_places')) {
            Schema::create('study_material_places', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('study_material_id');
                $table->unsignedBigInteger('department_id')->nullable();
                $table->unsignedBigInteger('course_id');
                $table->unsignedBigInteger('chapter_id')->nullable();
                $table->unsignedBigInteger('topic_id')->nullable();
                $table->unsignedBigInteger('sub_topic_id')->nullable();
                $table->string('location_key', 64);
                $table->string('role', 20)->default('secondary');
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();

                $table->unique(['study_material_id', 'location_key'], 'smp_material_location_unique');
                $table->index('course_id', 'smp_course_idx');
                $table->index('chapter_id', 'smp_chapter_idx');
                $table->index('topic_id', 'smp_topic_idx');
                $table->index('sub_topic_id', 'smp_sub_topic_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('study_material_places');
        Schema::dropIfExists('study_material_revisions');
        Schema::table('study_materials', function (Blueprint $table) {
            foreach (['learning_objectives', 'revision_number', 'submitted_by', 'submitted_at', 'reviewed_by', 'reviewed_at', 'review_note'] as $column) {
                if (Schema::hasColumn('study_materials', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
