<?php get_header(); ?>

<main id="front-page">

    <?php
    $hero_query = new WP_Query(array(
        'posts_per_page' => 3,
        'meta_key'       => '_thumbnail_id',
    ));
    if ($hero_query->have_posts()) : ?>
    <section class="hero-slider">
        <div class="slider-track">
            <?php $i = 0; while ($hero_query->have_posts()) : $hero_query->the_post(); $i++; ?>
            <div class="slide<?php echo $i === 1 ? ' active' : ''; ?>" data-index="<?php echo $i; ?>">
                <?php the_post_thumbnail('full'); ?>
                <div class="slide-overlay">
                    <div class="container">
                        <h2><?php the_title(); ?></h2>
                        <a href="<?php the_permalink(); ?>" class="btn"><?php _e('MÁS INFORMACIÓN', 'opc-rosario'); ?></a>
                    </div>
                </div>
            </div>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
        <button class="slider-arrow prev" aria-label="Anterior"></button>
        <button class="slider-arrow next" aria-label="Siguiente"></button>
    </section>
    <?php endif; ?>

    <section class="hero-text section">
        <div class="container">
            <h2><?php echo esc_html(get_theme_mod('opc_hero_title', 'Observatorio de Políticas Culturales de Rosario')); ?></h2>
            <p><?php echo esc_html(get_theme_mod('opc_hero_text', 'Un espacio de investigación, análisis, formación y debate del sector cultural rosarino.')); ?></p>
        </div>
    </section>

    <section class="theme-areas section">
        <div class="container areas-grid">
            <?php
            $areas = array(
                array('img' => 'derechos-culturales', 'title' => 'Derechos<br>Culturales', 'link' => '#'),
                array('img' => 'movimiento-legislativo', 'title' => 'Movimiento<br>Legislativo', 'link' => '#'),
                array('img' => 'presupuesto', 'title' => 'Situación<br>Presupuestaria', 'link' => '#'),
                array('img' => 'fomento', 'title' => 'Políticas de<br>Fomento', 'link' => '#'),
                array('img' => 'compromisos', 'title' => 'Compromisos<br>Presidenciales', 'link' => '#'),
            );
            foreach ($areas as $area) : ?>
            <a href="<?php echo esc_url($area['link']); ?>" class="area-card">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/<?php echo esc_attr($area['img']); ?>.svg" alt="" loading="lazy">
                <h3><?php echo $area['title']; ?></h3>
            </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="latest-news section">
        <div class="container">
            <h2 class="section-title"><?php _e('ACTUALIDAD OPC', 'opc-rosario'); ?></h2>
            <div class="posts-grid">
                <?php
                $news_query = new WP_Query(array('posts_per_page' => 6));
                if ($news_query->have_posts()) :
                    while ($news_query->have_posts()) : $news_query->the_post(); ?>
                    <article <?php post_class('post-card'); ?>>
                        <?php if (has_post_thumbnail()) : ?>
                        <a href="<?php the_permalink(); ?>" class="post-card-thumb">
                            <?php the_post_thumbnail('medium'); ?>
                        </a>
                        <?php endif; ?>
                        <div class="post-card-body">
                            <?php the_title('<h3 class="post-card-title"><a href="' . esc_url(get_permalink()) . '">', '</a></h3>'); ?>
                            <div class="post-card-excerpt"><?php the_excerpt(); ?></div>
                        </div>
                    </article>
                    <?php endwhile;
                    wp_reset_postdata();
                endif; ?>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
