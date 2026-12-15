<?php if (!defined('ABSPATH')) { exit; } ?>
<section class="er-hero2">
    <img class="er-hero2__titulo" src="<?php echo esc_url(get_theme_file_uri('assets/img/hero2-titulo.svg')); ?>" alt="Estefanía Ruiz">
    <div class="er-hero2__nubes">
        <img class="er-hero2__nube er-hero2__nube--izq" src="<?php echo esc_url(get_theme_file_uri('assets/img/nube2.png')); ?>" alt="" aria-hidden="true">
        <img class="er-hero2__nube er-hero2__nube--der" src="<?php echo esc_url(get_theme_file_uri('assets/img/nubes.png')); ?>" alt="" aria-hidden="true">
    </div>
    <div class="er-hero2__texto">
        <img class="er-hero2__guion" src="<?php echo esc_url(get_theme_file_uri('assets/img/hero2-guion.svg')); ?>" alt="Mostradora de historias">
        <p class="er-hero2__parrafo">Autora del bestseller <em>Los secretos de la cortesana</em>, cuya adaptación estará disponible muy pronto en Netflix, y de sus secuelas <em>Los secretos de las nereidas</em> y <em>Los secretos de los Monteros</em>, disponible próximamente.</p>
        <div class="er-hero2__botones">
            <a class="btn er-hero2__boton" href="#libros">Mis libros</a>
            <a class="btn btn-verde er-hero2__boton" href="<?php echo esc_url(home_url('/contacto/')); ?>">Contacto</a>
        </div>
    </div>
    <div class="er-hero2__foto">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/img/hero2-foto.webp')); ?>" alt="Estefanía Ruiz">
    </div>
</section>
