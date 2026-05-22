<?php
/**
 * Fallback template – redirects to the front-page for a static front page,
 * otherwise shows a basic post loop.
 */

get_header();
?>

<main style="max-width:1200px;margin:60px auto;padding:0 40px;">
    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'mb-8' ); ?>>
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <div><?php the_excerpt(); ?></div>
            </article>
        <?php endwhile; ?>
    <?php else : ?>
        <p>目前沒有文章。</p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
