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
    wp_enqueue_script('estefania-ruiz-home', get_theme_file_uri('assets/js/home.js'), [], wp_get_theme()->get('Version'), true);
    wp_enqueue_script('estefania-ruiz-colibri-cursor', get_theme_file_uri('assets/js/colibri-cursor.js'), [], wp_get_theme()->get('Version'), true);
    wp_enqueue_script('estefania-ruiz-historia-ajustar', get_theme_file_uri('assets/js/historia-ajustar.js'), [], wp_get_theme()->get('Version'), true);
    wp_enqueue_script('estefania-ruiz-netflix-video', get_theme_file_uri('assets/js/netflix-video.js'), [], wp_get_theme()->get('Version'), true);
    wp_enqueue_script('estefania-ruiz-ficha-tabs', get_theme_file_uri('assets/js/ficha-tabs.js'), [], wp_get_theme()->get('Version'), true);
    wp_enqueue_script('estefania-ruiz-formularios', get_theme_file_uri('assets/js/formularios.js'), [], wp_get_theme()->get('Version'), true);
    wp_enqueue_script('estefania-ruiz-reserva-monteros', get_theme_file_uri('assets/js/reserva-monteros.js'), [], wp_get_theme()->get('Version'), true);
    wp_enqueue_script('estefania-ruiz-cookies', get_theme_file_uri('assets/js/cookies.js'), [], wp_get_theme()->get('Version'), true);
    if (function_exists('WC')) {
        wp_enqueue_script('estefania-ruiz-mini-cart', get_theme_file_uri('assets/js/mini-cart.js'), [], wp_get_theme()->get('Version'), true);
        wp_localize_script('estefania-ruiz-mini-cart', 'erMiniCart', [
            'ajaxUrl' => esc_url_raw(WC_AJAX::get_endpoint('add_to_cart')),
            'cartUrl' => esc_url_raw(wc_get_cart_url()),
            'checkoutUrl' => esc_url_raw(wc_get_checkout_url()),
        ]);
    }
    if (function_exists('is_cart') && is_cart()) {
        wp_enqueue_script('estefania-ruiz-cart-legal', get_theme_file_uri('assets/js/cart-legal.js'), [], wp_get_theme()->get('Version'), true);
    }
    if (is_page('mis-libros')) {
        wp_enqueue_script('estefania-ruiz-tienda-slider', get_theme_file_uri('assets/js/tienda-slider.js'), [], wp_get_theme()->get('Version'), true);
    }
    if (is_page('contacto')) {
        wp_enqueue_script('estefania-ruiz-contacto-acordeon', get_theme_file_uri('assets/js/contacto-acordeon.js'), [], wp_get_theme()->get('Version'), true);
    }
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
        'pack-bolsillo-cortesana-nereidas'                  => 'portada-pack.webp',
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

/*
 * Copy editorial (formato y gancho de dos líneas) para los productos ya curados.
 * Un producto nuevo que no esté aquí se genera automáticamente a partir de sus propios datos
 * (atributo "Formato" y descripción corta); no hace falta tocar este archivo para que aparezca.
 */
function er_carrusel_copy() {
    return [
        'los-secretos-de-la-cortesana' => ['formato' => 'Tapa blanda', 'picante' => 4, 'gancho' => ['El bestseller que lo empezó todo.', 'Próximamente en Netflix.']],
        'los-secretos-de-las-nereidas' => ['formato' => 'Tapa blanda', 'picante' => 3, 'gancho' => ['La continuación que todas esperaban.', 'El regreso de Julia a Palacio.']],
        'mangata' => ['formato' => 'Tapa blanda', 'picante' => 4, 'gancho' => ['Un thriller oscuro y muy distinto.', 'Nada es lo que parece.']],
        'pack-bolsillo-cortesana-nereidas' => ['formato' => 'Bolsillo', 'picante' => 4, 'gancho' => ['Las dos novelas en edición de bolsillo.', 'Para empezar o completar la colección.']],
        'los-secretos-de-la-cortesana-edicion-de-bolsillo' => ['formato' => 'Bolsillo', 'picante' => 4, 'gancho' => ['Edición revisada por la autora.', 'Para llevarla a cualquier parte.']],
        'los-secretos-de-las-nereidas-edicion-de-bolsillo' => ['formato' => 'Bolsillo', 'picante' => 3, 'gancho' => ['La continuación, en bolsillo.', 'Para llevarla a cualquier parte.']],
    ];
}

