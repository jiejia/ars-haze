<?php
/**
 * Wide episode card (home rail): title, show and topic, number / date / duration on the left, a square cover with a round
 * play button on the right.
 *
 * @var \Jiejia\ArsHaze\Podcast\Episode $episode
 * @var string $class Extra classes, e.g. the rail widths.
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Template;
use Jiejia\ArsHaze\Podcast\Podcast;
use Jiejia\ArsHaze\View\Format;

$class ??= '';
$topic = $episode->topic();
$url = get_permalink($episode->post);
$show = Podcast::setting('title') ?: get_bloginfo('name');
$meta = array_filter([$episode->label(), Format::date($episode->post), $episode->duration() > 0 ? Format::duration($episode->duration()) : '']);
?>
<article class="haze-item tile flex gap-4 p-4 <?php echo esc_attr($class); ?>">
  <div class="flex min-w-0 flex-1 flex-col">
    <h3 class="line-clamp-3 text-lg font-medium leading-snug"><a href="<?php echo esc_url($url); ?>" class="hover:underline"><?php echo esc_html(get_the_title($episode->post)); ?></a></h3>
    <p class="mute mt-1.5 truncate text-sm"><?php echo esc_html(implode(' · ', array_filter([$show, $topic ? $topic->name : '']))); ?></p>
    <p class="mute mt-auto flex items-center gap-2 pt-4 text-xs"><span class="truncate"><?php echo esc_html(implode(' · ', $meta)); ?></span><span class="eq !h-3" aria-hidden="true"><i></i><i></i><i></i></span></p>
  </div>
  <div class="relative shrink-0 self-center">
    <a href="<?php echo esc_url($url); ?>" tabindex="-1" aria-hidden="true" class="block"><?php Template::render('parts/cover', ['url' => $episode->cover('medium'), 'alt' => '', 'class' => 'size-28 rounded-2xl object-cover sm:size-32']); ?></a>
    <span class="absolute bottom-2 right-2"><?php Template::render('parts/play-button', ['episode' => $episode, 'class' => 'btn-ink size-9 shrink-0 rounded-full', 'icon' => 'size-4']); ?></span>
  </div>
</article>
