<?php

declare(strict_types=1);

namespace GeoRanker\Serp;

/**
 * A single result item within a SERP data set.
 *
 * Used for organic, maps, paa, knowledgegraph, and related result arrays.
 * Fields that are not applicable to a given result type will be null.
 */
final class SerpResult
{
    /**
     * @param string      $id         Unique result identifier.
     * @param string      $type       Result type: organic, maps, paa, knowledgegraph, related.
     * @param int         $position   1-based position on the result page.
     * @param int         $page       Page number this result appeared on.
     * @param string|null $title      Result title (absent on some related results).
     * @param string|null $url        Full URL of the result.
     * @param string|null $urlVisible Display URL shown in the SERP.
     * @param string|null $domain     Domain extracted from the URL.
     * @param string|null $text       Snippet / description text.
     * @param string|null $imageUrl   Thumbnail image URL (knowledgegraph only).
     * @param array|null  $extras     Additional information strings (knowledgegraph only).
     * @param string|null $category   Entity category (knowledgegraph only).
     * @param array|null  $related    Related search terms (knowledgegraph only).
     */
    public function __construct(
        public string $id,
        public string $type,
        public int $position,
        public int $page,
        public ?string $title = null,
        public ?string $url = null,
        public ?string $urlVisible = null,
        public ?string $domain = null,
        public ?string $text = null,
        public ?string $imageUrl = null,
        public ?array $extras = null,
        public ?string $category = null,
        public ?array $related = null,
    ) {}

    public static function fromArray(array $item): self
    {
        return new self(
            id:         (string) ($item['id']         ?? ''),
            type:       (string) ($item['type']       ?? ''),
            position:   (int)    ($item['position']   ?? 0),
            page:       (int)    ($item['page']       ?? 1),
            title:      isset($item['title'])      ? (string) $item['title']      : null,
            url:        isset($item['url'])        ? (string) $item['url']        : null,
            urlVisible: isset($item['urlVisible']) ? (string) $item['urlVisible'] : null,
            domain:     isset($item['domain'])     ? (string) $item['domain']     : null,
            text:       isset($item['text'])       ? (string) $item['text']       : null,
            imageUrl:   isset($item['imageUrl'])   ? (string) $item['imageUrl']   : null,
            extras:     isset($item['extras'])  && is_array($item['extras'])  ? $item['extras']  : null,
            category:   isset($item['category'])   ? (string) $item['category']   : null,
            related:    isset($item['related'])  && is_array($item['related'])  ? $item['related']  : null,
        );
    }

    /**
     * Map an array of raw result arrays into SerpResult objects.
     *
     * @param  array $items
     * @return self[]
     */
    public static function listFromArray(array $items): array
    {
        return array_map([self::class, 'fromArray'], $items);
    }
}
