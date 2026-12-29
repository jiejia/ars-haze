<?php
/**
 * Home widget: the hosts or the guests from the plugin's Host & Guest Settings, one card per person.
 *
 * @var string $id Heading ID, unique per widget.
 * @var string $title Heading.
 * @var array<int,\WP_User> $users Users.
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Icon;
use Jiejia\ArsHaze\Libraries\Template;
use Jiejia\ArsHaze\View\Author;

if ($users === []) {
    return;
}
?>
<section aria-labelledby="<?php echo esc_attr($id); ?>">
  <?php Template::render('front/heading', ['id' => $id, 'title' => $title]); ?>
  <div class="mt-4 grid grid-cols-1 gap-3 sm:gap-4<?php echo count($users) > 1 ? ' sm:grid-cols-2' : ''; ?>">
    <?php foreach ($users as $user) :
        $line = trim(wp_strip_all_tags($user->description)) ?: Author::summary($user);
        ?>
      <a href="<?php echo esc_url(get_author_posts_url($user->ID)); ?>" class="tile flex items-center gap-4 p-4 transition hover:-translate-y-0.5">
        <?php Template::render('parts/avatar', ['user' => $user, 'class' => 'size-16 rounded-full', 'text' => 'text-2xl']); ?>
        <span class="min-w-0">
          <span class="block truncate font-medium"><?php echo esc_html($user->display_name); ?></span>
          <?php if ($line !== '') : ?>
            <span class="mute block truncate text-sm"><?php echo esc_html($line); ?></span>
          <?php endif; ?>
        </span>
        <?php Icon::render('chevron-right', 'mute ml-auto size-5 shrink-0'); ?>
      </a>
    <?php endforeach; ?>
  </div>
</section>
