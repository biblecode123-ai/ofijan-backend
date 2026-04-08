<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\DailyQuiz
 *
 * @property int $id
 * @property int $category_id
 * @property int|null $topic_id
 * @property \Illuminate\Support\Carbon $quiz_date
 * @property int $number_of_questions
 * @property int|null $total_time
 * @property string|null $source_type
 * @property int|null $source_id
 * @property bool $is_published
 * @property bool $send_telegram
 * @property \Illuminate\Support\Carbon|null $telegram_sent_at
 * @property int $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\ExamCategory $category
 * @property-read \App\Models\User $creator
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DailyQuizAnswer> $dailyQuizAnswers
 * @property-read int|null $daily_quiz_answers_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DailyQuizQuestion> $dailyQuizQuestions
 * @property-read int|null $daily_quiz_questions_count
 * @property-read \App\Models\Topic|null $topic
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuiz newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuiz newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuiz query()
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuiz whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuiz whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuiz whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuiz whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuiz whereIsPublished($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuiz whereNumberOfQuestions($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuiz whereQuizDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuiz whereSendTelegram($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuiz whereSourceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuiz whereSourceType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuiz whereTelegramSentAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuiz whereTopicId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuiz whereTotalTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuiz whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class DailyQuiz extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'topic_id',
        'quiz_date',
        'number_of_questions',
        'total_time',
        'source_type',
        'source_id',
        'is_published',
        'send_telegram',
        'telegram_sent_at',
        'created_by',
    ];

    protected $casts = [
        'quiz_date' => 'date',
        'number_of_questions' => 'integer',
        'total_time' => 'integer',
        'is_published' => 'boolean',
        'send_telegram' => 'boolean',
        'telegram_sent_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(ExamCategory::class, 'category_id');
    }

    public function topic()
    {
        return $this->belongsTo(Topic::class, 'topic_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function dailyQuizQuestions()
    {
        return $this->hasMany(DailyQuizQuestion::class, 'daily_quiz_id');
    }

    public function dailyQuizAnswers()
    {
        return $this->hasMany(DailyQuizAnswer::class, 'daily_quiz_id');
    }
}
