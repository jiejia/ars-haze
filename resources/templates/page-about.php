<?php
/**
 * "About the show" page template: the pages sidebar; a washed card with the show intro, "start with the latest"
 * and the artwork (the featured image, else the three newest covers stacked); the show in numbers;
 * the page content (format, FAQ with Details blocks, contact) and the hosts.
 *
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Icon;
use Jiejia\ArsHaze\Libraries\Template;
use Jiejia\ArsHaze\Podcast\Episode;
use Jiejia\ArsHaze\Podcast\Podcast;
use Jiejia\ArsHaze\Theme;
use Jiejia\ArsHaze\View\Format;

get_header();

while (have_posts()) :
    the_post();
    $latest = Podcast::latest();
    $intro = has_excerpt() ? get_the_excerpt() : (Podcast::setting('description') ?: get_bloginfo('description'));
    $hosts = Podcast::hosts();
    $stats = Podcast::stats();
    $schedule = Podcast::schedule();
    $episodes = (int) $stats['episodes'];
    $plays = (int) $stats['plays'];
    $topics = count(array_filter(Podcast::categories(), static fn (array $category): bool => $category['count'] > 0)) ?: count(Podcast::tags());
    $numbers = array_values(array_filter([
        $episodes > 0 ? ['value' => number_format_i18n($episodes), 'label' => _n('episode', 'episodes', $episodes, 'ars-haze')] : null,
        $topics > 0 ? ['value' => number_format_i18n($topics), 'label' => _n('topic', 'topics', $topics, 'ars-haze')] : null,
        $stats['duration'] > 0 ? ['value' => '~' . max(1, (int) round($stats['duration'] / 60)) . '′', 'label' => __('per episode', 'ars-haze')] : null,
        $plays > 0 ? ['value' => Format::compact($plays), 'label' => _n('play', 'plays', $plays, 'ars-haze')] : null,
    ]));
    $sidebar = Template::capture('parts/pages-sidebar');
    // The stacked covers, back to front: the newest episode lies on top. The bundled artwork fills the gaps.
    $covers = array_values(array_filter(array_map(static fn (Episode $episode): string => $episode->cover(), Podcast::recent(3))));
    foreach (['hz42', 'hz37', 'hz41'] as $name) {
        $covers[] = Theme::URL . 'resources/assets/images/covers/' . $name . '.svg';
    }
    $stack = [$covers[2], $covers[1], $covers[0]];
    $places = [
        'left-0 top-10 size-36 -rotate-6 rounded-[1.75rem] shadow-xl sm:size-44',
        'right-0 top-10 size-36 rotate-6 rounded-[1.75rem] shadow-xl sm:size-44',
        'left-1/2 top-0 size-44 -translate-x-1/2 rounded-[2rem] shadow-2xl sm:size-52',
    ];
    ?>
<article <?php post_class('mt-2 ' . ($sidebar !== '' ? 'drawer lg:drawer-open lg:items-start lg:gap-8' : 'grid grid-cols-1')); ?>>
  <?php if ($sidebar !== '') : ?>
    <?php Template::render('parts/sidebar-start', ['class' => 'lg:top-[5.5rem]']); ?>
      <?php echo $sidebar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the partial. ?>
    <?php Template::render('parts/sidebar-end'); ?>
  <?php endif; ?>
  <div class="<?php echo $sidebar !== '' ? 'drawer-content' : 'min-w-0'; ?>">
    <section class="wash tile relative overflow-hidden px-6 pb-8 pt-10 sm:px-10 sm:pt-12">
      <div class="grid grid-cols-1 items-center gap-6 md:grid-cols-[minmax(0,1.1fr)_minmax(0,1fr)]">
        <div class="relative z-10 min-w-0">
          <p class="mute text-sm font-medium"><?php echo esc_html(sprintf(/* translators: %s: site name. */ __('About %s', 'ars-haze'), get_bloginfo('name'))); ?></p>
          <h1 class="display mt-2 text-balance text-4xl sm:text-5xl"><?php the_title(); ?></h1>
          <?php if ($intro !== '') : ?>
            <p class="mute mt-5 max-w-md leading-relaxed"><?php echo esc_html($intro); ?></p>
          <?php endif; ?>
          <?php if ($latest) : ?>
            <div class="mt-7 flex max-w-md flex-col gap-3">
              <?php if ($latest->playable()) : ?>
                <?php Template::render('parts/play-button', ['episode' => $latest, 'class' => 'btn-ink h-14 rounded-full text-lg', 'icon' => 'size-5', 'label' => __('Start with the latest', 'ars-haze')]); ?>
              <?php endif; ?>
              <a href="<?php echo esc_url(Podcast::archiveUrl()); ?>" class="inline-flex items-center justify-center gap-1 py-2 text-center font-semibold hover:underline"><?php esc_html_e('Browse all episodes', 'ars-haze'); ?><?php Icon::render('arrow-right', 'size-4'); ?></a>
            </div>
          <?php endif; ?>
        </div>
        <?php if (has_post_thumbnail()) : ?>
          <?php the_post_thumbnail('large', ['class' => 'relative mx-auto aspect-square w-full max-w-sm rounded-[2rem] object-cover shadow-xl md:max-w-none']); ?>
        <?php else : ?>
          <div class="relative mx-auto h-60 w-full max-w-sm sm:h-72" aria-hidden="true">
            <span class="absolute inset-8 rounded-full bg-secondary/30 blur-3xl"></span>
            <?php foreach ($stack as $index => $cover) : ?>
              <img src="<?php echo esc_url($cover); ?>" alt="" class="absolute object-cover <?php echo esc_attr($places[$index]); ?>">
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <?php if (count($numbers) >= 2 || $schedule !== '') : ?>
      <section class="tile mt-4 grid grid-cols-2 divide-x divide-y divide-base-300 overflow-hidden md:grid-cols-4 md:divide-y-0" aria-label="<?php esc_attr_e('The show in numbers', 'ars-haze'); ?>">
        <?php foreach (array_slice($numbers, 0, $schedule !== '' ? 3 : 4) as $number) : ?>
          <div class="px-5 py-7 text-center"><p class="display text-3xl"><?php echo esc_html($number['value']); ?></p><p class="mute mt-1 text-sm"><?php echo esc_html($number['label']); ?></p></div>
        <?php endforeach; ?>
        <?php if ($schedule !== '') : ?>
          <div class="px-5 py-7 text-center"><p class="display truncate text-3xl"><?php Icon::render('calendar', 'mx-auto size-8'); ?></p><p class="mute mt-1 text-sm"><?php echo esc_html($schedule); ?></p></div>
        <?php endif; ?>
      </section>
    <?php endif; ?>

    <?php if (trim((string) get_the_content()) !== '') : ?>
      <div class="tile mt-4 p-4 sm:p-8">
        <div class="entry-content"><?php the_content(); ?></div>
      </div>
    <?php endif; ?>

    <?php if ($hosts !== []) : ?>
      <section class="mt-8" id="hosts">
        <h2 class="display px-2 text-2xl"><?php echo esc_html(Podcast::isActive() ? __('Hosts', 'ars-haze') : __('Authors', 'ars-haze')); ?></h2>
        <div class="mt-4 grid grid-cols-1 gap-4">
          <?php foreach ($hosts as $user) : ?>
            <a href="<?php echo esc_url(get_author_posts_url($user->ID)); ?>" class="tile group flex flex-col gap-5 p-6 transition-colors hover:bg-base-200 sm:flex-row">
              <?php Template::render('parts/avatar', ['user' => $user, 'class' => 'size-28 rounded-[2rem]', 'text' => 'text-5xl']); ?>
              <span class="min-w-0">
                <span class="display block text-xl group-hover:underline"><?php echo esc_html($user->display_name); ?></span>
                <?php if ($user->description !== '') : ?>
                  <span class="mute mt-2 block leading-relaxed"><?php echo esc_html($user->description); ?></span>
                <?php endif; ?>
              </span>
            </a>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>
  </div>
</article>
    <?php
endwhile;

get_footer();
