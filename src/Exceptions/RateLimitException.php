<?php

declare(strict_types=1);

namespace GeoRanker\Exceptions;

/**
 * HTTP 429 – Too many requests or connections. Slow down and close
 * unused connections before retrying.
 */
class RateLimitException extends GeoRankerException
{
    public function __construct(string $message = 'Too many requests or connections.', ?\Throwable $previous = null)
    {
        parent::__construct($message, 429, $previous);
    }
}
