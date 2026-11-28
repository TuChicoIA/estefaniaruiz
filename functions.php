<?php
if (!defined('ABSPATH')) {
    exit;
}

function estefania_ruiz_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);
    add_theme_support('woocommerce');
}
add_action('after_setup_theme', 'estefania_ruiz_setup');

function estefania_ruiz_assets() {
    wp_enqueue_style('estefania-ruiz-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500&display=swap', [], null);
    wp_enqueue_style('estefania-ruiz-style', get_stylesheet_uri(), ['estefania-ruiz-fonts'], wp_get_theme()->get('Version'));
    wp_enqueue_script('estefania-ruiz-home', get_theme_file_uri('assets/js/home.js'), [], wp_get_theme()->get('Version'), true);
    wp_enqueue_script('estefania-ruiz-hero-scroll', get_theme_file_uri('assets/js/hero-scroll.js'), [], wp_get_theme()->get('Version'), true);
    wp_enqueue_script('estefania-ruiz-colibri-cursor', get_theme_file_uri('assets/js/colibri-cursor.js'), [], wp_get_theme()->get('Version'), true);
    wp_enqueue_script('estefania-ruiz-historia-ajustar', get_theme_file_uri('assets/js/historia-ajustar.js'), [], wp_get_theme()->get('Version'), true);
    wp_enqueue_script('estefania-ruiz-netflix-video', get_theme_file_uri('assets/js/netflix-video.js'), [], wp_get_theme()->get('Version'), true);
}
add_action('wp_enqueue_scripts', 'estefania_ruiz_assets');
