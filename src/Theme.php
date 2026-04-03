<?php

namespace ReaganMahinay;

/**
 * Theme — bootstraps and manages all theme initialization and settings.
 */
class Theme {

    private const TEXT_DOMAIN = 'reaganmahinay';

    /**
     * Entry point. Call once from functions.php.
     */
    public static function boot(): void {
        self::registerHooks();
    }

    /**
     * Bind all WordPress action hooks.
     */
    private static function registerHooks(): void {
        add_action( 'after_setup_theme', [ self::class, 'registerThemeSupports' ] );
        add_action( 'after_setup_theme', [ self::class, 'registerNavMenus' ] );
        add_action( 'after_setup_theme', [ self::class, 'registerImageSizes' ] );
        add_action( 'wp_head', [ self::class, 'preloadFonts' ], 1 );
        add_action( 'wp_enqueue_scripts', [ self::class, 'enqueueStyles' ] );
        add_action( 'wp_enqueue_scripts', [ self::class, 'enqueueScripts' ] );
        add_action( 'widgets_init', [ self::class, 'registerSidebars' ] );
    }

    /**
     * Declare theme feature support for core WordPress features.
     */
    public static function registerThemeSupports(): void {
        add_theme_support( 'title-tag' );
        add_theme_support( 'post-thumbnails' );
        add_theme_support( 'customize-selective-refresh-widgets' );
        add_theme_support( 'html5', [
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
        ] );
    }

    /**
     * Register navigation menu locations.
     */
    public static function registerNavMenus(): void {
        register_nav_menus( [
            'primary' => __( 'Primary Navigation', self::TEXT_DOMAIN ),
            'footer'  => __( 'Footer Navigation', self::TEXT_DOMAIN ),
        ] );
    }

    /**
     * Register custom image sizes beyond WordPress defaults.
     */
    public static function registerImageSizes(): void {
        add_image_size( 'theme-featured', 1200, 600, true );
        add_image_size( 'theme-card', 600, 400, true );
    }

    /**
     * Preload critical font files for faster rendering.
     * Runs at wp_head priority 1 to output before other resources.
     */
    public static function preloadFonts(): void {
        $fontBaseUrl = get_template_directory_uri() . '/assets/fonts/';
        $preloadFonts = [
            'Urbanist-Regular.woff2',
            'Urbanist-Bold.woff2',
        ];

        foreach ( $preloadFonts as $fontFile ) {
            echo '<link rel="preload" href="' . esc_url( $fontBaseUrl . $fontFile ) . '"'
                . ' as="font" type="font/woff2" crossorigin="anonymous">' . "\n";
        }
    }

    /**
     * Enqueue all front-end stylesheets.
     * Scripts should be added here too when required.
     */
    public static function enqueueStyles(): void {
        $version = wp_get_theme()->get( 'Version' );

        wp_enqueue_style(
            'reaganmahinay-style',
            get_stylesheet_uri(),
            [],
            $version
        );

        wp_enqueue_style(
            'reaganmahinay-tailwind',
            get_template_directory_uri() . '/assets/css/output.css',
            [ 'reaganmahinay-style' ],
            $version
        );
    }

    /**
     * Enqueue all front-end scripts.
     */
    public static function enqueueScripts(): void {
        wp_enqueue_script(
            'reaganmahinay-header',
            get_template_directory_uri() . '/assets/js/header.js',
            [],
            wp_get_theme()->get( 'Version' ),
            [ 'strategy' => 'defer', 'in_footer' => true ]
        );
    }

    /**
     * Register widget areas (sidebars).
     */
    public static function registerSidebars(): void {
        register_sidebar( [
            'name'          => __( 'Primary Sidebar', self::TEXT_DOMAIN ),
            'id'            => 'primary-sidebar',
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        ] );
    }
}
