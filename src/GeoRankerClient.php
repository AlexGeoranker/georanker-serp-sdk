<?php

declare(strict_types=1);

namespace GeoRanker;

use GeoRanker\Http\CurlHttpClient;
use GeoRanker\Serp\SerpRequest;
use GeoRanker\Serp\SerpResponse;

/**
 * GeoRanker SERP API client.
 *
 * Usage:
 *
 *   $client = new GeoRankerClient('your-api-key');
 *
 *   // Create a single SERP request
 *   $response = $client->addSerp(new SerpRequest('pizza delivery', region: 'London,England,United Kingdom'));
 *
 *   // Poll until ready
 *   do {
 *       $serp = $client->getSerp($response->id);
 *   } while (!$serp->ready);
 *
 *   var_dump($serp->data);
 */
final class GeoRankerClient
{
    private const BASE_URL = 'https://api.highvolume.georanker.com';

    private CurlHttpClient $http;

    /**
     * @param string              $apiKey     Your GeoRanker account API key.
     * @param string              $caBundle   Path to a CA certificate bundle (PEM).
     *                                        Required on Windows/WAMP. Download cacert.pem
     *                                        from https://curl.se/ca/cacert.pem and pass
     *                                        its path here. Example: 'C:\wampserver\cacert.pem'
     * @param CurlHttpClient|null $httpClient Optional pre-built HTTP client (useful for testing).
     */
    public function __construct(
        private string $apiKey,
        string $caBundle = '',
        ?CurlHttpClient $httpClient = null,
    ) {
        $this->http = $httpClient ?? new CurlHttpClient($caBundle);
    }

    // -------------------------------------------------------------------------
    // SERP – Create
    // -------------------------------------------------------------------------

    /**
     * Create a single asynchronous (or synchronous) SERP request.
     *
     * POST /serp/new
     *
     * @param  SerpRequest  $request
     * @return SerpResponse  When `ready` is false, call getSerp($response->id)
     *                       to poll for the completed result.
     *
     * @throws \GeoRanker\Exceptions\GeoRankerException
     */
    public function addSerp(SerpRequest $request): SerpResponse
    {
        $data = $this->http->post(self::BASE_URL . '/serp/new', $request->toArray(), ['apikey' => $this->apiKey]);

        return SerpResponse::fromArray($data);
    }

    /**
     * Create up to 1 000 SERP requests in a single call.
     *
     * POST /serp/new/list
     *
     * @param  SerpRequest[]  $requests  Array of SerpRequest objects (1 – 1 000 items).
     * @return SerpResponse[]            Incomplete objects will have `ready = false`.
     *
     * @throws \GeoRanker\Exceptions\GeoRankerException
     */
    public function addSerpList(array $requests): array
    {
        $items = array_map(
            static fn(SerpRequest $r): array => $r->toArray(),
            $requests
        );

        $data = $this->http->post(self::BASE_URL . '/serp/new/list', $items, ['apikey' => $this->apiKey]);

        return $this->mapResponseList($data);
    }

    // -------------------------------------------------------------------------
    // SERP – Retrieve
    // -------------------------------------------------------------------------

    /**
     * Fetch the current state of a SERP by its ID.
     *
     * GET /serp/{id}
     *
     * @param  string  $id  The SERP ID returned by addSerp() or addSerpList().
     * @return SerpResponse
     *
     * @throws \GeoRanker\Exceptions\GeoRankerException
     */
    public function getSerp(string $id): SerpResponse
    {
        $data = $this->http->get(
            self::BASE_URL . '/serp/' . rawurlencode($id),
            ['apikey' => $this->apiKey]
        );

        return SerpResponse::fromArray($data);
    }

    /**
     * Fetch a list of SERPs by their IDs in a single round-trip.
     *
     * POST /serp/list
     *
     * @param  string[]  $ids  Array of SERP IDs.
     * @return SerpResponse[]  SERPs that do not exist or are duplicated are ignored by the API.
     *
     * @throws \GeoRanker\Exceptions\GeoRankerException
     */
    public function getSerpList(array $ids): array
    {
        $data = $this->http->post(self::BASE_URL . '/serp/list', array_values($ids), ['apikey' => $this->apiKey]);

        return $this->mapResponseList($data);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    /**
     * Convert a raw list response (array of arrays) into SerpResponse objects.
     *
     * @param  array  $data  Decoded API response – expected to be a list or a
     *                       wrapper with a list under a known key.
     * @return SerpResponse[]
     */
    private function mapResponseList(array $data): array
    {
        // The API may return a plain list or a wrapper object; normalise both.
        $isList = $data === [] || array_keys($data) === range(0, count($data) - 1);
        $items = match (true) {
            $isList                                           => $data,
            isset($data['serps']) && is_array($data['serps']) => $data['serps'],
            isset($data['data'])  && is_array($data['data'])  => $data['data'],
            default                                           => [],
        };

        return array_map(
            static fn(array $item): SerpResponse => SerpResponse::fromArray($item),
            $items
        );
    }
}
