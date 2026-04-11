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
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade');
            $table->text('cv_data')->nullable();
            $table->json('job_preferences')->nullable();
            $table->string('phone_number', 20)->nullable();
            $table->string('telegram_link_code', 255)->nullable();
            $table->timestamps();
        });

        // Move data from users table to user_profiles
        \DB::table('user_profiles')->insertUsing(
            \DB::table('users')->select([
                'id as user_id',
                'cv_data',
                'job_preferences',
                'phone_number',
                'telegram_link_code',
                'created_at',
                'updated_at'
            ])->get(),
            ['user_id', 'cv_data', 'job_preferences', 'phone_number', 'telegram_link_code', 'created_at', 'updated_at']
        );

        // Remove columns from users table
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['cv_data', 'job_preferences', 'phone_number', 'telegram_link_code']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Add columns back to users table
        Schema::table('users', function (Blueprint $table) {
            $table->text('cv_data')->nullable();
            $table->json('job_preferences')->nullable();
            $table->string('phone_number', 20)->nullable();
            $table->string('telegram_link_code', 255)->nullable();
        });

        // Move data back to users table
        \DB::table('users')
            ->join('user_profiles', 'users.id', '=', 'user_profiles.user_id')
            ->update([
                'users.cv_data' => \DB::raw('user_profiles.cv_data'),
                'users.job_preferences' => \DB::raw('user_profiles.job_preferences'),
                'users.phone_number' => \DB::raw('user_profiles.phone_number'),
                'users.telegram_link_code' => \DB::raw('user_profiles.telegram_link_code')
            ]);

        Schema::dropIfExists('user_profiles');
    }
};
