<?php
/**
 * Site footer, loaded by get_footer() through footer.php: closes the swup container (after the JSON of
 * the episodes shown on this page), then one centered card with the artwork, the site name, a sentence, the
 * footer menu as pills, the podcast apps and the copyright, and wp_footer, where the plugin prints its player.
 *
 * The pills are the top level of the footer menu; without one, of the header menu.
 *
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Customizer\Options;
use Jiejia\ArsHaze\Libraries\Html;
use Jiejia\ArsHaze\Libraries\Template;
use Jiejia\ArsHaze\Navigation\Menu;
use Jiejia\ArsHaze\Podcast\EpisodeRegistry;
use Jiejia\ArsHaze\Podcast\Podcast;
use Jiejia\ArsHaze\Theme;

$about = Podcast::setting('description') ?: get_bloginfo('description');
$copyright = Options::get('footer_text') ?: sprintf('© %s %s', wp_date('Y'), get_bloginfo('name'));
$items = Menu::tree(has_nav_menu('footer') ? 'footer' : 'primary');
?>
<?php EpisodeRegistry::print(); ?>
</main>

<footer class="site-footer mx-auto mt-20 max-w-6xl px-4 pb-10 sm:px-6">
  <div class="tile px-6 py-8 text-center sm:px-10">
    <img src="<?php echo esc_url(Theme::URL . 'resources/assets/images/cat-show.svg'); ?>" alt="" width="56" height="56" loading="lazy" class="mx-auto size-14">
    <p class="mt-3 text-lg font-semibold"><a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a></p>
    <?php if ($about !== '') : ?>
      <p class="mute mx-auto mt-1 max-w-xl text-sm leading-relaxed"><?php echo esc_html(wp_trim_words($about, 40)); ?></p>
    <?php endif; ?>
    <?php if ($items !== []) : ?>
      <nav id="haze-footer-nav" data-swup-sync class="mt-5 flex flex-wrap justify-center gap-2" aria-label="<?php esc_attr_e('Footer menu', 'ars-haze'); ?>">
        <?php foreach ($items as $item) : ?>
          <a<?php echo Html::attributes(['href' => esc_url($item['url']), 'class' => 'chip', 'aria-current' => $item['current'] ? 'page' : null]); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by Html::attributes(). ?>><?php echo esc_html($item['label']); ?></a>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>
    <ul class="mute mt-5 flex flex-wrap justify-center gap-x-6 gap-y-2 text-sm" aria-label="<?php echo esc_attr(Podcast::isActive() ? __('Listen', 'ars-haze') : __('Follow', 'ars-haze')); ?>">
      <?php Template::render('parts/listen-links', ['style' => 'list']); ?>
    </ul>
    <p class="mute mt-6 text-xs"><?php echo esc_html($copyright); ?></p>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
