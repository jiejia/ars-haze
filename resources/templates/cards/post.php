<?php
/**
 * Post (or page) card: 4:3 image, category / date / reading time, title and excerpt.
 *
 * @var \WP_Post $post
 * @var string $heading Heading tag, h2 or h3.
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Podcast\Covers;
use Jiejia\ArsHaze\Libraries\Template;
use Jiejia\ArsHaze\View\Format;

$heading ??= 'h3';
$categories = $post->post_type === 'post' ? get_the_category($post->ID) : [];
$url = get_permalink($post);
$minutes = Format::readingMinutes($post);
$title = get_the_title($post) ?: __('(no title)', 'ars-haze');
$separator = '<span class="mx-1 opacity-40">/</span>';
?>
<article class="group min-w-0">
  <a href="<?php echo esc_url($url); ?>" tabindex="-1" aria-hidden="true" class="block">
    <?php Template::render('parts/cover', ['url' => Covers::post($post), 'alt' => '', 'class' => 'aspect-[4/3] w-full rounded-[1.75rem] object-cover transition duration-300 group-hover:-translate-y-1']); ?>
  </a>
  <p class="mute mt-3 text-sm">
    <?php if (is_sticky($post->ID)) : ?>
      <span class="mr-1 rounded-full bg-primary px-2 py-0.5 text-[0.7rem] font-semibold text-primary-content"><?php esc_html_e('Featured', 'ars-haze'); ?></span>
    <?php endif; ?>
    <?php if ($categories !== []) : ?>
      <a href="<?php echo esc_url(get_category_link($categories[0])); ?>" class="hover:text-base-content"><?php echo esc_html($categories[0]->name); ?></a><?php echo wp_kses_post($separator); ?><?php endif; ?><?php echo esc_html(Format::date($post)); ?><?php echo wp_kses_post($separator); ?><?php echo esc_html(sprintf(/* translators: %d: minutes. */ _n('%d min read', '%d min read', $minutes, 'ars-haze'), $minutes)); ?>
  </p>
  <<?php echo tag_escape($heading); ?> class="mt-1 line-clamp-2 font-semibold leading-snug"><a href="<?php echo esc_url($url); ?>" class="hover:underline"><?php echo esc_html($title); ?></a></<?php echo tag_escape($heading); ?>>
  <p class="mute mt-1 line-clamp-2 text-sm leading-relaxed"><?php echo esc_html(get_the_excerpt($post)); ?></p>
</article>
