<?php

declare(strict_types=1);

namespace GeoRanker\Serp;

/**
 * The `data` payload of a completed SERP response.
 *
 * Each result set is typed as an array of SerpResult objects.
 * The `universal` field is intentionally omitted.
 * The `ai` field is returned as a raw array as its schema may evolve.
 */
final class SerpData
{
    /**
     * @param int          $totalResults   Total number of results reported by the search engine.
     * @param SerpResult[] $organic        Standard organic (blue link) results.
     * @param SerpResult[] $maps           Local map pack results.
     * @param SerpResult[] $paa            "People Also Ask" results.
     * @param SerpResult[] $knowledgeGraph Knowledge graph / entity card results.
     * @param SerpResult[] $related        Related searches.
     * @param array|null   $ai             AI-generated results (schema may vary by search engine).
     */
    public function __construct(
        public int $totalResults,
        public array $organic,
        public array $maps,
        public array $paa,
        public array $knowledgeGraph,
        public array $related,
        public ?array $ai,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            totalResults:   (int) ($data['totalResults'] ?? 0),
            organic:        SerpResult::listFromArray($data['organic']        ?? []),
            maps:           SerpResult::listFromArray($data['maps']           ?? []),
            paa:            SerpResult::listFromArray($data['paa']            ?? []),
            knowledgeGraph: SerpResult::listFromArray($data['knowledgegraph'] ?? []),
            related:        SerpResult::listFromArray($data['related']        ?? []),
            ai:             isset($data['ai']) && is_array($data['ai']) ? $data['ai'] : null,
        );
    }
}
