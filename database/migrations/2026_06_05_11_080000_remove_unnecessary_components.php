<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Remove related_questions column from questions table
        Schema::table('questions', function (Blueprint $table) {
            if (Schema::hasColumn('questions', 'related_questions')) {
                $table->dropColumn('related_questions');
            }
        });

        // Remove daily_quizzes table if it exists
        if (Schema::hasTable('daily_quizzes')) {
            // First drop foreign keys that reference daily_quizzes
            if (Schema::hasTable('daily_quiz_questions')) {
                Schema::table('daily_quiz_questions', function (Blueprint $table) {
                    if (Schema::hasColumn('daily_quiz_questions', 'daily_quiz_id')) {
                        $table->dropForeign(['daily_quiz_id']);
                    }
                });
            }
            
            if (Schema::hasTable('daily_quiz_answers')) {
                Schema::table('daily_quiz_answers', function (Blueprint $table) {
                    if (Schema::hasColumn('daily_quiz_answers', 'daily_quiz_id')) {
                        $table->dropForeign(['daily_quiz_id']);
                    }
                });
            }
            
            // Disable foreign key checks temporarily to drop the table
            \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            Schema::dropIfExists('daily_quizzes');
            \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        // Remove daily_quiz_questions table if it exists
        if (Schema::hasTable('daily_quiz_questions')) {
            Schema::dropIfExists('daily_quiz_questions');
        }

        // Remove daily_quiz_answers table if it exists
        if (Schema::hasTable('daily_quiz_answers')) {
            Schema::dropIfExists('daily_quiz_answers');
        }

        // Remove topic_id from exam_categories if it exists (shouldn't be there)
        Schema::table('exam_categories', function (Blueprint $table) {
            if (Schema::hasColumn('exam_categories', 'topic_id')) {
                $table->dropForeign(['topic_id']);
                $table->dropColumn('topic_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Add back related_questions column
        Schema::table('questions', function (Blueprint $table) {
            $table->json('related_questions')->nullable();
        });

        // Recreate daily_quizzes table (if needed)
        Schema::create('daily_quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('exam_categories')->onDelete('cascade');
            $table->foreignId('topic_id')->nullable()->constrained('topics')->onDelete('set null');
            $table->date('quiz_date')->notNull();
            $table->integer('number_of_questions')->default(0);
            $table->integer('total_time')->nullable();
            $table->enum('source_type', ['manual', 'topic', 'exam'])->default('manual');
            $table->bigInteger('source_id')->nullable();
            $table->boolean('is_published')->default(false);
            $table->boolean('send_telegram')->default(false);
            $table->timestamp('telegram_sent_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }
};
