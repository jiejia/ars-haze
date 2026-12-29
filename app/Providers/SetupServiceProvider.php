<?php

namespace Jiejia\ArsHaze\Providers;

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Abstracts\ServiceProviderAbstract;
use Jiejia\ArsHaze\Setup\LandingSetup;
use Jiejia\ArsHaze\Setup\TemplateLoader;
use Jiejia\ArsHaze\Setup\ThemeSetup;

/**
 * Registers theme supports, menus, the resources/templates template loader and the landing page setup.
 */
class SetupServiceProvider extends ServiceProviderAbstract
{
    /**
     * Register the hooks.
     *
     * @return void
     */
    public function register(): void
    {
        (new ThemeSetup())->register();
        (new TemplateLoader())->register();
        (new LandingSetup())->register();
    }
}
