<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<main id="main">
<section class="er-legal">
    <header class="er-legal__cabecera">
        <div class="lbl">Información legal</div>
        <h1 class="serif">Legal</h1>
        <nav class="er-legal__indice">
            <a href="<?php echo esc_url(home_url('/legal/aviso-legal/')); ?>">Aviso legal</a>
            <a href="<?php echo esc_url(home_url('/legal/privacidad/')); ?>">Privacidad</a>
            <a href="<?php echo esc_url(home_url('/legal/cookies/')); ?>">Cookies</a>
            <a href="<?php echo esc_url(home_url('/legal/condiciones-de-venta/')); ?>">Condiciones de venta</a>
        </nav>
    </header>
</section>
</main>

<?php get_footer(); ?>
