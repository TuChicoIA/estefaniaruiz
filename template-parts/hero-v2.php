<?php if (!defined('ABSPATH')) { exit; } ?>
<section class="er-hero2">
    <img class="er-hero2__titulo" src="<?php echo esc_url(get_theme_file_uri('assets/img/hero2-titulo.svg')); ?>" alt="Estefanía Ruiz">
    <img class="er-hero2__titulo-movil er-hero2__titulo-movil--estefania" src="<?php echo esc_url(get_theme_file_uri('assets/img/hero2-titulo-movil-estefania.svg')); ?>" alt="" aria-hidden="true">
    <img class="er-hero2__titulo-movil er-hero2__titulo-movil--ruiz" src="<?php echo esc_url(get_theme_file_uri('assets/img/hero2-titulo-movil-ruiz.svg')); ?>" alt="" aria-hidden="true">
    <div class="er-hero2__nubes">
        <img class="er-hero2__nube er-hero2__nube--izq" src="<?php echo esc_url(get_theme_file_uri('assets/img/nube2.png')); ?>" alt="" aria-hidden="true">
        <img class="er-hero2__nube er-hero2__nube--der" src="<?php echo esc_url(get_theme_file_uri('assets/img/nubes.png')); ?>" alt="" aria-hidden="true">
    </div>
    <div class="er-hero2__texto">
        <img class="er-hero2__guion er-reveal" src="<?php echo esc_url(get_theme_file_uri('assets/img/hero2-guion.svg')); ?>" alt="Mostradora de historias">
        <p class="er-hero2__parrafo er-reveal er-reveal--d1">Autora del bestseller <em>Los secretos de la cortesana</em>, que llega a Netflix el 22 de enero, y de <em>Los secretos de las nereidas</em>. El final de la trilogía, <em>Los secretos de los Monteros</em>, ya está en preventa.</p>
        <div class="er-hero2__botones er-reveal-stagger">
            <a class="btn er-hero2__boton" href="#libros">Mis libros</a>
            <a class="btn btn-verde er-hero2__boton" href="<?php echo esc_url(home_url('/contacto/')); ?>">Contacto</a>
        </div>
    </div>
    <div class="er-hero2__foto er-reveal er-reveal--d1">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/img/hero2-foto-2.webp')); ?>" alt="Estefanía Ruiz">
    </div>
</section>
