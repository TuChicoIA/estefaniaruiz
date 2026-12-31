<?php
if (!defined('ABSPATH')) {
    exit;
}

/*
 * Newsletter propia (sin terceros): guarda los suscriptores en una tabla
 * propia de la base de datos. El envío periódico de las cartas sigue
 * siendo manual por ahora (exportando el CSV desde Herramientas > Suscriptores).
 */
function er_tabla_suscriptores() {
    global $wpdb;
    return $wpdb->prefix . 'er_suscriptores';
}

function er_crear_tabla_suscriptores() {
    global $wpdb;
    $tabla = er_tabla_suscriptores();
    $charset = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $tabla (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        email VARCHAR(190) NOT NULL,
        nombre VARCHAR(190) NULL,
        provincia VARCHAR(100) NULL,
        origen VARCHAR(30) NOT NULL,
        creado DATETIME NOT NULL,
        PRIMARY KEY (id),
        UNIQUE KEY email_origen (email, origen)
    ) $charset;";
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
}
add_action('after_switch_theme', 'er_crear_tabla_suscriptores');
add_action('init', function () {
    if (get_option('er_tabla_suscriptores_v1') !== 'ok') {
        er_crear_tabla_suscriptores();
        update_option('er_tabla_suscriptores_v1', 'ok');
    }
});

/* Límite sencillo: 1 envío cada 10s por IP+acción, para frenar bots básicos. */
function er_limite_envios($accion) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'desconocida';
    $clave = 'er_limite_' . $accion . '_' . md5($ip);
    if (get_transient($clave)) {
        return false;
    }
    set_transient($clave, 1, 10);
    return true;
}

function er_respuesta_json($ok, $mensaje) {
    wp_send_json(['ok' => $ok, 'mensaje' => $mensaje]);
}

/* --- Suscripción a la newsletter (Club de Cartas en home y Newsletter en Contacto) --- */
function er_manejar_suscripcion() {
    check_ajax_referer('er_formularios', 'nonce');

    if (!empty($_POST['web'])) { // honeypot: los bots suelen rellenarlo
        er_respuesta_json(true, '¡Gracias! Ya estás dentro.');
    }
    if (!er_limite_envios('suscripcion')) {
        er_respuesta_json(false, 'Espera unos segundos antes de volver a intentarlo.');
    }

    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    if (!is_email($email)) {
        er_respuesta_json(false, 'Ese email no parece válido.');
    }
    if (empty($_POST['acepta'])) {
        er_respuesta_json(false, 'Tienes que aceptar la política de privacidad.');
    }

    $nombre = sanitize_text_field(wp_unslash($_POST['nombre'] ?? ''));
    $provincia = sanitize_text_field(wp_unslash($_POST['provincia'] ?? ''));
    $origen = sanitize_key($_POST['origen'] ?? 'club_cartas');
    if (!in_array($origen, ['club_cartas', 'contacto', 'monteros'], true)) {
        $origen = 'club_cartas';
    }

    global $wpdb;
    $tabla = er_tabla_suscriptores();
    $wpdb->query($wpdb->prepare(
        "INSERT INTO $tabla (email, nombre, provincia, origen, creado) VALUES (%s, %s, %s, %s, %s)
         ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), provincia = VALUES(provincia)",
        $email, $nombre, $provincia, $origen, current_time('mysql')
    ));

    // Reserva de "Los secretos de los Monteros": solo se guarda en la tabla propia
    // (para avisar por email a mano cuando salga en marzo), sin tocar Substack ni MailPoet.
    if ($origen === 'club_cartas') {
        er_suscribir_en_substack($email);
    } elseif ($origen === 'contacto') {
        er_suscribir_en_mailpoet($email, $nombre, $provincia);
    }

    if ($origen === 'monteros') {
        er_respuesta_json(true, '¡Reserva guardada! Te avisaremos por email en cuanto esté disponible.');
    }
    er_respuesta_json(true, '¡Gracias! Ya estás dentro.');
}

