<?php get_header(); ?>

<section>
    <h1>404 — Page Not Found</h1>
    <p>Hello World — the page you are looking for does not exist.</p>
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Go back home</a>
</section>

<?php get_footer(); ?>
