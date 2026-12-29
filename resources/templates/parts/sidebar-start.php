<?php
/**
 * Opens the left sidebar of a daisyUI drawer layout (https://daisyui.com/components/drawer/). The page wraps
 * sidebar and content in `<div class="drawer lg:drawer-open">` and gives the content column `drawer-content`.
 * From lg the sidebar is a sticky column; below lg it is hidden in a drawer that slides in from the right,
 * opened by a fixed tab at the middle of the left edge. Close it with parts/sidebar-end.
 *
 * @var string $class Extra classes for the sidebar on large screens (e.g. sticky offset, max height).
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Icon;

$class ??= '';
?>
<?php // Driven by the open and close buttons (app.js), so the checkbox itself stays out of the tab order. ?>
<input id="haze-drawer" type="checkbox" class="drawer-toggle" tabindex="-1" aria-hidden="true">
<button type="button" data-drawer-open="haze-drawer" aria-controls="haze-drawer-panel" class="fixed left-0 top-1/2 z-30 grid h-14 w-9 -translate-y-1/2 cursor-pointer place-items-center rounded-r-2xl bg-base-100 text-base-content shadow-soft transition-colors hover:bg-base-200 lg:hidden" aria-label="<?php esc_attr_e('Open sidebar', 'ars-haze'); ?>"><?php Icon::render('panel-left-open', 'size-[1.1rem]'); ?></button>
<div class="drawer-side max-lg:z-[100000] lg:self-start lg:h-auto lg:overflow-visible! <?php echo esc_attr($class); ?>" x-data @click="if ($event.target.closest('a')) document.getElementById('haze-drawer').checked = false">
  <label for="haze-drawer" class="drawer-overlay" aria-label="<?php esc_attr_e('Close', 'ars-haze'); ?>"></label>
  <?php // daisyUI only ships min-width drawer variants, so the right-hand slide below lg is spelled out: park the panel off the right edge, bring it back when the toggle is checked. ?>
  <div id="haze-drawer-panel" class="min-h-full w-80 max-w-[85vw] space-y-3 max-lg:justify-self-end max-lg:translate-x-full! max-lg:[.drawer-toggle:checked~.drawer-side_&]:translate-x-0! bg-[var(--page)] p-4 lg:min-h-0 lg:w-72 lg:max-w-none lg:bg-transparent lg:p-0">
    <div class="-mx-4 -mt-4 flex items-center justify-between gap-3 px-4 pb-1 pt-4 lg:hidden">
      <h2 class="display truncate text-xl"><?php esc_html_e('Sidebar', 'ars-haze'); ?></h2>
      <button type="button" data-drawer-close="haze-drawer" class="grid size-9 shrink-0 cursor-pointer place-items-center rounded-full hover:bg-base-200" aria-label="<?php esc_attr_e('Close', 'ars-haze'); ?>"><?php Icon::render('x', 'size-5'); ?></button>
    </div>
