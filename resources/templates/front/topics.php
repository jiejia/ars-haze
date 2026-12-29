<?php
/**
 * Home widget: topic cards with a dimensional icon, the name and the number of episodes or posts.
 *
 * @var string $id Heading ID, unique per widget.
 * @var string $title Heading.
 * @var array<int,array{term:\WP_Term,count:int,url:string,image:string}> $topics Topics, most used first; image is the
 *      category's own picture (plugin field), else the theme's icon.
 * @var bool $podcast Whether the topics are episode categories (else blog categories).
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Template;
use Jiejia\ArsHaze\View\Topics;

if ($topics === []) {
    return;
}
?>
<section aria-labelledby="<?php echo esc_attr($id); ?>">
  <?php Template::render('front/heading', ['id' => $id, 'title' => $title]); ?>
  <div class="mt-4 grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-4">
    <?php foreach ($topics as $topic) :
        $count = (int) $topic['count'];
        $total = $podcast
            /* translators: %s: number of episodes. */
            ? sprintf(_n('%s episode', '%s episodes', $count, 'ars-haze'), number_format_i18n($count))
            /* translators: %s: number of posts. */
            : sprintf(_n('%s post', '%s posts', $count, 'ars-haze'), number_format_i18n($count));
        ?>
      <a href="<?php echo esc_url($topic['url']); ?>" class="tile group min-w-0 p-5 transition hover:-translate-y-0.5">
        <img src="<?php echo esc_url($topic['image'] ?: Topics::image($topic['term'])); ?>" alt="" loading="lazy" class="size-16 rounded-2xl object-cover transition group-hover:scale-110">
        <span class="mt-6 block truncate font-medium"><?php echo esc_html($topic['term']->name); ?></span>
        <span class="mute block text-sm"><?php echo esc_html($total); ?></span>
      </a>
    <?php endforeach; ?>
  </div>
</section>
