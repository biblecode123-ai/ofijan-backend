<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds composite indexes on frequently queried columns to optimize
     * common query patterns identified during the production audit.
     */
    public function up(): void
    {
        // Exam Questions pivot table - queries filtered by exam_id then ordered
        if (Schema::hasTable('exam_question')) {
            Schema::table('exam_question', function (Blueprint $table) {
                $indexes = collect(DB::select("SHOW INDEX FROM exam_question"))->pluck('Key_name')->unique()->toArray();
                
                if (!in_array('idx_exam_question_composite', $indexes)) {
                    $table->index(['exam_id', 'question_id'], 'idx_exam_question_composite');
                }
                if (!in_array('idx_exam_question_order', $indexes)) {
                    $table->index(['exam_id', 'order'], 'idx_exam_question_order');
                }
            });
        }

        // Exam attempts - queries filtered by user + exam
        if (Schema::hasTable('exam_attempts')) {
            Schema::table('exam_attempts', function (Blueprint $table) {
                // Check if indexes exist before adding them
                $indexes = collect(DB::select("SHOW INDEX FROM exam_attempts"))->pluck('Key_name')->unique()->toArray();
                
                if (!in_array('idx_exam_attempts_user_exam_date', $indexes)) {
                    $table->index(['user_id', 'exam_id', 'created_at'], 'idx_exam_attempts_user_exam_date');
                }
                if (!in_array('idx_exam_attempts_exam_user', $indexes)) {
                    $table->index(['exam_id', 'user_id'], 'idx_exam_attempts_exam_user');
                }
            });
        }

        // Student answers - queries by attempt + question
        if (Schema::hasTable('student_answers')) {
            Schema::table('student_answers', function (Blueprint $table) {
                $indexes = collect(DB::select("SHOW INDEX FROM student_answers"))->pluck('Key_name')->unique()->toArray();
                
                if (!in_array('idx_student_answers_attempt_question', $indexes)) {
                    // Check if exam_attempt_id column exists, otherwise use attempt_id
                    if (Schema::hasColumn('student_answers', 'exam_attempt_id')) {
                        $table->index(['exam_attempt_id', 'question_id'], 'idx_student_answers_attempt_question');
                    } elseif (Schema::hasColumn('student_answers', 'attempt_id')) {
                        $table->index(['attempt_id', 'question_id'], 'idx_student_answers_attempt_question');
                    }
                }
            });
        }

        // Questions - queries by topic + approval status
        if (Schema::hasTable('questions')) {
            Schema::table('questions', function (Blueprint $table) {
                $indexes = collect(DB::select("SHOW INDEX FROM questions"))->pluck('Key_name')->unique()->toArray();
                
                if (!in_array('idx_questions_topic_approved_type', $indexes)) {
                    $table->index(['topic_id', 'approved', 'question_type'], 'idx_questions_topic_approved_type');
                }
                if (!in_array('idx_questions_created_by_date', $indexes)) {
                    $table->index(['created_by', 'created_at'], 'idx_questions_created_by_date');
                }
            });
        }

        // Question options - queries by question
        if (Schema::hasTable('question_options')) {
            Schema::table('question_options', function (Blueprint $table) {
                $indexes = collect(DB::select("SHOW INDEX FROM question_options"))->pluck('Key_name')->unique()->toArray();
                
                if (!in_array('idx_question_options_question_correct', $indexes)) {
                    $table->index(['question_id', 'is_correct'], 'idx_question_options_question_correct');
                }
            });
        }

        // Study plan tasks - queries by plan + status
        if (Schema::hasTable('study_plan_tasks')) {
            Schema::table('study_plan_tasks', function (Blueprint $table) {
                $indexes = collect(DB::select("SHOW INDEX FROM study_plan_tasks"))->pluck('Key_name')->unique()->toArray();
                
                if (!in_array('idx_study_tasks_plan_status_date', $indexes)) {
                    $table->index(['study_plan_id', 'status', 'scheduled_date'], 'idx_study_tasks_plan_status_date');
                }
                if (!in_array('idx_study_tasks_plan_target', $indexes) && Schema::hasColumn('study_plan_tasks', 'target_id')) {
                    $table->index(['study_plan_id', 'target_id'], 'idx_study_tasks_plan_target');
                }
            });
        }

        // Leaderboard - queries by type + score
        if (Schema::hasTable('leaderboards')) {
            Schema::table('leaderboards', function (Blueprint $table) {
                $indexes = collect(DB::select("SHOW INDEX FROM leaderboards"))->pluck('Key_name')->unique()->toArray();
                
                if (!in_array('idx_leaderboard_type_score_time', $indexes)) {
                    $table->index(['leaderboard_type', 'score', 'time_taken'], 'idx_leaderboard_type_score_time');
                }
            });
        }

        // Subscriptions - queries by user + status
        if (Schema::hasTable('subscriptions')) {
            Schema::table('subscriptions', function (Blueprint $table) {
                $indexes = collect(DB::select("SHOW INDEX FROM subscriptions"))->pluck('Key_name')->unique()->toArray();
                
                if (!in_array('idx_subscriptions_user_status_date', $indexes)) {
                    $table->index(['user_id', 'status', 'end_date'], 'idx_subscriptions_user_status_date');
                }
            });
        }

        // Users - queries by role + premium status
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                $indexes = collect(DB::select("SHOW INDEX FROM users"))->pluck('Key_name')->unique()->toArray();
                
                if (!in_array('idx_users_role_active', $indexes)) {
                    $table->index(['role', 'is_active'], 'idx_users_role_active');
                }
                if (!in_array('idx_users_premium_expires', $indexes)) {
                    $table->index(['is_premium', 'premium_expires_at'], 'idx_users_premium_expires');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $indexes = [
            'exam_question' => ['idx_exam_question_composite', 'idx_exam_question_order'],
            'exam_attempts' => ['idx_exam_attempts_user_exam_date', 'idx_exam_attempts_exam_user'],
            'student_answers' => ['idx_student_answers_attempt_question'],
            'questions' => ['idx_questions_topic_approved_type', 'idx_questions_created_by_date'],
            'question_options' => ['idx_question_options_question_correct'],
            'study_plan_tasks' => ['idx_study_tasks_plan_status_date', 'idx_study_tasks_plan_target'],
            'leaderboards' => ['idx_leaderboard_type_score_time'],
            'subscriptions' => ['idx_subscriptions_user_status_date'],
            'users' => ['idx_users_role_active', 'idx_users_premium_expires'],
        ];

        foreach ($indexes as $table => $indexNames) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) use ($indexNames) {
                    foreach ($indexNames as $indexName) {
                        $table->dropIndex($indexName);
                    }
                });
            }
        }
    }
};
