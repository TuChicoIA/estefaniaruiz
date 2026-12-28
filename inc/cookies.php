<?php
if (!defined('ABSPATH')) {
    exit;
}

/*
 * Banner de cookies propio. Las técnicas (carrito, sesión...) funcionan
 * siempre. Las de estadísticas/atribución de WooCommerce (sourcebuster,
 * sbjs_*) solo se cargan si el visitante las acepta.
 */
function er_consentimiento_analitica() {
    if (!isset($_COOKIE['er_consent'])) {
        return null;
    }
    $valor = json_decode(wp_unslash($_COOKIE['er_consent']), true);
    return !empty($valor['analitica']);
}

add_action('wp_enqueue_scripts', function () {
    if (er_consentimiento_analitica() !== true) {
        wp_dequeue_script('wc-order-attribution');
        wp_deregister_script('wc-order-attribution');
        wp_dequeue_script('sourcebuster-js');
        wp_deregister_script('sourcebuster-js');
    }
}, 20);

add_action('wp_footer', function () {
    if (er_consentimiento_analitica() !== null) {
        return;
    }
    ?>
    <div id="er-cookies" class="er-cookies" role="region" aria-label="Preferencias de cookies">
        <div class="er-cookies__vista" data-vista="simple">
            <p>Usamos cookies técnicas, necesarias para que la tienda funcione, y cookies de estadísticas y atribución de ventas que solo activamos si las aceptas. Puedes leer la <a href="<?php echo esc_url(home_url('/legal/cookies/')); ?>">Política de cookies</a>.</p>
            <div class="er-cookies__botones">
                <button type="button" class="btn btn-sm" data-accion="rechazar">Rechazar</button>
                <button type="button" class="btn btn-sm" data-accion="ajustes">Configurar</button>
                <button type="button" class="btn btn-sm btn-verde" data-accion="aceptar">Aceptar todas</button>
            </div>
        </div>
        <form id="er-cookies-form" class="er-cookies__vista" data-vista="ajustes" hidden>
            <label class="er-cookies__opcion"><input type="checkbox" name="analitica"> Estadísticas y atribución de ventas</label>
            <div class="er-cookies__botones">
                <button type="button" class="btn" data-accion="volver">Volver</button>
                <button type="submit" class="btn btn-verde">Guardar preferencias</button>
            </div>
        </form>
    </div>
    <?php
});
