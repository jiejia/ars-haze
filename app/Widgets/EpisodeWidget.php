<?php

namespace Jiejia\ArsHaze\Widgets;

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Podcast\Episode;
use Jiejia\ArsHaze\Podcast\Podcast;

/**
 * Base of the episode widgets: a title, the latest, the most played or hand-picked episodes, how many and how many to skip.
 */
abstract class EpisodeWidget extends Widget
{
    public const LATEST = 'latest';

    public const POPULAR = 'popular';

    public const SPECIFIC = 'specific';

    /**
     * Most episodes a widget shows.
     */
    protected const MAX_COUNT = 24;

    /**
     * How many episodes the picker of a "specific episodes" widget lists, newest first.
     */
    private const PICKER_LIMIT = 200;

    protected function available(): bool
    {
        return Podcast::isActive();
    }

    /**
     * The episodes the settings ask for.
     *
     * @param array<string,mixed> $instance Settings.
     * @return array<int,Episode>
     */
    protected function episodes(array $instance): array
    {
        $count = max(1, min(self::MAX_COUNT, (int) $instance['count']));
        $skip = max(0, min(self::MAX_COUNT, (int) $instance['skip']));

        return match ($instance['source']) {
            self::POPULAR => Podcast::popular($count, $skip),
            self::SPECIFIC => array_slice(Podcast::byIds((array) $instance['episodes']), 0, self::MAX_COUNT),
            default => Podcast::recent($count, $skip),
        };
    }

    /**
     * The heading of the latest episodes, which differs per widget, so several of them read well on one page.
     *
     * @return string
     */
    abstract protected function latestTitle(): string;

    /**
     * The heading for the settings: the custom title, else one that names the source.
     *
     * @param array<string,mixed> $instance Settings.
     * @return string
     */
    protected function heading(array $instance): string
    {
        return trim((string) $instance['title']) ?: $this->defaultTitle((string) $instance['source']);
    }

    /**
     * The heading without a custom title.
     *
     * @param string $source LATEST, POPULAR or SPECIFIC.
     * @return string
     */
    private function defaultTitle(string $source): string
    {
        return match ($source) {
            self::POPULAR => __('Popular episodes', 'ars-haze'),
            self::SPECIFIC => __('Picked episodes', 'ars-haze'),
            default => $this->latestTitle(),
        };
    }

    /**
     * Sanitize the settings the episode widgets share.
     *
     * @param array<string,mixed> $new New settings.
     * @param array<string,mixed> $old Previous settings.
     * @return array<string,mixed>
     */
    public function update($new, $old): array
    {
        $defaults = static::defaults();
        $source = (string) ($new['source'] ?? $defaults['source']);

        return [
            'title' => sanitize_text_field((string) ($new['title'] ?? '')),
            'source' => in_array($source, [self::LATEST, self::POPULAR, self::SPECIFIC], true) ? $source : $defaults['source'],
            'count' => max(1, min(self::MAX_COUNT, absint($new['count'] ?? $defaults['count']))),
            'skip' => max(0, min(self::MAX_COUNT, absint($new['skip'] ?? $defaults['skip']))),
            'episodes' => array_values(array_unique(array_filter(array_map('absint', (array) ($new['episodes'] ?? []))))),
        ] + $this->extraSettings($new, $old);
    }

    /**
     * Sanitize the settings only one widget has.
     *
     * @param array<string,mixed> $new New settings.
     * @param array<string,mixed> $old Previous settings.
     * @return array<string,mixed>
     */
    protected function extraSettings(array $new, array $old): array
    {
        return [];
    }

    /**
     * Print the form fields the episode widgets share.
     *
     * @param array<string,mixed> $instance Settings.
     * @return void
     */
    protected function commonFields(array $instance): void
    {
        $this->textField('title', __('Title', 'ars-haze'), (string) $instance['title'], $this->defaultTitle((string) $instance['source']));
        $this->selectField('source', __('Episodes', 'ars-haze'), (string) $instance['source'], [
            self::LATEST => __('Latest episodes', 'ars-haze'),
            self::POPULAR => __('Most played episodes', 'ars-haze'),
            self::SPECIFIC => __('Specific episodes', 'ars-haze'),
        ]);
        $this->numberField('count', __('Number of episodes', 'ars-haze'), (int) $instance['count'], 1, self::MAX_COUNT);
        $this->numberField('skip', __('Skip this many episodes first', 'ars-haze'), (int) $instance['skip'], 0, self::MAX_COUNT);

        $picked = array_map('intval', (array) $instance['episodes']);
        $posts = get_posts(['post_type' => Podcast::POST_TYPE, 'post_status' => 'publish', 'numberposts' => self::PICKER_LIMIT, 'no_found_rows' => true]);
        ?>
        <details<?php echo $instance['source'] === self::SPECIFIC ? ' open' : ''; ?>>
          <summary><?php esc_html_e('Pick the specific episodes', 'ars-haze'); ?></summary>
          <p class="description"><?php esc_html_e('Used when "Episodes" is set to "Specific episodes". They show in the order the list below has, and the numbers above are ignored.', 'ars-haze'); ?></p>
          <div style="max-height:11rem;overflow:auto;border:1px solid #c3c4c7;padding:.4rem .6rem;background:#fff">
            <?php foreach ($posts as $post) : ?>
              <label style="display:block;margin:.2rem 0">
                <input type="checkbox" name="<?php echo esc_attr($this->get_field_name('episodes')); ?>[]" value="<?php echo (int) $post->ID; ?>"<?php checked(in_array($post->ID, $picked, true)); ?>>
                <?php echo esc_html(get_the_title($post) ?: __('(no title)', 'ars-haze')); ?>
              </label>
            <?php endforeach; ?>
          </div>
        </details>
        <?php
    }
}
