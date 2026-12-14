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

    /* Ficha técnica (Información adicional) por producto, según los datos reales de cada edición. */
    $er_info_adicional = [
        'los-secretos-de-la-cortesana' => [
            'Colección' => 'SUMA',
            'Páginas' => '472',
            'Target de edad' => 'Adultos',
            'Tipo de encuadernación' => 'Tapa blanda con solapas',
            'Idioma' => 'ES',
            'Fecha de publicación' => '17-11-2022',
            'Autor' => 'Estefanía Ruiz',
            'Editorial' => 'SUMA',
            'Dimensiones' => '155mm x 228mm',
            'Referencia' => '9788491298151',
        ],
        'los-secretos-de-la-cortesana-edicion-de-bolsillo' => [
            'Colección' => 'Best Seller | Ficción',
            'Páginas' => '472',
            'Serie-Saga' => 'Los secretos de la cortesana',
            'Target de edad' => 'Adultos',
            'Tipo de encuadernación' => 'Bolsillo',
            'Idioma' => 'ES',
            'Fecha de publicación' => '10-04-2025',
            'Autor' => 'Estefanía Ruiz',
            'Editorial' => 'PENGUIN BOLSILLO',
            'Dimensiones' => '126mm x 190mm',
            'Referencia' => '9788466380010',
        ],
        'los-secretos-de-las-nereidas' => [
            'Colección' => 'SUMA',
            'Páginas' => '328',
            'Serie-Saga' => 'Los secretos de la cortesana',
            'Target de edad' => 'Adultos',
            'Tipo de encuadernación' => 'Tapa blanda con solapas',
            'Idioma' => 'ES',
            'Fecha de publicación' => '07-11-2024',
            'Autor' => 'Estefanía Ruiz',
            'Editorial' => 'SUMA',
            'Dimensiones' => '150mm x 230mm',
            'Referencia' => '9788491299431',
        ],
        'los-secretos-de-las-nereidas-edicion-de-bolsillo' => [
            'Colección' => 'Best Seller | Ficción',
            'Páginas' => '328',
            'Serie-Saga' => 'Los secretos de la cortesana',
            'Target de edad' => 'Adultos',
            'Tipo de encuadernación' => 'Bolsillo',
            'Idioma' => 'ES',
            'Fecha de publicación' => '28-05-2026',
            'Autor' => 'Estefanía Ruiz',
            'Editorial' => 'PENGUIN BOLSILLO',
            'Dimensiones' => '125mm x 189mm',
            'Referencia' => '9788466390989',
        ],
    ];
    $er_ficha_tecnica = $er_info_adicional[$slug] ?? null;

    /* Enlace a la ficha del libro en Penguin Libros, con todos los puntos de venta (Amazon, FNAC, Casa del libro...). */
    $er_puntos_venta = [
        'los-secretos-de-la-cortesana'                     => 'https://www.penguinlibros.com/es/novela-romantica/367138-libro-los-secretos-de-la-cortesana-los-secretos-de-la-cortesana-1-9788466380010',
        'los-secretos-de-la-cortesana-edicion-de-bolsillo'  => 'https://www.penguinlibros.com/es/novela-romantica/367138-libro-los-secretos-de-la-cortesana-los-secretos-de-la-cortesana-1-9788466380010',
        'los-secretos-de-las-nereidas'                      => 'https://www.penguinlibros.com/es/novela-romantica/617430-libro-los-secretos-de-las-nereidas-los-secretos-de-la-cortesana-2-9788466390989',
        'los-secretos-de-las-nereidas-edicion-de-bolsillo'  => 'https://www.penguinlibros.com/es/novela-romantica/617430-libro-los-secretos-de-las-nereidas-los-secretos-de-la-cortesana-2-9788466390989',
        'mangata'                                            => 'https://www.penguinlibros.com/es/literatura-contemporanea/332503-libro-mangata-9788491299066',
    ];
    $er_puntos_venta_url = $er_puntos_venta[$slug] ?? '';
?>
<main id="main">
<section class="er-ficha">
    <div class="er-ficha__portada">
        <img src="<?php echo esc_url(er_portada_producto($p)); ?>" alt="Portada de <?php echo esc_attr($p->get_name()); ?>">
    </div>
    <div class="er-ficha__info">
        <div class="lbl"><a href="<?php echo esc_url(home_url('/mis-libros/')); ?>">← Mis libros</a></div>
        <h1 class="serif"><?php echo esc_html($p->get_name()); ?></h1>
        <div class="er-ficha__desc"><?php echo wp_kses_post($p->get_short_description()); ?></div>
        <div class="er-ficha__botones">
            <a class="btn btn-comprar" href="<?php echo esc_url($p->add_to_cart_url()); ?>"><?php echo esc_html(er_boton_precio($p)); ?></a>
        </div>
        <div class="er-ficha__meta">
            <?php if ($peso) : ?>Tapa blanda · Peso: <?php echo esc_html(str_replace('.', ',', $peso)); ?> kg · <?php endif; ?>Pago también con Klarna
        </div>
        <div class="er-ficha__meta"><a href="<?php echo esc_url(home_url('/legal/condiciones-de-venta/')); ?>">Ver condiciones de venta</a></div>
    </div>
