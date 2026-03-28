<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 1. Change columns to TEXT to hold encrypted payloads
        Schema::table('questions', function (Blueprint $table) {
            $table->text('question_text')->change();
            $table->text('answer')->nullable()->change();
            $table->text('explanation')->nullable()->change();
        });

        Schema::table('question_options', function (Blueprint $table) {
            $table->text('option_text')->change();
        });

        // 2. Encrypt existing data manually via DB facade to avoid Eloquent cast conflicts (Double encryption)
        DB::table('questions')->orderBy('id')->chunk(500, function ($questions) {
            foreach ($questions as $q) {
                // Check if already encrypted. Simple heuristic: if it decrypts, it's encrypted. 
                // However, we just assume it's plaintext if we are running this the first time.
                // Assuming Laravel default encryption base64 payload starts with eyJ...
                if (!str_starts_with($q->question_text, 'eyJ')) {
                    DB::table('questions')->where('id', $q->id)->update([
                        'question_text' => Crypt::encryptString($q->question_text),
                        'answer' => $q->answer ? Crypt::encryptString($q->answer) : null,
                        'explanation' => $q->explanation ? Crypt::encryptString($q->explanation) : null,
                    ]);
                }
            }
        });

        DB::table('question_options')->orderBy('id')->chunk(500, function ($options) {
            foreach ($options as $o) {
                if (!str_starts_with($o->option_text, 'eyJ')) {
                    DB::table('question_options')->where('id', $o->id)->update([
                        'option_text' => Crypt::encryptString($o->option_text),
                    ]);
                }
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
        // Decrypt data back
        DB::table('questions')->orderBy('id')->chunk(500, function ($questions) {
            foreach ($questions as $q) {
                if (str_starts_with($q->question_text, 'eyJ')) {
                    try {
                        DB::table('questions')->where('id', $q->id)->update([
                            'question_text' => Crypt::decryptString($q->question_text),
                            'answer' => $q->answer ? Crypt::decryptString($q->answer) : null,
                            'explanation' => $q->explanation ? Crypt::decryptString($q->explanation) : null,
                        ]);
                    } catch (DecryptException $e) { }
                }
            }
        });

        DB::table('question_options')->orderBy('id')->chunk(500, function ($options) {
            foreach ($options as $o) {
                if (str_starts_with($o->option_text, 'eyJ')) {
                    try {
                        DB::table('question_options')->where('id', $o->id)->update([
                            'option_text' => Crypt::decryptString($o->option_text),
                        ]);
                    } catch (DecryptException $e) { }
                }
            }
        });
    }
};
