<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <div class="top-bar">
        <div class="container top-bar-inner">
            <span class="top-bar-email">
                <a href="mailto:<?php echo esc_attr(get_theme_mod('opc_email', 'contacto@opcrosario.com.ar')); ?>">
                    <?php echo esc_html(get_theme_mod('opc_email', 'contacto@opcrosario.com.ar')); ?>
                </a>
            </span>
            <nav class="social-nav" aria-label="Redes sociales">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'social',
                    'depth'          => 1,
                    'fallback_cb'    => 'opc_social_fallback',
                ));
                ?>
            </nav>
        </div>
    </div>

    <header id="masthead" class="site-header">
        <div class="container header-inner">
            <div class="site-branding">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                        <span class="site-title"><?php bloginfo('name'); ?></span>
                    </a>
                <?php endif; ?>
            </div>

            <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>

            <nav id="site-navigation" class="main-navigation">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_id'        => 'primary-menu',
                    'depth'          => 2,
                    'fallback_cb'    => 'opc_menu_fallback',
                ));
                ?>
            </nav>
        </div>
    </header>

    <div id="content" class="site-content">
