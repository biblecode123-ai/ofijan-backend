<?php

namespace App\Services\Question;

use App\Models\Exam;
use App\Models\Question;
use App\Models\User;
use App\Support\ExamLifecycle;

/**
 * Central authorization rules for question-bank content.
 *
 * Admins and encoders may manage the shared bank. Teachers may manage only
 * questions they created, and only while those questions are not shared into
 * an exam owned by someone else. Review/approval is reserved for admins and
 * encoders.
 */
class QuestionAuthorizationService
{
    public function canManage(User $user, Question $question): bool
    {
        if ($user->hasAnyRole(['admin', 'encoder'])) {
            return true;
        }

        if (! $user->hasRole('teacher') || (int) $question->created_by !== (int) $user->id) {
            return false;
        }

        $linkedToAnotherOwner = $question->exams()
            ->where(function ($query) use ($user) {
                $query->whereNull('exams.created_by')
                    ->orWhere('exams.created_by', '!=', $user->id);
            })
            ->exists();

        if ($linkedToAnotherOwner) {
            return false;
        }

        // Never allow a teacher to change content that may already have been
        // served to students in a started or completed exam.
        return ! $question->exams()
            ->whereIn('exams.lifecycle_status', [ExamLifecycle::STARTED, ExamLifecycle::COMPLETED])
            ->exists();
    }

    public function canReview(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'encoder']);
    }

    public function canManageExam(User $user, Exam $exam): bool
    {
        return $user->hasAnyRole(['admin', 'encoder'])
            || ($user->hasRole('teacher') && (int) $exam->created_by === (int) $user->id);
    }

    public function canAttachToExam(User $user, Exam $exam): bool
    {
        return $user->hasAnyRole(['admin', 'encoder'])
            || ($user->hasRole('teacher') && (int) $exam->created_by === (int) $user->id);
    }
}
