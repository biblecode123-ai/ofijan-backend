<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Quiz System Setup:
     * 1. Keep ALL existing exam categories (Grade 6, 8, 12, COC, Exit, GAT, Job, Real, etc.)
     * 2. Create/ensure single "Quiz" category exists with quiz-specific rules:
     *    - 24-minute time limit
     *    - Single attempt per user
     *    - Premium-only access
     * 3. Remove redundant daily_quizzes table
     * 4. Create quiz tracking tables
     */
    public function up(): void
    {
        // Skip on fresh installs - base migrations and seeders will handle setup
        if (!Schema::hasTable('exam_categories') || !Schema::hasTable('exams')) {
            return;
        }

        // Step 1: Create single "Quiz" category if not exists
        try {
            $quizCategory = DB::table('exam_categories')
                ->where('slug', 'quiz')
                ->orWhere('name', 'Quiz')
                ->first();
            
            if (!$quizCategory) {
                $quizCategoryId = DB::table('exam_categories')->insertGetId([
                    'name' => 'Quiz',
                    'slug' => 'quiz',
                    'description' => 'Quiz competitions with 24-minute time limit',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $quizCategoryId = $quizCategory->id;
            }
            
            // Step 2: Apply quiz rules to exams in Quiz category
            if (Schema::hasColumn('exams', 'total_time') && Schema::hasColumn('exams', 'is_premium')) {
                DB::table('exams')
                    ->where('category_id', $quizCategoryId)
                    ->update([
                        'total_time' => 1440,  // 24 minutes
                        'is_premium' => true,   // Premium only
                    ]);
            }
        } catch (\Exception $e) {
            // Ignore errors on fresh install
        }
        
        // Note: All other exam categories (Grade 6, 8, 12, COC, Exit, GAT, Job, Real, etc.) are kept as-is
        // No weekly-quiz or monthly-quiz categories needed - just single "Quiz" category
        
        // Step 4: Remove daily_quizzes table (using exams table instead)
        Schema::dropIfExists('daily_quizzes');
        Schema::dropIfExists('daily_quiz_questions');
        Schema::dropIfExists('daily_quiz_answers');
        
        // Step 5: Update exams table for quiz-only system
        try {
            if (Schema::hasTable('exams')) {
                // Ensure all exams are premium-only
                if (Schema::hasColumn('exams', 'is_premium')) {
                    DB::table('exams')->update(['is_premium' => true]);
                }
                
                // Set default time limit to 24 minutes (1440 seconds)
                if (Schema::hasColumn('exams', 'total_time')) {
                    DB::table('exams')->where('total_time', '<', 1440)->update(['total_time' => 1440]);
                }
            }
        } catch (\Exception $e) {
            // Ignore errors on fresh install
        }
        
        // Step 6: Add attempt tracking table for single-attempt enforcement
        if (!Schema::hasTable('user_exam_attempts')) {
            Schema::create('user_exam_attempts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('exam_id')->constrained()->cascadeOnDelete();
                $table->timestamp('attempted_at');
                $table->boolean('completed')->default(false);
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
                
                // Enforce single attempt per user per exam
                $table->unique(['user_id', 'exam_id'], 'unique_user_exam_attempt');
                $table->index(['exam_id', 'completed'], 'idx_attempts_exam_completed');
            });
        }
        
        // Step 7: Add time-based leaderboard tables
        if (!Schema::hasTable('quiz_leaderboards')) {
            Schema::create('quiz_leaderboards', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->integer('total_points')->default(0);
                $table->integer('correct_answers')->default(0);
                $table->integer('incorrect_answers')->default(0);
                $table->integer('quizzes_attempted')->default(0);
                $table->decimal('accuracy_rate', 5, 2)->default(0);
                $table->date('period_start');
                $table->date('period_end');
                $table->enum('period_type', ['daily', 'weekly', 'monthly']);
                $table->integer('rank')->nullable();
                $table->timestamps();
                
                $table->unique(['user_id', 'period_type', 'period_start'], 'unique_user_period');
                $table->index(['period_type', 'period_start', 'total_points'], 'idx_leaderboard_period_points');
            });
        }
        
        // Step 8: Add user daily analytics table
        if (!Schema::hasTable('user_daily_analytics')) {
            Schema::create('user_daily_analytics', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->date('date');
                $table->integer('points_earned')->default(0);
                $table->integer('correct_answers')->default(0);
                $table->integer('incorrect_answers')->default(0);
                $table->integer('quizzes_attempted')->default(0);
                $table->integer('quizzes_completed')->default(0);
                $table->decimal('accuracy_rate', 5, 2)->default(0);
                $table->timestamps();
                
                $table->unique(['user_id', 'date'], 'unique_user_date');
                $table->index(['date', 'points_earned'], 'idx_daily_points');
            });
        }
        
        // Step 9: Add system analytics table
        if (!Schema::hasTable('system_analytics')) {
            Schema::create('system_analytics', function (Blueprint $table) {
                $table->id();
                $table->date('date');
                $table->integer('total_participants')->default(0);
                $table->integer('total_attempts')->default(0);
                $table->integer('completed_attempts')->default(0);
                $table->decimal('average_score', 5, 2)->default(0);
                $table->decimal('average_accuracy', 5, 2)->default(0);
                $table->integer('new_premium_users')->default(0);
                $table->integer('total_quizzes')->default(0);
                $table->timestamps();
                
                $table->unique('date', 'unique_date');
            });
        }
        
        // Step 10: Clean up exam_modes - keep only quiz mode
        try {
            if (Schema::hasTable('exam_modes')) {
                DB::table('exam_modes')->delete();
                DB::table('exam_modes')->insert([
                    'name' => 'quiz',
                    'description' => 'Standard quiz mode - 24 minutes, single attempt, premium only',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        } catch (\Exception $e) {
            // Ignore errors
        }
        
        // Step 11: Update exam_attempts to remove non-quiz modes
        try {
            if (Schema::hasTable('exam_attempts') && Schema::hasColumn('exam_attempts', 'exam_mode_id')) {
                DB::table('exam_attempts')->update(['exam_mode_id' => 1]);
            }
        } catch (\Exception $e) {
            // Ignore errors
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restore removed tables
        Schema::create('daily_quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('exam_categories')->cascadeOnDelete();
            $table->foreignId('topic_id')->constrained('topics')->cascadeOnDelete();
            $table->date('quiz_date');
            $table->integer('number_of_questions');
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
        
        // Drop new tables
        Schema::dropIfExists('user_exam_attempts');
        Schema::dropIfExists('quiz_leaderboards');
        Schema::dropIfExists('user_daily_analytics');
        Schema::dropIfExists('system_analytics');
    }
};
