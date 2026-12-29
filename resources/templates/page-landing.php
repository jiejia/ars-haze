<?php
/**
 * "Landing page" page template: a widget area (by default the banners, latest episodes, topics, hosts, recent episodes, a
 * transcript excerpt and past episodes), then the subscribe card. Without episodes the same page shows posts and blog
 * categories. Pick it for a page and set that page as the static homepage under Settings > Reading; with "Your latest
 * posts" the home page is the post list (index.php).
 *
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Libraries\Template;
use Jiejia\ArsHaze\Podcast\Podcast;
use Jiejia\ArsHaze\Widgets\HomeArea;

get_header();

HomeArea::render();

if (Podcast::latest() === null) {
    // The banners above already show the newest three.
    $posts = get_posts(['numberposts' => 9]);
    Template::render('front/posts', ['posts' => array_slice($posts, 3) ?: $posts]);
}

Template::render('front/subscribe');

get_footer();
