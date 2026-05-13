<?php

declare(strict_types=1);

namespace GeoRanker\Serp;

/**
 * Alternative region targeting using coordinates instead of a canonical region name.
 *
 * Do NOT set the `region` field on SerpRequest when using this.
 */
final class RegionSearch
{
    /**
     * @param float       $latitude     Latitude of the target location.
     * @param float       $longitude    Longitude of the target location.
     * @param int|null    $maxDistance  Maximum distance in meters (optional).
     * @param list<string> $types       Allowed target types. Accepted values:
     *                                  autonomous community, canton, city,
     *                                  congressional district, country, county,
     *                                  department, governorate, municipality,
     *                                  prefecture, province, region, state,
     *                                  territory, tv region, union territory.
     */
    public function __construct(
        public float $latitude,
        public float $longitude,
        public ?int $maxDistance = null,
        public array $types = [],
    ) {}

    public function toArray(): array
    {
        $data = [
            'latitude'  => $this->latitude,
            'longitude' => $this->longitude,
        ];

        if ($this->maxDistance !== null) {
            $data['maxDistance'] = $this->maxDistance;
        }

        if ($this->types !== []) {
            $data['types'] = $this->types;
        }

        return $data;
    }
}
