<?php

namespace Jiejia\ArsHaze\Providers;

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Abstracts\ServiceProviderAbstract;
use Jiejia\ArsHaze\Setup\Assets;

/**
 * Registers the front-end styles and scripts.
 */
class AssetServiceProvider extends ServiceProviderAbstract
{
    /**
     * Register the hooks.
     *
     * @return void
     */
    public function register(): void
    {
        (new Assets())->register();
    }
}
