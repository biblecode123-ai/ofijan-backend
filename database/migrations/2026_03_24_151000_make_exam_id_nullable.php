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
        // Make exam_id nullable (column already exists)
        try {
            Schema::table('leaderboards', function (Blueprint $table) {
                $table->foreignId('exam_id')->nullable()->constrained('exams')->cascadeOnDelete()->change();
            });
        } catch (\Exception $e) {
            // Column might already be nullable, continue
        }

        // Add missing columns
        try {
            if (! Schema::hasColumn('leaderboards', 'quiz_id')) {
                Schema::table('leaderboards', function (Blueprint $table) {
                    $table->foreignId('quiz_id')->nullable()->constrained('daily_quizzes')->cascadeOnDelete()->after('exam_id');
                });
            }
        } catch (\Exception $e) {
        }

        try {
            if (! Schema::hasColumn('leaderboards', 'leaderboard_type')) {
                Schema::table('leaderboards', function (Blueprint $table) {
                    $table->string('leaderboard_type')->nullable()->after('quiz_id');
                });
            }
        } catch (\Exception $e) {
        }

        try {
            if (! Schema::hasColumn('leaderboards', 'mode')) {
                Schema::table('leaderboards', function (Blueprint $table) {
                    $table->string('mode')->nullable()->after('leaderboard_type');
                });
            }
        } catch (\Exception $e) {
        }

        try {
            if (! Schema::hasColumn('leaderboards', 'accuracy_rate')) {
                Schema::table('leaderboards', function (Blueprint $table) {
                    $table->decimal('accuracy_rate', 5, 2)->nullable()->after('mode');
                });
            }
        } catch (\Exception $e) {
        }

        try {
            if (! Schema::hasColumn('leaderboards', 'correct_answers')) {
                Schema::table('leaderboards', function (Blueprint $table) {
                    $table->integer('correct_answers')->nullable()->after('accuracy_rate');
                });
            }
        } catch (\Exception $e) {
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('leaderboards', function (Blueprint $table) {
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete()->change();
        });
    }
};
