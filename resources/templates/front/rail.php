<?php
/**
 * Home widget: episodes as a horizontally scrolling rail of wide cards (title on the left, square cover with a play button on
 * the right), with ‹ › buttons from sm up. With $loop, the buttons wrap around at either end; without it they stop there.
 *
 * @var array<int,\Jiejia\ArsHaze\Podcast\Episode> $episodes Episodes.
 * @var string $id Heading ID, unique per widget.
 * @var string $title Heading.
 * @var bool $loop Whether the buttons wrap around.
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Icon;
use Jiejia\ArsHaze\Libraries\Template;

if ($episodes === []) {
    return;
}

$loop ??= true;
?>
<section x-data="rail(<?php echo $loop ? 'true' : 'false'; ?>)" aria-labelledby="<?php echo esc_attr($id); ?>">
  <div class="flex min-h-9 items-center justify-between gap-4">
    <h2 id="<?php echo esc_attr($id); ?>" class="text-xl font-semibold"><?php echo esc_html($title); ?></h2>
    <div x-show="overflows" x-cloak class="hidden shrink-0 gap-2 sm:flex">
      <button type="button" class="btn-soft size-9 rounded-full" @click="by(-1)" :disabled="!loop && atStart" aria-label="<?php esc_attr_e('Scroll left', 'ars-haze'); ?>"><?php Icon::render('chevron-left', 'size-4'); ?></button>
      <button type="button" class="btn-soft size-9 rounded-full" @click="by(1)" :disabled="!loop && atEnd" aria-label="<?php esc_attr_e('Scroll right', 'ars-haze'); ?>"><?php Icon::render('chevron-right', 'size-4'); ?></button>
    </div>
  </div>
  <?php // The rail's bottom padding is room for the card shadows, not extra space before the next section. ?>
  <div x-ref="rail" class="rail -mb-6 mt-1" @scroll.passive="update()">
    <?php foreach ($episodes as $episode) : ?>
      <?php Template::render('cards/episode-wide', ['episode' => $episode, 'class' => 'w-[86%] shrink-0 sm:w-[27rem]']); ?>
    <?php endforeach; ?>
  </div>
</section>
