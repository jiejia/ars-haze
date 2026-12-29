<?php
/**
 * The theme bootstrap file.
 *
 * It defines the theme paths, loads the autoloader and boots the theme (setup, assets,
 * customizer options and the A Ripple Song bridge). Templates in the theme root stay thin:
 * they call the classes in app/ and the partials in resources/templates/.
 *
 * @link    https://github.com/jiejia/ars-haze
 * @package ArsHaze
 */

defined('ABSPATH') || exit;

if (!defined('ARS_HAZE_DIR')) {
    define('ARS_HAZE_DIR', trailingslashit(get_template_directory()));
}

if (!defined('ARS_HAZE_URL')) {
    define('ARS_HAZE_URL', trailingslashit(get_template_directory_uri()));
}

require_once ARS_HAZE_DIR . 'app/autoload.php';

new \Jiejia\ArsHaze\Theme();
