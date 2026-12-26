<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<?php
$er_destacado = er_producto_por_slug('los-secretos-de-la-cortesana');
$er_pack = er_producto_por_slug('pack-bolsillo-cortesana-nereidas');
$er_carrusel = er_carrusel_productos();
?>

<main id="main">
<section class="er-tienda-slider">
    <div class="er-tienda-slider__viewport">

        <?php if ($er_destacado) : ?>
        <article class="er-tienda-slider__slide is-active" data-slide="0">
            <img class="er-ornamento er-ornamento--tienda" src="<?php echo esc_url(get_theme_file_uri('assets/img/ornamento-mis-libros.svg')); ?>" alt="" aria-hidden="true">
            <img class="er-ornamento er-ornamento--tienda-derecha" src="<?php echo esc_url(get_theme_file_uri('assets/img/ornamento-mis-libros.svg')); ?>" alt="" aria-hidden="true">
            <img class="er-tienda-slider__nube er-tienda-slider__nube--izq" src="<?php echo esc_url(get_theme_file_uri('assets/img/nube2.png')); ?>" alt="" aria-hidden="true">
            <img class="er-tienda-slider__nube er-tienda-slider__nube--der" src="<?php echo esc_url(get_theme_file_uri('assets/img/nubes.png')); ?>" alt="" aria-hidden="true">
            <a class="er-tienda-slider__portada er-reveal" href="<?php echo esc_url($er_destacado->get_permalink()); ?>">
                <img src="<?php echo esc_url(get_theme_file_uri('assets/img/portada-cortesana-3d.png')); ?>" alt="Portada de <?php echo esc_attr($er_destacado->get_name()); ?>">
            </a>
            <div class="er-tienda-slider__info er-reveal-stagger">
                <div class="lbl">Lo más vendido</div>
                <h1 class="serif"><a href="<?php echo esc_url($er_destacado->get_permalink()); ?>"><?php echo esc_html($er_destacado->get_name()); ?></a></h1>
                <p class="er-tienda-slider__desc"><?php
                $er_desc_destacado = wp_kses_post($er_destacado->get_short_description());
                // En móvil/tablet el texto es muy largo: se oculta esta frase por CSS (ver .er-oculto-tactil).
                $er_frase_larga = 'En una corte donde cada secreto se paga caro, descubrirá que a través del placer una mujer puede ser libre.';
                $er_desc_destacado = str_replace($er_frase_larga, '<span class="er-oculto-tactil">' . $er_frase_larga . '</span>', $er_desc_destacado);
                echo $er_desc_destacado;
                ?></p>
                <div class="er-tienda-slider__botones">
                    <a class="btn btn-verde" href="<?php echo esc_url($er_destacado->get_permalink()); ?>" aria-label="Ver ficha de <?php echo esc_attr($er_destacado->get_name()); ?>">Ver ficha</a>
                    <a class="btn btn-comprar" href="<?php echo esc_url($er_destacado->add_to_cart_url()); ?>"><?php echo esc_html(er_boton_precio($er_destacado)); ?></a>
                </div>
            </div>
        </article>
        <?php endif; ?>

        <?php if ($er_pack) : ?>
        <article class="er-tienda-slider__slide" data-slide="1">
            <img class="er-ornamento er-ornamento--tienda" src="<?php echo esc_url(get_theme_file_uri('assets/img/ornamento-mis-libros.svg')); ?>" alt="" aria-hidden="true">
            <img class="er-ornamento er-ornamento--tienda-derecha" src="<?php echo esc_url(get_theme_file_uri('assets/img/ornamento-mis-libros.svg')); ?>" alt="" aria-hidden="true">
            <img class="er-tienda-slider__nube er-tienda-slider__nube--izq" src="<?php echo esc_url(get_theme_file_uri('assets/img/nube2.png')); ?>" alt="" aria-hidden="true">
            <img class="er-tienda-slider__nube er-tienda-slider__nube--der" src="<?php echo esc_url(get_theme_file_uri('assets/img/nubes.png')); ?>" alt="" aria-hidden="true">
            <a class="er-tienda-slider__portada er-tienda-slider__portada--foto" href="<?php echo esc_url($er_pack->get_permalink()); ?>">
                <img src="<?php echo esc_url(get_theme_file_uri('assets/img/pack-foto.webp')); ?>" alt="Estefanía Ruiz con los dos libros del pack de bolsillo">
            </a>
            <div class="er-tienda-slider__info">
                <div class="lbl">El pack completo</div>
                <h2 class="serif"><a href="<?php echo esc_url($er_pack->get_permalink()); ?>">Pack edición de bolsillo</a></h2>
                <p class="er-tienda-slider__desc">Julia cae, y con ella arrastra a todo palacio. <em>Los secretos de la cortesana</em> y <em>Los secretos de las nereidas</em>, juntas en edición de bolsillo: toda la historia a tu alcance, para ponerte al día antes de que se estrene <em>Los secretos de los Monteros</em>.</p>
                <div class="er-tienda-slider__botones">
                    <a class="btn btn-verde" href="<?php echo esc_url($er_pack->get_permalink()); ?>" aria-label="Ver ficha del pack de bolsillo">Ver ficha</a>
                    <a class="btn btn-comprar" href="<?php echo esc_url($er_pack->add_to_cart_url()); ?>"><?php echo esc_html(er_boton_precio($er_pack)); ?></a>
                </div>
            </div>
        </article>
        <?php endif; ?>

        <article class="er-tienda-slider__slide" data-slide="2">
            <img class="er-ornamento er-ornamento--tienda" src="<?php echo esc_url(get_theme_file_uri('assets/img/ornamento-mis-libros.svg')); ?>" alt="" aria-hidden="true">
            <img class="er-ornamento er-ornamento--tienda-derecha" src="<?php echo esc_url(get_theme_file_uri('assets/img/ornamento-mis-libros.svg')); ?>" alt="" aria-hidden="true">
            <img class="er-tienda-slider__nube er-tienda-slider__nube--izq" src="<?php echo esc_url(get_theme_file_uri('assets/img/nube2.png')); ?>" alt="" aria-hidden="true">
            <img class="er-tienda-slider__nube er-tienda-slider__nube--der" src="<?php echo esc_url(get_theme_file_uri('assets/img/nubes.png')); ?>" alt="" aria-hidden="true">
            <a class="er-tienda-slider__portada" href="#">
                <img src="<?php echo esc_url(get_theme_file_uri('assets/img/portada-monteros.jpg')); ?>" alt="Portada de Los secretos de los Monteros">
            </a>
            <div class="er-tienda-slider__info">
                <div class="lbl">Próximamente</div>
                <h2 class="serif"><a href="#">Los secretos de los Monteros</a></h2>
                <p class="er-tienda-slider__desc">Julia regresa a Madrid dispuesta a enfrentarse al pasado que dejó atrás. En una corte donde el amor, el poder y la traición se entrelazan, nadie está a salvo. A la venta el 18 de marzo. Ficha e información, próximamente disponibles.</p>
                <div class="er-tienda-slider__botones">
                    <a class="btn" href="#" aria-label="Ver ficha de Los secretos de los Monteros">Ver ficha</a>
                    <a class="btn btn-verde" href="https://www.amazon.es/Los-secretos-Monteros-cortesana-SUMA/dp/B0HS8BFV6L/" target="_blank" rel="noopener">Preventa</a>
                </div>
            </div>
        </article>

    </div>

    <div class="er-tienda-slider__dots" role="tablist" aria-label="Diapositivas destacadas">
        <button type="button" class="is-active" role="tab" aria-selected="true" aria-label="Diapositiva 1"></button>
        <button type="button" role="tab" aria-selected="false" aria-label="Diapositiva 2"></button>
        <button type="button" role="tab" aria-selected="false" aria-label="Diapositiva 3"></button>
    </div>

    <a class="er-tienda-hero__scroll" href="#carrusel" aria-label="Seguir bajando">↓</a>
