<?php

namespace Jiejia\ArsHaze\Widgets;

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Template;
use Jiejia\ArsHaze\Podcast\Episode;
use Jiejia\ArsHaze\Podcast\Podcast;

/**
 * The first lines of the newest transcript, shown like lyrics that light up while the episode plays.
 */
final class ExcerptWidget extends Widget
{
    public const ID = 'ars_haze_excerpt';

    /**
     * How many of the newest episodes are searched for a transcript.
     */
    private const SEARCH = 5;

    private const MAX_LINES = 10;

    public function __construct()
    {
        parent::__construct(self::ID, __('ARS Haze: Transcript Excerpt', 'ars-haze'), [
            'classname' => 'ars-haze-excerpt',
            'description' => __('The first lines of the newest episode that has a transcript; the current line lights up during playback.', 'ars-haze'),
        ]);
    }

    public static function defaults(): array
    {
        return ['title' => '', 'lines' => 4];
    }

    protected function available(): bool
    {
        return Podcast::isActive();
    }

    protected function render(array $instance): void
    {
        foreach (Podcast::recent(self::SEARCH) as $episode) {
            $lines = self::lines($episode, max(1, min(self::MAX_LINES, (int) $instance['lines'])));

            if ($lines !== []) {
                Template::render('front/excerpt', [
                    'episode' => $episode,
                    'lines' => $lines,
                    'title' => trim((string) $instance['title']) ?: __('From this episode', 'ars-haze'),
                ]);

                return;
            }
        }
    }

    /**
     * The first transcript lines with the time each one ends, i.e. the next one starts.
     *
     * @param Episode $episode Episode.
     * @param int $count Number of lines.
     * @return array<int,array{start:int,end:int,text:string}>
     */
    private static function lines(Episode $episode, int $count): array
    {
        $cues = $episode->transcript()['cues'];
        $lines = [];

        foreach (array_slice($cues, 0, $count) as $index => $cue) {
            // Without times (plain text) the lines after the first one never light up.
            $start = $index === 0 ? 0 : (int) ($cue['start'] ?? PHP_INT_MAX);
            $lines[] = [
                'start' => $start,
                'end' => max($start, (int) ($cues[$index + 1]['start'] ?? PHP_INT_MAX)),
                'text' => wp_html_excerpt($cue['text'], 90, '…'),
            ];
        }

        return $lines;
    }

    public function update($new, $old): array
    {
        return [
            'title' => sanitize_text_field((string) ($new['title'] ?? '')),
            'lines' => max(1, min(self::MAX_LINES, absint($new['lines'] ?? 4))),
        ];
    }

    public function form($instance): string
    {
        $instance = wp_parse_args($instance, self::defaults());

        $this->textField('title', __('Title', 'ars-haze'), (string) $instance['title'], __('From this episode', 'ars-haze'));
        $this->numberField('lines', __('Number of lines', 'ars-haze'), (int) $instance['lines'], 1, self::MAX_LINES);

        return '';
    }
}
