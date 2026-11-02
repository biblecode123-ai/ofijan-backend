<?php

namespace App\Services\DocxImport;

use RuntimeException;

/**
 * A single reviewed question cannot be written into the examination.
 *
 * The import loop catches this per question: one bad draft never rolls back the
 * questions that were already imported, and the reason travels back to the
 * teacher with the review report.
 */
class DocxImportException extends RuntimeException
{
    /** @var array<int, string> */
    private array $problems;

    private bool $duplicate;

    /**
     * @param  array<int, string>  $problems
     */
    public function __construct(string $message, array $problems = [], bool $duplicate = false)
    {
        parent::__construct($message);
        $this->problems = $problems;
        $this->duplicate = $duplicate;
    }

    /**
     * @return array<int, string>
     */
    public function problems(): array
    {
        return $this->problems;
    }

    public function isDuplicate(): bool
    {
        return $this->duplicate;
    }
}
