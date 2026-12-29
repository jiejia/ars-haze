<?php
/**
 * Home: the featured carousel on a blue to pink wash: text on the left, the cover on its own color glow on the
 * right. Episodes get a play button with their duration, posts a read button. 3.7:1 on large screens, as in the prototype.
 *
 * @var array<int,\Jiejia\ArsHaze\Podcast\Episode|\WP_Post|array{image:string,url:string,alt:string}> $items Featured / latest episodes or
 *     posts, or custom banners (an image, its link and alt text).
 * @var bool $featured Whether $items are the featured ones; the badge then says "Featured", else "Latest".
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Podcast\Covers;
use Jiejia\ArsHaze\Libraries\Template;
use Jiejia\ArsHaze\Podcast\Episode;
use Jiejia\ArsHaze\View\Format;

if ($items === []) {
    return;
}

$featured ??= false;
$badge = $featured ? _x('Featured', 'home carousel badge', 'ars-haze') : _x('Latest', 'home carousel badge', 'ars-haze');

// The glow behind each cover. Full class names, so Tailwind finds them.
$glows = ['bg-secondary/40', 'bg-accent/50', 'bg-error/35'];
$count = count($items);
?>
<section class="tile wash relative overflow-hidden lg:aspect-[3.7/1]" x-data="heroCarousel" aria-roledescription="carousel" aria-label="<?php esc_attr_e('Featured', 'ars-haze'); ?>" @mouseenter="pause()" @mouseleave="play()" @focusin="pause()" @focusout="play()">
  <div x-ref="track" class="carousel h-full w-full" @scroll.passive="sync()" @touchstart.passive="pause()" @touchend.passive="play()">
    <?php foreach ($items as $index => $item) :
        if (is_array($item)) : ?>
      <article class="haze-item carousel-item w-full lg:h-full" :inert="active !== <?php echo (int) $index; ?>" aria-roledescription="slide" aria-label="<?php echo esc_attr(sprintf(/* translators: 1: slide number, 2: number of slides. */ __('Slide %1$d of %2$d', 'ars-haze'), $index + 1, $count)); ?>">
        <?php $image = '<img src="' . esc_url($item['image']) . '" alt="' . esc_attr($item['alt']) . '"' . ($index > 0 ? ' loading="lazy"' : '') . ' class="aspect-[2/1] h-full w-full object-cover sm:aspect-[3/1] lg:aspect-auto">'; ?>
        <?php if ($item['url'] !== '') : ?>
          <a href="<?php echo esc_url($item['url']); ?>" class="block h-full w-full"><?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></a>
        <?php else : ?>
          <?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>
        <?php endif; ?>
      </article>
        <?php continue;
        endif;
        $episode = $item instanceof Episode ? $item : null;
        $post = $episode ? $episode->post : $item;
        $url = (string) get_permalink($post);
        $duration = $episode && $episode->duration() > 0 ? Format::duration($episode->duration()) : '';
        $topic = $episode ? $episode->topic() : (get_the_category($post->ID)[0] ?? null);
        $meta = implode(' · ', array_filter([$episode ? $episode->label() : Format::date($post), $topic ? $topic->name : '']));
        $cover = $episode ? $episode->cover('medium_large') : Covers::post($post);
        $heading = $index === 0 ? 'h1' : 'h2';
        ?>
      <article class="haze-item carousel-item w-full lg:h-full" :inert="active !== <?php echo (int) $index; ?>" aria-roledescription="slide" aria-label="<?php echo esc_attr(sprintf(/* translators: 1: slide number, 2: number of slides. */ __('Slide %1$d of %2$d', 'ars-haze'), $index + 1, $count)); ?>">
        <div class="flex w-full items-center justify-between gap-8 px-5 pb-12 pt-6 sm:px-8 lg:h-full lg:py-5">
          <div class="relative z-10 min-w-0 flex-1">
            <p class="glass inline-flex max-w-full items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium shadow-soft">
              <span class="haze-live-dot size-1.5 shrink-0 rounded-full bg-secondary"></span>
              <span class="haze-when-idle shrink-0"><?php echo esc_html($badge); ?></span>
              <span class="haze-when-playing shrink-0"><?php esc_html_e('Now playing', 'ars-haze'); ?></span>
              <?php if ($meta !== '') : ?>
                <span class="mute truncate">· <?php echo esc_html($meta); ?></span>
              <?php endif; ?>
            </p>
            <<?php echo tag_escape($heading); ?> class="display mt-4 line-clamp-2 text-balance text-3xl leading-tight sm:text-4xl lg:text-[2rem] xl:text-4xl"><a href="<?php echo esc_url($url); ?>" class="hover:underline"><?php echo esc_html(get_the_title($post)); ?></a></<?php echo tag_escape($heading); ?>>
            <p class="mute mt-3 line-clamp-2 max-w-md leading-relaxed"><?php echo esc_html(get_the_excerpt($post)); ?></p>
            <div class="mt-6 flex flex-wrap items-center gap-3 lg:mt-5">
              <?php if ($episode && $episode->playable()) : ?>
                <?php
                Template::render('parts/play-button', [
                    'episode' => $episode,
                    // A minimum width, so swapping Play / Pause does not move the button next to it.
                    'class' => 'btn-ink h-12 min-w-36 rounded-full px-6 text-[0.95rem]',
                    'icon' => 'size-[1.1rem]',
                    'label' => implode(' · ', array_filter([__('Play', 'ars-haze'), $duration])),
                ]);
                ?>
                <a href="<?php echo esc_url($url); ?>" class="btn-soft h-12 rounded-full px-6 text-[0.95rem]"><?php esc_html_e('Show notes', 'ars-haze'); ?></a>
              <?php else : ?>
                <a href="<?php echo esc_url($url); ?>" class="btn-ink h-12 rounded-full px-7 text-[0.95rem]"><?php echo esc_html($episode ? __('Show notes', 'ars-haze') : __('Read more', 'ars-haze')); ?></a>
              <?php endif; ?>
            </div>
          </div>
          <a href="<?php echo esc_url($url); ?>" tabindex="-1" aria-hidden="true" class="relative hidden shrink-0 sm:block">
            <span class="absolute inset-4 rounded-[2rem] blur-2xl <?php echo esc_attr($glows[$index % count($glows)]); ?>"></span>
            <?php Template::render('parts/cover', ['url' => $cover, 'alt' => '', 'class' => 'relative size-52 rounded-[1.75rem] object-cover shadow-xl md:size-56 lg:size-52 xl:size-56', 'lazy' => $index > 0]); ?>
          </a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
  <?php if ($count > 1) : ?>
    <div class="absolute inset-x-0 bottom-4 z-10 flex justify-center gap-2" role="group" aria-label="<?php esc_attr_e('Choose a slide', 'ars-haze'); ?>">
      <?php for ($i = 0; $i < $count; $i++) : ?>
        <button type="button" class="h-2 rounded-full transition-all duration-300" :class="active === <?php echo (int) $i; ?> ? 'w-6 bg-base-content' : 'w-2 bg-base-content/25 hover:bg-base-content/50'" :aria-current="active === <?php echo (int) $i; ?>" @click="go(<?php echo (int) $i; ?>)" aria-label="<?php echo esc_attr(sprintf(/* translators: %d: slide number. */ __('Slide %d', 'ars-haze'), $i + 1)); ?>"></button>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
</section>
