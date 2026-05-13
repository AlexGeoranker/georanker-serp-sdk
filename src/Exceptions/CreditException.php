<?php

declare(strict_types=1);

namespace GeoRanker\Exceptions;

/**
 * HTTP 402 – Credit limit exceeded or insufficient credits. The user
 * exceeded their available hourly/daily requests or has no credits left.
 */
class CreditException extends GeoRankerException
{
    public function __construct(string $message = 'Credit limit exceeded or insufficient credits.', ?\Throwable $previous = null)
    {
        parent::__construct($message, 402, $previous);
    }
}
