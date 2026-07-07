<?php

define('OPC_THEME_VERSION', '1.0.0');

function opc_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));

    register_nav_menus(array(
        'primary' => __('Menú Principal', 'opc-rosario'),
        'social'  => __('Redes Sociales', 'opc-rosario'),
    ));
}
add_action('after_setup_theme', 'opc_setup');

function opc_scripts() {
    wp_enqueue_style('opc-main', get_template_directory_uri() . '/assets/css/main.css', array(), OPC_THEME_VERSION);
    wp_enqueue_script('opc-main', get_template_directory_uri() . '/assets/js/main.js', array(), OPC_THEME_VERSION, true);
}
add_action('wp_enqueue_scripts', 'opc_scripts');

function opc_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'opc-rosario'),
        'id'            => 'sidebar-1',
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'opc_widgets_init');

function opc_customize_register($wp_customize) {
    $wp_customize->add_section('opc_home', array(
        'title'    => __('Portada OPC', 'opc-rosario'),
        'priority' => 130,
    ));

    $wp_customize->add_setting('opc_hero_title', array('default' => 'Observatorio de Políticas Culturales de Rosario'));
    $wp_customize->add_control('opc_hero_title', array(
        'label'   => __('Título hero', 'opc-rosario'),
        'section' => 'opc_home',
    ));

    $wp_customize->add_setting('opc_hero_text', array('default' => 'Un espacio de investigación, análisis, formación y debate del sector cultural rosarino.'));
    $wp_customize->add_control('opc_hero_text', array(
        'label'   => __('Texto hero', 'opc-rosario'),
        'type'    => 'textarea',
        'section' => 'opc_home',
    ));

    $wp_customize->add_setting('opc_email', array('default' => 'contacto@opcrosario.com.ar'));
    $wp_customize->add_control('opc_email', array(
        'label'   => __('Email de contacto', 'opc-rosario'),
        'section' => 'opc_home',
    ));

    $wp_customize->add_setting('opc_address', array('default' => 'Rosario, Santa Fe, Argentina'));
    $wp_customize->add_control('opc_address', array(
        'label'   => __('Dirección', 'opc-rosario'),
        'section' => 'opc_home',
    ));
}
add_action('customize_register', 'opc_customize_register');

function opc_social_fallback() {
    echo '<ul class="menu">';
    $socials = array(
        'facebook'  => 'https://facebook.com/',
        'youtube'   => 'https://youtube.com/',
        'instagram' => 'https://instagram.com/',
        'linkedin'  => 'https://linkedin.com/',
    );
    foreach ($socials as $name => $url) {
        echo '<li><a href="' . esc_url($url) . '" target="_blank" rel="noopener">' . ucfirst($name) . '</a></li>';
    }
    echo '</ul>';
}

function opc_menu_fallback() {
    wp_page_menu(array(
        'menu_class' => 'menu',
        'depth'      => 2,
    ));
}
