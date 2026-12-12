<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<?php
$er_destacado = er_producto_por_slug('los-secretos-de-la-cortesana');

$er_carrusel = [
    ['slug' => 'los-secretos-de-la-cortesana', 'formato' => 'Tapa blanda', 'categoria' => 'cortesana', 'gancho' => ['El bestseller que lo empezó todo.', 'Próximamente en Netflix.']],
    ['slug' => 'los-secretos-de-las-nereidas', 'formato' => 'Tapa blanda', 'categoria' => 'cortesana', 'gancho' => ['La continuación que todas esperaban.', 'El regreso de Julia a Palacio.']],
    ['slug' => 'mangata', 'formato' => 'Tapa blanda', 'categoria' => 'otros', 'gancho' => ['Un thriller oscuro y muy distinto.', 'Nada es lo que parece.']],
    ['slug' => 'pack-bolsillo-cortesana-nereidas', 'formato' => 'Bolsillo', 'categoria' => 'cortesana packs', 'gancho' => ['Las dos novelas en edición de bolsillo.', 'Para empezar o completar la colección.']],
    ['slug' => 'los-secretos-de-la-cortesana-edicion-de-bolsillo', 'formato' => 'Bolsillo', 'categoria' => 'cortesana', 'gancho' => ['Edición revisada por la autora.', 'Para llevarla a cualquier parte.']],
    ['slug' => 'los-secretos-de-las-nereidas-edicion-de-bolsillo', 'formato' => 'Bolsillo', 'categoria' => 'cortesana', 'gancho' => ['La continuación, en bolsillo.', 'Para llevarla a cualquier parte.']],
];
?>

<section class="er-tienda-hero">
    <?php if ($er_destacado) : ?>
    <a class="er-tienda-hero__portada" href="<?php echo esc_url($er_destacado->get_permalink()); ?>">
        <img src="<?php echo esc_url(er_portada_producto($er_destacado)); ?>" alt="Portada de <?php echo esc_attr($er_destacado->get_name()); ?>">
    </a>
    <div class="er-tienda-hero__info">
        <div class="lbl">Lo más vendido</div>
        <h1 class="serif"><a href="<?php echo esc_url($er_destacado->get_permalink()); ?>"><?php echo esc_html($er_destacado->get_name()); ?></a></h1>
        <p class="er-tienda-hero__desc"><?php echo wp_kses_post($er_destacado->get_short_description()); ?></p>
        <div class="er-tienda-hero__botones">
            <a class="btn btn-verde" href="<?php echo esc_url($er_destacado->get_permalink()); ?>">Ver ficha</a>
            <a class="btn" href="<?php echo esc_url($er_destacado->add_to_cart_url()); ?>"><?php echo esc_html(er_boton_precio($er_destacado)); ?></a>
        </div>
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
