<?php
if (!defined('ABSPATH')) {
    exit;
}

/*
 * SEO básico: meta description, Open Graph, Twitter Card, canonical y
 * datos estructurados (JSON-LD). No hay plugin de SEO instalado, así
 * que esto se genera a mano.
 */

function er_seo_descripcion() {
    if (is_front_page()) {
        return 'Estefanía Ruiz, autora de Los secretos de la cortesana, Los secretos de las nereidas y Mangata. Los secretos de la cortesana, próximamente serie de Netflix.';
    }
    if (is_page('contacto')) {
        return 'Contacta con Estefanía Ruiz o suscríbete al Club de Cartas, una carta cada domingo con historias que nunca se atrevió a enviar.';
    }
    if (is_page('mis-libros') || is_shop()) {
        return 'Los libros de Estefanía Ruiz: Los secretos de la cortesana, Los secretos de las nereidas y Mangata, en tapa dura y de bolsillo.';
    }
    if (is_singular('product')) {
        $p = wc_get_product(get_the_ID());
        if ($p) {
            $texto = $p->get_short_description() ?: $p->get_description();
            $texto = wp_strip_all_tags($texto);
            if ($texto) {
                return wp_trim_words($texto, 30);
            }
        }
    }
    if (is_singular()) {
        if (has_excerpt()) {
            return wp_strip_all_tags(get_the_excerpt());
        }
        $contenido = wp_strip_all_tags(get_the_content());
        if ($contenido) {
            return wp_trim_words($contenido, 30);
        }
    }
    return get_bloginfo('description') ?: 'Estefanía Ruiz, autora.';
}

function er_seo_imagen() {
    if (is_singular('product')) {
        $p = wc_get_product(get_the_ID());
        if ($p && $p->get_image_id()) {
            $url = wp_get_attachment_image_url($p->get_image_id(), 'large');
            if ($url) return $url;
        }
    }
    if (is_singular() && has_post_thumbnail()) {
        $url = get_the_post_thumbnail_url(get_the_ID(), 'large');
        if ($url) return $url;
    }
    return get_theme_file_uri('assets/img/hero-retrato.jpg');
}

function er_seo_titulo() {
    if (is_front_page()) {
        return 'Estefanía Ruiz — Autora de Los secretos de la cortesana';
    }
    return wp_strip_all_tags(get_the_title()) . ' — Estefanía Ruiz';
}

remove_action('wp_head', 'rel_canonical');

add_action('wp_head', function () {
    if (is_admin()) return;

    $descripcion = er_seo_descripcion();
    $imagen = er_seo_imagen();
    $titulo = er_seo_titulo();
    $url = is_front_page() ? home_url('/') : (get_permalink() ?: home_url($_SERVER['REQUEST_URI'] ?? '/'));

    echo "\n" . '<meta name="description" content="' . esc_attr($descripcion) . '">' . "\n";
    echo '<link rel="canonical" href="' . esc_url($url) . '">' . "\n";

    echo '<meta property="og:locale" content="es_ES">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr(get_bloginfo('name')) . '">' . "\n";
    echo '<meta property="og:type" content="' . (is_singular('product') ? 'product' : 'website') . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($titulo) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($descripcion) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    echo '<meta property="og:image" content="' . esc_url($imagen) . '">' . "\n";

    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($titulo) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($descripcion) . '">' . "\n";
    echo '<meta name="twitter:image" content="' . esc_url($imagen) . '">' . "\n";

    if (is_front_page()) {
        $er_redes = [
            'https://estefanaruiz.substack.com',
            'https://www.instagram.com/estefaniaruiz/',
            'https://www.youtube.com/@soyestefaniaruiz',
            'https://www.tiktok.com/@soyestefaniaruiz',
            'https://www.facebook.com/profile.php?id=100027199347301',
            'https://www.goodreads.com/author/show/22904887.Estefan_a_Ruiz',
            'https://pin.it/4Vzupr37M',
        ];

        $persona = [
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => 'Estefanía Ruiz',
            'url' => home_url('/'),
            'image' => $imagen,
            'jobTitle' => 'Escritora',
            'sameAs' => $er_redes,
        ];
        echo '<script type="application/ld+json">' . wp_json_encode($persona) . '</script>' . "\n";

        $organizacion = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => get_bloginfo('name'),
            'url' => home_url('/'),
            'logo' => get_theme_file_uri('assets/img/logo.png'),
            'sameAs' => $er_redes,
        ];
        echo '<script type="application/ld+json">' . wp_json_encode($organizacion) . '</script>' . "\n";

        $sitio = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => get_bloginfo('name'),
            'url' => home_url('/'),
        ];
        echo '<script type="application/ld+json">' . wp_json_encode($sitio) . '</script>' . "\n";
    }

    if (is_singular('product')) {
        $p = wc_get_product(get_the_ID());
        if ($p) {
            $producto = [
                '@context' => 'https://schema.org',
                '@type' => 'Product',
                'name' => $p->get_name(),
                'image' => $imagen,
                'description' => $descripcion,
                'sku' => $p->get_sku() ?: (string) $p->get_id(),
                'offers' => [
                    '@type' => 'Offer',
                    'url' => $url,
                    'priceCurrency' => get_woocommerce_currency(),
                    'price' => $p->get_price(),
                    'availability' => $p->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                ],
            ];
            echo '<script type="application/ld+json">' . wp_json_encode($producto) . '</script>' . "\n";
        }
    }
}, 5);
