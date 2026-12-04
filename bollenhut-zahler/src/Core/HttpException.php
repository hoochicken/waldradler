<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

/** Thrown anywhere to end the request with the given status and message. */
final class HttpException extends RuntimeException
{
    public function __construct(public readonly int $status, string $message)
    {
        parent::__construct($message);
    }
}
