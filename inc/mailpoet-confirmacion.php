<?php
if (!defined('ABSPATH')) {
    exit;
}

/*
 * Pagina de confirmacion de suscripcion de MailPoet: el shortcode [mailpoet_page]
 * devuelve su propio texto de exito, aqui lo sustituimos por un mensaje a medida
 * con el colibri encima, solo para la accion "confirmar suscripcion".
 */
add_filter('the_content', function ($content) {
    if (!is_singular('mailpoet_page')) {
        return $content;
    }
    if (!isset($_GET['endpoint'], $_GET['action']) || $_GET['endpoint'] !== 'subscription' || $_GET['action'] !== 'confirm') {
        return $content;
    }

    $colibri = get_theme_file_uri('assets/img/colibri-suscripcion.webp');

    return '<img src="' . esc_url($colibri) . '" alt="" class="er-mailpoet-colibri">'
        . '<p>Bienvenida, te has suscrito correctamente a nuestra newsletter. Muy pronto recibirás novedades sobre mis libros, adelantos exclusivos y cosas especiales que solo comparto con quienes estamos dentro.</p>';
}, 999);