</section>

<section class="er-ficha-tabs" data-er-tabs>
    <div class="er-ficha-tabs__nav" role="tablist">
        <button id="tab-sinopsis" class="er-ficha-tabs__btn is-active" type="button" role="tab" aria-selected="true" aria-controls="panel-sinopsis" data-tab="sinopsis">Sinopsis</button>
        <?php if ($er_formatos_producto) : ?>
        <button id="tab-formatos" class="er-ficha-tabs__btn" type="button" role="tab" aria-selected="false" aria-controls="panel-formatos" data-tab="formatos">Formatos</button>
        <?php endif; ?>
        <button id="tab-info" class="er-ficha-tabs__btn" type="button" role="tab" aria-selected="false" aria-controls="panel-info" data-tab="info">Detalles</button>
        <button id="tab-condiciones" class="er-ficha-tabs__btn" type="button" role="tab" aria-selected="false" aria-controls="panel-condiciones" data-tab="condiciones">Condiciones</button>
        <?php if ($er_puntos_venta_url) : ?>
        <button id="tab-puntos-venta" class="er-ficha-tabs__btn" type="button" role="tab" aria-selected="false" aria-controls="panel-puntos-venta" data-tab="puntos-venta">Puntos de venta</button>
        <?php endif; ?>
    </div>

    <div id="panel-sinopsis" class="er-ficha-tabs__panel is-active" data-panel="sinopsis" role="tabpanel" aria-labelledby="tab-sinopsis">
        <?php echo wp_kses_post($p->get_description()); ?>
    </div>

    <div id="panel-info" class="er-ficha-tabs__panel" data-panel="info" role="tabpanel" aria-labelledby="tab-info">
        <table class="er-ficha-tabs__tabla">
            <tbody>
                <?php if ($er_ficha_tecnica) : ?>
                    <?php foreach ($er_ficha_tecnica as $campo => $valor) : ?>
                    <tr><th><?php echo esc_html($campo); ?></th><td><?php echo esc_html($valor); ?></td></tr>
                    <?php if ($campo === 'Dimensiones' && $peso) : ?>
                    <tr><th>Peso</th><td><?php echo esc_html(str_replace('.', ',', $peso)); ?> kg</td></tr>
                    <?php endif; ?>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr><th>Formato</th><td>Tapa blanda</td></tr>
                    <?php if ($peso) : ?><tr><th>Peso</th><td><?php echo esc_html(str_replace('.', ',', $peso)); ?> kg</td></tr><?php endif; ?>
                    <tr><th>Idioma</th><td>Español</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div id="panel-condiciones" class="er-ficha-tabs__panel" data-panel="condiciones" role="tabpanel" aria-labelledby="tab-condiciones">
        <p>Los pedidos se envían a Península e Islas Baleares (3,50 €, entre 24 y 72 horas laborables). Dispones de 14 días desde la recepción para desistir de la compra sin necesidad de justificación, salvo en ejemplares con dedicatoria personalizada, que por ser un bien personalizado no admiten devolución. El pago se realiza con tarjeta, Apple Pay, Google Pay o Klarna. Si quieres consultarlo, te aconsejamos leer la <a href="<?php echo esc_url(home_url('/legal/condiciones-de-venta/')); ?>">condición de venta completa aquí</a>.</p>
    </div>

    <?php if ($er_formatos_producto) : ?>
    <div id="panel-formatos" class="er-ficha-tabs__panel" data-panel="formatos" role="tabpanel" aria-labelledby="tab-formatos">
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

    <?php if ($er_puntos_venta_url) : ?>
    <div id="panel-puntos-venta" class="er-ficha-tabs__panel" data-panel="puntos-venta" role="tabpanel" aria-labelledby="tab-puntos-venta">
        <p>Descubre los otros puntos de venta <a href="<?php echo esc_url($er_puntos_venta_url); ?>" target="_blank" rel="noopener">aquí</a>.</p>
    </div>
    <?php endif; ?>
</section>
</main>

<?php endwhile; ?>

<?php get_footer(); ?>
