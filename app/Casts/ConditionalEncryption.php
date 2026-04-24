<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

class ConditionalEncryption implements CastsAttributes
{
    /**
     * Cast the given value.
     *
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @param  string  $key
     * @param  mixed  $value
     * @param  array  $attributes
     * @return mixed
     */
    public function get($model, $key, $value, $attributes)
    {
        if ($value === null || $value === '') {
            return $value;
        }

        // We check if it's encrypted by trying to decrypt it
        // This is safer because it handles existing data correctly
        try {
            return Crypt::decryptString($value);
        } catch (DecryptException $e) {
            // If decryption fails, it's probably plain text
            return $value;
        }
    }

    /**
     * Prepare the given value for storage.
     *
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @param  string  $key
     * @param  mixed  $value
     * @param  array  $attributes
     * @return mixed
     */
    public function set($model, $key, $value, $attributes)
    {
        if ($value === null || $value === '') {
            return $value;
        }

        // Check if encryption is required (Only for 'real-exam' category)
        $shouldEncrypt = false;
        
        // Handle Question model
        if ($model instanceof \App\Models\Question && isset($attributes['exam_id'])) {
            $exam = \App\Models\Exam::find($attributes['exam_id']);
            if ($exam && $exam->category && $exam->category->slug === 'real-exam') {
                $shouldEncrypt = true;
            }
        } 
        // Handle QuestionOption model
        elseif ($model instanceof \App\Models\QuestionOption) {
            $question = $model->question()->first(); // Use first() to avoid relationship loading issues during set
            if ($question && $question->exam && $question->exam->category && 
                $question->exam->category->slug === 'real-exam') {
                $shouldEncrypt = true;
            }
        }

        if ($shouldEncrypt) {
            return Crypt::encryptString($value);
        }

        return $value;
    }
}
