<?php

namespace Jiejia\ArsHaze\View;

defined('ABSPATH') || exit;

/**
 * The avatar image URL of a user.
 *
 * Gravatar URLs ask for d=404, so a user without an avatar gets a failed image that parts/avatar removes,
 * leaving the letter. The visitor's browser loads the image, as with core's get_avatar(); the server
 * makes no request to Gravatar. An avatar URL that is not Gravatar's (a local avatar plugin) is used as is.
 */
final class Avatar
{
    /**
     * Letter avatar colors. Written out in full so Tailwind finds every class.
     */
    private const COLORS = [
        'bg-gradient-to-br from-accent to-info text-white',
        'bg-gradient-to-br from-secondary to-warning text-white',
        'bg-gradient-to-br from-info to-success text-white',
        'bg-success text-success-content',
        'bg-warning text-warning-content',
    ];

    /**
     * URL of the user's avatar image, or '' when avatars are off.
     *
     * @param \WP_User $user User.
     * @param int $size Size in pixels.
     * @return string
     */
    public static function url(\WP_User $user, int $size = 192): string
    {
        if (! get_option('show_avatars')) {
            return '';
        }

        return (string) get_avatar_url($user->ID, ['size' => $size, 'default' => '404']);
    }

    /**
     * The colors of a letter avatar.
     *
     * @param int $index User ID, or the place of a transcript speaker.
     * @return string
     */
    public static function colors(int $index): string
    {
        return self::COLORS[abs($index) % count(self::COLORS)];
    }
}
