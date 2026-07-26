<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected function addIndexIfTableExists(string $table, callable $callback): void
    {
        if (Schema::hasTable($table)) {
            Schema::table($table, $callback);
        }
    }

    protected function safeIndex(Blueprint $table, $columns, string $name): void
    {
        if (!Schema::hasIndex($table->getTable(), $name)) {
            $table->index($columns, $name);
        }
    }

    public function up(): void
    {
        $this->addIndexIfTableExists('notifications', function (Blueprint $table) {
            $this->safeIndex($table, ['user_id', 'is_read'], 'idx_notifications_user_read');
            $this->safeIndex($table, ['user_id', 'created_at'], 'idx_notifications_user_date');
            $this->safeIndex($table, 'type', 'idx_notifications_type');
        });

        $this->addIndexIfTableExists('user_activity_logs', function (Blueprint $table) {
            $this->safeIndex($table, 'user_id', 'idx_user_activity_logs_user_id');
            $this->safeIndex($table, ['user_id', 'created_at'], 'idx_user_activity_logs_user_date');
            $this->safeIndex($table, 'activity_type', 'idx_user_activity_logs_type');
            $this->safeIndex($table, 'session_id', 'idx_user_activity_logs_session_id');
        });

        $this->addIndexIfTableExists('leaderboards', function (Blueprint $table) {
            $this->safeIndex($table, 'leaderboard_type', 'idx_leaderboards_type');
            $this->safeIndex($table, ['student_id', 'leaderboard_type'], 'idx_leaderboards_student_type');
            $this->safeIndex($table, ['leaderboard_type', 'score'], 'idx_leaderboards_type_score');
            $this->safeIndex($table, 'category_id', 'idx_leaderboards_category_id');
        });

        $this->addIndexIfTableExists('tutor_messages', function (Blueprint $table) {
            $this->safeIndex($table, ['sender_id', 'receiver_id'], 'idx_tutor_messages_sender_receiver');
            $this->safeIndex($table, 'is_read', 'idx_tutor_messages_is_read');
            $this->safeIndex($table, 'created_at', 'idx_tutor_messages_created_at');
        });

        $this->addIndexIfTableExists('study_materials', function (Blueprint $table) {
            $this->safeIndex($table, 'topic_id', 'idx_study_materials_topic_id');
            $this->safeIndex($table, 'sub_topic_id', 'idx_study_materials_sub_topic_id');
            $this->safeIndex($table, 'is_active', 'idx_study_materials_is_active');
            $this->safeIndex($table, 'type', 'idx_study_materials_type');
        });

        $this->addIndexIfTableExists('user_exams', function (Blueprint $table) {
            $this->safeIndex($table, 'exam_id', 'idx_user_exams_exam_id');
            $this->safeIndex($table, 'user_id', 'idx_user_exams_user_id');
            $this->safeIndex($table, ['exam_id', 'is_active'], 'idx_user_exams_active');
        });

        $this->addIndexIfTableExists('question_images', function (Blueprint $table) {
            $this->safeIndex($table, 'question_id', 'idx_question_images_question_id');
        });

        $this->addIndexIfTableExists('study_sessions', function (Blueprint $table) {
            $this->safeIndex($table, 'study_plan_task_id', 'idx_study_sessions_task_id');
        });

        $this->addIndexIfTableExists('study_quizzes', function (Blueprint $table) {
            $this->safeIndex($table, 'student_id', 'idx_study_quizzes_student_id');
            $this->safeIndex($table, 'study_plan_task_id', 'idx_study_quizzes_task_id');
        });

        $this->addIndexIfTableExists('study_quiz_answers', function (Blueprint $table) {
            $this->safeIndex($table, 'study_quiz_id', 'idx_study_quiz_answers_quiz_id');
            $this->safeIndex($table, 'question_id', 'idx_study_quiz_answers_question_id');
        });

        $this->addIndexIfTableExists('study_plan_notifications', function (Blueprint $table) {
            $this->safeIndex($table, ['user_id', 'is_read'], 'idx_study_plan_notifications_user_read');
            $this->safeIndex($table, ['user_id', 'created_at'], 'idx_study_plan_notifications_user_date');
            $this->safeIndex($table, 'study_plan_id', 'idx_study_plan_notifications_plan_id');
        });

        $this->addIndexIfTableExists('student_exam_preferences', function (Blueprint $table) {
            $this->safeIndex($table, ['student_id', 'category_id'], 'idx_student_exam_preferences_student_category');
        });

        $this->addIndexIfTableExists('ads', function (Blueprint $table) {
            $this->safeIndex($table, 'placement', 'idx_ads_placement');
            $this->safeIndex($table, ['is_active', 'start_date', 'expiration_date'], 'idx_ads_active_dates');
        });

        $this->addIndexIfTableExists('student_testimonials', function (Blueprint $table) {
            $this->safeIndex($table, ['is_approved', 'is_featured'], 'idx_testimonials_approved_featured');
            $this->safeIndex($table, 'student_id', 'idx_testimonials_student_id');
        });

        $this->addIndexIfTableExists('questions', function (Blueprint $table) {
            $this->safeIndex($table, 'course_id', 'idx_questions_course_id');
            $this->safeIndex($table, 'chapter_id', 'idx_questions_chapter_id');
            $this->safeIndex($table, ['approved', 'question_type'], 'idx_questions_approved_type');
        });

        $this->addIndexIfTableExists('exams', function (Blueprint $table) {
            $this->safeIndex($table, 'is_daily_quiz', 'idx_exams_is_daily_quiz');
        });

        $this->addIndexIfTableExists('subscriptions', function (Blueprint $table) {
            $this->safeIndex($table, 'end_date', 'idx_subscriptions_end_date');
        });

        $this->addIndexIfTableExists('plans', function (Blueprint $table) {
            $this->safeIndex($table, 'is_active', 'idx_plans_is_active');
        });

        $this->addIndexIfTableExists('role_user', function (Blueprint $table) {
            $this->safeIndex($table, 'role_id', 'idx_role_user_role_id');
            $this->safeIndex($table, 'user_id', 'idx_role_user_user_id');
        });

        $this->addIndexIfTableExists('showcased_students', function (Blueprint $table) {
            $this->safeIndex($table, 'student_id', 'idx_showcased_students_student_id');
            $this->safeIndex($table, 'status', 'idx_showcased_students_status');
        });

        $this->addIndexIfTableExists('universities', function (Blueprint $table) {
            $this->safeIndex($table, 'name_en', 'idx_universities_name_en');
            $this->safeIndex($table, 'institution_type', 'idx_universities_institution_type');
        });

        $this->addIndexIfTableExists('campuses', function (Blueprint $table) {
            $this->safeIndex($table, 'city', 'idx_campuses_city');
        });

        $this->addIndexIfTableExists('question_feedback', function (Blueprint $table) {
            $this->safeIndex($table, 'question_id', 'idx_question_feedback_question_id');
            $this->safeIndex($table, 'feedback_type', 'idx_question_feedback_type');
        });
    }

    public function down(): void
    {
        $tables = [
            'notifications' => ['idx_notifications_user_read', 'idx_notifications_user_date', 'idx_notifications_type'],
            'user_activity_logs' => ['idx_user_activity_logs_user_id', 'idx_user_activity_logs_user_date', 'idx_user_activity_logs_type', 'idx_user_activity_logs_session_id'],
            'leaderboards' => ['idx_leaderboards_type', 'idx_leaderboards_student_type', 'idx_leaderboards_type_score', 'idx_leaderboards_category_id'],
            'tutor_messages' => ['idx_tutor_messages_sender_receiver', 'idx_tutor_messages_is_read', 'idx_tutor_messages_created_at'],
            'study_materials' => ['idx_study_materials_topic_id', 'idx_study_materials_sub_topic_id', 'idx_study_materials_is_active', 'idx_study_materials_type'],
            'user_exams' => ['idx_user_exams_exam_id', 'idx_user_exams_user_id', 'idx_user_exams_active'],
            'question_images' => ['idx_question_images_question_id'],
            'study_sessions' => ['idx_study_sessions_task_id'],
            'study_quizzes' => ['idx_study_quizzes_student_id', 'idx_study_quizzes_task_id'],
            'study_quiz_answers' => ['idx_study_quiz_answers_quiz_id', 'idx_study_quiz_answers_question_id'],
            'study_plan_notifications' => ['idx_study_plan_notifications_user_read', 'idx_study_plan_notifications_user_date', 'idx_study_plan_notifications_plan_id'],
            'student_exam_preferences' => ['idx_student_exam_preferences_student_category'],
            'ads' => ['idx_ads_placement', 'idx_ads_active_dates'],
            'student_testimonials' => ['idx_testimonials_approved_featured', 'idx_testimonials_student_id'],
            'questions' => ['idx_questions_course_id', 'idx_questions_chapter_id', 'idx_questions_approved_type'],
            'exams' => ['idx_exams_is_daily_quiz'],
            'subscriptions' => ['idx_subscriptions_end_date'],
            'plans' => ['idx_plans_is_active'],
            'role_user' => ['idx_role_user_role_id', 'idx_role_user_user_id'],
            'showcased_students' => ['idx_showcased_students_student_id', 'idx_showcased_students_status'],
            'universities' => ['idx_universities_name_en', 'idx_universities_institution_type'],
            'campuses' => ['idx_campuses_city'],
            'question_feedback' => ['idx_question_feedback_question_id', 'idx_question_feedback_type'],
        ];

        foreach ($tables as $table => $indexes) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) use ($indexes) {
                    foreach ($indexes as $index) {
                        if (Schema::hasIndex($table->getTable(), $index)) {
                            $table->dropIndex($index);
                        }
                    }
                });
            }
        }
    }
};
