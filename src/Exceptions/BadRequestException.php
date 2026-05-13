<?php

declare(strict_types=1);

namespace GeoRanker\Exceptions;

/**
 * HTTP 400 – Bad input parameter. The request is wrong in some way
 * (wrong region, wrong search engine, etc.). Retrying the same request
 * will not fix it.
 */
class BadRequestException extends GeoRankerException
{
    public function __construct(string $message = 'Bad input parameter.', ?\Throwable $previous = null)
    {
        parent::__construct($message, 400, $previous);
    }
}
