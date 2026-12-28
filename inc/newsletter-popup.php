<?php
if (!defined('ABSPATH')) {
    exit;
}

/*
 * Pop-up de newsletter: mismo formulario que el de la página Contacto
 * (email, nombre, provincia), al mismo endpoint (er_suscribir, origen
 * "contacto"), así que llega igual a MailPoet. Aparece tras aceptar/rechazar
 * las cookies y hacer un par de scrolls; no se repite si ya se cerró o si
 * ya se suscribió (localStorage). No se muestra en la propia página Contacto.
 */
add_action('wp_footer', function () {
    if (is_page('contacto')) {
        return;
    }
    ?>
    <div id="er-popup-newsletter" class="er-popup-newsletter" hidden>
        <div class="er-popup-newsletter__fondo" data-accion="cerrar"></div>
        <div class="er-popup-newsletter__caja" role="dialog" aria-modal="true" aria-labelledby="er-popup-newsletter-h">
            <button type="button" class="er-popup-newsletter__cerrar" data-accion="cerrar" aria-label="Cerrar">&times;</button>
            <div class="er-popup-newsletter__scroll">
                <form class="er-newsletter er-ajax-form" id="popup-newsletter" data-accion="suscribir" data-origen="contacto">
                    <div class="lbl">Newsletter</div>
                    <h2 class="serif" id="er-popup-newsletter-h">¿Quieres leer lo próximo antes que nadie?</h2>
                    <p class="er-newsletter__intro">Suscríbete para recibir novedades sobre mis libros, adelantos exclusivos de capítulos y cosas especiales que solo comparto con quienes están dentro. Y si me dices tu provincia, te aviso cuando haga una firma cerca de ti.</p>
                    <input type="text" name="web" class="er-hp" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <label><span class="fl">Email</span><input class="ul" type="email" name="email" placeholder="Pon tu email..." required></label>
                    <label><span class="fl">Nombre</span><input class="ul" type="text" name="nombre" placeholder="Pon tu nombre..."></label>
                    <label><span class="fl">Provincia</span>
                        <select class="ul" name="provincia">
                            <option value="">Selecciona una opción...</option>
                            <?php foreach (er_provincias() as $provincia): ?>
                                <option><?php echo esc_html($provincia); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label class="er-conectamos__consentimiento"><input type="checkbox" name="acepta" required><span>Acepto recibir comunicaciones por email. Puedo darme de baja cuando quiera. Consulta la <a href="<?php echo esc_url(home_url('/legal/privacidad/')); ?>">Política de Privacidad</a>.</span></label>
                    <button class="btn btn-comprar er-conectamos__enviar" type="submit">Suscribirme</button>
                    <div class="er-form-msg" role="status" aria-live="polite"></div>
                </form>
            </div>
        </div>
    </div>
    <?php
}, 5);

add_action('wp_enqueue_scripts', function () {
    if (is_page('contacto')) {
        return;
    }
    wp_enqueue_script(
        'estefania-ruiz-newsletter-popup',
        get_theme_file_uri('assets/js/newsletter-popup.js'),
        [],
        wp_get_theme()->get('Version'),
        true
    );
});
