<?php
/**
 * Not found: a washed card with the artwork, the search form and the way home.
 *
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Icon;
use Jiejia\ArsHaze\Podcast\Podcast;
use Jiejia\ArsHaze\Theme;

get_header();
?>
<section class="tile wash mt-2 overflow-hidden px-6 py-16 text-center sm:py-24">
  <img src="<?php echo esc_url(Theme::URL . 'resources/assets/images/cat-show.svg'); ?>" alt="" width="96" height="96" class="mx-auto size-24">
  <p class="mute mt-4 text-sm font-medium">404</p>
  <h1 class="display mt-1 text-4xl sm:text-5xl"><?php esc_html_e('Page not found', 'ars-haze'); ?></h1>
  <p class="mute mx-auto mt-4 max-w-md leading-relaxed"><?php esc_html_e('This page does not exist or has moved. Try a search, or start from the home page.', 'ars-haze'); ?></p>
  <div class="mx-auto mt-8 max-w-sm text-left"><?php get_search_form(); ?></div>
  <div class="mt-6 flex flex-wrap justify-center gap-3">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn-ink h-12 rounded-full px-6"><?php esc_html_e('Home page', 'ars-haze'); ?><?php Icon::render('arrow-right', 'size-4'); ?></a>
    <?php if (Podcast::isActive()) : ?>
      <a href="<?php echo esc_url(Podcast::archiveUrl()); ?>" class="btn-soft h-12 rounded-full px-6"><?php Icon::render('audio-lines', 'size-4'); ?><?php esc_html_e('All episodes', 'ars-haze'); ?></a>
    <?php endif; ?>
  </div>
</section>
<?php
get_footer();
