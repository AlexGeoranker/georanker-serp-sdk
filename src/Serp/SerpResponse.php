<?php

declare(strict_types=1);

namespace GeoRanker\Serp;

/**
 * Full response object for a single SERP request.
 *
 * When `ready` is false the `data` field will be null — poll via
 * GeoRankerClient::getSerp() until it is true, or use async callbacks.
 */
final class SerpResponse
{
    /**
     * @param string      $id                Unique SERP identifier.
     * @param string      $keyword           The keyword that was searched.
     * @param string      $searchEngine      Search engine used.
     * @param string      $priority          Request priority level.
     * @param bool        $ready             True when the crawl has completed.
     * @param bool        $queued            True while the request is waiting in queue.
     * @param bool        $isMobile          Whether a mobile browser was used.
     * @param bool        $saveRawData       Whether raw HTML was saved.
     * @param bool        $isFromApi         Whether this was created via the API.
     * @param bool        $faulty            True if the crawl encountered a fault.
     * @param bool        $callbackExecuted  Whether the callback URL was called.
     * @param bool        $isOverLimit       Whether this request exceeded plan limits.
     * @param int         $maxResults        Maximum results requested.
     * @param SerpRegion|null $region        Resolved region object.
     * @param SerpData|null   $data          Result data; null until ready.
     * @param string|null $language          Language code used.
     * @param string|null $callback          Callback URL.
     * @param string|null $customUserAgent   Custom User-Agent that was used.
     * @param array|null  $customUrlParameter URL parameters that were appended.
     * @param string|null $createdAt         ISO 8601 creation timestamp.
     * @param string|null $generatedAt       ISO 8601 completion timestamp.
     * @param bool|null   $callbackFailed    Whether the callback request failed.
     * @param array|null  $regionSearch      Raw regionSearch input (if used).
     */
    public function __construct(
        public string $id,
        public string $keyword,
        public string $searchEngine,
        public string $priority,
        public bool $ready,
        public bool $queued,
        public bool $isMobile,
        public bool $saveRawData,
        public bool $isFromApi,
        public bool $faulty,
        public bool $callbackExecuted,
        public bool $isOverLimit,
        public int $maxResults,
        public ?SerpRegion $region,
        public ?SerpData $data,
        public ?string $language,
        public ?string $callback,
        public ?string $customUserAgent,
        public ?array $customUrlParameter,
        public ?string $createdAt,
        public ?string $generatedAt,
        public ?bool $callbackFailed,
        public ?array $regionSearch,
    ) {}

    /**
     * Build a SerpResponse from a raw decoded API response array.
     */
    public static function fromArray(array $r): self
    {
        return new self(
            id:                 (string) ($r['id']               ?? ''),
            keyword:            (string) ($r['keyword']          ?? ''),
            searchEngine:       (string) ($r['searchEngine']     ?? ''),
            priority:           (string) ($r['priority']         ?? ''),
            ready:              (bool)   ($r['ready']            ?? false),
            queued:             (bool)   ($r['queued']           ?? false),
            isMobile:           (bool)   ($r['isMobile']         ?? false),
            saveRawData:        (bool)   ($r['saveRawData']      ?? false),
            isFromApi:          (bool)   ($r['isFromApi']        ?? false),
            faulty:             (bool)   ($r['faulty']           ?? false),
            callbackExecuted:   (bool)   ($r['callbackExecuted'] ?? false),
            isOverLimit:        (bool)   ($r['isOverLimit']      ?? false),
            maxResults:         (int)    ($r['maxResults']       ?? 0),
            region:             isset($r['region']) && is_array($r['region'])
                                    ? SerpRegion::fromArray($r['region'])
                                    : null,
            data:               isset($r['data']) && is_array($r['data'])
                                    ? SerpData::fromArray($r['data'])
                                    : null,
            language:           isset($r['language'])           ? (string) $r['language']           : null,
            callback:           isset($r['callback'])           ? (string) $r['callback']           : null,
            customUserAgent:    isset($r['customUserAgent'])    ? (string) $r['customUserAgent']    : null,
            customUrlParameter: isset($r['customUrlParameter']) && is_array($r['customUrlParameter'])
                                    ? $r['customUrlParameter']
                                    : null,
            createdAt:          isset($r['createdAt'])          ? (string) $r['createdAt']          : null,
            generatedAt:        isset($r['generatedAt'])        ? (string) $r['generatedAt']        : null,
            callbackFailed:     isset($r['callbackFailed'])     ? (bool)   $r['callbackFailed']     : null,
            regionSearch:       isset($r['regionSearch']) && is_array($r['regionSearch'])
                                    ? $r['regionSearch']
                                    : null,
        );
    }
}
