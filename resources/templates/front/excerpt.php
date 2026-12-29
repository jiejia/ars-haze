<?php
/**
 * Home widget: the first lines of an episode's transcript in large type, like lyrics: the line being spoken is lit, the
 * others are dimmed. Until the episode plays, the first line is lit.
 *
 * @var \Jiejia\ArsHaze\Podcast\Episode $episode
 * @var array<int,array{start:int,end:int,text:string}> $lines Lines with their time in seconds.
 * @var string $title Small label above the lines.
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Template;
?>
<section class="tile px-6 py-10 sm:px-12 sm:py-14" x-data="excerpt(<?php echo (int) $episode->id(); ?>)" aria-label="<?php echo esc_attr($title); ?>">
  <p class="mute text-sm"><?php echo esc_html($title); ?> · <a href="<?php echo esc_url(get_permalink($episode->post)); ?>" class="hover:text-base-content hover:underline"><?php echo esc_html($episode->label() . ' ' . wp_strip_all_tags(get_the_title($episode->post))); ?></a></p>
  <div class="mt-5 space-y-3">
    <?php foreach ($lines as $index => $line) : ?>
      <p class="text-xl font-medium leading-relaxed transition-opacity duration-300 sm:text-2xl <?php echo $index === 0 ? '' : 'opacity-30'; ?>" :class="{ 'opacity-30': ! lit(<?php echo (int) $index; ?>, <?php echo (int) $line['start']; ?>, <?php echo $index === array_key_last($lines) ? 'Infinity' : (int) $line['end']; ?>) }"><?php echo esc_html($line['text']); ?></p>
    <?php endforeach; ?>
  </div>
  <?php if ($episode->playable()) : ?>
    <div class="mt-8"><?php Template::render('parts/play-button', ['episode' => $episode, 'class' => 'btn-ink h-12 rounded-full px-6 text-sm', 'icon' => 'size-4', 'label' => true]); ?></div>
  <?php endif; ?>
</section>
