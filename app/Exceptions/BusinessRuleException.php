<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Contracts\Debug\ShouldntReport;

/**
 * Thrown by services when a business rule is broken. Rendered as 422 on the API.
 */
class BusinessRuleException extends Exception implements ShouldntReport
{
    /**
     * @param  array<string, mixed>|null  $data
     */
    public function __construct(string $message, public readonly ?array $data = null)
    {
        parent::__construct($message);
    }
}
