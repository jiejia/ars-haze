<?php
/**
 * Episode row (archive list view, author page, search, sidebars): small cover, title, topic / duration /
 * date, then favorite and play. The row turns gray while its episode is in the player.
 *
 * @var \Jiejia\ArsHaze\Podcast\Episode $episode
 * @var string $heading Heading tag.
 * @var bool $badge Whether to start the meta line with a "Podcast" badge (mixed search results).
 * @var bool $compact Sidebar size: smaller cover, two-line title, no favorite.
 * @var bool $aside Whether the length stands on the right instead of in the meta line (home list).
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Icon;
use Jiejia\ArsHaze\Libraries\Template;
use Jiejia\ArsHaze\View\Format;

$heading ??= 'h3';
$badge ??= false;
$compact ??= false;
$aside ??= false;
$topic = $episode->topic();
$url = get_permalink($episode->post);
$meta = array_filter([
    $topic ? $topic->name : '',
    $episode->duration() > 0 ? Format::duration($episode->duration()) : '',
    $compact ? '' : Format::date($episode->post),
]);
$separator = '<span class="mx-1 opacity-40">/</span>';
?>
<?php if ($compact) : ?>
<li class="haze-item haze-row flex items-center gap-3 rounded-2xl bg-base-200/70 p-2 transition-colors hover:bg-base-200">
  <a href="<?php echo esc_url($url); ?>" tabindex="-1" aria-hidden="true" class="shrink-0"><?php Template::render('parts/cover', ['url' => $episode->cover('thumbnail'), 'alt' => '', 'class' => 'size-12 rounded-xl object-cover']); ?></a>
  <div class="min-w-0 flex-1">
    <a href="<?php echo esc_url($url); ?>" class="line-clamp-2 text-sm font-semibold leading-snug hover:underline"><?php echo esc_html(get_the_title($episode->post)); ?></a>
    <p class="mute mt-0.5 truncate text-xs"><?php echo wp_kses(implode($separator, array_map('esc_html', $meta)), ['span' => ['class' => true]]); ?></p>
  </div>
  <?php Template::render('parts/play-button', ['episode' => $episode, 'class' => 'btn-ink size-9 shrink-0 rounded-full', 'icon' => 'size-3.5']); ?>
</li>
<?php else : ?>
<li class="haze-item haze-row flex items-center gap-3 rounded-3xl p-2 transition-colors hover:bg-base-200 sm:gap-4 sm:p-2.5">
  <a href="<?php echo esc_url($url); ?>" tabindex="-1" aria-hidden="true" class="relative shrink-0">
    <?php Template::render('parts/cover', ['url' => $episode->cover('medium'), 'alt' => '', 'class' => 'size-14 rounded-2xl object-cover sm:size-[4.5rem]']); ?>
    <?php // Shown while this episode plays (see .haze-eq-cover in theme.css). ?>
    <span class="haze-eq-cover absolute inset-0 place-items-center rounded-2xl bg-black/40 text-white"><span class="eq"><i></i><i></i><i></i></span></span>
  </a>
  <div class="min-w-0 flex-1">
    <<?php echo tag_escape($heading); ?> class="text-[0.95rem] font-semibold leading-snug line-clamp-2 sm:line-clamp-1 sm:text-base sm:leading-normal"><a href="<?php echo esc_url($url); ?>" class="hover:underline"><?php echo esc_html(get_the_title($episode->post)); ?></a></<?php echo tag_escape($heading); ?>>
    <p class="mute mt-1 flex min-w-0 items-center text-xs sm:mt-0.5 sm:text-sm">
      <?php if ($badge) : ?>
        <span class="mr-2 shrink-0 rounded-full bg-base-200 px-2 py-0.5 text-[0.7rem] font-semibold text-base-content"><?php esc_html_e('Podcast', 'ars-haze'); ?></span>
      <?php endif; ?>
      <?php // Phones hide the topic (it appears from sm up) unless the length is out of the line; the "/" separators follow the visible parts. ?>
      <span class="truncate"><?php
        $parts = array_filter([
            $topic ? ['text' => $topic->name, 'phone' => $aside] : null,
            $episode->duration() > 0 && ! $aside ? ['text' => Format::duration($episode->duration()), 'phone' => true] : null,
            ['text' => Format::date($episode->post), 'phone' => true],
        ]);
        $parts = array_values($parts);
        $last = count($parts) - 1;
        foreach ($parts as $i => $part) {
            $hide = $part['phone'] ? '' : 'hidden sm:inline ';
            echo '<span class="' . $hide . 'whitespace-nowrap">' . esc_html($part['text']);
            if ($i < $last) {
                echo '<span class="mx-1 opacity-40">/</span>';
            }
            echo '</span>';
        }
        ?></span>
    </p>
  </div>
  <?php if ($aside && $episode->duration() > 0) : ?>
    <span class="mute hidden shrink-0 text-sm tabular-nums sm:block"><?php echo esc_html(Format::duration($episode->duration())); ?></span>
  <?php endif; ?>
  <?php if ($episode->playable()) : ?>
    <button type="button" class="mute hidden size-10 shrink-0 place-items-center rounded-full hover:bg-base-300 sm:grid" data-ars-fav="<?php echo (int) $episode->id(); ?>" aria-pressed="false" aria-label="<?php esc_attr_e('Favorite', 'ars-haze'); ?>"><?php Icon::render('star', 'size-5'); ?></button>
  <?php endif; ?>
  <?php Template::render('parts/play-button', ['episode' => $episode, 'class' => 'btn-ink size-10 shrink-0 rounded-full', 'icon' => 'size-4']); ?>
</li>
<?php endif; ?>