/* Da de alta el email en Substack (la cuenta real de Estefanía), ademas de guardarlo
   aqui: es el mismo endpoint publico que usa el propio formulario embebido de Substack,
   asi la carta de bienvenida y los envios dominicales los sigue mandando Substack. Un
   fallo aqui no debe romper la suscripcion local, por eso no se comprueba la respuesta. */
function er_suscribir_en_substack($email) {
    wp_remote_post('https://estefanaruiz.substack.com/api/v1/free', [
        'timeout' => 5,
        'blocking' => false,
        'body' => ['email' => $email, 'first_url' => home_url('/'), 'first_referrer' => home_url('/')],
    ]);
}

/* Newsletter propia (seccion Contacto): se gestiona con MailPoet, que ya trae su
   propio correo de confirmacion (doble opt-in) y el panel de suscriptores/campañas.
   La tabla er_suscriptores de arriba sigue guardando el aviso tambien, por si acaso,
   pero el alta y la comunicacion real viven en MailPoet. */
function er_suscribir_en_mailpoet($email, $nombre, $provincia = '') {
    if (!class_exists('\MailPoet\API\API')) {
        return; // MailPoet no esta activo: nos quedamos solo con la tabla propia.
    }
    global $wpdb;
    $lista = $wpdb->get_var("SELECT id FROM {$wpdb->prefix}mailpoet_segments WHERE type = 'default' LIMIT 1");
    if (!$lista) {
        return;
    }
    // Campo personalizado "Provincia" en MailPoet: debe existir previamente
    // (se crea una sola vez con addSubscriberField, no en cada suscripcion).
    $campo_provincia = $wpdb->get_var("SELECT id FROM {$wpdb->prefix}mailpoet_custom_fields WHERE name = 'Provincia' LIMIT 1");
    $datos = ['email' => $email, 'first_name' => $nombre];
    if ($campo_provincia && $provincia !== '') {
        $datos['cf_' . $campo_provincia] = $provincia;
    }
    try {
        \MailPoet\API\API::MP('v1')->addSubscriber(
            $datos,
            [(int) $lista],
            ['send_confirmation_email' => true]
        );
    } catch (\Exception $e) {
        // Ya suscrito u otro fallo de MailPoet: no debe romper el formulario para el usuario.
    }
}
add_action('wp_ajax_er_suscribir', 'er_manejar_suscripcion');
add_action('wp_ajax_nopriv_er_suscribir', 'er_manejar_suscripcion');

/* --- Formulario de contacto: se envía por email, no se guarda --- */
function er_manejar_contacto() {
    check_ajax_referer('er_formularios', 'nonce');

    if (!empty($_POST['web'])) {
        er_respuesta_json(true, 'Mensaje enviado. ¡Gracias!');
    }
    if (!er_limite_envios('contacto')) {
        er_respuesta_json(false, 'Espera unos segundos antes de volver a intentarlo.');
    }

    $nombre = sanitize_text_field(wp_unslash($_POST['nombre'] ?? ''));
    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $asunto = sanitize_text_field(wp_unslash($_POST['asunto'] ?? ''));
    $mensaje = sanitize_textarea_field(wp_unslash($_POST['mensaje'] ?? ''));

    if (!is_email($email) || $nombre === '' || $mensaje === '') {
        er_respuesta_json(false, 'Revisa el nombre, el email y el mensaje.');
    }
    if (empty($_POST['acepta'])) {
        er_respuesta_json(false, 'Tienes que aceptar la política de privacidad.');
    }

    $destino = 'hola@estefaniaruiz.com';
    $cuerpo = "Nombre: $nombre\nEmail: $email\nAsunto: $asunto\n\n$mensaje";

    $forzar_remitente = function () use ($destino) {
        return $destino;
    };
    add_filter('wp_mail_from', $forzar_remitente);
    $enviado = wp_mail(
        $destino,
        'Contacto web: ' . ($asunto !== '' ? $asunto : 'Sin asunto'),
        $cuerpo,
        ['Reply-To: ' . $nombre . ' <' . $email . '>']
    );
    remove_filter('wp_mail_from', $forzar_remitente);

    if (!$enviado) {
        er_respuesta_json(false, 'No se ha podido enviar. Prueba de nuevo o escríbenos directamente a ' . esc_html($destino) . '.');
    }
    er_respuesta_json(true, '¡Gracias! Te responderé en cuanto pueda.');
}
add_action('wp_ajax_er_contacto', 'er_manejar_contacto');
add_action('wp_ajax_nopriv_er_contacto', 'er_manejar_contacto');

