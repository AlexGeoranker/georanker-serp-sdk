<?php

declare(strict_types=1);

namespace GeoRanker\Exceptions;

/**
 * HTTP 500 / 502 / 504 – Internal server error on the GeoRanker side.
 * Retry later and contact support if it persists.
 */
class ServerException extends GeoRankerException
{
    public function __construct(string $message = 'Internal server error.', int $statusCode = 500, ?\Throwable $previous = null)
    {
        parent::__construct($message, $statusCode, $previous);
    }
}
