<?php
/**
 * Home: recent blog posts as cards (sites without episodes).
 *
 * @var array<int,\WP_Post> $posts Posts.
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Blog\Blog;
use Jiejia\ArsHaze\Libraries\Template;

if ($posts === []) {
    return;
}
?>
<section class="mt-12" aria-labelledby="blog-title">
  <?php Template::render('front/heading', ['id' => 'blog-title', 'title' => __('Recent posts', 'ars-haze'), 'url' => Blog::url(), 'label' => __('All posts', 'ars-haze')]); ?>
  <div class="mt-4 grid grid-cols-1 gap-x-5 gap-y-8 sm:grid-cols-2 lg:grid-cols-3">
    <?php foreach ($posts as $post) : ?>
      <?php Template::render('cards/post', ['post' => $post]); ?>
    <?php endforeach; ?>
  </div>
</section>
