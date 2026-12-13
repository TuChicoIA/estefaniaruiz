<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<main id="main" class="er-pagina">
    <?php while (have_posts()): the_post(); ?>
        <?php the_content(); ?>
    <?php endwhile; ?>
</main>

<?php if (function_exists('is_cart') && is_cart()) : ?>
<div class="er-libros__cabecera er-marquee er-marquee--carrito er-reveal">
    <div class="er-marquee__track" aria-hidden="true">
        <?php for ($i = 0; $i < 6; $i++) : ?>
        <span class="er-marquee__item">
            <span class="serif">Descubre el resto de secretos</span>
            <a href="<?php echo esc_url(home_url('/mis-libros/')); ?>" class="lbl" tabindex="-1">Ir a tienda</a>
        </span>
        <?php endfor; ?>
    </div>
</div>
<?php get_template_part('template-parts/tienda-carrusel', null, ['er_carrusel' => er_carrusel_productos()]); ?>
<?php endif; ?>

<?php get_footer(); ?>
