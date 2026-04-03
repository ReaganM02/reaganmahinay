<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main">Skip to content</a>

<header id="site-header" role="banner">
    <nav id="site-nav" role="navigation" aria-label="Primary Navigation">
        <?php
        wp_nav_menu( [
            'theme_location' => 'primary',
            'menu_class'     => 'nav-menu',
            'container'      => false,
        ] );
        ?>
    </nav>
</header>

<main id="main" role="main">
