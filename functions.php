<?php

if ( file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
    require_once __DIR__ . '/vendor/autoload.php';
}

/**
 * ThemeSetup — handles theme initialization and settings registration.
 */
class ThemeSetup {

    public static function init(): void {
        add_action( 'after_setup_theme', [ __CLASS__, 'setup' ] );
        add_action( 'wp_enqueue_scripts', [ __CLASS__, 'enqueue_assets' ] );
        add_action( 'widgets_init', [ __CLASS__, 'register_sidebars' ] );
    }

    /**
     * Register theme supports, menus, and image sizes.
     */
    public static function setup(): void {
        add_theme_support( 'title-tag' );
        add_theme_support( 'post-thumbnails' );
        add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ] );
        add_theme_support( 'customize-selective-refresh-widgets' );

        register_nav_menus( [
            'primary' => __( 'Primary Navigation', 'reaganmahinay' ),
            'footer'  => __( 'Footer Navigation', 'reaganmahinay' ),
        ] );

        add_image_size( 'theme-featured', 1200, 600, true );
    }

    /**
     * Enqueue stylesheets and scripts.
     */
    public static function enqueue_assets(): void {
        wp_enqueue_style(
            'reaganmahinay-style',
            get_stylesheet_uri(),
            [],
            wp_get_theme()->get( 'Version' )
        );

        // Compiled Tailwind output
        wp_enqueue_style(
            'reaganmahinay-output',
            get_template_directory_uri() . '/assets/css/output.css',
            [ 'reaganmahinay-style' ],
            wp_get_theme()->get( 'Version' )
        );
    }

    /**
     * Register widget areas / sidebars.
     */
    public static function register_sidebars(): void {
        register_sidebar( [
            'name'          => __( 'Primary Sidebar', 'reaganmahinay' ),
            'id'            => 'primary-sidebar',
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        ] );
    }
}

ThemeSetup::init();
