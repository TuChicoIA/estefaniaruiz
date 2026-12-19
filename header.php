<?php if (!defined('ABSPATH')) { exit; } ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="er-skip-link" href="#main">Saltar al contenido</a>

<header class="er-header">
    <a class="er-header__logo" href="<?php echo esc_url(home_url('/')); ?>">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/img/logo.png')); ?>" alt="Estefanía Ruiz">
    </a>
    <nav class="er-header__nav" aria-label="Navegación principal">
        <a class="er-cell" href="<?php echo esc_url(home_url('/mis-libros/')); ?>">Mis libros</a>
        <a class="er-cell" href="<?php echo esc_url(home_url('/contacto/')); ?>">Contacto</a>
        <details class="er-cell er-lang">
            <summary aria-label="Idioma: Español, desplegar más opciones">
                ES
                <svg width="10" height="6" viewBox="0 0 10 6" fill="none" aria-hidden="true"><path d="M1 1l4 4 4-4" stroke="#422B23" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </summary>
            <div class="er-lang__opciones">
                <a href="#" aria-label="English">EN</a>
                <a href="#" aria-label="Français">FR</a>
            </div>
        </details>
        <span class="er-cart-anchor">
            <a class="er-cell" id="er-cart-link" href="<?php echo function_exists('wc_get_cart_url') ? esc_url(wc_get_cart_url()) : '#'; ?>" aria-label="Carrito">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#422B23" stroke-width="1.5" aria-hidden="true"><path d="M3 4h2l2.4 11h10.2L20 7H6.2"></path><circle cx="9" cy="19" r="1.4"></circle><circle cx="17" cy="19" r="1.4"></circle></svg>
                <span id="er-cart-count"><?php echo (function_exists('WC') && WC()->cart) ? intval(WC()->cart->get_cart_contents_count()) : 0; ?></span>
            </a>
            <div class="er-mini-cart" id="er-mini-cart" hidden>
                <div class="er-mini-cart__cabecera">
                    <span>✓ Artículo agregado a tu carrito</span>
                    <button type="button" class="er-mini-cart__cerrar" aria-label="Cerrar">&times;</button>
                </div>
                <div class="er-mini-cart__item">
                    <img src="" alt="">
                    <span class="er-mini-cart__titulo"></span>
                </div>
                <a class="btn" id="er-mini-cart-ver" href="#">Ver carrito</a>
                <a class="btn btn-verde" id="er-mini-cart-pagar" href="#">Pagar pedido</a>
                <button type="button" class="er-mini-cart__seguir">Seguir comprando</button>
            </div>
        </span>
    </nav>
    <button class="er-menu-toggle" type="button" aria-label="Menú">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#422B23" stroke-width="1.8" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
    </button>
</header>
