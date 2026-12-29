<?php

namespace Jiejia\ArsHaze\Widgets;

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Template;
use Jiejia\ArsHaze\Podcast\Podcast;

/**
 * Topic cards with dimensional icons: the episode categories while the site has episodes, else the blog categories.
 */
final class TopicsWidget extends Widget
{
    public const ID = 'ars_haze_topics';

    private const MAX_COUNT = 12;

    public function __construct()
    {
        parent::__construct(self::ID, __('ARS Haze: Topics', 'ars-haze'), [
            'classname' => 'ars-haze-topics',
            'description' => __('Cards of the most used episode categories, or blog categories on a site without episodes.', 'ars-haze'),
        ]);
    }

    public static function defaults(): array
    {
        return ['title' => '', 'count' => 4];
    }

    protected function render(array $instance): void
    {
        $count = max(1, min(self::MAX_COUNT, (int) $instance['count']));
        $podcast = Podcast::latest() !== null;

        Template::render('front/topics', [
            'id' => $this->headingId(),
            'title' => trim((string) $instance['title']) ?: __('Topics', 'ars-haze'),
            'podcast' => $podcast,
            'topics' => $podcast ? self::episodeTopics($count) : self::blogTopics($count),
        ]);
    }

    /**
     * @param int $count Number of topics.
     * @return array<int,array{term:\WP_Term,count:int,url:string,image:string}>
     */
    private static function episodeTopics(int $count): array
    {
        return array_map(static fn (array $category): array => $category + [
            'url' => Podcast::categoryUrl($category['term']),
            'image' => Podcast::categoryImage($category['term']),
        ], array_slice(Podcast::categories(), 0, $count));
    }

    /**
     * @param int $count Number of topics.
     * @return array<int,array{term:\WP_Term,count:int,url:string,image:string}>
     */
    private static function blogTopics(int $count): array
    {
        return array_map(static fn (\WP_Term $term): array => [
            'term' => $term,
            'count' => (int) $term->count,
            'url' => (string) get_category_link($term),
            'image' => '',
        ], get_categories(['orderby' => 'count', 'order' => 'DESC', 'hide_empty' => true, 'number' => $count]));
    }

    public function update($new, $old): array
    {
        return [
            'title' => sanitize_text_field((string) ($new['title'] ?? '')),
            'count' => max(1, min(self::MAX_COUNT, absint($new['count'] ?? 4))),
        ];
    }

    public function form($instance): string
    {
        $instance = wp_parse_args($instance, self::defaults());

        $this->textField('title', __('Title', 'ars-haze'), (string) $instance['title'], __('Topics', 'ars-haze'));
        $this->numberField('count', __('Number of topics', 'ars-haze'), (int) $instance['count'], 1, self::MAX_COUNT);

        return '';
    }
}
