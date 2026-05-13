<?php

declare(strict_types=1);

namespace GeoRanker\Serp;

/**
 * The region object returned on a SERP response.
 */
final class SerpRegion
{
    /**
     * @param string      $id             GeoRanker region ID.
     * @param string      $name           Region name.
     * @param string|null $localName      Local language name.
     * @param string|null $formattedName  Human-readable formatted name.
     * @param string|null $canonicalName  Canonical name used in API requests.
     * @param string|null $placeId        Google Place ID.
     * @param string|null $parentId       Parent region ID (0 = top-level).
     * @param string|null $countryCode    ISO-3166-1 alpha-2 country code.
     * @param string|null $type           Region type (e.g. country, city, state).
     * @param int|null    $population     Population count.
     * @param float|null  $latitude       Latitude coordinate.
     * @param float|null  $longitude      Longitude coordinate.
     */
    public function __construct(
        public string $id,
        public string $name,
        public ?string $localName = null,
        public ?string $formattedName = null,
        public ?string $canonicalName = null,
        public ?string $placeId = null,
        public ?string $parentId = null,
        public ?string $countryCode = null,
        public ?string $type = null,
        public ?int $population = null,
        public ?float $latitude = null,
        public ?float $longitude = null,
    ) {}

    public static function fromArray(array $region): self
    {
        return new self(
            id:            (string) ($region['id']            ?? ''),
            name:          (string) ($region['name']          ?? ''),
            localName:     isset($region['localName'])     ? (string) $region['localName']     : null,
            formattedName: isset($region['formattedName']) ? (string) $region['formattedName'] : null,
            canonicalName: isset($region['canonicalName']) ? (string) $region['canonicalName'] : null,
            placeId:       isset($region['placeId'])       ? (string) $region['placeId']       : null,
            parentId:      isset($region['parentId'])      ? (string) $region['parentId']      : null,
            countryCode:   isset($region['countryCode'])   ? (string) $region['countryCode']   : null,
            type:          isset($region['type'])          ? (string) $region['type']          : null,
            population:    isset($region['population'])    ? (int)    $region['population']    : null,
            latitude:      isset($region['latitude'])      ? (float)  $region['latitude']      : null,
            longitude:     isset($region['longitude'])     ? (float)  $region['longitude']     : null,
        );
    }
}
