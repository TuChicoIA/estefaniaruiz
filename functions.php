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
    wp_enqueue_style('estefania-ruiz-style', get_stylesheet_uri(), [], wp_get_theme()->get('Version'));
}
add_action('wp_enqueue_scripts', 'estefania_ruiz_assets');
