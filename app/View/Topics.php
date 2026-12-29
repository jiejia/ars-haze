<?php

namespace Jiejia\ArsHaze\View;

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Podcast\Podcast;
use Jiejia\ArsHaze\Theme;

/**
 * The look of a topic: a dimensional icon for the topic cards and lists, a gradient tile with a line icon for
 * blog categories. Episode categories, tags and blog categories get them by rank, most used first, so a topic
 * keeps its look on every page.
 */
final class Topics
{
    /**
     * Tile colors in the order the design hands them out. Written out in full so Tailwind finds every class.
     */
    private const TILES = [
        'bg-gradient-to-br from-accent to-info text-white',
        'bg-gradient-to-br from-secondary to-warning text-white',
        'bg-neutral text-neutral-content',
        'bg-warning text-warning-content',
        'bg-gradient-to-br from-info to-success text-white',
        'bg-success text-success-content',
    ];

    /**
     * Generic audio icons for the tiles (Lucide has no per-topic icons for user content).
     */
    private const ICONS = ['mic', 'palette', 'code-xml', 'building-2', 'headphones', 'music-2', 'orbit', 'book-audio'];

    /**
     * Dimensional icons of the topic cards, resources/assets/images/cat-*.svg.
     */
    private const IMAGES = ['cat-design.svg', 'cat-tech.svg', 'cat-city.svg', 'cat-talk.svg'];

    /**
     * The tile icon of a tag or category.
     *
     * @param \WP_Term $term Term.
     * @return string
     */
    public static function icon(\WP_Term $term): string
    {
        return self::ICONS[self::rank($term) % count(self::ICONS)];
    }

    /**
     * The URL of the dimensional icon of a tag or category.
     *
     * @param \WP_Term $term Term.
     * @return string
     */
    public static function image(\WP_Term $term): string
    {
        return Theme::URL . 'resources/assets/images/' . self::IMAGES[self::rank($term) % count(self::IMAGES)];
    }

    /**
     * Tile classes of a tag or category, e.g. "bg-warning text-warning-content".
     *
     * @param \WP_Term $term Term.
     * @return string
     */
    public static function tile(\WP_Term $term): string
    {
        return self::TILES[self::rank($term) % count(self::TILES)];
    }

    /**
     * Place of a term among its siblings, most used first.
     *
     * @param \WP_Term $term Term.
     * @return int
     */
    private static function rank(\WP_Term $term): int
    {
        static $ranks = [];

        if (! isset($ranks[$term->taxonomy])) {
            $terms = $term->taxonomy === 'post_tag' && Podcast::isActive()
                ? array_map(static fn (array $tag): \WP_Term => $tag['term'], Podcast::tags())
                : get_terms(['taxonomy' => $term->taxonomy, 'orderby' => 'count', 'order' => 'DESC', 'hide_empty' => false]);
            $ranks[$term->taxonomy] = is_array($terms) ? array_flip(array_map(static fn (\WP_Term $item): int => $item->term_id, $terms)) : [];
        }

        return $ranks[$term->taxonomy][$term->term_id] ?? $term->term_id;
    }
}
