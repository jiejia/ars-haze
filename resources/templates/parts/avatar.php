<?php
/**
 * A user's avatar, or the first letter of their name on a gradient.
 *
 * The letter is always printed; the avatar image covers it. Without an avatar Gravatar answers 404 (d=404,
 * see View\Avatar) and the image removes itself, leaving the letter. Once the image loads, the colored letter
 * is removed, so no color shows around or through the image (as in the prototype).
 *
 * @var \WP_User $user User.
 * @var string $class Size and radius, e.g. "size-12 rounded-2xl".
 * @var string $text Letter size.
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\View\Avatar;
use Jiejia\ArsHaze\View\Format;

$class ??= 'size-12 rounded-2xl';
$text ??= 'text-lg';
$url = Avatar::url($user);
?>
<span class="relative block shrink-0 overflow-hidden font-bold <?php echo esc_attr($class); ?>" aria-hidden="true">
  <span class="absolute inset-0 grid place-items-center <?php echo esc_attr(Avatar::colors($user->ID) . ' ' . $text); ?>"><?php echo esc_html(Format::initial($user->display_name)); ?></span>
  <?php if ($url !== '') : ?>
    <img src="<?php echo esc_url($url); ?>" alt="" loading="lazy" decoding="async" class="absolute inset-0 h-full w-full object-cover" onload="this.previousElementSibling?.remove()" onerror="this.remove()">
  <?php endif; ?>
</span>
