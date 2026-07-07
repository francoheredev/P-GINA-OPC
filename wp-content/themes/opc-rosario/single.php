<?php get_header(); ?>

<main class="container page-content">
    <?php while (have_posts()) : the_post(); ?>
        <article <?php post_class('single-post'); ?>>
            <h1 class="entry-title"><?php the_title(); ?></h1>
            <div class="entry-meta">
                <time datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
            </div>
            <?php if (has_post_thumbnail()) : ?>
                <div class="entry-thumb"><?php the_post_thumbnail('large'); ?></div>
            <?php endif; ?>
            <div class="entry-content"><?php the_content(); ?></div>
        </article>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
