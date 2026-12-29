<?php
/**
 * One card of a header submenu. Entries with children open the next card to the right; the third card lists
 * everything below it in one flat list, so a deep menu does not run off the screen.
 *
 * @var array<int,array<string,mixed>> $items Menu items.
 * @var string $label Name of the parent item.
 * @var int $level 1 for the card below the menu pill, 2 and 3 for the ones beside it.
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Html;
use Jiejia\ArsHaze\Libraries\Icon;
use Jiejia\ArsHaze\Libraries\Template;
use Jiejia\ArsHaze\Navigation\Menu;

$last = $level >= 3;
$items = $last ? Menu::flatten($items) : $items;
// Group names per level: a plain "group" would open every nested card at once. Full names, so Tailwind finds them.
$group = $level === 1 ? 'group/l1' : 'group/l2';
$open = $level === 1 ? 'group-focus-within/l1:block group-hover/l1:block' : 'group-focus-within/l2:block group-hover/l2:block';
?>
<ul class="<?php echo $level === 1 ? 'w-52' : 'w-48'; ?> rounded-3xl bg-base-100 p-2 text-sm shadow-xl ring-1 ring-base-content/10" aria-label="<?php echo esc_attr($label); ?>">
  <?php foreach ($items as $item) :
      $parent = ! $last && $item['children'] !== [];
      $attributes = Html::attributes([
          'href' => esc_url($item['url']),
          'class' => 'flex items-center justify-between gap-3 rounded-2xl px-3 py-2 transition-colors hover:bg-base-200' . ($item['current'] ? ' font-semibold' : ''),
          'aria-current' => $item['current'] ? 'page' : null,
          'aria-haspopup' => $parent ? 'true' : null,
      ]);
      ?>
    <li<?php echo $parent ? ' class="' . esc_attr($group) . ' relative"' : ''; ?>>
      <a<?php echo $attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by Html::attributes(). ?>><?php echo esc_html($item['label']); ?><?php $parent && Icon::render('chevron-right', 'size-4 shrink-0 opacity-50'); ?></a>
      <?php if ($parent) : ?>
        <div class="absolute left-full top-0 hidden pl-2 <?php echo esc_attr($open); ?>">
          <?php Template::render('parts/nav-flyout', ['items' => $item['children'], 'label' => $item['label'], 'level' => $level + 1]); ?>
        </div>
      <?php endif; ?>
    </li>
  <?php endforeach; ?>
</ul>
