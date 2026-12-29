<?php
/**
 * Home widget: episodes as square covers with a round play button, four in a row.
 *
 * @var array<int,\Jiejia\ArsHaze\Podcast\Episode> $episodes Episodes.
 * @var string $id Heading ID, unique per widget.
 * @var string $title Heading.
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Template;
use Jiejia\ArsHaze\Podcast\Podcast;
use Jiejia\ArsHaze\View\Format;

if ($episodes === []) {
    return;
}
?>
<section aria-labelledby="<?php echo esc_attr($id); ?>">
  <?php Template::render('front/heading', ['id' => $id, 'title' => $title, 'url' => Podcast::archiveUrl(), 'label' => __('All episodes', 'ars-haze')]); ?>
  <div class="mt-4 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-4">
    <?php foreach ($episodes as $episode) :
        $url = get_permalink($episode->post);
        $topic = $episode->topic();
        $meta = array_filter([$topic ? $topic->name : '', $episode->duration() > 0 ? Format::duration($episode->duration()) : '']);
        ?>
      <article class="haze-item min-w-0">
        <div class="relative">
          <a href="<?php echo esc_url($url); ?>" tabindex="-1" aria-hidden="true" class="block overflow-hidden rounded-3xl shadow-soft transition duration-300 hover:-translate-y-0.5"><?php Template::render('parts/cover', ['url' => $episode->cover(), 'alt' => '', 'class' => 'aspect-square w-full object-cover']); ?></a>
          <span class="absolute bottom-2.5 right-2.5"><?php Template::render('parts/play-button', ['episode' => $episode, 'class' => 'btn-ink size-10 shrink-0 rounded-full ring-4 ring-white/50', 'icon' => 'size-4']); ?></span>
        </div>
        <h3 class="mt-3 line-clamp-2 text-[0.95rem] font-medium leading-snug"><a href="<?php echo esc_url($url); ?>" class="hover:underline"><?php echo esc_html(get_the_title($episode->post)); ?></a></h3>
        <p class="mute mt-0.5 text-xs"><?php echo esc_html(implode(' · ', $meta)); ?></p>
      </article>
    <?php endforeach; ?>
  </div>
</section>
