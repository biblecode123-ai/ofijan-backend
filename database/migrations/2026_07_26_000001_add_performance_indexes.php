<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // NOTIFICATIONS - Critical: unread count + listing queries
        // ============================================================
        Schema::table('notifications', function (Blueprint $table) {
            $table->index(['user_id', 'is_read'], 'idx_notifications_user_read');
            $table->index(['user_id', 'created_at'], 'idx_notifications_user_date');
            $table->index('type', 'idx_notifications_type');
        });

        // ============================================================
        // USER ACTIVITY LOGS - Currently has ZERO indexes
        // ============================================================
        Schema::table('user_activity_logs', function (Blueprint $table) {
            $table->index('user_id', 'idx_user_activity_logs_user_id');
            $table->index(['user_id', 'created_at'], 'idx_user_activity_logs_user_date');
            $table->index('activity_type', 'idx_user_activity_logs_type');
            $table->index('session_id', 'idx_user_activity_logs_session_id');
        });

        // ============================================================
        // LEADERBOARDS - Missing type filter + composite indexes
        // ============================================================
        Schema::table('leaderboards', function (Blueprint $table) {
            $table->index('leaderboard_type', 'idx_leaderboards_type');
            $table->index(['student_id', 'leaderboard_type'], 'idx_leaderboards_student_type');
            $table->index(['leaderboard_type', 'score'], 'idx_leaderboards_type_score');
            $table->index('category_id', 'idx_leaderboards_category_id');
        });

        // ============================================================
        // TUTOR MESSAGES - Conversation + unread queries
        // ============================================================
        Schema::table('tutor_messages', function (Blueprint $table) {
            $table->index(['sender_id', 'receiver_id'], 'idx_tutor_messages_sender_receiver');
            $table->index('is_read', 'idx_tutor_messages_is_read');
            $table->index('created_at', 'idx_tutor_messages_created_at');
        });

        // ============================================================
        // STUDY MATERIALS - Topic/subtopic + active filter
        // ============================================================
        Schema::table('study_materials', function (Blueprint $table) {
            $table->index('topic_id', 'idx_study_materials_topic_id');
            $table->index('sub_topic_id', 'idx_study_materials_sub_topic_id');
            $table->index('is_active', 'idx_study_materials_is_active');
            $table->index('type', 'idx_study_materials_type');
        });

        // ============================================================
        // USER EXAMS - Assignment lookup
        // ============================================================
        Schema::table('user_exams', function (Blueprint $table) {
            $table->index('exam_id', 'idx_user_exams_exam_id');
            $table->index('user_id', 'idx_user_exams_user_id');
            $table->index(['exam_id', 'is_active'], 'idx_user_exams_active');
        });

        // ============================================================
        // QUESTION IMAGES - Question-based lookup
        // ============================================================
        Schema::table('question_images', function (Blueprint $table) {
            $table->index('question_id', 'idx_question_images_question_id');
        });

        // ============================================================
        // STUDY SESSIONS - Task-based lookup
        // ============================================================
        Schema::table('study_sessions', function (Blueprint $table) {
            $table->index('study_plan_task_id', 'idx_study_sessions_task_id');
        });

        // ============================================================
        // STUDY QUIZZES - Student + task lookup
        // ============================================================
        Schema::table('study_quizzes', function (Blueprint $table) {
            $table->index('student_id', 'idx_study_quizzes_student_id');
            $table->index('study_plan_task_id', 'idx_study_quizzes_task_id');
        });

        // ============================================================
        // STUDY QUIZ ANSWERS - Quiz + question lookup
        // ============================================================
        Schema::table('study_quiz_answers', function (Blueprint $table) {
            $table->index('study_quiz_id', 'idx_study_quiz_answers_quiz_id');
            $table->index('question_id', 'idx_study_quiz_answers_question_id');
        });

        // ============================================================
        // STUDY PLAN NOTIFICATIONS - User unread + listing
        // ============================================================
        Schema::table('study_plan_notifications', function (Blueprint $table) {
            $table->index(['user_id', 'is_read'], 'idx_study_plan_notifications_user_read');
            $table->index(['user_id', 'created_at'], 'idx_study_plan_notifications_user_date');
            $table->index('study_plan_id', 'idx_study_plan_notifications_plan_id');
        });

        // ============================================================
        // STUDENT EXAM PREFERENCES - Composite lookup
        // ============================================================
        Schema::table('student_exam_preferences', function (Blueprint $table) {
            $table->index(['student_id', 'category_id'], 'idx_student_exam_preferences_student_category');
        });

        // ============================================================
        // ADS - Active ads by placement + date range
        // ============================================================
        Schema::table('ads', function (Blueprint $table) {
            $table->index('placement', 'idx_ads_placement');
            $table->index(['is_active', 'start_date', 'expiration_date'], 'idx_ads_active_dates');
        });

        // ============================================================
        // STUDENT TESTIMONIALS - Featured listing
        // ============================================================
        Schema::table('student_testimonials', function (Blueprint $table) {
            $table->index(['is_approved', 'is_featured'], 'idx_testimonials_approved_featured');
            $table->index('student_id', 'idx_testimonials_student_id');
        });

        // ============================================================
        // QUESTIONS - Additional composite indexes
        // ============================================================
        Schema::table('questions', function (Blueprint $table) {
            $table->index('course_id', 'idx_questions_course_id');
            $table->index('chapter_id', 'idx_questions_chapter_id');
            $table->index(['approved', 'question_type'], 'idx_questions_approved_type');
        });

        // ============================================================
        // EXAMS - Daily quiz filter
        // ============================================================
        Schema::table('exams', function (Blueprint $table) {
            $table->index('is_daily_quiz', 'idx_exams_is_daily_quiz');
        });

        // ============================================================
        // SUBSCRIPTIONS - End date for expiration cron
        // ============================================================
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->index('end_date', 'idx_subscriptions_end_date');
        });

        // ============================================================
        // PLANS - Active plans listing
        // ============================================================
        Schema::table('plans', function (Blueprint $table) {
            $table->index('is_active', 'idx_plans_is_active');
        });

        // ============================================================
        // ROLE_USER - Role + user lookups
        // ============================================================
        Schema::table('role_user', function (Blueprint $table) {
            $table->index('role_id', 'idx_role_user_role_id');
            $table->index('user_id', 'idx_role_user_user_id');
        });

        // ============================================================
        // SHOWCASED STUDENTS - Active showcase filter
        // ============================================================
        Schema::table('showcased_students', function (Blueprint $table) {
            $table->index('student_id', 'idx_showcased_students_student_id');
            $table->index('status', 'idx_showcased_students_status');
        });

        // ============================================================
        // UNIVERSITIES - Name + type search
        // ============================================================
        Schema::table('universities', function (Blueprint $table) {
            $table->index('name_en', 'idx_universities_name_en');
            $table->index('institution_type', 'idx_universities_institution_type');
        });

        // ============================================================
        // CAMPUSES - City search
        // ============================================================
        Schema::table('campuses', function (Blueprint $table) {
            $table->index('city', 'idx_campuses_city');
        });

        // ============================================================
        // QUESTION FEEDBACK - Question + type lookup
        // ============================================================
        Schema::table('question_feedback', function (Blueprint $table) {
            $table->index('question_id', 'idx_question_feedback_question_id');
            $table->index('feedback_type', 'idx_question_feedback_type');
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex('idx_notifications_user_read');
            $table->dropIndex('idx_notifications_user_date');
            $table->dropIndex('idx_notifications_type');
        });

        Schema::table('user_activity_logs', function (Blueprint $table) {
            $table->dropIndex('idx_user_activity_logs_user_id');
            $table->dropIndex('idx_user_activity_logs_user_date');
            $table->dropIndex('idx_user_activity_logs_type');
            $table->dropIndex('idx_user_activity_logs_session_id');
        });

        Schema::table('leaderboards', function (Blueprint $table) {
            $table->dropIndex('idx_leaderboards_type');
            $table->dropIndex('idx_leaderboards_student_type');
            $table->dropIndex('idx_leaderboards_type_score');
            $table->dropIndex('idx_leaderboards_category_id');
        });

        Schema::table('tutor_messages', function (Blueprint $table) {
            $table->dropIndex('idx_tutor_messages_sender_receiver');
            $table->dropIndex('idx_tutor_messages_is_read');
            $table->dropIndex('idx_tutor_messages_created_at');
        });

        Schema::table('study_materials', function (Blueprint $table) {
            $table->dropIndex('idx_study_materials_topic_id');
            $table->dropIndex('idx_study_materials_sub_topic_id');
            $table->dropIndex('idx_study_materials_is_active');
            $table->dropIndex('idx_study_materials_type');
        });

        Schema::table('user_exams', function (Blueprint $table) {
            $table->dropIndex('idx_user_exams_exam_id');
            $table->dropIndex('idx_user_exams_user_id');
            $table->dropIndex('idx_user_exams_active');
        });

        Schema::table('question_images', function (Blueprint $table) {
            $table->dropIndex('idx_question_images_question_id');
        });

        Schema::table('study_sessions', function (Blueprint $table) {
            $table->dropIndex('idx_study_sessions_task_id');
        });

        Schema::table('study_quizzes', function (Blueprint $table) {
            $table->dropIndex('idx_study_quizzes_student_id');
            $table->dropIndex('idx_study_quizzes_task_id');
        });

        Schema::table('study_quiz_answers', function (Blueprint $table) {
            $table->dropIndex('idx_study_quiz_answers_quiz_id');
            $table->dropIndex('idx_study_quiz_answers_question_id');
        });

        Schema::table('study_plan_notifications', function (Blueprint $table) {
            $table->dropIndex('idx_study_plan_notifications_user_read');
            $table->dropIndex('idx_study_plan_notifications_user_date');
            $table->dropIndex('idx_study_plan_notifications_plan_id');
        });

        Schema::table('student_exam_preferences', function (Blueprint $table) {
            $table->dropIndex('idx_student_exam_preferences_student_category');
        });

        Schema::table('ads', function (Blueprint $table) {
            $table->dropIndex('idx_ads_placement');
            $table->dropIndex('idx_ads_active_dates');
        });

        Schema::table('student_testimonials', function (Blueprint $table) {
            $table->dropIndex('idx_testimonials_approved_featured');
            $table->dropIndex('idx_testimonials_student_id');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->dropIndex('idx_questions_course_id');
            $table->dropIndex('idx_questions_chapter_id');
            $table->dropIndex('idx_questions_approved_type');
        });

        Schema::table('exams', function (Blueprint $table) {
            $table->dropIndex('idx_exams_is_daily_quiz');
        });

        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropIndex('idx_subscriptions_end_date');
        });

        Schema::table('plans', function (Blueprint $table) {
            $table->dropIndex('idx_plans_is_active');
        });

        Schema::table('role_user', function (Blueprint $table) {
            $table->dropIndex('idx_role_user_role_id');
            $table->dropIndex('idx_role_user_user_id');
        });

        Schema::table('showcased_students', function (Blueprint $table) {
            $table->dropIndex('idx_showcased_students_student_id');
            $table->dropIndex('idx_showcased_students_status');
        });

        Schema::table('universities', function (Blueprint $table) {
            $table->dropIndex('idx_universities_name_en');
            $table->dropIndex('idx_universities_institution_type');
        });

        Schema::table('campuses', function (Blueprint $table) {
            $table->dropIndex('idx_campuses_city');
        });

        Schema::table('question_feedback', function (Blueprint $table) {
            $table->dropIndex('idx_question_feedback_question_id');
            $table->dropIndex('idx_question_feedback_type');
        });
    }
};
