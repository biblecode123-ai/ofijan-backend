<?php

namespace App\Services\QuizEngine\Exceptions;

use RuntimeException;

/**
 * Domain-level error with a machine readable code.
 *
 * Codes:
 *  QUIZ_NOT_FOUND, QUIZ_NOT_PUBLISHED, QUIZ_EXPIRED, QUIZ_ACCESS_DENIED, QUIZ_HAS_NO_QUESTIONS, QUIZ_NOT_PUBLISHABLE
 *  ATTEMPT_NOT_FOUND, ATTEMPT_ACCESS_DENIED, ATTEMPT_ALREADY_SUBMITTED, ATTEMPT_EXPIRED, ATTEMPT_ALREADY_EXISTS
 *  QUESTION_NOT_IN_ATTEMPT, INVALID_OPTION
 */
class QuizEngineException extends \RuntimeException
{
    /**
     * Note: the property is named $errorCode (not $code) because PHP's base
     * Exception class already declares a typed `int $code` property which a
     * child class may not redeclare as a different type (fatal error).
     */
    public function __construct(public string $errorCode, public int $httpStatus = 400)
    {
        parent::__construct($errorCode);
    }
}
