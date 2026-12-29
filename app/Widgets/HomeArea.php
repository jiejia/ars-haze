<?php

namespace Jiejia\ArsHaze\Widgets;

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Podcast\Podcast;
use Jiejia\ArsHaze\Theme;

/**
 * The widget area at the top of the home page.
 *
 * While nothing is added to it, the home page shows the theme's own widgets with their default settings, in the order of the
 * design: the banners, the latest episodes as a rail, the topics, the hosts, recent episodes as a list, a transcript excerpt
 * and past episodes as a grid. Adding any widget replaces them.
 */
final class HomeArea
{
    public const ID = 'ars-haze-home-top';

    /**
     * Widget classes, in the order the default layout shows them.
     */
    private const WIDGETS = [
        HeroWidget::class,
        RailWidget::class,
        TopicsWidget::class,
        PeopleWidget::class,
        ListWidget::class,
        ExcerptWidget::class,
        GridWidget::class,
    ];

    /**
     * Space between the widgets, the same as between the home page sections; the first one sits close to the header.
     */
    private const WRAPPER = 'mt-12 first:mt-0';

    /**
     * Register the hooks.
     *
     * @return void
     */
    public function register(): void
    {
        add_action('widgets_init', [$this, 'registerWidgets']);
        add_action('admin_enqueue_scripts', [$this, 'enqueueAdmin']);
        add_action('customize_controls_enqueue_scripts', [$this, 'enqueueAdmin']);
    }

    /**
     * Register the widget area and the widgets.
     *
     * @return void
     */
    public function registerWidgets(): void
    {
        foreach (self::WIDGETS as $class) {
            register_widget($class);
        }

        register_sidebar([
            'id' => self::ID,
            'name' => __('Home Top', 'ars-haze'),
            'description' => __('The top of the Landing page template. Leave it empty to show the banners, latest episodes, topics, hosts, recent episodes, a transcript excerpt and past episodes.', 'ars-haze'),
            'before_widget' => '<div id="%1$s" class="widget %2$s ' . self::WRAPPER . '">',
            'after_widget' => '</div>',
            'before_title' => '<h2 class="mb-4 text-xl font-semibold">',
            'after_title' => '</h2>',
        ]);
    }

    /**
     * Print the area: the widgets added to it, else the default ones.
     *
     * @return void
     */
    public static function render(): void
    {
        echo '<div class="ars-haze-home-top">';

        if (is_active_sidebar(self::ID)) {
            dynamic_sidebar(self::ID);
        } else {
            // Without episodes the home page is a blog's: banners and topics, then the recent posts it prints itself.
            $defaults = Podcast::latest() !== null ? self::WIDGETS : [HeroWidget::class, TopicsWidget::class];

            foreach ($defaults as $class) {
                the_widget($class, $class::defaults(), ['before_widget' => '<div class="widget %s ' . self::WRAPPER . '">', 'after_widget' => '</div>']);
            }
        }

        echo '</div>';
    }

    /**
     * The "Select image" button of the banner widget: opens the media library and fills the image URL and alt text.
     *
     * @param string $hook Admin page, or '' in the Customizer.
     * @return void
     */
    public function enqueueAdmin(string $hook = ''): void
    {
        if ($hook !== '' && $hook !== 'widgets.php' && $hook !== 'customize.php') {
            return;
        }

        wp_enqueue_media();
        wp_enqueue_script(Theme::PREFIX . 'widgets', Theme::URL . 'resources/assets/admin/widgets.js', ['jquery', 'media-editor'], Theme::assetVersion('resources/assets/admin/widgets.js'), ['in_footer' => true]);
        wp_localize_script(Theme::PREFIX . 'widgets', 'hazeWidgets', ['title' => __('Select banner image', 'ars-haze'), 'button' => __('Use this image', 'ars-haze')]);
    }
}
