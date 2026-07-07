<?php get_header(); ?>

<main class="container page-content">
    <?php if (have_posts()) : ?>
        <header class="archive-header">
            <h1><?php printf(__('Resultados de búsqueda: %s', 'opc-rosario'), get_search_query()); ?></h1>
        </header>
        <div class="posts-grid">
            <?php while (have_posts()) : the_post(); ?>
                <article <?php post_class('post-card'); ?>>
                    <?php if (has_post_thumbnail()) : ?>
                        <a href="<?php the_permalink(); ?>" class="post-card-thumb">
                            <?php the_post_thumbnail('medium'); ?>
                        </a>
                    <?php endif; ?>
                    <div class="post-card-body">
                        <?php the_title('<h2 class="post-card-title"><a href="' . esc_url(get_permalink()) . '">', '</a></h2>'); ?>
                        <div class="post-card-excerpt"><?php the_excerpt(); ?></div>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
        <?php the_posts_pagination(); ?>
    <?php else : ?>
        <h1><?php _e('Sin resultados', 'opc-rosario'); ?></h1>
        <p><?php _e('No se encontraron resultados para tu búsqueda.', 'opc-rosario'); ?></p>
        <?php get_search_form(); ?>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
