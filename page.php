<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<main id="main" class="er-pagina">
    <?php while (have_posts()): the_post(); ?>
        <?php the_content(); ?>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
