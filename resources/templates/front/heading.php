<?php
/**
 * A home section heading, with an optional "See all" link on the right.
 *
 * @var string $title Heading.
 * @var string $id Heading ID, for aria-labelledby.
 * @var string $url Where "See all" goes, or ''.
 * @var string $label Accessible name of the link, e.g. "All episodes".
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Icon;

$url ??= '';
$label ??= '';
?>
<div class="flex items-end justify-between gap-4">
  <h2 id="<?php echo esc_attr($id); ?>" class="text-xl font-semibold"><?php echo esc_html($title); ?></h2>
  <?php if ($url !== '') : ?>
    <a href="<?php echo esc_url($url); ?>" class="mute inline-flex shrink-0 items-center gap-0.5 text-sm hover:text-base-content"<?php echo $label !== '' ? ' aria-label="' . esc_attr($label) . '"' : ''; ?>><?php esc_html_e('See all', 'ars-haze'); ?><?php Icon::render('chevron-right', 'size-3.5'); ?></a>
  <?php endif; ?>
</div>
