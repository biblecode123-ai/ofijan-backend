<?php

namespace App\Exceptions;

use RuntimeException;
use Throwable;

/**
 * Thrown by the curriculum JSON export/import service. The HTTP status to
 * answer with is carried as the exception code; a validation report can be
 * attached so the controller can return every error at once.
 */
class CurriculumImportException extends RuntimeException
{
    /** @var array<string, mixed>|null */
    public ?array $report = null;

    public function __construct(string $message = '', int $status = 422, ?Throwable $previous = null)
    {
        parent::__construct($message, $status, $previous);
    }

    public function status(): int
    {
        $code = (int) $this->getCode();

        return $code >= 400 && $code < 600 ? $code : 422;
    }
}
