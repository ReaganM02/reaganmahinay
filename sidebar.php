<aside id="sidebar" role="complementary">
    <?php if ( is_active_sidebar( 'primary-sidebar' ) ) : ?>
        <?php dynamic_sidebar( 'primary-sidebar' ); ?>
    <?php else : ?>
        <p>Hello World — sidebar placeholder.</p>
    <?php endif; ?>
</aside>
