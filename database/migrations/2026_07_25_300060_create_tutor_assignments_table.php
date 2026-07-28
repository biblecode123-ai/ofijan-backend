<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tutor_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutor_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tutor_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assigned_by')->constrained('users')->cascadeOnDelete();

            // Assignment Details
            $table->decimal('agreed_hourly_rate', 10, 2);
            $table->decimal('estimated_hours', 8, 2)->nullable();
            $table->date('start_date')->nullable();
            $table->string('status')->default('active'); // active, completed, cancelled, reassigned
            $table->text('notes')->nullable();

            // Reassignment tracking
            $table->foreignId('reassigned_from_id')->nullable()->constrained('tutor_assignments')->nullOnDelete();
            $table->timestamp('cancelled_at')->nullable();
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('cancellation_reason')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['tutor_request_id', 'status']);
            $table->index(['tutor_profile_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tutor_assignments');
    }
};