/* Formato de un producto: copy editorial > atributo "Formato" de WooCommerce > valor por defecto. */
function er_formato_producto($p) {
    $copy = er_carrusel_copy();
    $slug = $p->get_slug();
    if (isset($copy[$slug]['formato'])) return $copy[$slug]['formato'];
    $attr = $p->get_attribute('formato');
    return $attr ? $attr : 'Tapa blanda';
}

/* Nivel de contenido erótico (0-4 guindillas) mostrado junto al formato en los carruseles de libro. */
function er_picante_producto($p) {
    $copy = er_carrusel_copy();
    $slug = $p->get_slug();
    return isset($copy[$slug]['picante']) ? (int) $copy[$slug]['picante'] : 0;
}

/* Gancho de dos líneas: copy editorial > resumen automático de la descripción corta. */
function er_gancho_producto($p) {
    $copy = er_carrusel_copy();
    $slug = $p->get_slug();
    if (isset($copy[$slug]['gancho'])) return $copy[$slug]['gancho'];
    $texto = trim(wp_strip_all_tags($p->get_short_description()));
    $frases = $texto ? preg_split('/(?<=[.!?])\s+/', $texto, 3, PREG_SPLIT_NO_EMPTY) : [];
    return [$frases[0] ?? 'Descúbrelo en la tienda.', $frases[1] ?? ''];
}

/* Categorías de WooCommerce del producto (slugs separados por espacio), usadas por el filtro del carrusel. */
function er_categoria_producto($p) {
    $terms = wp_get_post_terms($p->get_id(), 'product_cat', ['fields' => 'slugs']);
    return is_array($terms) ? implode(' ', $terms) : '';
}

/*
 * Productos publicados para los carruseles de tienda (home y Mis libros).
 * La categoría de cada uno sale de "Productos > Categorías" en WordPress: para que un
 * producto nuevo aparezca en el filtro correcto (Saga cortesana / Packs / Otros) basta con
 * asignarle esa categoría al crear su ficha, sin tocar código.
 */
function er_carrusel_productos() {
    if (!function_exists('wc_get_products')) return [];
    $productos = wc_get_products(['status' => 'publish', 'limit' => -1, 'orderby' => 'menu_order', 'order' => 'ASC']);
    $items = [];
    foreach ($productos as $p) {
        $items[] = [
            'slug' => $p->get_slug(),
            'formato' => er_formato_producto($p),
            'picante' => er_picante_producto($p),
            'categoria' => er_categoria_producto($p),
            'gancho' => er_gancho_producto($p),
        ];
    }
    return $items;
}

/* La tienda real del sitio es Mis libros; la página "Shop" de WooCommerce no se usa. */
add_filter('woocommerce_get_shop_page_permalink', function () {
    return home_url('/mis-libros/');
});
add_action('template_redirect', function () {
    if (function_exists('is_shop') && is_shop()) {
        wp_safe_redirect(home_url('/mis-libros/'), 301);
        exit;
    }
});

require get_theme_file_path('inc/seguridad-seo.php');
require get_theme_file_path('inc/formularios.php');
require get_theme_file_path('inc/cookies.php');
require get_theme_file_path('inc/seo.php');
require get_theme_file_path('inc/dedicatoria.php');
require get_theme_file_path('inc/newsletter-popup.php');
require get_theme_file_path('inc/mailpoet-confirmacion.php');
