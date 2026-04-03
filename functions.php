<?php

if ( ! file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
    add_action( 'admin_notices', function () {
        echo '<div class="notice notice-error">'
            . '<p><strong>Reagan Mahinay theme:</strong> Autoloader not found. '
            . 'Run <code>composer install</code> in the theme directory before activating.</p>'
            . '</div>';
    } );

    add_action( 'after_switch_theme', function () {
        switch_theme( WP_DEFAULT_THEME );
        wp_die(
            'Reagan Mahinay theme could not be activated — '
            . '<code>vendor/autoload.php</code> is missing. '
            . 'Run <code>composer install</code> and try again.',
            'Theme Activation Error',
            [ 'back_link' => true ]
        );
    } );

    return;
}

require_once __DIR__ . '/vendor/autoload.php';

use ReaganMahinay\Theme;

Theme::boot();
