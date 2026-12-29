<?php

namespace Jiejia\ArsHaze;

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Contracts\ServiceProviderContract;
use Jiejia\ArsHaze\Providers\AssetServiceProvider;
use Jiejia\ArsHaze\Providers\BlogServiceProvider;
use Jiejia\ArsHaze\Providers\CommentServiceProvider;
use Jiejia\ArsHaze\Providers\CustomizerServiceProvider;
use Jiejia\ArsHaze\Providers\NavigationServiceProvider;
use Jiejia\ArsHaze\Providers\PodcastServiceProvider;
use Jiejia\ArsHaze\Providers\SetupServiceProvider;
use Jiejia\ArsHaze\Providers\TranslationServiceProvider;
use Jiejia\ArsHaze\Providers\WidgetServiceProvider;

/**
 * Main theme application class.
 */
class Theme
{
    public const SLUG = 'ars-haze';

    public const NAME = 'Haze';

    public const VERSION = '0.1.0';

    public const DIR = ARS_HAZE_DIR;

    public const URL = ARS_HAZE_URL;

    public const PREFIX = 'ars_haze_';

    /**
     * Service provider classes registered by this theme.
     *
     * @var array<int,class-string<ServiceProviderContract>>
     */
    private array $providers = [
        TranslationServiceProvider::class,
        SetupServiceProvider::class,
        CustomizerServiceProvider::class,
        AssetServiceProvider::class,
        NavigationServiceProvider::class,
        BlogServiceProvider::class,
        CommentServiceProvider::class,
        PodcastServiceProvider::class,
        WidgetServiceProvider::class,
    ];

    /**
     * Service provider instances created during theme boot.
     *
     * @var array<int,ServiceProviderContract>
     */
    private array $providerInstances = [];

    /**
     * Return an asset version that changes whenever the file does, so edits bust the browser cache.
     *
     * @param string $path Path relative to the theme directory.
     * @return string
     */
    public static function assetVersion(string $path): string
    {
        $mtime = @filemtime(self::DIR . $path);

        return $mtime !== false ? (string) $mtime : self::VERSION;
    }

    /**
     * Create the theme application and boot its providers.
     */
    public function __construct()
    {
        $this->init();
    }

    /**
     * Initialize the theme lifecycle.
     *
     * @return void
     */
    public function init(): void
    {
        $this->registerProviders();
        $this->bootProviders();
    }

    /**
     * Register all configured service providers.
     *
     * @return void
     */
    private function registerProviders(): void
    {
        foreach ($this->providers as $providerClass) {
            // Keep provider instances so boot() runs on the same objects.
            $provider = new $providerClass();
            $provider->register();

            $this->providerInstances[] = $provider;
        }
    }

    /**
     * Boot all registered service providers.
     *
     * @return void
     */
    private function bootProviders(): void
    {
        foreach ($this->providerInstances as $provider) {
            // Allow providers to run logic after every provider is registered.
            $provider->boot();
        }
    }
}
