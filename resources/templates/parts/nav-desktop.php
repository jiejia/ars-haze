<?php
/**
 * The header menu pill: top-level links, the current one black. An item with children opens a rounded card
 * below it, and their children open further cards to the side (parts/nav-flyout).
 *
 * @var array<int,array<string,mixed>> $items Menu tree (Menu::tree()).
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Html;
use Jiejia\ArsHaze\Libraries\Icon;
use Jiejia\ArsHaze\Libraries\Template;

foreach ($items as $item) :
    $parent = $item['children'] !== [];
    $attributes = Html::attributes([
        'href' => esc_url($item['url']),
        'class' => 'inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-5 py-2 text-sm transition ' . ($item['current'] ? 'bg-primary text-primary-content' : 'hover:bg-base-200'),
        'aria-current' => $item['current'] ? 'page' : null,
        'aria-haspopup' => $parent ? 'true' : null,
    ]);
    // Icons show only where a menu item asks for one with an "icon-*" class; the fallback menu's stay in the drawer.
    $icon = $item['icon'] !== '' && has_nav_menu('primary') ? Icon::svg($item['icon'], 'size-4') : '';
    ?>
  <?php if (! $parent) : ?>
    <a<?php echo $attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by Html::attributes(). ?>><?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?><?php echo esc_html($item['label']); ?></a>
  <?php else : ?>
    <div class="group relative">
      <a<?php echo $attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by Html::attributes(). ?>><?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?><?php echo esc_html($item['label']); ?><?php Icon::render('chevron-down', 'size-3.5 opacity-60 transition group-hover:rotate-180'); ?></a>
      <div class="absolute left-0 top-full z-50 hidden pt-3 group-focus-within:block group-hover:block">
        <?php Template::render('parts/nav-flyout', ['items' => $item['children'], 'label' => $item['label'], 'level' => 1]); ?>
      </div>
    </div>
  <?php endif; ?>
<?php endforeach;
