<?php

namespace Jiejia\ArsHaze\Widgets;

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Template;

/**
 * Episodes as one row each, in a single card.
 */
final class ListWidget extends EpisodeWidget
{
    public const ID = 'ars_haze_list';

    public function __construct()
    {
        parent::__construct(self::ID, __('ARS Haze: Episode List', 'ars-haze'), [
            'classname' => 'ars-haze-list',
            'description' => __('Episodes one per row, with cover, title and a play button.', 'ars-haze'),
        ]);
    }

    public static function defaults(): array
    {
        return ['title' => '', 'source' => self::LATEST, 'count' => 5, 'skip' => 1, 'episodes' => []];
    }

    protected function latestTitle(): string
    {
        return __('Recently updated', 'ars-haze');
    }

    protected function render(array $instance): void
    {
        Template::render('front/list', [
            'episodes' => $this->episodes($instance),
            'id' => $this->headingId(),
            'title' => $this->heading($instance),
        ]);
    }

    public function form($instance): string
    {
        $this->commonFields(wp_parse_args($instance, self::defaults()));

        return '';
    }
}
