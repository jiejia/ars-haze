<?php

namespace Jiejia\ArsHaze\Widgets;

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Template;
use Jiejia\ArsHaze\Podcast\Podcast;

/**
 * The hosts or the guests from the plugin's Host & Guest Settings, one card per person.
 */
final class PeopleWidget extends Widget
{
    public const ID = 'ars_haze_people';
    public const HOSTS = 'hosts';
    public const GUESTS = 'guests';

    public function __construct()
    {
        parent::__construct(self::ID, __('ARS Haze: Hosts or Guests', 'ars-haze'), [
            'classname' => 'ars-haze-people',
            'description' => __('A card per host or guest, with avatar, name and a line about them.', 'ars-haze'),
        ]);
    }

    public static function defaults(): array
    {
        return ['title' => '', 'group' => self::HOSTS];
    }

    protected function available(): bool
    {
        return Podcast::isActive();
    }

    protected function render(array $instance): void
    {
        Template::render('front/people', [
            'id' => $this->headingId(),
            'title' => trim((string) $instance['title']) ?: self::defaultTitle((string) $instance['group']),
            'users' => $instance['group'] === self::GUESTS ? Podcast::guests() : Podcast::hosts(),
        ]);
    }

    public function update($new, $old): array
    {
        return [
            'title' => sanitize_text_field((string) ($new['title'] ?? '')),
            'group' => ($new['group'] ?? '') === self::GUESTS ? self::GUESTS : self::HOSTS,
        ];
    }

    public function form($instance): string
    {
        $instance = wp_parse_args($instance, self::defaults());

        $this->textField('title', __('Title', 'ars-haze'), (string) $instance['title'], self::defaultTitle((string) $instance['group']));
        $this->selectField('group', __('Show', 'ars-haze'), (string) $instance['group'], [
            self::HOSTS => __('Hosts', 'ars-haze'),
            self::GUESTS => __('Guests', 'ars-haze'),
        ]);

        return '';
    }

    private static function defaultTitle(string $group): string
    {
        return $group === self::GUESTS ? __('Guests', 'ars-haze') : __('Hosts', 'ars-haze');
    }
}
