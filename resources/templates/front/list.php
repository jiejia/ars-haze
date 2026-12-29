<?php
/**
 * Home widget: episodes as rows in one card (cover, title, topic and date, duration, favorite and play).
 *
 * @var array<int,\Jiejia\ArsHaze\Podcast\Episode> $episodes Episodes.
 * @var string $id Heading ID, unique per widget.
 * @var string $title Heading.
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Template;
use Jiejia\ArsHaze\Podcast\Podcast;

if ($episodes === []) {
    return;
}
?>
<section aria-labelledby="<?php echo esc_attr($id); ?>">
  <?php Template::render('front/heading', ['id' => $id, 'title' => $title, 'url' => Podcast::archiveUrl(), 'label' => __('All episodes', 'ars-haze')]); ?>
  <ol class="tile mt-4 p-2 sm:p-3">
    <?php foreach ($episodes as $episode) : ?>
      <?php Template::render('cards/episode-row', ['episode' => $episode, 'aside' => true]); ?>
    <?php endforeach; ?>
  </ol>
</section>
