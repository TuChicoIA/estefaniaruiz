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
    wp_enqueue_script('estefania-ruiz-colibri-cursor', get_theme_file_uri('assets/js/colibri-cursor.js'), [], wp_get_theme()->get('Version'), true);
    wp_enqueue_script('estefania-ruiz-historia-ajustar', get_theme_file_uri('assets/js/historia-ajustar.js'), [], wp_get_theme()->get('Version'), true);
    wp_enqueue_script('estefania-ruiz-netflix-video', get_theme_file_uri('assets/js/netflix-video.js'), [], wp_get_theme()->get('Version'), true);
    wp_enqueue_script('estefania-ruiz-ficha-tabs', get_theme_file_uri('assets/js/ficha-tabs.js'), [], wp_get_theme()->get('Version'), true);
}
add_action('wp_enqueue_scripts', 'estefania_ruiz_assets');

function er_producto_por_slug($slug) {
    $post = get_page_by_path($slug, OBJECT, 'product');
    if (!$post || !function_exists('wc_get_product')) return null;
    return wc_get_product($post->ID);
}

/* Portadas planas (recurso propio) por slug; si no hay, se usa la foto real del producto. */
function er_portadas_planas() {
    return [
        'los-secretos-de-la-cortesana'                      => 'portada-cortesana.jpg',
        'los-secretos-de-las-nereidas'                      => 'portada-nereidas.jpg',
        'mangata'                                            => 'portada-mangata.jpg',
        'pack-bolsillo-cortesana-nereidas'                  => 'portada-pack.png',
        'los-secretos-de-la-cortesana-edicion-de-bolsillo'  => 'portada-cortesana.jpg',
        'los-secretos-de-las-nereidas-edicion-de-bolsillo'  => 'portada-nereidas.jpg',
    ];
}
function er_portada_producto($p) {
    $slug = $p->get_slug();
    $planas = er_portadas_planas();
    if (isset($planas[$slug])) return get_theme_file_uri('assets/img/' . $planas[$slug]);
    return get_the_post_thumbnail_url($p->get_id(), 'full');
}

/* Texto "Añadir por X €" a partir del precio real del producto. */
function er_boton_precio($p) {
    $precio = html_entity_decode(wp_strip_all_tags(wc_price($p->get_price())), ENT_QUOTES, 'UTF-8');
    return 'Añadir por ' . $precio;
}
