<?php

namespace Jiejia\ArsHaze\Widgets;

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Template;

/**
 * Episodes as square covers in a grid.
 */
final class GridWidget extends EpisodeWidget
{
    public const ID = 'ars_haze_grid';

    public function __construct()
    {
        parent::__construct(self::ID, __('ARS Haze: Episode Grid', 'ars-haze'), [
            'classname' => 'ars-haze-grid',
            'description' => __('Square covers with a play button, four in a row.', 'ars-haze'),
        ]);
    }

    public static function defaults(): array
    {
        return ['title' => '', 'source' => self::LATEST, 'count' => 4, 'skip' => 6, 'episodes' => []];
    }

    protected function latestTitle(): string
    {
        return __('Past episodes', 'ars-haze');
    }

    protected function render(array $instance): void
    {
        Template::render('front/grid', [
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
