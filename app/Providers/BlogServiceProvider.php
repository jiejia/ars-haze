<?php

namespace Jiejia\ArsHaze\Providers;

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Abstracts\ServiceProviderAbstract;
use Jiejia\ArsHaze\Blog\Blog;

/**
 * Registers the post list sort order (?haze_sort=old).
 */
class BlogServiceProvider extends ServiceProviderAbstract
{
    /**
     * Register the hooks.
     *
     * @return void
     */
    public function register(): void
    {
        (new Blog())->register();
    }
}
