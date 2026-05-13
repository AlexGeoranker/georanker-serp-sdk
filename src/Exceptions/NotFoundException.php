<?php

declare(strict_types=1);

namespace GeoRanker\Exceptions;

/**
 * HTTP 404 – Object not found. The ID may have been mistyped or the
 * SERP/keyword is too old.
 */
class NotFoundException extends GeoRankerException
{
    public function __construct(string $message = 'Object not found.', ?\Throwable $previous = null)
    {
        parent::__construct($message, 404, $previous);
    }
}
