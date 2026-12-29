<?php
/**
 * Site header, loaded by get_header() through header.php: <head>, the clear sticky top bar (logo, frosted
 * menu pill with fly-out submenus, search, sun / moon button, subscribe) with the search dialog, and the
 * opening of the swup container. Everything outside <main id="swup"> stays across swup page swaps; the
 * menus are refreshed from the new page ([data-swup-sync]).
 *
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Icon;
use Jiejia\ArsHaze\Libraries\Template;
use Jiejia\ArsHaze\Navigation\Menu;
use Jiejia\ArsHaze\Podcast\Podcast;

$menu = Menu::tree('primary');
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class('min-h-screen font-sans text-base-content'); ?>>
<?php wp_body_open(); ?>
<div class="swup-progress" aria-hidden="true"></div>
<a href="#swup" data-no-swup class="btn btn-sm sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[70]"><?php esc_html_e('Skip to content', 'ars-haze'); ?></a>

<header x-data="siteSearch" @open-search.window="open()" class="topbar sticky top-0 z-40">
  <div class="mx-auto grid min-h-[4.5rem] max-w-6xl grid-cols-[minmax(0,1fr)_auto] items-center gap-3 px-4 py-2 sm:px-6 lg:grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)]">
    <?php Template::render('parts/brand'); ?>

    <?php // A long menu wraps onto a second row instead of pushing the buttons off screen. ?>
    <nav id="haze-nav" data-swup-sync class="glass hidden max-w-[44rem] flex-wrap items-center justify-center gap-1 rounded-[1.75rem] p-1 shadow-soft lg:flex" aria-label="<?php esc_attr_e('Main menu', 'ars-haze'); ?>">
      <?php Template::render('parts/nav-desktop', ['items' => $menu]); ?>
    </nav>

    <div class="flex shrink-0 items-center justify-end gap-2">
      <?php // The "/" key also opens search (app.js). ?>
      <button type="button" class="btn-soft size-10 rounded-full" @click="open()" aria-label="<?php esc_attr_e('Search', 'ars-haze'); ?>" title="<?php esc_attr_e('Search ( / )', 'ars-haze'); ?>" aria-keyshortcuts="/"><?php Icon::render('search', 'size-[1.15rem]'); ?></button>
      <?php // Cycles light -> dark -> follow system; the icon shows the current mode. ?>
      <button type="button" class="btn-soft size-10 rounded-full" @click="$store.ui.toggleTheme()" :aria-label="{ light: '<?php echo esc_js(__('Day mode', 'ars-haze')); ?>', dark: '<?php echo esc_js(__('Night mode', 'ars-haze')); ?>', system: '<?php echo esc_js(__('Follow system', 'ars-haze')); ?>' }[$store.ui.mode]" aria-label="<?php esc_attr_e('Switch color scheme', 'ars-haze'); ?>">
        <span x-show="$store.ui.mode === 'light'" x-cloak><?php Icon::render('sun', 'size-[1.15rem]'); ?></span>
        <span x-show="$store.ui.mode === 'dark'" x-cloak><?php Icon::render('moon', 'size-[1.15rem]'); ?></span>
        <span x-show="$store.ui.mode === 'system'" x-cloak><?php Icon::render('monitor', 'size-[1.15rem]'); ?></span>
      </button>
      <?php // The podcast apps filled in under the plugin's Subscription Settings, then the RSS feed. ?>
      <div class="dropdown dropdown-end hidden sm:block">
        <div tabindex="0" role="button" class="btn-ink h-10 rounded-full px-5 text-sm" aria-haspopup="menu"><?php esc_html_e('Subscribe', 'ars-haze'); ?></div>
        <ul tabindex="0" class="dropdown-content menu z-50 mt-3 max-h-[70vh] w-60 flex-nowrap overflow-y-auto rounded-3xl bg-base-100 p-2 shadow-xl">
          <li class="menu-title"><?php echo esc_html(Podcast::isActive() ? __('Listen in a podcast app', 'ars-haze') : __('Follow', 'ars-haze')); ?></li>
          <?php Template::render('parts/listen-links', ['style' => 'menu']); ?>
        </ul>
      </div>

      <?php // Opens the menu drawer below the header (a fixed drawer inside the blurred header would be clipped to it). ?>
      <div class="lg:hidden">
        <button type="button" class="btn-soft size-10 rounded-full" data-drawer-open="haze-menu" aria-controls="haze-menu-panel" aria-label="<?php esc_attr_e('Open menu', 'ars-haze'); ?>"><?php Icon::render('menu', 'size-5'); ?></button>
      </div>
    </div>
  </div>

  <dialog x-ref="dialog" class="modal modal-top sm:modal-middle" @close="q = ''; results = []">
    <div class="modal-box max-w-2xl rounded-[2rem] bg-base-100 p-5 max-sm:rounded-t-none sm:p-6">
      <?php get_search_form(['haze_variant' => 'modal']); ?>
      <div x-ref="panel" class="mt-3 max-h-96 overflow-y-auto transition-[height] duration-200 ease-out motion-reduce:transition-none">
       <div x-ref="inner">
        <template x-for="result in results" :key="result.subtype + result.id">
          <a :href="result.url" @click="close()" class="flex items-center gap-3 rounded-2xl p-3 hover:bg-base-200">
            <span class="shrink-0 rounded-full bg-base-200 px-2.5 py-1 text-[0.7rem] font-semibold" x-text="label(result)"></span>
            <span class="min-w-0 flex-1 truncate font-medium" x-text="text(result.title)"></span>
          </a>
        </template>
        <a x-show="q && results.length" x-cloak href="#" @click.prevent="submit()" class="mt-2 flex items-center justify-center gap-1 rounded-full p-3 text-sm font-medium hover:bg-base-200"><?php esc_html_e('See all results', 'ars-haze'); ?><?php Icon::render('arrow-right', 'size-4'); ?></a>
        <p x-show="loading && !results.length" x-cloak class="px-5 py-8 text-center"><span class="loading loading-dots loading-sm"></span></p>
        <p x-show="q && done && !loading && !results.length" x-cloak class="mute px-5 py-8 text-center text-sm"><?php esc_html_e('Nothing found. Press Enter for a full search.', 'ars-haze'); ?></p>
        <p x-show="!q" class="mute px-5 py-8 text-center text-sm"><?php esc_html_e('Type to search', 'ars-haze'); ?></p>
       </div>
      </div>
    </div>
    <form method="dialog" class="modal-backdrop"><button><?php esc_html_e('Close', 'ars-haze'); ?></button></form>
  </dialog>
</header>

<?php // Small screens: the main menu in a daisyUI drawer from the left (https://daisyui.com/components/drawer/), above the WordPress admin bar (z-index 99999). ?>
<div class="drawer lg:hidden">
  <?php // Driven by the menu and close buttons (app.js), so the checkbox itself stays out of the tab order. ?>
  <input id="haze-menu" type="checkbox" class="drawer-toggle" tabindex="-1" aria-hidden="true">
  <div class="drawer-side z-[100001]" x-data @click="if ($event.target.closest('a')) document.getElementById('haze-menu').checked = false">
    <label for="haze-menu" class="drawer-overlay" aria-label="<?php esc_attr_e('Close', 'ars-haze'); ?>"></label>
    <nav id="haze-menu-panel" class="flex min-h-full w-72 max-w-[85vw] flex-col bg-base-100 p-4" aria-label="<?php esc_attr_e('Main menu', 'ars-haze'); ?>">
      <?php // The name of the menu assigned to the header location; "Main menu" for the fallback menu. ?>
      <div class="-mx-4 -mt-4 mb-3 flex items-center justify-between gap-3 px-4 pb-1 pt-4">
        <h2 class="display truncate text-xl"><?php echo esc_html(Menu::name('primary') ?: __('Main menu', 'ars-haze')); ?></h2>
        <button type="button" class="grid size-9 shrink-0 cursor-pointer place-items-center rounded-full hover:bg-base-200" data-drawer-close="haze-menu" aria-label="<?php esc_attr_e('Close', 'ars-haze'); ?>"><?php Icon::render('x', 'size-5'); ?></button>
      </div>
      <ul id="haze-nav-mobile" data-swup-sync class="menu w-full flex-nowrap p-0 text-base">
        <?php Template::render('parts/nav-mobile', ['items' => $menu]); ?>
        <?php if (Podcast::isActive()) : ?>
          <li class="menu-title mt-3"><?php esc_html_e('Listen', 'ars-haze'); ?></li>
          <?php Template::render('parts/listen-links', ['style' => 'menu']); ?>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</div>

<?php // tabindex lets the skip link move keyboard focus here, not just scroll. ?>
<main id="swup" tabindex="-1" class="outline-none transition-rise mx-auto max-w-6xl px-4 pt-2 sm:px-6">
