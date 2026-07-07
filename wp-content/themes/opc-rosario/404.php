<?php get_header(); ?>

<main class="container page-content" style="text-align:center;padding:80px 0;">
    <h1><?php _e('Página no encontrada', 'opc-rosario'); ?></h1>
    <p><?php _e('La página que buscas no existe.', 'opc-rosario'); ?></p>
    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn"><?php _e('Volver al inicio', 'opc-rosario'); ?></a>
</main>

<?php get_footer(); ?>
