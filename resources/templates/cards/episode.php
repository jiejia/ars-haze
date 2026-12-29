<?php
/**
 * Episode card (archive grid): square cover with a frosted "▶ 14:12" pill, then the title and topic with a round
 * download button.
 *
 * @var \Jiejia\ArsHaze\Podcast\Episode $episode
 * @var string $heading Heading tag, h2 or h3.
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Icon;
use Jiejia\ArsHaze\Libraries\Template;
use Jiejia\ArsHaze\Podcast\Podcast;
use Jiejia\ArsHaze\View\Format;

$heading ??= 'h3';
$topic = $episode->topic();
$url = get_permalink($episode->post);
$duration = $episode->duration() > 0 ? Format::duration($episode->duration()) : '';
/* translators: %s: episode title. */
$download = sprintf(__('Download %s', 'ars-haze'), wp_strip_all_tags(get_the_title($episode->post)));
?>
<article class="haze-item min-w-0">
  <div class="relative overflow-hidden rounded-[1.75rem]">
    <a href="<?php echo esc_url($url); ?>" tabindex="-1" aria-hidden="true" class="block">
      <?php Template::render('parts/cover', ['url' => $episode->cover(), 'alt' => '', 'class' => 'aspect-square w-full object-cover transition duration-500 hover:scale-105']); ?>
    </a>
    <?php if ($episode->playable() || $duration !== '') : ?>
      <span class="pill absolute bottom-3 left-3<?php echo $episode->playable() ? '' : ' !px-3 !py-1.5'; ?>">
        <?php Template::render('parts/play-button', ['episode' => $episode, 'class' => 'btn-ink size-8 shrink-0 rounded-full', 'icon' => 'size-4']); ?>
        <span class="haze-when-idle"><?php echo esc_html($duration ?: __('Listen', 'ars-haze')); ?></span>
        <span class="haze-when-playing"><?php esc_html_e('Now playing', 'ars-haze'); ?></span>
      </span>
    <?php endif; ?>
  </div>
  <div class="mt-3 flex items-start gap-3">
    <div class="min-w-0 flex-1">
      <<?php echo tag_escape($heading); ?> class="line-clamp-2 font-semibold leading-snug"><a href="<?php echo esc_url($url); ?>" class="hover:underline"><?php echo esc_html(get_the_title($episode->post)); ?></a></<?php echo tag_escape($heading); ?>>
      <p class="mute mt-0.5 truncate text-sm">
        <?php if ($topic) : ?>
          <a href="<?php echo esc_url(Podcast::topicUrl($topic)); ?>" class="hover:text-base-content"><?php echo esc_html($topic->name); ?></a><span class="mx-1 opacity-40">/</span><?php endif; ?><?php echo esc_html(Format::date($episode->post)); ?>
      </p>
    </div>
    <?php if ($episode->audio() !== '') : ?>
      <a href="<?php echo esc_url($episode->audio()); ?>" download data-no-swup class="btn-ink size-10 shrink-0 rounded-full" aria-label="<?php echo esc_attr($download); ?>"><?php Icon::render('arrow-down-to-line', 'size-[1.1rem]'); ?></a>
    <?php endif; ?>
  </div>
</article>
