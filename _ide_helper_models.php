<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * App\Models\MatchingPair
 *
 * @property int $id
 * @property int $question_id
 * @property string $left_item
 * @property string $right_item
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Question $question
 * @method static \Illuminate\Database\Eloquent\Builder|MatchingPair newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MatchingPair newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MatchingPair query()
 * @method static \Illuminate\Database\Eloquent\Builder|MatchingPair whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MatchingPair whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MatchingPair whereLeftItem($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MatchingPair whereQuestionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MatchingPair whereRightItem($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MatchingPair whereUpdatedAt($value)
 */
	class MatchingPair extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Milestone
 *
 * @property int $id
 * @property int $encoder_id
 * @property string $title
 * @property string|null $description
 * @property string $target_type
 * @property int $target_count
 * @property int $current_count
 * @property \Illuminate\Support\Carbon $period_start
 * @property \Illuminate\Support\Carbon $period_end
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $encoder
 * @method static \Illuminate\Database\Eloquent\Builder|Milestone newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Milestone newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Milestone query()
 * @method static \Illuminate\Database\Eloquent\Builder|Milestone whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Milestone whereCurrentCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Milestone whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Milestone whereEncoderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Milestone whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Milestone wherePeriodEnd($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Milestone wherePeriodStart($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Milestone whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Milestone whereTargetCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Milestone whereTargetType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Milestone whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Milestone whereUpdatedAt($value)
 */
	class Milestone extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Notification
 *
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $message
 * @property string $type
 * @property bool $is_read
 * @property array|null $data
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|Notification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification query()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereData($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereIsRead($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification withoutTrashed()
 */
	class Notification extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\OptionStatistic
 *
 * @property int $id
 * @property int $question_id
 * @property int $option_id
 * @property int $selected_count
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\QuestionOption $option
 * @property-read \App\Models\Question $question
 * @method static \Illuminate\Database\Eloquent\Builder|OptionStatistic newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|OptionStatistic newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|OptionStatistic query()
 * @method static \Illuminate\Database\Eloquent\Builder|OptionStatistic whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OptionStatistic whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OptionStatistic whereOptionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OptionStatistic whereQuestionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OptionStatistic whereSelectedCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OptionStatistic whereUpdatedAt($value)
 */
	class OptionStatistic extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\PaymentSetting
 *
 * @property int $id
 * @property string $service_name
 * @property string|null $description
 * @property string $amount
 * @property string $currency
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentSetting active()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentSetting newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentSetting newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentSetting query()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentSetting whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentSetting whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentSetting whereCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentSetting whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentSetting whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentSetting whereServiceName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentSetting whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentSetting whereUpdatedAt($value)
 */
	class PaymentSetting extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Plan
 *
 * @property int $id
 * @property string $name
 * @property string $price
 * @property int $duration_days
 * @property string|null $description
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Subscription> $subscriptions
 * @property-read int|null $subscriptions_count
 * @method static \Illuminate\Database\Eloquent\Builder|Plan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Plan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Plan query()
 * @method static \Illuminate\Database\Eloquent\Builder|Plan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Plan whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Plan whereDurationDays($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Plan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Plan whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Plan whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Plan wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Plan whereUpdatedAt($value)
 */
	class Plan extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Post
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string $content
 * @property string|null $references
 * @property array|null $metadata
 * @property string|null $excerpt
 * @property string|null $featured_image
 * @property int $author_id
 * @property string|null $status
 * @property \Illuminate\Support\Carbon|null $telegram_sent_at
 * @property string|null $seo_title
 * @property string|null $seo_description
 * @property string|null $seo_keywords
 * @property bool $is_featured
 * @property \Illuminate\Support\Carbon|null $published_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $author
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Category> $categories
 * @property-read int|null $categories_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PostComment> $comments
 * @property-read int $comments_count
 * @property-read mixed $category
 * @property-read int|null $likes_count
 * @property-read array $share_urls
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PostLike> $likes
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PostMedia> $media
 * @property-read int|null $media_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Tag> $tags
 * @property-read int|null $tags_count
 * @method static \Database\Factories\PostFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Post featured()
 * @method static \Illuminate\Database\Eloquent\Builder|Post latest()
 * @method static \Illuminate\Database\Eloquent\Builder|Post newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Post newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Post published()
 * @method static \Illuminate\Database\Eloquent\Builder|Post query()
 * @method static \Illuminate\Database\Eloquent\Builder|Post whereAuthorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Post whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Post whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Post whereExcerpt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Post whereFeaturedImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Post whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Post whereIsFeatured($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Post whereMetadata($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Post wherePublishedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Post whereReferences($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Post whereSeoDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Post whereSeoKeywords($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Post whereSeoTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Post whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Post whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Post whereTelegramSentAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Post whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Post whereUpdatedAt($value)
 */
	class Post extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\PostComment
 *
 * @property int $id
 * @property int $post_id
 * @property int $user_id
 * @property string $comment
 * @property int|null $parent_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, PostComment> $allReplies
 * @property-read int|null $all_replies_count
 * @property-read PostComment|null $parent
 * @property-read \App\Models\Post $post
 * @property-read \Illuminate\Database\Eloquent\Collection<int, PostComment> $replies
 * @property-read int|null $replies_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|PostComment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PostComment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PostComment query()
 * @method static \Illuminate\Database\Eloquent\Builder|PostComment whereComment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostComment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostComment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostComment whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostComment wherePostId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostComment whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostComment whereUserId($value)
 */
	class PostComment extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\PostLike
 *
 * @property int $id
 * @property int $post_id
 * @property int $user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Post $post
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|PostLike newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PostLike newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PostLike query()
 * @method static \Illuminate\Database\Eloquent\Builder|PostLike whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostLike whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostLike wherePostId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostLike whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostLike whereUserId($value)
 */
	class PostLike extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\PostMedia
 *
 * @property int $id
 * @property int $post_id
 * @property string $media_type
 * @property string $media_url
 * @property string|null $caption
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Post $post
 * @method static \Illuminate\Database\Eloquent\Builder|PostMedia newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PostMedia newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PostMedia query()
 * @method static \Illuminate\Database\Eloquent\Builder|PostMedia whereCaption($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostMedia whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostMedia whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostMedia whereMediaType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostMedia whereMediaUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostMedia whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostMedia wherePostId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostMedia whereUpdatedAt($value)
 */
	class PostMedia extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Question
 *
 * @property int $id
 * @property mixed $question_text
 * @property string|null $question_image
 * @property string $question_type
 * @property int|null $topic_id
 * @property int $created_by
 * @property bool $approved
 * @property mixed|null $explanation
 * @property mixed|null $answer
 * @property int $points
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\BlankAnswer|null $blankAnswer
 * @property-read \App\Models\User $createdBy
 * @property-read \App\Models\User $creator
 * @property-read \App\Models\EssayAnswer|null $essayAnswer
 * @property-read \App\Models\Exam|null $exam
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\QuestionImage> $images
 * @property-read int|null $images_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MatchingPair> $matchingPairs
 * @property-read int|null $matching_pairs_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\QuestionOption> $options
 * @property-read int|null $options_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\QuestionOption> $questionOptions
 * @property-read int|null $question_options_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentAnswer> $studentAnswers
 * @property-read int|null $student_answers_count
 * @property-read \App\Models\Topic|null $topic
 * @method static \Illuminate\Database\Eloquent\Builder|Question newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Question newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Question query()
 * @method static \Illuminate\Database\Eloquent\Builder|Question whereAnswer($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Question whereApproved($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Question whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Question whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Question whereExplanation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Question whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Question wherePoints($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Question whereQuestionImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Question whereQuestionText($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Question whereQuestionType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Question whereTopicId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Question whereUpdatedAt($value)
 */
	class Question extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\QuestionImage
 *
 * @property int $id
 * @property int $question_id
 * @property string $image_url
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Question $question
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionImage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionImage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionImage query()
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionImage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionImage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionImage whereImageUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionImage whereQuestionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionImage whereUpdatedAt($value)
 */
	class QuestionImage extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\QuestionOption
 *
 * @property int $id
 * @property int $question_id
 * @property string|null $option_label
 * @property mixed $option_text
 * @property bool $is_correct
 * @property-read \App\Models\Question $question
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionOption newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionOption newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionOption query()
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionOption whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionOption whereIsCorrect($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionOption whereOptionLabel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionOption whereOptionText($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionOption whereQuestionId($value)
 */
	class QuestionOption extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\QuestionStatistic
 *
 * @property int $id
 * @property int $exam_id
 * @property int $question_id
 * @property int $total_attempts
 * @property int $correct_answers
 * @property int $wrong_answers
 * @property int $skipped_answers
 * @property int $unique_users_count
 * @property string $difficulty_index
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Exam $exam
 * @property-read string $difficulty_classification
 * @property-read \App\Models\Question $question
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic query()
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic whereCorrectAnswers($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic whereDifficultyIndex($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic whereExamId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic whereQuestionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic whereSkippedAnswers($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic whereTotalAttempts($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic whereUniqueUsersCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic whereWrongAnswers($value)
 */
	class QuestionStatistic extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Scholarship
 *
 * @property int $id
 * @property string $title
 * @property string $description
 * @property string|null $study_field
 * @property int|null $scholarship_type_id
 * @property string $country
 * @property string|null $target_countries
 * @property \Illuminate\Support\Carbon $deadline
 * @property string $application_link
 * @property bool $is_active
 * @property int $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $requirements
 * @property string|null $benefits
 * @property string|null $amount
 * @property string|null $currency
 * @property string|null $status
 * @property \Illuminate\Support\Carbon|null $telegram_sent_at
 * @property string|null $contact_email
 * @property string|null $contact_phone
 * @property string|null $education_level
 * @property bool|null $is_fully_funded
 * @property string|null $image
 * @property-read \App\Models\User $createdBy
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ScholarshipImage> $images
 * @property-read int|null $images_count
 * @property-read \App\Models\ScholarshipType|null $scholarshipType
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TelegramScholarshipNotification> $telegramScholarshipNotifications
 * @property-read int|null $telegram_scholarship_notifications_count
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship query()
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereApplicationLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereBenefits($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereContactEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereContactPhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereDeadline($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereEducationLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereIsFullyFunded($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereRequirements($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereScholarshipTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereStudyField($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereTargetCountries($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereTelegramSentAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereUpdatedAt($value)
 */
	class Scholarship extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\ScholarshipImage
 *
 * @property int $id
 * @property int $scholarship_id
 * @property string $image_url
 * @property string|null $caption
 * @property int $sort_order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Scholarship $scholarship
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipImage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipImage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipImage query()
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipImage whereCaption($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipImage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipImage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipImage whereImageUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipImage whereScholarshipId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipImage whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipImage whereUpdatedAt($value)
 */
	class ScholarshipImage extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\ScholarshipType
 *
 * @property int $id
 * @property string $name
 * @property string|null $type_name
 * @property string|null $description
 * @property string|null $telegram_channel_id
 * @property string|null $telegram_channel_username
 * @property string|null $icon
 * @property string|null $color
 * @property bool $is_active
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Scholarship> $scholarships
 * @property-read int|null $scholarships_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentScholarshipPreference> $studentScholarshipPreferences
 * @property-read int|null $student_scholarship_preferences_count
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType query()
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType whereColor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType whereTelegramChannelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType whereTelegramChannelUsername($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType whereTypeName($value)
 */
	class ScholarshipType extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\ShowcasedStudent
 *
 * @property int $id
 * @property int $student_id
 * @property string $profile_type
 * @property int|null $tutor_profile_id
 * @property \Illuminate\Support\Carbon|null $start_date
 * @property \Illuminate\Support\Carbon|null $end_date
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $profile_type_label
 * @property-read \App\Models\User $student
 * @property-read \App\Models\TutorProfile|null $tutorProfile
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent query()
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent whereProfileType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent whereTutorProfileId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent whereUpdatedAt($value)
 */
	class ShowcasedStudent extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\StudentActivityLog
 *
 * @property int $id
 * @property int $student_id
 * @property string $activity_type
 * @property int|null $reference_id
 * @property string|null $description
 * @property string|null $user_agent
 * @property string|null $ip_address
 * @property string|null $session_id
 * @property int|null $duration_seconds
 * @property array|null $metadata
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $student
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog query()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereActivityType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereDurationSeconds($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereIpAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereMetadata($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereReferenceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereSessionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereUserAgent($value)
 */
	class StudentActivityLog extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\StudentAnswer
 *
 * @property int $id
 * @property int $attempt_id
 * @property int $question_id
 * @property string|null $selected_option
 * @property bool $is_correct
 * @property int|null $points
 * @property \Illuminate\Support\Carbon|null $answered_at
 * @property int|null $selected_option_id
 * @property string|null $answer_text
 * @property-read \App\Models\ExamAttempt $attempt
 * @property-read \App\Models\Question $question
 * @property-read \App\Models\QuestionOption|null $selectedOption
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer query()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer whereAnswerText($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer whereAnsweredAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer whereAttemptId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer whereIsCorrect($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer wherePoints($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer whereQuestionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer whereSelectedOption($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer whereSelectedOptionId($value)
 */
	class StudentAnswer extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\StudentExamPreference
 *
 * @property int $id
 * @property int $student_id
 * @property int $category_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ExamCategory $category
 * @property-read \App\Models\User $student
 * @property-read \App\Models\Topic|null $topic
 * @method static \Illuminate\Database\Eloquent\Builder|StudentExamPreference newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentExamPreference newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentExamPreference query()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentExamPreference whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentExamPreference whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentExamPreference whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentExamPreference whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentExamPreference whereUpdatedAt($value)
 */
	class StudentExamPreference extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\StudentScholarshipPreference
 *
 * @property int $id
 * @property int $student_id
 * @property int $scholarship_type_id
 * @property string|null $preferred_amount_min
 * @property string|null $preferred_amount_max
 * @property string $preferred_currency
 * @property string|null $preferred_deadline_range
 * @property string|null $preferred_location
 * @property string|null $preferred_study_field
 * @property string|null $preferred_education_level
 * @property array|null $notification_preferences
 * @property bool $application_reminder_enabled
 * @property bool $deadline_alert_enabled
 * @property bool $new_scholarship_alert_enabled
 * @property bool $auto_apply_enabled
 * @property array|null $metadata
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ScholarshipType $scholarshipType
 * @property-read \App\Models\User $student
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference query()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference whereApplicationReminderEnabled($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference whereAutoApplyEnabled($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference whereDeadlineAlertEnabled($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference whereMetadata($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference whereNewScholarshipAlertEnabled($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference whereNotificationPreferences($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference wherePreferredAmountMax($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference wherePreferredAmountMin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference wherePreferredCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference wherePreferredDeadlineRange($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference wherePreferredEducationLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference wherePreferredLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference wherePreferredStudyField($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference whereScholarshipTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference whereUpdatedAt($value)
 */
	class StudentScholarshipPreference extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Subscription
 *
 * @property int $id
 * @property int $user_id
 * @property int|null $plan_id
 * @property \Illuminate\Support\Carbon $start_date
 * @property \Illuminate\Support\Carbon $end_date
 * @property string $status
 * @property string $source
 * @property int|null $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\Plan|null $plan
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription query()
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription wherePlanId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereSource($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereUserId($value)
 */
	class Subscription extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\SubscriptionPayment
 *
 * @property int $id
 * @property int $user_id
 * @property int $plan_id
 * @property string $amount
 * @property string|null $screenshot
 * @property string $status
 * @property int|null $admin_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $admin
 * @property-read \App\Models\Plan $plan
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|SubscriptionPayment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SubscriptionPayment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SubscriptionPayment query()
 * @method static \Illuminate\Database\Eloquent\Builder|SubscriptionPayment whereAdminId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubscriptionPayment whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubscriptionPayment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubscriptionPayment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubscriptionPayment wherePlanId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubscriptionPayment whereScreenshot($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubscriptionPayment whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubscriptionPayment whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubscriptionPayment whereUserId($value)
 */
	class SubscriptionPayment extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\SystemSetting
 *
 * @property int $id
 * @property string $setting_key
 * @property string|null $setting_value
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|SystemSetting newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SystemSetting newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SystemSetting query()
 * @method static \Illuminate\Database\Eloquent\Builder|SystemSetting whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SystemSetting whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SystemSetting whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SystemSetting whereSettingKey($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SystemSetting whereSettingValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SystemSetting whereUpdatedAt($value)
 */
	class SystemSetting extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Tag
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read int|null $posts_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Post> $posts
 * @method static \Illuminate\Database\Eloquent\Builder|Tag newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Tag newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Tag query()
 * @method static \Illuminate\Database\Eloquent\Builder|Tag whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tag whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tag whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tag whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tag whereUpdatedAt($value)
 */
	class Tag extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TeacherStudent
 *
 * @property int $id
 * @property int $teacher_id
 * @property int $student_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $student
 * @property-read \App\Models\User $teacher
 * @method static \Illuminate\Database\Eloquent\Builder|TeacherStudent newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TeacherStudent newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TeacherStudent query()
 * @method static \Illuminate\Database\Eloquent\Builder|TeacherStudent whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TeacherStudent whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TeacherStudent whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TeacherStudent whereTeacherId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TeacherStudent whereUpdatedAt($value)
 */
	class TeacherStudent extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TelegramScholarshipNotification
 *
 * @property int $id
 * @property int $scholarship_id
 * @property int|null $scholarship_type_id
 * @property string $notification_type
 * @property string $message_template
 * @property string|null $custom_message
 * @property string $target_audience
 * @property array|null $target_user_ids
 * @property \Illuminate\Support\Carbon|null $scheduled_at
 * @property \Illuminate\Support\Carbon|null $sent_at
 * @property string $priority
 * @property string $status
 * @property int $sent_by
 * @property bool $include_scholarship_details
 * @property bool $include_deadline_info
 * @property bool $include_application_link
 * @property array|null $metadata
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Scholarship $scholarship
 * @property-read \App\Models\ScholarshipType|null $scholarshipType
 * @property-read \App\Models\User $sentBy
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification query()
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification since(\Carbon\Carbon $lastSyncTime)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereCustomMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereIncludeApplicationLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereIncludeDeadlineInfo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereIncludeScholarshipDetails($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereMessageTemplate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereMetadata($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereNotificationType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification wherePriority($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereScheduledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereScholarshipId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereScholarshipTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereSentAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereSentBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereTargetAudience($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereTargetUserIds($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification withoutTrashed()
 */
	class TelegramScholarshipNotification extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Topic
 *
 * @property int $id
 * @property string $topic_name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DailyQuiz> $dailyQuizzes
 * @property-read int|null $daily_quizzes_count
 * @property-read mixed $learning_objective_count
 * @property-read mixed $prerequisite_count
 * @property-read mixed $tag_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Question> $questions
 * @property-read int|null $questions_count
 * @method static \Database\Factories\TopicFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Topic newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Topic newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Topic query()
 * @method static \Illuminate\Database\Eloquent\Builder|Topic whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Topic whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Topic whereTopicName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Topic whereUpdatedAt($value)
 */
	class Topic extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TutorGrade
 *
 * @property int $id
 * @property int $tutor_profile_id
 * @property int $grade_level
 * @property string|null $hourly_rate
 * @property bool $is_negotiable
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $formatted_rate
 * @property-read \App\Models\TutorProfile $tutorProfile
 * @method static \Illuminate\Database\Eloquent\Builder|TutorGrade newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TutorGrade newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TutorGrade query()
 * @method static \Illuminate\Database\Eloquent\Builder|TutorGrade whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorGrade whereGradeLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorGrade whereHourlyRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorGrade whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorGrade whereIsNegotiable($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorGrade whereTutorProfileId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorGrade whereUpdatedAt($value)
 */
	class TutorGrade extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TutorMessage
 *
 * @property int $id
 * @property int $sender_id
 * @property int $receiver_id
 * @property string $message
 * @property bool $is_read
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $receiver
 * @property-read \App\Models\User $sender
 * @method static \Illuminate\Database\Eloquent\Builder|TutorMessage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TutorMessage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TutorMessage query()
 * @method static \Illuminate\Database\Eloquent\Builder|TutorMessage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorMessage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorMessage whereIsRead($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorMessage whereMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorMessage whereReceiverId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorMessage whereSenderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorMessage whereUpdatedAt($value)
 */
	class TutorMessage extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TutorProfile
 *
 * @property int $id
 * @property int $student_id
 * @property string|null $bio
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TutorGrade> $grades
 * @property-read int|null $grades_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TutorMessage> $receivedMessages
 * @property-read int|null $received_messages_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TutorMessage> $sentMessages
 * @property-read int|null $sent_messages_count
 * @property-read \App\Models\ShowcasedStudent|null $showcasedStudent
 * @property-read \App\Models\User $student
 * @method static \Illuminate\Database\Eloquent\Builder|TutorProfile newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TutorProfile newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TutorProfile query()
 * @method static \Illuminate\Database\Eloquent\Builder|TutorProfile whereBio($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorProfile whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorProfile whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorProfile whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorProfile whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorProfile whereUpdatedAt($value)
 */
	class TutorProfile extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\User
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string $role
 * @property bool $is_active
 * @property bool $is_premium
 * @property \Illuminate\Support\Carbon|null $premium_expires_at
 * @property string|null $google_id
 * @property string|null $avatar
 * @property array|null $cv_data
 * @property int $email_verified
 * @property string|null $telegram_username
 * @property string|null $telegram_chat_id
 * @property string|null $telegram_user_id
 * @property string|null $telegram_link_code
 * @property \Illuminate\Support\Carbon|null $telegram_link_expires_at
 * @property string|null $phone_number
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Subscription|null $activeSubscription
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ExamStudent> $examAssignments
 * @property-read int|null $exam_assignments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ExamAttempt> $examAttempts
 * @property-read int|null $exam_attempts_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Exam> $exams
 * @property-read int|null $exams_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\JobPreference> $jobPreferences
 * @property-read int|null $job_preferences_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Notification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PostComment> $postComments
 * @property-read int|null $post_comments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PostLike> $postLikes
 * @property-read int|null $post_likes_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Post> $posts
 * @property-read int|null $posts_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Question> $questions
 * @property-read int|null $questions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TutorMessage> $receivedTutorMessages
 * @property-read int|null $received_tutor_messages_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TutorMessage> $sentTutorMessages
 * @property-read int|null $sent_tutor_messages_count
 * @property-read \App\Models\ShowcasedStudent|null $showcasedStudent
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentActivityLog> $studentActivityLogs
 * @property-read int|null $student_activity_logs_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentExamPreference> $studentExamPreferences
 * @property-read int|null $student_exam_preferences_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentScholarshipPreference> $studentScholarshipPreferences
 * @property-read int|null $student_scholarship_preferences_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TeacherStudent> $studentTeachers
 * @property-read int|null $student_teachers_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SubscriptionPayment> $subscriptionPayments
 * @property-read int|null $subscription_payments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Subscription> $subscriptions
 * @property-read int|null $subscriptions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TeacherStudent> $teacherStudents
 * @property-read int|null $teacher_students_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @property-read \App\Models\TutorProfile|null $tutorProfile
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static \Illuminate\Database\Eloquent\Builder|User whereAvatar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCvData($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmailVerified($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereGoogleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereIsPremium($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePhoneNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePremiumExpiresAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereTelegramChatId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereTelegramLinkCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereTelegramLinkExpiresAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereTelegramUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereTelegramUsername($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedAt($value)
 */
	class User extends \Eloquent {}
}

