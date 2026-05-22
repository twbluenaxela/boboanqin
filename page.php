<?php
get_header();
?>
<main class="site-main">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <?php if ( ! is_front_page() ) : ?>
                <header class="entry-header" style="max-width:1200px;margin:40px auto;padding:0 40px;">
                    <h1><?php echo esc_html( get_the_title() ); ?></h1>
                </header>
            <?php endif; ?>
            <div class="entry-content">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
