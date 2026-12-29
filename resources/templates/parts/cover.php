<?php
/**
 * A cover image, or a placeholder: the wash with the show's artwork when there is none.
 *
 * @var string $url Image URL.
 * @var string $alt Alt text.
 * @var string $class Image classes.
 * @var bool $lazy Whether to lazy-load.
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Theme;

$lazy ??= true;
?>
<?php if ($url !== '') : ?>
  <img src="<?php echo esc_url($url); ?>" alt="<?php echo esc_attr($alt); ?>"<?php echo $lazy ? ' loading="lazy"' : ''; ?> decoding="async" class="<?php echo esc_attr($class); ?>">
<?php else : ?>
  <span class="wash <?php echo esc_attr($class); ?> grid place-items-center" role="img" aria-label="<?php echo esc_attr($alt); ?>">
    <img src="<?php echo esc_url(Theme::URL . 'resources/assets/images/cat-show.svg'); ?>" alt="" class="w-1/2 max-w-20">
  </span>
<?php endif; ?>
