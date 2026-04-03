<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-grey-08' ); ?>>
<?php wp_body_open(); ?>

<a class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:px-4 focus:py-2 focus:bg-white focus:text-grey-08 focus:rounded" href="#main">
    <?php esc_html_e( 'Skip to content', 'reaganmahinay' ); ?>
</a>

<?php
$logoSrc     = esc_url( '/wp-content/uploads/2026/04/estatein-logo.webp' );
$topBannerBg = esc_url( '/wp-content/uploads/2026/04/top-header-bg-scaled.webp' );
?>

<div id="site-masthead" class="sticky top-0 z-50">

    <!-- ── Announcement Bar ───────────────────────────────────── -->
    <div id="announcement-bar"
         role="region"
         aria-label="<?php esc_attr_e( 'Site announcement', 'reaganmahinay' ); ?>"
         class="relative flex items-center justify-center py-3 px-8 md:px-12 border-b border-grey-15"
         style="background-image: url('<?php echo $topBannerBg; ?>'); background-size: cover; background-position: center;">

        <p class="text-white text-xs md:text-sm text-center leading-relaxed whitespace-nowrap pr-8">
            ✦&nbsp;<?php esc_html_e( 'Discover Your Dream Property with Estatein', 'reaganmahinay' ); ?>
            <a href="#"
               class="inline-block ml-2 md:ml-4 underline underline-offset-2 hover:opacity-75 transition-opacity duration-200"
               aria-label="<?php esc_attr_e( 'Learn more about Estatein properties', 'reaganmahinay' ); ?>">
                <?php esc_html_e( 'Learn More', 'reaganmahinay' ); ?>
            </a>
        </p>

        <button id="announcement-close"
                type="button"
                class="absolute cursor-pointer right-4 top-1/2 -translate-y-1/2 text-white/70 hover:text-white bg-white/20 hover:bg-white/30 border border-white/30 rounded-full transition-colors duration-200 p-1.5"
                aria-label="<?php esc_attr_e( 'Dismiss announcement', 'reaganmahinay' ); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" class="md:w-4 md:h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>

    </div><!-- #announcement-bar -->

    <!-- ── Main Header ───────────────────────────────────────── -->
    <header id="site-header"
            role="banner"
            class="bg-grey-08 border-b border-grey-15">

        <div class="container mx-auto flex items-center justify-between px-6 py-5">

            <!-- Logo -->
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"
               class="flex items-center shrink-0 relative z-50"
               aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) . ' — ' . __( 'Home', 'reaganmahinay' ) ); ?>">
                <img src="<?php echo $logoSrc; ?>"
                     alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
                     width="150"
                     height="44"
                     loading="eager"
                     decoding="async">
            </a>

            <!-- Desktop Navigation -->
            <nav id="primary-nav"
                 role="navigation"
                 aria-label="<?php esc_attr_e( 'Primary Navigation', 'reaganmahinay' ); ?>"
                 class="hidden md:flex">
                <?php
                wp_nav_menu( [
                    'theme_location' => 'primary',
                    'menu_class'     => 'nav-menu',
                    'container'      => false,
                    'fallback_cb'    => false,
                ] );
                ?>
            </nav>

            <!-- Right Side: CTA + Hamburger -->
            <div class="flex items-center gap-3">

                <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"
                   class="hidden md:inline-flex items-center px-5 py-2.5 border border-grey-30 rounded-lg text-white text-sm hover:bg-grey-15 transition-colors duration-200">
                    <?php esc_html_e( 'Contact Us', 'reaganmahinay' ); ?>
                </a>

                <!-- Mobile hamburger -->
                <button id="nav-toggle"
                        type="button"
                        class="md:hidden flex flex-col items-end justify-center gap-[5px] p-2 cursor-pointer relative z-50"
                        aria-expanded="false"
                        aria-controls="overlay-menu"
                        aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'reaganmahinay' ); ?>">
                    <span class="block w-6 h-[2px] bg-white rounded-full transition-all duration-300 ease-in-out"></span>
                    <span class="block w-6 h-[2px] bg-white rounded-full transition-all duration-300 ease-in-out"></span>
                    <span class="block w-4 h-[2px] bg-white rounded-full transition-all duration-300 ease-in-out"></span>
                </button>

            </div>

        </div>

    </header><!-- #site-header -->

</div><!-- #site-masthead -->

<!-- ── Fullscreen Overlay Menu ────────────────────────────── -->
<div id="overlay-menu"
     role="dialog"
     aria-modal="true"
     aria-label="<?php esc_attr_e( 'Mobile Navigation', 'reaganmahinay' ); ?>"
     aria-hidden="true">

    <nav class="overlay-nav"
         role="navigation"
         aria-label="<?php esc_attr_e( 'Overlay Navigation', 'reaganmahinay' ); ?>">

        <?php
        wp_nav_menu( [
            'theme_location' => 'primary',
            'menu_class'     => 'overlay-nav-menu',
            'container'      => false,
            'fallback_cb'    => false,
        ] );
        ?>

        <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"
           class="overlay-contact-btn">
            <?php esc_html_e( 'Contact Us', 'reaganmahinay' ); ?>
        </a>

    </nav>

</div><!-- #overlay-menu -->

<main id="main" role="main">
