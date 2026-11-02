<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * DOCX import tracking.
     *
     * These tables never hold examination content of their own: a question
     * only becomes real when it is imported into `questions` and its related
     * tables. `docx_import_questions.payload` is the reviewed draft, and
     * `question_id` points at the created record once the import succeeds.
     */
    public function up(): void
    {
        Schema::create('docx_imports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('original_filename');
            $table->string('stored_path');
            $table->string('checksum', 64);
            $table->unsignedBigInteger('size')->default(0);
            $table->string('status', 20)->default('uploaded');
            $table->json('settings')->nullable();
            $table->json('stats')->nullable();
            $table->json('warnings')->nullable();
            $table->text('error')->nullable();
            $table->timestamp('imported_at')->nullable();
            $table->timestamps();

            $table->index(['exam_id', 'checksum']);
            $table->index(['exam_id', 'status']);
        });

        Schema::create('docx_import_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('docx_import_id')->constrained('docx_imports')->cascadeOnDelete();
            $table->unsignedInteger('position');
            $table->string('status', 20)->default('draft');
            $table->json('payload');
            $table->json('problems')->nullable();
            $table->foreignId('question_id')->nullable()->constrained('questions')->nullOnDelete();
            $table->text('error')->nullable();
            $table->timestamp('imported_at')->nullable();
            $table->timestamps();

            $table->unique(['docx_import_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('docx_import_questions');
        Schema::dropIfExists('docx_imports');
    }
};