/* --- Datos para el JS de los formularios --- */
function er_formularios_localize() {
    wp_localize_script('estefania-ruiz-formularios', 'erFormularios', [
        'url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('er_formularios'),
    ]);
}
add_action('wp_enqueue_scripts', 'er_formularios_localize', 20);

/* --- Lista de provincias españolas para el selector de la newsletter --- */
function er_provincias() {
    return [
        'A Coruña', 'Álava', 'Albacete', 'Alicante', 'Almería', 'Asturias', 'Ávila', 'Badajoz',
        'Baleares', 'Barcelona', 'Bizkaia', 'Burgos', 'Cáceres', 'Cádiz', 'Cantabria', 'Castellón',
        'Ceuta', 'Ciudad Real', 'Córdoba', 'Cuenca', 'Gipuzkoa', 'Girona', 'Granada', 'Guadalajara',
        'Huelva', 'Huesca', 'Jaén', 'La Rioja', 'Las Palmas', 'León', 'Lleida', 'Lugo', 'Madrid',
        'Málaga', 'Melilla', 'Murcia', 'Navarra', 'Ourense', 'Palencia', 'Pontevedra', 'Salamanca',
        'Santa Cruz de Tenerife', 'Segovia', 'Sevilla', 'Soria', 'Tarragona', 'Teruel', 'Toledo',
        'Valencia', 'Valladolid', 'Zamora', 'Zaragoza',
    ];
}

/* --- Panel sencillo para ver y exportar los suscriptores --- */
add_action('admin_menu', function () {
    add_management_page('Suscriptores', 'Suscriptores', 'manage_options', 'er-suscriptores', 'er_pagina_suscriptores');
});

function er_pagina_suscriptores() {
    if (!current_user_can('manage_options')) return;
    global $wpdb;
    $tabla = er_tabla_suscriptores();
    $filas = $wpdb->get_results("SELECT * FROM $tabla ORDER BY creado DESC");
    echo '<div class="wrap"><h1>Suscriptores (' . count($filas) . ')</h1>';
    echo '<p><a class="button button-primary" href="' . esc_url(add_query_arg('er_exportar', '1')) . '">Descargar CSV</a></p>';
    echo '<table class="widefat striped"><thead><tr><th>Email</th><th>Nombre</th><th>Provincia</th><th>Origen</th><th>Fecha</th></tr></thead><tbody>';
    foreach ($filas as $f) {
        echo '<tr><td>' . esc_html($f->email) . '</td><td>' . esc_html($f->nombre) . '</td><td>' . esc_html($f->provincia) . '</td><td>' . esc_html($f->origen) . '</td><td>' . esc_html($f->creado) . '</td></tr>';
    }
    echo '</tbody></table></div>';
}

add_action('admin_init', function () {
    if (!isset($_GET['er_exportar']) || !current_user_can('manage_options') || (!isset($_GET['page']) || $_GET['page'] !== 'er-suscriptores')) return;
    global $wpdb;
    $tabla = er_tabla_suscriptores();
    $filas = $wpdb->get_results("SELECT * FROM $tabla ORDER BY creado DESC", ARRAY_A);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=suscriptores.csv');
    $salida = fopen('php://output', 'w');
    fputcsv($salida, ['email', 'nombre', 'provincia', 'origen', 'creado']);
    foreach ($filas as $f) {
        fputcsv($salida, [$f['email'], $f['nombre'], $f['provincia'], $f['origen'], $f['creado']]);
    }
    fclose($salida);
    exit;
});
