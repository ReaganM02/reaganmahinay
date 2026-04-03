<?php get_header(); ?>

<section>
    <h1><?php the_archive_title(); ?></h1>

    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <div><?php the_excerpt(); ?></div>
        </article>
    <?php endwhile; else : ?>
        <p>Hello World — no posts found.</p>
    <?php endif; ?>
</section>

<?php get_footer(); ?>
