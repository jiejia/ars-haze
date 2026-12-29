<?php
/**
 * The title bar above a list: a card with the page title, a count, a sort dropdown (links) and the
 * list / grid toggle (listView in app.js).
 *
 * @var string $title Title.
 * @var string $count Count text, e.g. "12 episodes".
 * @var array<int,array{label:string,url:string,current:bool}> $sorts Sort links.
 * @var bool $views Whether to show the list / grid toggle.
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Icon;

$count ??= '';
$sorts ??= [];
$views ??= true;
$active = array_values(array_filter($sorts, static fn (array $sort): bool => $sort['current']))[0] ?? null;
?>
<?php // Small screens: a title card (centered), and below it, outside the card, the sort (left) and the view toggle (right); from sm up, all in one card (see .haze-title-bar in theme.css). ?>
<div class="haze-title-bar">
  <div class="haze-title-bar-head">
    <h1 class="display min-w-0 truncate px-1 text-center text-lg sm:px-3 sm:text-left sm:text-xl"><?php echo esc_html($title); ?></h1>
    <?php if ($count !== '') : ?>
      <span class="mute px-1 text-sm"><?php echo esc_html($count); ?></span>
    <?php endif; ?>
  </div>
  <div class="haze-title-bar-tools">
  <?php if ($sorts !== []) : ?>
    <div class="dropdown sm:dropdown-end">
      <div tabindex="0" role="button" class="haze-title-bar-tool flex h-10 cursor-pointer items-center gap-2 rounded-full px-4 text-sm font-medium transition-colors hover:bg-base-300 max-sm:shadow-soft sm:h-12" aria-haspopup="menu" aria-label="<?php esc_attr_e('Sort', 'ars-haze'); ?>"><?php echo esc_html($active['label'] ?? $sorts[0]['label']); ?><?php Icon::render('chevron-down', 'size-4'); ?></div>
      <ul tabindex="0" class="dropdown-content menu z-30 mt-2 w-36 rounded-3xl bg-base-100 p-2 shadow-xl">
        <?php foreach ($sorts as $sort) : ?>
          <li><a href="<?php echo esc_url($sort['url']); ?>"<?php echo $sort['current'] ? ' class="menu-active" aria-current="true"' : ''; ?>><?php echo esc_html($sort['label']); ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
  <?php if ($views) : ?>
    <div class="haze-title-bar-tool ml-auto flex rounded-full p-1 max-sm:shadow-soft sm:ml-0" role="group" aria-label="<?php esc_attr_e('View', 'ars-haze'); ?>">
      <button type="button" class="grid size-8 cursor-pointer place-items-center rounded-full sm:size-10" :class="view === 'list' && 'bg-primary text-primary-content'" @click="setView('list')" :aria-pressed="view === 'list'" aria-label="<?php esc_attr_e('List view', 'ars-haze'); ?>"><?php Icon::render('list', 'size-[1.1rem]'); ?></button>
      <button type="button" class="grid size-8 cursor-pointer place-items-center rounded-full sm:size-10" :class="view === 'grid' && 'bg-primary text-primary-content'" @click="setView('grid')" :aria-pressed="view === 'grid'" aria-label="<?php esc_attr_e('Grid view', 'ars-haze'); ?>"><?php Icon::render('layout-grid', 'size-[1.1rem]'); ?></button>
    </div>
  <?php endif; ?>
  </div>
</div>
