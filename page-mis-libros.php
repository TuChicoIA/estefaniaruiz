<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<?php
$er_destacado = er_producto_por_slug('los-secretos-de-la-cortesana');
$er_carrusel = er_carrusel_productos();
?>

<main id="main">
<section class="er-tienda-slider">
    <div class="er-tienda-slider__viewport">

        <?php if ($er_destacado) : ?>
        <article class="er-tienda-slider__slide is-active" data-slide="0">
            <div class="er-tienda-slider__fondo" aria-hidden="true"></div>
            <a class="er-tienda-slider__portada er-reveal" href="<?php echo esc_url($er_destacado->get_permalink()); ?>">
                <img src="<?php echo esc_url(er_portada_producto($er_destacado)); ?>" alt="Portada de <?php echo esc_attr($er_destacado->get_name()); ?>">
            </a>
            <div class="er-tienda-slider__info er-reveal-stagger">
                <div class="lbl">Lo más vendido</div>
                <h1 class="serif"><a href="<?php echo esc_url($er_destacado->get_permalink()); ?>"><?php echo esc_html($er_destacado->get_name()); ?></a></h1>
                <p class="er-tienda-slider__desc"><?php echo wp_kses_post($er_destacado->get_short_description()); ?></p>
                <div class="er-tienda-slider__botones">
                    <a class="btn btn-verde" href="<?php echo esc_url($er_destacado->get_permalink()); ?>" aria-label="Ver ficha de <?php echo esc_attr($er_destacado->get_name()); ?>">Ver ficha</a>
                    <a class="btn btn-comprar" href="<?php echo esc_url($er_destacado->add_to_cart_url()); ?>"><?php echo esc_html(er_boton_precio($er_destacado)); ?></a>
                </div>
            </div>
        </article>
        <?php endif; ?>

        <article class="er-tienda-slider__slide er-tienda-slider__slide--boceto" data-slide="1">
            <div class="er-tienda-slider__info">
                <div class="lbl">Próximamente</div>
                <h2 class="serif">La saga completa</h2>
            </div>
        </article>

        <article class="er-tienda-slider__slide er-tienda-slider__slide--boceto" data-slide="2">
            <div class="er-tienda-slider__info">
                <div class="lbl">Próximamente</div>
                <h2 class="serif">Pack edición de bolsillo</h2>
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

<?php if (isset($_GET['ajuste'])) : ?>
<script>
(function () {
    var fondo = document.querySelector('.er-tienda-slider__fondo');
    if (!fondo) return;
    var slide = fondo.closest('.er-tienda-slider__slide');

    var m = window.location.hash.match(/ajuste-h(\d+)-x(\d+)-y(\d+)/);
    var h = m ? parseInt(m[1], 10) : 135;
    var x = m ? parseInt(m[2], 10) : 54;
    var y = m ? parseInt(m[3], 10) : 50;

    fondo.style.cursor = 'grab';
    fondo.style.pointerEvents = 'auto';
    fondo.style.outline = '2px dashed #422B23';

    function aplicar() {
        fondo.style.height = h + '%';
        fondo.style.transform = 'translate(-' + x + '%, -' + y + '%)';
        var url = new URL(window.location.href);
        url.hash = 'ajuste-h' + Math.round(h) + '-x' + Math.round(x) + '-y' + Math.round(y);
        history.replaceState(null, '', url);
    }
    aplicar();

    var arrastrando = false, startX, startY, startX0, startY0, rectSlide;
    fondo.addEventListener('mousedown', function (e) {
        arrastrando = true;
        fondo.style.cursor = 'grabbing';
        startX = e.clientX; startY = e.clientY;
        startX0 = x; startY0 = y;
        rectSlide = slide.getBoundingClientRect();
        e.preventDefault();
    });
    window.addEventListener('mousemove', function (e) {
        if (!arrastrando) return;
        var dx = e.clientX - startX, dy = e.clientY - startY;
        x = Math.max(0, Math.min(100, startX0 - (dx / rectSlide.width) * 100));
        y = Math.max(0, Math.min(100, startY0 - (dy / rectSlide.height) * 100));
        aplicar();
    });
    window.addEventListener('mouseup', function () {
        arrastrando = false;
        fondo.style.cursor = 'grab';
    });
    fondo.addEventListener('wheel', function (e) {
        e.preventDefault();
        h = Math.max(40, Math.min(260, h - e.deltaY * 0.2));
        aplicar();
    }, { passive: false });
})();
</script>
<?php endif; ?>

<div class="er-libros__cabecera er-marquee er-reveal">
    <div class="er-marquee__track" aria-hidden="true">
        <?php for ($i = 0; $i < 6; $i++) : ?>
        <span class="er-marquee__item">
            <span class="serif">Consigue mis libros con dedicatoria personalizada</span>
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
