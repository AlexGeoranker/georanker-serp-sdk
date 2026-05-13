<?php

declare(strict_types=1);

namespace GeoRanker\Serp;

/**
 * Parameters for a single SERP request (POST /serp/new).
 *
 * Pass an instance to GeoRankerClient::addSerp() or include it in an array
 * for GeoRankerClient::addSerpList().
 */
final class SerpRequest
{
    /**
     * @param string           $keyword                  The exact keyword to search. Not auto-encoded.
     * @param string           $searchEngine             One of: google, googlelocal, googleimages, bing,
     *                                                   yahoo, naver, youtube, sogou, baidu,
     *                                                   google-aimode, universal, chatgpt, perplexity.
     * @param string|null      $region                   Canonical region name or ISO-3166-1 alpha-2 country
     *                                                   code. Omit when using $regionSearch.
     * @param RegionSearch|null $regionSearch             Coordinate-based region targeting. Omit $region
     *                                                   when using this.
     * @param string           $priority                 LOW | NORMAL | REALTIME | INSTANT.
     *                                                   REALTIME doubles cost; INSTANT quintuples it.
     * @param bool|null        $asynchronous             TRUE = fire-and-forget (returns incomplete SERP).
     *                                                   FALSE = wait up to 300 s for full result.
     *                                                   NULL = API default (true for LOW/NORMAL,
     *                                                          false for REALTIME/INSTANT).
     * @param string|null      $callback                 URL called via POST when the SERP is ready.
     * @param string           $callbackFormat           SIMPLE | JSON (default JSON per API).
     * @param int|null         $maxResults               Number of organic results (min 10). Plan limit applies.
     * @param bool             $isMobile                 Use a mobile browser for crawling.
     * @param string           $language                 ISO 639-1 language code (default: en).
     * @param bool             $saveRawData              Persist raw HTML. Recommended with customUserAgent.
     * @param string|null      $customUserAgent          Force a specific User-Agent (≤ 250 chars).
     * @param array|null       $customUrlParameter       Array of {"name":…,"value":…} objects appended to
     *                                                   all request URLs.
     * @param array|null       $customCookieParameter    Array of {"name":…,"value":…} objects merged into
     *                                                   the cookie header.
     * @param bool             $voiceSearchHighFidelity  High-fidelity voice transcription (Google only).
     */
    public function __construct(
        public string $keyword,
        public string $searchEngine = 'google',
        public ?string $region = null,
        public ?RegionSearch $regionSearch = null,
        public string $priority = 'NORMAL',
        public ?bool $asynchronous = null,
        public ?string $callback = null,
        public string $callbackFormat = 'JSON',
        public ?int $maxResults = null,
        public bool $isMobile = false,
        public string $language = 'en',
        public bool $saveRawData = false,
        public ?string $customUserAgent = null,
        public ?array $customUrlParameter = null,
        public ?array $customCookieParameter = null,
        public bool $voiceSearchHighFidelity = false,
    ) {}

    /**
     * Serialize to the array format expected by the GeoRanker API.
     * Null-valued optional fields are omitted entirely.
     */
    public function toArray(): array
    {
        $data = [
            'keyword'               => $this->keyword,
            'searchEngine'          => $this->searchEngine,
            'priority'              => $this->priority,
            'callbackFormat'        => $this->callbackFormat,
            'isMobile'              => $this->isMobile,
            'language'              => $this->language,
            'saveRawData'           => $this->saveRawData,
            'voiceSearchHighFidelity' => $this->voiceSearchHighFidelity,
        ];

        if ($this->region !== null) {
            $data['region'] = $this->region;
        }

        if ($this->regionSearch !== null) {
            $data['regionSearch'] = $this->regionSearch->toArray();
        }

        if ($this->asynchronous !== null) {
            $data['asynchronous'] = $this->asynchronous;
        }

        if ($this->callback !== null) {
            $data['callback'] = $this->callback;
        }

        if ($this->maxResults !== null) {
            $data['maxResults'] = $this->maxResults;
        }

        if ($this->customUserAgent !== null) {
            $data['customUserAgent'] = $this->customUserAgent;
        }

        if ($this->customUrlParameter !== null) {
            $data['customUrlParameter'] = $this->customUrlParameter;
        }

        if ($this->customCookieParameter !== null) {
            $data['customCookieParameter'] = $this->customCookieParameter;
        }

        return $data;
    }
}
