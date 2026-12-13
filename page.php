<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<main id="main" class="er-pagina">
    <?php while (have_posts()): the_post(); ?>
        <?php the_content(); ?>
    <?php endwhile; ?>
</main>

<?php if (function_exists('is_cart') && is_cart()) : ?>
<?php get_template_part('template-parts/tienda-carrusel', null, ['er_carrusel' => er_carrusel_productos()]); ?>
<?php endif; ?>

<?php get_footer(); ?>