</section>

<div class="er-libros__cabecera er-marquee er-reveal">
    <div class="er-marquee__track" aria-hidden="true">
        <?php for ($i = 0; $i < 6; $i++) : ?>
        <span class="er-marquee__item">
            <span class="serif">Tu ejemplar, dedicado a mano por mí</span>
            <a href="#carrusel" class="lbl" tabindex="-1">Ir a tienda</a>
        </span>
        <?php endfor; ?>
    </div>
</div>

<?php get_template_part('template-parts/tienda-carrusel', null, ['er_carrusel' => $er_carrusel]); ?>

<section class="er-faq">
    <div class="er-faq__cabecera">
        <h2 class="er-faq__titulo">
            <span class="er-faq__titulo-a">Preguntas</span>
            <span class="er-faq__titulo-b">frecuentes</span>
        </h2>
        <p class="er-faq__intro">Aquí encontrarás respuesta a las dudas más habituales. Si tienes alguna otra pregunta, puedes escribirme directamente o consultar nuestras condiciones de venta y devolución.</p>
        <div class="er-faq__botones">
            <a class="btn" href="<?php echo esc_url(home_url('/contacto/')); ?>">Contacto</a>
            <a class="btn btn-verde" href="<?php echo esc_url(home_url('/legal/condiciones-de-venta/')); ?>">Condiciones de venta</a>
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
</main>

<?php get_footer(); ?>
