<?php
/**
 * List template: the blog, search results, category / tag / author / date archives.
 *
 * Left sidebar: the search box and result types on search pages, else the blog categories and tags.
 * Main column: the title bar with the list / grid toggle, then the posts grouped by month (or as cards).
 *
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Blog\Blog;
use Jiejia\ArsHaze\Libraries\Template;
use Jiejia\ArsHaze\Podcast\Podcast;
use Jiejia\ArsHaze\View\Archive;
use Jiejia\ArsHaze\View\Topics;

get_header();

$found = (int) $GLOBALS['wp_query']->found_posts;
$sidebar = [];

if (is_search()) {
    $type = get_query_var('post_type');
    $type = is_string($type) && $type !== 'any' ? $type : ''; // WordPress itself sets "any".
    $search = static fn (string $postType): string => (string) add_query_arg(array_filter(['s' => get_search_query(false), 'post_type' => $postType]), home_url('/'));
    $types = [['label' => __('All', 'ars-haze'), 'url' => $search(''), 'current' => $type === '', 'icon' => 'layout-grid']];

    if (Podcast::isActive()) {
        $types[] = ['label' => __('Podcast', 'ars-haze'), 'url' => $search(Podcast::POST_TYPE), 'current' => $type === Podcast::POST_TYPE, 'icon' => 'mic'];
    }

    $types[] = ['label' => __('Blog', 'ars-haze'), 'url' => $search('post'), 'current' => $type === 'post', 'icon' => 'newspaper'];
    $title = get_search_query() !== '' ? Archive::title() : __('Search', 'ars-haze');
    /* translators: %s: number of results. */
    $count = sprintf(_n('%s result', '%s results', $found, 'ars-haze'), number_format_i18n($found));
} else {
    $categories = get_categories(['orderby' => 'count', 'order' => 'DESC', 'hide_empty' => true, 'number' => 8]);
    $items = [];

    if (Blog::url() !== '') {
        $items[] = ['label' => __('All', 'ars-haze'), 'meta' => sprintf(/* translators: %s: number of posts. */ _n('%s post', '%s posts', (int) wp_count_posts()->publish, 'ars-haze'), number_format_i18n((int) wp_count_posts()->publish)), 'url' => Blog::url(), 'current' => is_home(), 'icon' => 'layout-grid'];
    }

    foreach ($categories as $category) {
        $items[] = [
            'label' => $category->name,
            /* translators: %s: number of posts. */
            'meta' => sprintf(_n('%s post', '%s posts', (int) $category->count, 'ars-haze'), number_format_i18n((int) $category->count)),
            'url' => (string) get_category_link($category),
            'current' => is_category($category->term_id),
            'icon' => Topics::icon($category),
            'tile' => Topics::tile($category),
        ];
    }

    $title = Archive::title();
}

// Sort links of the blog list and its category / tag archives (not search results); they stay on the current page.
$sorts = [];

if (! is_search()) {
    $sort = Blog::sort();
    $base = remove_query_arg([Blog::SORT_VAR, 'paged'], get_pagenum_link(1));

    foreach (Archive::sorts(false) as $value => $label) {
        $sorts[] = ['label' => $label, 'url' => $value === 'new' ? $base : add_query_arg(Blog::SORT_VAR, $value, $base), 'current' => $sort === $value];
    }
}

$tags = is_search() ? [] : get_tags(['orderby' => 'count', 'order' => 'DESC', 'number' => 12]);
$description = Archive::description();
?>
<?php // Posts open as cards, search results (a mix of types) as rows. ?>
<section x-data="listView('<?php echo is_search() ? 'search' : 'posts'; ?>', '<?php echo is_search() ? 'list' : 'grid'; ?>')" :data-view="view" data-view="<?php echo is_search() ? 'list' : 'grid'; ?>">
  <div class="mt-2 drawer lg:drawer-open lg:items-start lg:gap-8">
    <?php Template::render('parts/sidebar-start', ['class' => 'lg:top-[5.5rem]']); ?>
      <?php if (is_search()) : ?>
        <aside class="tile p-3 lg:p-4" aria-label="<?php esc_attr_e('Search', 'ars-haze'); ?>">
          <h2 class="display mb-3 text-xl"><?php esc_html_e('Search', 'ars-haze'); ?></h2>
          <?php get_search_form(); ?>
        </aside>
        <?php Template::render('parts/side-list', ['title' => __('Type', 'ars-haze'), 'items' => $types]); ?>
      <?php else : ?>
        <?php Template::render('parts/side-list', ['title' => __('Categories', 'ars-haze'), 'items' => $items]); ?>
        <?php Template::render('parts/tags', ['terms' => is_array($tags) ? $tags : [], 'current' => is_tag() ? (string) get_query_var('tag') : '']); ?>
      <?php endif; ?>
    <?php Template::render('parts/sidebar-end'); ?>

    <div class="drawer-content">
      <?php Template::render('parts/title-bar', ['title' => $title, 'count' => $count ?? '', 'sorts' => $sorts]); ?>
      <?php if ($description !== '') : ?>
        <p class="mute mt-4 px-3"><?php echo esc_html($description); ?></p>
      <?php endif; ?>

      <?php if (have_posts()) : ?>
        <?php Template::render('parts/listing', ['months' => ! is_search(), 'badge' => is_search()]); ?>
        <?php Template::render('parts/pagination'); ?>
      <?php else : ?>
        <?php Template::render('parts/empty', ['message' => is_search() ? __('Nothing matched your search. Try other words.', 'ars-haze') : __('Nothing has been published here yet.', 'ars-haze')]); ?>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php
get_footer();
