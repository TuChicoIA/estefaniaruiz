<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<?php
function er_producto_por_slug($slug) {
    $post = get_page_by_path($slug, OBJECT, 'product');
    if (!$post || !function_exists('wc_get_product')) return null;
    return wc_get_product($post->ID);
}

/* Portadas planas (mismo recurso que la Home) por slug; si no hay, se usa la foto real del producto. */
$er_portadas_planas = [
    'los-secretos-de-la-cortesana'       => 'portada-cortesana.jpg',
    'los-secretos-de-las-nereidas'       => 'portada-nereidas.jpg',
    'mangata'                            => 'portada-mangata.jpg',
    'pack-bolsillo-cortesana-nereidas'    => 'portada-pack.png',
];
function er_portada_producto($p, $planas) {
    $slug = $p->get_slug();
    if (isset($planas[$slug])) return get_theme_file_uri('assets/img/' . $planas[$slug]);
    return get_the_post_thumbnail_url($p->get_id(), 'full');
}

$er_destacado = er_producto_por_slug('los-secretos-de-la-cortesana');

$er_carrusel = [
    ['slug' => 'los-secretos-de-las-nereidas', 'formato' => 'Tapa blanda', 'gancho' => ['La continuación que todas esperaban.', 'El regreso de Julia a Palacio.']],
    ['slug' => 'mangata', 'formato' => 'Tapa blanda', 'gancho' => ['Un thriller oscuro y muy distinto.', 'Nada es lo que parece.']],
    ['slug' => 'pack-bolsillo-cortesana-nereidas', 'formato' => 'Bolsillo', 'gancho' => ['Las dos novelas en edición de bolsillo.', 'Para empezar o completar la colección.']],
];
?>

<section class="er-tienda-hero">
    <?php if ($er_destacado) : ?>
    <div class="er-tienda-hero__portada">
        <img src="<?php echo esc_url(er_portada_producto($er_destacado, $er_portadas_planas)); ?>" alt="Portada de <?php echo esc_attr($er_destacado->get_name()); ?>">
    </div>
    <div class="er-tienda-hero__info">
        <div class="lbl">Lo más vendido</div>
        <h1 class="serif"><?php echo esc_html($er_destacado->get_name()); ?></h1>
        <p class="er-tienda-hero__desc"><?php echo wp_kses_post($er_destacado->get_short_description()); ?></p>
        <div class="er-tienda-hero__precio"><?php echo wp_kses_post($er_destacado->get_price_html()); ?></div>
        <a class="btn" href="<?php echo esc_url($er_destacado->add_to_cart_url()); ?>">Añadir al carrito</a>
    </div>
    <?php endif; ?>
    <a class="er-tienda-hero__scroll" href="#carrusel" aria-label="Seguir bajando">↓</a>
</section>

<div class="er-libros__cabecera er-marquee er-reveal">
    <div class="er-marquee__track">
        <?php for ($i = 0; $i < 6; $i++) : ?>
        <span class="er-marquee__item">
            <span class="serif">Consigue mis libros con dedicatoria personalizada</span>
            <a href="#" class="lbl">Ir a tienda</a>
        </span>
        <?php endfor; ?>
    </div>
</div>

<section class="er-tienda-carrusel" id="carrusel">
    <button class="er-tienda-carrusel__flecha er-tienda-carrusel__flecha--izq" type="button" aria-label="Anteriores">‹</button>
    <div class="er-tienda-carrusel__track">
        <?php foreach ($er_carrusel as $item) :
            $p = er_producto_por_slug($item['slug']);
            if (!$p) continue;
        ?>
        <article class="er-libro">
            <img class="er-libro__portada" src="<?php echo esc_url(er_portada_producto($p, $er_portadas_planas)); ?>" alt="Portada de <?php echo esc_attr($p->get_name()); ?>">
            <h3 class="serif"><?php echo esc_html($p->get_name()); ?></h3>
            <div class="er-libro__precio">
                <span><?php echo wp_kses_post($p->get_price_html()); ?></span>
                <span><?php echo esc_html($item['formato']); ?></span>
            </div>
            <div class="er-libro__gancho">
                <div><?php echo esc_html($item['gancho'][0]); ?></div>
                <div><?php echo esc_html($item['gancho'][1]); ?></div>
            </div>
            <a class="btn" href="<?php echo esc_url($p->add_to_cart_url()); ?>">Añadir al carrito</a>
        </article>
        <?php endforeach; ?>
        <article class="er-libro er-libro--proximamente">
            <img class="er-libro__portada" src="<?php echo esc_url(get_theme_file_uri('assets/img/portada-monteros.jpg')); ?>" alt="Portada de Los secretos de los Monteros">
            <h3 class="serif">Los secretos de los Monteros</h3>
            <div class="er-libro__precio">
                <span>Próximamente</span>
                <span>Tapa blanda</span>
            </div>
            <div class="er-libro__gancho">
                <div>La nueva novela de Estefanía Ruiz.</div>
                <div>Disponible muy pronto.</div>
            </div>
            <a class="btn btn-verde" href="#">Próximamente</a>
        </article>
    </div>
    <button class="er-tienda-carrusel__flecha er-tienda-carrusel__flecha--der" type="button" aria-label="Siguientes">›</button>
</section>

<section class="er-faq">
    <div class="er-faq__cabecera">
        <h2 class="er-faq__titulo">
            <span class="er-faq__titulo-a">Preguntas</span>
            <span class="er-faq__titulo-b">frecuentes</span>
        </h2>
        <p class="er-faq__intro">Aquí encontrarás respuesta a las dudas más habituales. Si tienes alguna otra pregunta, puedes escribirme directamente o consultar nuestras condiciones de venta y devolución.</p>
        <div class="er-faq__botones">
            <a class="btn" href="<?php echo esc_url(home_url('/contacto/')); ?>">Contacto</a>
            <a class="btn btn-verde" href="<?php echo esc_url(home_url('/legal/#condiciones-de-venta')); ?>">Condiciones de venta</a>
        </div>
    </div>
    <div class="er-faq__lista">
        <?php
        $er_faq = [
            ['p' => '¿Puedo personalizar la dedicatoria del libro?', 'r' => 'Sí, en el carrito puedes añadir el nombre o la frase que quieras y la incluiré escrita a mano en el ejemplar antes de enviarlo.'],
            ['p' => '¿Cuánto tarda en llegar el pedido?', 'r' => 'El envío a Península suele tardar entre 3 y 5 días laborables desde que se confirma el pago.'],
            ['p' => '¿Hacéis envíos a Canarias, Baleares o fuera de España?', 'r' => 'Por ahora el envío está disponible solo para la Península.'],
            ['p' => '¿Puedo devolver un libro si no me convence?', 'r' => 'Sí, dispones de 14 días desde la recepción para solicitar la devolución, según nuestras condiciones de venta.'],
            ['p' => '¿El pack de bolsillo incluye dedicatoria en ambos libros?', 'r' => 'Sí, puedes pedir dedicatoria personalizada para cada uno de los dos libros del pack.'],
        ];
        foreach ($er_faq as $item) : ?>
        <details class="er-faq__item">
            <summary><?php echo esc_html($item['p']); ?></summary>
            <p><?php echo esc_html($item['r']); ?></p>
        </details>
        <?php endforeach; ?>
    </div>
</section>

<?php get_footer(); ?>
