<?php

namespace App\Policies;

use App\Models\ExamAttempt;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * ExamAttempt Policy - Authorization rules for Exam Attempt resources
 *
 * SECURITY: This policy ensures users can only access their own exam attempts
 * unless they have admin privileges.
 */
class ExamAttemptPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     * Admins can view all attempts, students can view their own.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'encoder', 'student', 'teacher']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ExamAttempt $attempt): bool
    {
        // Users can view their own attempts
        if ($attempt->student_id === $user->id) {
            return true;
        }

        // Admins, encoders, and teachers can view any attempt
        return in_array($user->role, ['admin', 'encoder', 'teacher']);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role === 'student';
    }

    /**
     * Determine whether the user can update the model.
     * Only admins can update exam attempts.
     */
    public function update(User $user, ExamAttempt $attempt): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can delete the model.
     * Only admins can delete exam attempts.
     */
    public function delete(User $user, ExamAttempt $attempt): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can submit an exam.
     */
    public function submit(User $user, ExamAttempt $attempt): bool
    {
        // Users can only submit their own attempts
        return $attempt->student_id === $user->id;
    }

    /**
     * Determine whether the user can abandon an exam attempt.
     */
    public function abandon(User $user, ExamAttempt $attempt): bool
    {
        // Users can only abandon their own attempts
        return $attempt->student_id === $user->id;
    }

    /**
     * Determine whether the user can view the result.
     */
    public function viewResult(User $user, ExamAttempt $attempt): bool
    {
        // Users can view their own results
        if ($attempt->student_id === $user->id) {
            return true;
        }

        // Admins and teachers can view any result
        return in_array($user->role, ['admin', 'teacher']);
    }
}
