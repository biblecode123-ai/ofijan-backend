<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Invigilator assignment + examination reporting module.
 *
 * Additive only: no existing table is altered or dropped. Department Head and
 * Examination Committee are appointments on top of the existing `teacher` role
 * (users.role_id is single-valued, so a teacher keeps their role and gains an
 * appointment instead of needing a new role).
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── Department leadership appointments ───────────────────────────
        Schema::create('department_appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
            $table->enum('position', ['department_head', 'exam_committee']);
            $table->foreignId('appointed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'department_id', 'position'], 'dept_appointment_unique');
            $table->index(['department_id', 'position', 'is_active'], 'dept_appointment_scope_idx');
        });

        // ── Departmental examination approval ────────────────────────────
        Schema::create('exam_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->unique()->constrained('exams')->cascadeOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->enum('status', ['submitted', 'approved', 'rejected'])->default('submitted');
            $table->foreignId('submitted_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('decided_at')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->index(['department_id', 'status'], 'exam_approval_scope_idx');
        });

        Schema::create('exam_approval_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('action', ['submitted', 'approved', 'rejected']);
            $table->string('from_status', 32)->nullable();
            $table->string('to_status', 32);
            $table->text('remarks')->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index(['exam_id', 'created_at'], 'exam_approval_events_idx');
        });

        // ── Invigilator assignments ──────────────────────────────────────
        Schema::create('invigilator_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('exam_section_id')->constrained('exam_sections')->cascadeOnDelete();
            $table->foreignId('invigilator_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assigned_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('assigned_at')->nullable();
            $table->enum('status', ['active', 'removed'])->default('active');
            $table->text('removal_reason')->nullable();
            $table->foreignId('removed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('removed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // A teacher can hold one live assignment per section. NULL in
            // deleted_at lets MySQL enforce this for live rows only.
            $table->unique(
                ['exam_id', 'exam_section_id', 'invigilator_id', 'deleted_at'],
                'invigilator_assignment_unique'
            );
            $table->index(['invigilator_id', 'status'], 'invigilator_assignment_scope_idx');
            $table->index(['exam_id', 'status'], 'invigilator_assignment_exam_idx');
        });

        Schema::create('invigilator_assignment_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->nullable()->constrained('invigilator_assignments')->cascadeOnDelete();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('exam_section_id')->nullable()->constrained('exam_sections')->nullOnDelete();
            $table->foreignId('invigilator_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('action', ['assigned', 'removed', 'reassigned']);
            $table->text('reason')->nullable();
            $table->json('meta')->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index(['exam_id', 'created_at'], 'invigilator_assignment_events_idx');
        });

        // ── Invigilation reports ─────────────────────────────────────────
        Schema::create('examination_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('exam_section_id')->constrained('exam_sections')->cascadeOnDelete();
            $table->foreignId('invigilator_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assignment_id')->nullable()->constrained('invigilator_assignments')->nullOnDelete();
            $table->enum('status', [
                'draft',
                'submitted',
                'reviewed',
                'clarification_requested',
                'superseded',
            ])->default('draft');
            $table->unsignedInteger('revision_number')->default(1);
            $table->foreignId('supersedes_report_id')->nullable()
                ->constrained('examination_reports')->nullOnDelete();

            // Attendance
            $table->unsignedInteger('total_registered')->nullable();
            $table->unsignedInteger('total_present')->nullable();
            $table->unsignedInteger('total_absent')->nullable();
            $table->unsignedInteger('total_late')->nullable();
            $table->text('attendance_notes')->nullable();

            // Supervision answers + their notes
            $table->boolean('started_on_schedule')->nullable();
            $table->boolean('finished_on_schedule')->nullable();
            $table->boolean('had_interruptions')->nullable();
            $table->text('interruptions_note')->nullable();
            $table->boolean('had_technical_problems')->nullable();
            $table->text('technical_note')->nullable();
            $table->boolean('had_rule_violations')->nullable();
            $table->text('violations_note')->nullable();
            $table->boolean('suspected_cheating')->nullable();
            $table->text('cheating_note')->nullable();
            $table->boolean('other_unusual_events')->nullable();
            $table->text('unusual_note')->nullable();

            $table->text('additional_observations')->nullable();

            // Submission + review
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_comments')->nullable();
            $table->text('clarification_request')->nullable();
            $table->timestamp('clarification_requested_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['exam_id', 'status'], 'examination_report_exam_idx');
            $table->index(['invigilator_id', 'status'], 'examination_report_invigilator_idx');
            $table->index(['exam_id', 'exam_section_id', 'invigilator_id'], 'examination_report_lookup_idx');
        });

        Schema::create('examination_report_incidents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('examination_reports')->cascadeOnDelete();
            $table->enum('category', [
                'late_arrival',
                'unauthorized_material',
                'communication',
                'technology',
                'disruption',
                'misconduct_allegation',
                'other',
            ]);
            $table->foreignId('student_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('occurred_at')->nullable();
            $table->text('description');
            $table->text('action_taken')->nullable();
            $table->enum('severity', ['low', 'medium', 'high'])->default('medium');
            // A suspicious event is an allegation until the committee decides.
            $table->boolean('is_allegation_only')->default(true);
            $table->timestamps();

            $table->index(['report_id'], 'report_incident_idx');
        });

        Schema::create('examination_report_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('examination_reports')->cascadeOnDelete();
            $table->foreignId('incident_id')->nullable()
                ->constrained('examination_report_incidents')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();
            $table->string('original_name');
            $table->string('stored_path');
            $table->string('mime_type', 100);
            $table->unsignedInteger('size_bytes');
            $table->string('checksum', 64)->nullable();
            $table->timestamps();

            $table->index(['report_id'], 'report_attachment_idx');
        });

        Schema::create('examination_report_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('examination_reports')->cascadeOnDelete();
            $table->foreignId('reviewer_id')->constrained('users')->cascadeOnDelete();
            $table->enum('reviewer_capacity', ['department_head', 'teacher', 'exam_committee', 'admin']);
            $table->enum('action', ['comment', 'reviewed', 'clarification_requested', 'correction_requested']);
            $table->text('comments')->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index(['report_id', 'created_at'], 'report_review_idx');
        });

        Schema::create('examination_report_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('examination_reports')->cascadeOnDelete();
            $table->unsignedInteger('revision_number');
            $table->json('snapshot');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->nullable();

            $table->index(['report_id', 'revision_number'], 'report_revision_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('examination_report_revisions');
        Schema::dropIfExists('examination_report_reviews');
        Schema::dropIfExists('examination_report_attachments');
        Schema::dropIfExists('examination_report_incidents');
        Schema::dropIfExists('examination_reports');
        Schema::dropIfExists('invigilator_assignment_events');
        Schema::dropIfExists('invigilator_assignments');
        Schema::dropIfExists('exam_approval_events');
        Schema::dropIfExists('exam_approvals');
        Schema::dropIfExists('department_appointments');
    }
};
