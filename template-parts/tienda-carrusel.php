<?php if (!defined('ABSPATH')) { exit; } ?>
<?php
/* Carrusel de productos reutilizable (home y Mis libros). Espera $args['er_carrusel'] y, opcionalmente, $args['er_carrusel_mod']. */
$args = isset($args) && is_array($args) ? $args : [];
$er_carrusel = $args['er_carrusel'] ?? [];
$er_mod = isset($args['er_carrusel_mod']) ? ' ' . $args['er_carrusel_mod'] : '';
?>
<div class="er-tienda-bloque">
<section class="er-tienda-carrusel<?php echo esc_attr($er_mod); ?>" id="carrusel">
    <button class="er-tienda-carrusel__flecha er-tienda-carrusel__flecha--izq" type="button" aria-label="Anteriores">‹</button>
    <div class="er-tienda-carrusel__track">
        <?php foreach ($er_carrusel as $item) :
            $p = er_producto_por_slug($item['slug']);
            if (!$p) continue;
        ?>
        <article class="er-libro" data-categoria="<?php echo esc_attr($item['categoria']); ?>">
            <a href="<?php echo esc_url($p->get_permalink()); ?>">
                <img class="er-libro__portada" src="<?php echo esc_url(er_portada_producto($p)); ?>" alt="Portada de <?php echo esc_attr($p->get_name()); ?>" loading="lazy" width="400" height="600">
            </a>
            <h3 class="serif"><a href="<?php echo esc_url($p->get_permalink()); ?>"><?php echo esc_html($p->get_name()); ?></a></h3>
            <div class="er-libro__precio">
                <span>
                    <?php echo esc_html($item['formato']); ?>
                    <?php if (!empty($item['picante'])) : ?>
                    <span class="er-libro__picante" aria-label="Contenido erótico: <?php echo esc_attr($item['picante']); ?> de 4"><?php echo str_repeat('🌶️', (int) $item['picante']); ?></span>
                    <?php endif; ?>
                </span>
                <a class="lbl" href="<?php echo esc_url($p->get_permalink()); ?>" aria-label="Ver ficha de <?php echo esc_attr($p->get_name()); ?>">Ver ficha</a>
            </div>
            <div class="er-libro__gancho">
                <div><?php echo esc_html($item['gancho'][0]); ?></div>
                <div><?php echo esc_html($item['gancho'][1]); ?></div>
            </div>
            <div class="er-libro__botones">
                <a class="btn btn-comprar" href="<?php echo esc_url($p->add_to_cart_url()); ?>"><?php echo esc_html(er_boton_precio($p)); ?></a>
            </div>
        </article>
        <?php if ($item['slug'] === 'los-secretos-de-las-nereidas') : ?>
        <article class="er-libro er-libro--proximamente" data-categoria="saga-cortesana">
            <img class="er-libro__portada" src="<?php echo esc_url(get_theme_file_uri('assets/img/portada-monteros.jpg')); ?>" alt="Portada de Los secretos de los Monteros" loading="lazy" width="307" height="466">
            <h3 class="serif">Los secretos de los Monteros</h3>
            <div class="er-libro__precio">
                <span>Próximamente</span>
                <span>Tapa blanda</span>
            </div>
            <div class="er-libro__gancho">
                <div>La nueva novela de Estefanía Ruiz.</div>
                <div>Disponible muy pronto.</div>
            </div>
            <div class="er-libro__botones">
                <a class="btn" href="https://www.amazon.es/Los-secretos-Monteros-cortesana-SUMA/dp/B0HS8BFV6L/" target="_blank" rel="noopener">Guardar preventa</a>
            </div>
        </article>
        <?php endif; ?>
        <?php endforeach; ?>
    </div>
    <button class="er-tienda-carrusel__flecha er-tienda-carrusel__flecha--der" type="button" aria-label="Siguientes">›</button>
</section>
<div class="er-tienda-filtro" role="group" aria-label="Filtrar por colección">
    <button type="button" class="is-active" data-categoria="todos">Todos</button>
    <button type="button" data-categoria="saga-cortesana">Saga cortesana</button>
    <button type="button" data-categoria="packs">Packs</button>
    <button type="button" data-categoria="otros">Otros</button>
</div>
</div>
