<?php

namespace Jiejia\ArsHaze\Widgets;

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Template;

/**
 * Episodes as a horizontally scrolling rail of cards.
 */
final class RailWidget extends EpisodeWidget
{
    public const ID = 'ars_haze_rail';

    public function __construct()
    {
        parent::__construct(self::ID, __('ARS Haze: Episode Rail', 'ars-haze'), [
            'classname' => 'ars-haze-rail',
            'description' => __('Episode cards in a row that scrolls sideways.', 'ars-haze'),
        ]);
    }

    public static function defaults(): array
    {
        return ['title' => '', 'source' => self::LATEST, 'count' => 6, 'skip' => 0, 'episodes' => [], 'loop' => true];
    }

    protected function latestTitle(): string
    {
        return __('Latest episodes', 'ars-haze');
    }

    protected function render(array $instance): void
    {
        Template::render('front/rail', [
            'episodes' => $this->episodes($instance),
            'id' => $this->headingId(),
            'title' => $this->heading($instance),
            'loop' => (bool) $instance['loop'],
        ]);
    }

    protected function extraSettings(array $new, array $old): array
    {
        return ['loop' => ! empty($new['loop'])];
    }

    public function form($instance): string
    {
        $instance = wp_parse_args($instance, self::defaults());
        $this->commonFields($instance);
        $this->checkboxField('loop', __('Loop: the arrows wrap around at either end', 'ars-haze'), (bool) $instance['loop']);

        return '';
    }
}
