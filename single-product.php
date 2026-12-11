<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<?php while (have_posts()) : the_post();
    $p = wc_get_product(get_the_ID());
    if (!$p) continue;
    $peso = $p->get_weight();
    $slug = $p->get_slug();

    /* Otros formatos disponibles por producto; se irán ampliando según existan (ebook, audiolibro, serie...). */
    $er_formatos_cortesana = [
        ['label' => 'Ebook', 'estado' => '', 'enlaces' => [
            ['nombre' => 'Kindle', 'url' => 'https://www.amazon.es/dp/B0BHM3WRY2'],
        ]],
        ['label' => 'Audiolibro', 'estado' => '', 'enlaces' => [
            ['nombre' => 'Spotify', 'url' => 'https://open.spotify.com/show/6lOFGYjd5q5VEDzaTyJJ0f'],
            ['nombre' => 'Amazon', 'url' => 'https://www.amazon.es/dp/B0HBD12MHN'],
        ]],
        ['label' => 'La serie', 'estado' => '22 de enero de 2027', 'enlaces' => [
            ['nombre' => 'Netflix', 'url' => home_url('/#netflix')],
        ]],
    ];
    $er_formatos_nereidas = [
        ['label' => 'Ebook', 'estado' => '', 'enlaces' => [
            ['nombre' => 'Kindle', 'url' => 'https://www.amazon.es/dp/B0CW1LP6G9'],
        ]],
        ['label' => 'Audiolibro', 'estado' => '', 'enlaces' => [
            ['nombre' => 'Amazon', 'url' => 'https://www.amazon.es/dp/B0HJX4NH9K'],
        ]],
    ];
    $er_otros_formatos = [
        'los-secretos-de-la-cortesana'                     => $er_formatos_cortesana,
        'los-secretos-de-la-cortesana-edicion-de-bolsillo'  => $er_formatos_cortesana,
        'los-secretos-de-las-nereidas'                      => $er_formatos_nereidas,
        'los-secretos-de-las-nereidas-edicion-de-bolsillo'  => $er_formatos_nereidas,
        'mangata' => [
            ['label' => 'Ebook', 'estado' => '', 'enlaces' => [
                ['nombre' => 'Kindle', 'url' => 'https://www.amazon.es/dp/B0CKS82GDS'],
            ]],
        ],
    ];
    $er_formatos_producto = $er_otros_formatos[$slug] ?? [];
?>
<section class="er-ficha">
    <div class="er-ficha__portada">
        <img src="<?php echo esc_url(er_portada_producto($p)); ?>" alt="Portada de <?php echo esc_attr($p->get_name()); ?>">
    </div>
    <div class="er-ficha__info">
        <div class="lbl"><a href="<?php echo esc_url(home_url('/mis-libros/')); ?>">← Mis libros</a></div>
        <h1 class="serif"><?php echo esc_html($p->get_name()); ?></h1>
        <div class="er-ficha__desc"><?php echo wp_kses_post($p->get_short_description()); ?></div>
        <div class="er-ficha__botones">
            <a class="btn" href="<?php echo esc_url($p->add_to_cart_url()); ?>"><?php echo esc_html(er_boton_precio($p)); ?></a>
        </div>
        <div class="er-ficha__meta">
            <?php if ($peso) : ?>Tapa blanda · Peso: <?php echo esc_html(str_replace('.', ',', $peso)); ?> kg · <?php endif; ?>Pago también con Klarna
        </div>
        <div class="er-ficha__meta"><a href="<?php echo esc_url(home_url('/legal/#condiciones-de-venta')); ?>">Ver condiciones de venta</a></div>
    </div>
</section>

<section class="er-ficha-tabs" data-er-tabs>
    <div class="er-ficha-tabs__nav" role="tablist">
        <button class="er-ficha-tabs__btn is-active" type="button" role="tab" data-tab="sinopsis">Sinopsis</button>
        <button class="er-ficha-tabs__btn" type="button" role="tab" data-tab="info">Información adicional</button>
        <button class="er-ficha-tabs__btn" type="button" role="tab" data-tab="condiciones">Condiciones de venta</button>
        <?php if ($er_formatos_producto) : ?>
        <button class="er-ficha-tabs__btn" type="button" role="tab" data-tab="formatos">Otros formatos</button>
        <?php endif; ?>
    </div>

    <div class="er-ficha-tabs__panel is-active" data-panel="sinopsis">
        <?php echo wp_kses_post($p->get_description()); ?>
    </div>

    <div class="er-ficha-tabs__panel" data-panel="info">
        <table class="er-ficha-tabs__tabla">
            <tbody>
                <tr><th>Formato</th><td>Tapa blanda</td></tr>
                <?php if ($peso) : ?><tr><th>Peso</th><td><?php echo esc_html(str_replace('.', ',', $peso)); ?> kg</td></tr><?php endif; ?>
                <tr><th>Idioma</th><td>Español</td></tr>
            </tbody>
        </table>
    </div>

    <div class="er-ficha-tabs__panel" data-panel="condiciones">
        <p>Los pedidos se envían a Península e Islas Baleares (3,50 €, entre 24 y 72 horas laborables). Dispones de 14 días desde la recepción para desistir de la compra sin necesidad de justificación, salvo en ejemplares con dedicatoria personalizada, que por ser un bien personalizado no admiten devolución. El pago se realiza con tarjeta, Apple Pay, Google Pay o Klarna. Si quieres consultarlo, te aconsejamos leer la <a href="<?php echo esc_url(home_url('/legal/#condiciones-de-venta')); ?>">condición de venta completa aquí</a>.</p>
    </div>

    <?php if ($er_formatos_producto) : ?>
    <div class="er-ficha-tabs__panel" data-panel="formatos">
        <ul class="er-ficha-tabs__formatos">
            <?php foreach ($er_formatos_producto as $f) : ?>
            <li>
                <span><?php echo esc_html($f['label']); ?></span>
                <span class="lbl er-ficha-tabs__formatos-enlaces">
                    <?php foreach ($f['enlaces'] as $i => $e) : ?>
                        <?php if ($i > 0) : ?> - <?php endif; ?>
                        <a href="<?php echo esc_url($e['url']); ?>"><?php echo esc_html($e['nombre']); ?></a>
                    <?php endforeach; ?>
                    <?php if ($f['estado']) : ?> <?php echo esc_html($f['estado']); ?><?php endif; ?>
                </span>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
</section>

<?php endwhile; ?>

<?php get_footer(); ?>
