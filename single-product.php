<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<?php while (have_posts()) : the_post();
    $p = wc_get_product(get_the_ID());
    if (!$p) continue;
    $peso = $p->get_weight();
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
        <?php if ($peso) : ?>
        <div class="er-ficha__meta">Tapa blanda · Peso: <?php echo esc_html(str_replace('.', ',', $peso)); ?> kg</div>
        <?php endif; ?>
    </div>
</section>

<?php if ($p->get_description()) : ?>
<section class="er-ficha-sinopsis">
    <div class="lbl">Sinopsis</div>
    <div class="er-ficha-sinopsis__texto"><?php echo wp_kses_post($p->get_description()); ?></div>
</section>
<?php endif; ?>

<?php endwhile; ?>

<?php get_footer(); ?>
