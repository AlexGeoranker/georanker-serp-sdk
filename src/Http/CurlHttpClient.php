<?php

declare(strict_types=1);

namespace GeoRanker\Http;

use GeoRanker\Exceptions\AuthException;
use GeoRanker\Exceptions\BadRequestException;
use GeoRanker\Exceptions\CreditException;
use GeoRanker\Exceptions\GeoRankerException;
use GeoRanker\Exceptions\NotFoundException;
use GeoRanker\Exceptions\RateLimitException;
use GeoRanker\Exceptions\ServerException;

/**
 * Thin cURL wrapper used internally by GeoRankerClient.
 *
 * All methods return the decoded JSON response body as an array, or throw
 * a typed GeoRankerException subclass on any non-2xx HTTP status.
 */
final class CurlHttpClient
{
    private const TIMEOUT_SECONDS = 310; // slightly above the API's 300 s sync wait

    /**
     * @param string $caBundle  Absolute path to a CA certificate bundle (PEM format).
     *                          Required on Windows/WAMP where PHP has no default bundle.
     *                          Download from: https://curl.se/ca/cacert.pem
     *                          Example: 'C:\wampserver\cacert.pem'
     */
    public function __construct(private string $caBundle = '') {}

    /**
     * Perform a POST request with a JSON body and return the decoded response.
     *
     * @param  string  $url
     * @param  array   $payload      Data to JSON-encode as the request body.
     * @param  array   $queryParams  Key-value pairs appended as a query string.
     * @return array
     *
     * @throws GeoRankerException
     */
    public function post(string $url, array $payload, array $queryParams = []): array
    {
        if ($queryParams !== []) {
            $url .= '?' . http_build_query($queryParams);
        }

        $json = json_encode($payload, JSON_THROW_ON_ERROR);

        $ch = curl_init();
        if ($ch === false) {
            throw new GeoRankerException('Failed to initialise cURL. Ensure the cURL extension is enabled.', 0);
        }
        curl_setopt_array($ch, $this->baseOptions() + [
            CURLOPT_URL        => $url,
            CURLOPT_POST       => true,
            CURLOPT_POSTFIELDS => $json,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json',
                'Content-Length: ' . strlen($json),
            ],
        ]);

        return $this->execute($ch);
    }

    /**
     * Perform a GET request with query-string parameters and return the decoded response.
     *
     * @param  string  $url
     * @param  array   $queryParams  Key-value pairs appended as a query string.
     * @return array
     *
     * @throws GeoRankerException
     */
    public function get(string $url, array $queryParams = []): array
    {
        if ($queryParams !== []) {
            $url .= '?' . http_build_query($queryParams);
        }

        $ch = curl_init();
        if ($ch === false) {
            throw new GeoRankerException('Failed to initialise cURL. Ensure the cURL extension is enabled.', 0);
        }
        curl_setopt_array($ch, $this->baseOptions() + [
            CURLOPT_URL        => $url,
            CURLOPT_HTTPGET    => true,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
            ],
        ]);

        return $this->execute($ch);
    }

    /**
     * Execute a prepared cURL handle, decode the response, and throw on errors.
     *
     * @param  \CurlHandle  $ch
     * @return array
     *
     * @throws GeoRankerException
     */
    private function execute(\CurlHandle $ch): array
    {
        $body       = curl_exec($ch);
        $statusCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErrno  = curl_errno($ch);
        $curlError  = curl_error($ch);
        curl_close($ch);

        if ($curlErrno !== 0) {
            throw new GeoRankerException('cURL error: ' . $curlError, $curlErrno);
        }

        $decoded = [];
        if (is_string($body) && $body !== '') {
            try {
                $decoded = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
            } catch (\JsonException $e) {
                throw new GeoRankerException('Invalid JSON response from API: ' . $e->getMessage(), $statusCode, $e);
            }
        }

        if ($statusCode >= 200 && $statusCode < 300) {
            return is_array($decoded) ? $decoded : [];
        }

        $message = $this->extractErrorMessage($decoded, $statusCode);
        throw $this->mapStatusToException($statusCode, $message);
    }

    /**
     * Common cURL options applied to every request.
     */
    private function baseOptions(): array
    {
        $options = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => self::TIMEOUT_SECONDS,
        ];

        if ($this->caBundle !== '') {
            $options[CURLOPT_CAINFO]         = $this->caBundle;
            $options[CURLOPT_SSL_VERIFYPEER] = true;
            $options[CURLOPT_SSL_VERIFYHOST] = 2;
        }

        return $options;
    }

    /**
     * Pull a human-readable message out of the decoded error response body.
     */
    private function extractErrorMessage(mixed $decoded, int $statusCode): string
    {
        if (is_array($decoded)) {
            foreach (['message', 'error', 'msg'] as $key) {
                if (isset($decoded[$key]) && is_string($decoded[$key])) {
                    return $decoded[$key];
                }
            }
        }

        return 'HTTP ' . $statusCode;
    }

    /**
     * Map an HTTP status code to the appropriate typed exception.
     */
    private function mapStatusToException(int $statusCode, string $message): GeoRankerException
    {
        return match ($statusCode) {
            400     => new BadRequestException($message),
            402     => new CreditException($message),
            403     => new AuthException($message),
            404     => new NotFoundException($message),
            429     => new RateLimitException($message),
            500, 502, 504 => new ServerException($message, $statusCode),
            default => new GeoRankerException($message, $statusCode),
        };
    }
}
