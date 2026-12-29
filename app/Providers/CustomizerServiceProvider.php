<?php

namespace Jiejia\ArsHaze\Providers;

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Abstracts\ServiceProviderAbstract;
use Jiejia\ArsHaze\Customizer\Customizer;

/**
 * Registers the theme's Customizer options.
 */
class CustomizerServiceProvider extends ServiceProviderAbstract
{
    /**
     * Register the hooks.
     *
     * @return void
     */
    public function register(): void
    {
        (new Customizer())->register();
    }
}
