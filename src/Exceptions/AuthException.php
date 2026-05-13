<?php

declare(strict_types=1);

namespace GeoRanker\Exceptions;

/**
 * HTTP 403 – Bad API key. The key may have been mistyped or the account
 * does not have access to the API. Retrying will not solve the issue.
 */
class AuthException extends GeoRankerException
{
    public function __construct(string $message = 'Bad API key.', ?\Throwable $previous = null)
    {
        parent::__construct($message, 403, $previous);
    }
}
