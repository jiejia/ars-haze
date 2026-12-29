<?php
/**
 * Site logo link of the header: the uploaded image (when "Uploaded image" is chosen) or the chosen
 * icon + site title.
 *
 * @package ArsHaze
 */

use Jiejia\ArsHaze\Branding\Logo;
use Jiejia\ArsHaze\Customizer\Options;

defined('ABSPATH') || exit;

if (Logo::usesImage()) {
    the_custom_logo();
    return;
}
?>
<a href="<?php echo esc_url(home_url('/')); ?>" class="flex min-w-0 items-center gap-2.5 justify-self-start" rel="home" title="<?php echo esc_attr(get_bloginfo('name')); ?>">
  <?php echo Logo::icon(Options::logoIcon()); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG shipped with the theme. ?>
  <span class="truncate text-lg font-semibold tracking-tight"><?php bloginfo('name'); ?></span>
</a>
