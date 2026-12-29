<?php
/**
 * Home: the subscribe card on the blue to pink wash: the artwork, the release schedule and the feed address with a copy button.
 *
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Podcast\Podcast;
use Jiejia\ArsHaze\Theme;

$feed = Podcast::feedUrl();
$schedule = Podcast::schedule();
/* translators: %s: release schedule, e.g. "Every Thu 21:00". */
$title = $schedule !== '' ? sprintf(__('%s, right on time', 'ars-haze'), $schedule) : (Podcast::isActive() ? __('Subscribe to the feed', 'ars-haze') : __('Subscribe to the blog', 'ars-haze'));
$text = Podcast::isActive()
    ? __('Add the feed to your podcast app and every new episode arrives by itself.', 'ars-haze')
    : __('Add the feed to your reader and every new post arrives by itself.', 'ars-haze');
?>
<section class="tile wash mt-16 overflow-hidden px-6 py-12 text-center sm:px-14">
  <img src="<?php echo esc_url(Theme::URL . 'resources/assets/images/cat-show.svg'); ?>" alt="" width="56" height="56" loading="lazy" class="mx-auto size-14">
  <h2 class="display mt-3 text-balance text-3xl sm:text-4xl"><?php echo esc_html($title); ?></h2>
  <p class="mute mx-auto mt-2 max-w-md text-sm leading-relaxed"><?php echo esc_html($text); ?></p>
  <div class="mx-auto mt-7 flex max-w-lg flex-col gap-3 sm:flex-row" x-data="copyText('<?php echo esc_js($feed); ?>')">
    <label for="feed-url" class="sr-only"><?php esc_html_e('RSS feed', 'ars-haze'); ?></label>
    <input id="feed-url" type="text" readonly value="<?php echo esc_attr($feed); ?>" class="h-12 min-w-0 shrink-0 rounded-full border-0 bg-base-100 px-5 text-sm shadow-soft outline-none focus:ring-2 focus:ring-primary sm:flex-1 sm:shrink" @focus="$el.select()">
    <button type="button" class="btn-ink h-12 shrink-0 rounded-full px-7 text-sm" @click="copy()"><span aria-live="polite" x-text="copied ? '<?php echo esc_js(__('Copied', 'ars-haze')); ?> ✓' : '<?php echo esc_js(__('Copy', 'ars-haze')); ?>'"><?php esc_html_e('Copy', 'ars-haze'); ?></span></button>
  </div>
</section>
