<?php
if (!defined('ABSPATH')) {
    exit;
}

/*
 * Pagina de confirmacion de suscripcion de MailPoet: el shortcode [mailpoet_page]
 * aisla su propio renderizado y no pasa por el filtro "the_content" normal del
 * tema, asi que no se puede sustituir el mensaje con un filtro. En su lugar se
 * captura el HTML final de la pagina y se reemplaza el parrafo de exito por uno
 * a medida con el colibri encima, solo para la accion "confirmar suscripcion".
 */
add_action('template_redirect', function () {
    if (!isset($_GET['mailpoet_page'], $_GET['endpoint'], $_GET['action']) || $_GET['endpoint'] !== 'subscription' || $_GET['action'] !== 'confirm') {
        return;
    }

    ob_start(function ($html) {
        $mensaje_original = '<p>Sí, te hemos añadido correctamente a la lista de correo. Tendrás noticias nuestras muy pronto.</p>';
        if (strpos($html, $mensaje_original) === false) {
            return $html;
        }

        $colibri = get_theme_file_uri('assets/img/colibri-suscripcion.webp');
        $mensaje_nuevo = '<img src="' . esc_url($colibri) . '" alt="" class="er-mailpoet-colibri">'
            . '<p>Bienvenida, te has suscrito correctamente a nuestra newsletter. Muy pronto recibirás novedades sobre mis libros, adelantos exclusivos y cosas especiales que solo comparto con quienes estamos dentro.</p>';

        return str_replace($mensaje_original, $mensaje_nuevo, $html);
    });
}, 1);
