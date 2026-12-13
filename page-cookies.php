<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<main id="main">
<section class="er-legal">
    <header class="er-legal__cabecera">
        <div class="lbl"><a href="<?php echo esc_url(home_url('/legal/')); ?>">← Legal</a></div>
        <h1 class="serif">Política de Cookies</h1>
    </header>

    <article class="er-legal__bloque">
        <p class="lbl">Última actualización: 13 de diciembre de 2026.</p>

        <h3>¿Qué son las cookies?</h3>
        <p>Son pequeños archivos que una web guarda en tu navegador para recordar información, por ejemplo qué libros tienes en el carrito o cuántas veces has visitado la web.</p>

        <h3>¿Qué tipos de cookies usamos?</h3>
        <ul>
            <li><strong>Técnicas (siempre activas).</strong> Son necesarias para que la tienda y el pago funcionen, y no requieren tu consentimiento (art. 22.2 LSSI-CE).</li>
            <li><strong>Analíticas y de atribución (solo si las aceptas).</strong> Nos permiten contar las visitas y saber de dónde llegan las compras, por ejemplo si vienen de Instagram o de una búsqueda.</li>
        </ul>
        <p>No usamos cookies de publicidad.</p>

        <h3>Cookies técnicas</h3>
        <div class="er-legal__tabla-wrap">
            <table>
                <thead>
                    <tr><th>Cookie</th><th>Titular</th><th>Para qué sirve</th><th>Duración</th></tr>
                </thead>
                <tbody>
                    <tr><td>woocommerce_cart_hash, woocommerce_items_in_cart</td><td>Esta web</td><td>Recordar el contenido del carrito</td><td>Sesión</td></tr>
                    <tr><td>wp_woocommerce_session_*</td><td>Esta web</td><td>Mantener tu carrito y tu pedido entre páginas</td><td>2 días</td></tr>
                    <tr><td>__stripe_mid</td><td>Stripe</td><td>Seguridad del pago y prevención del fraude</td><td>1 año</td></tr>
                    <tr><td>__stripe_sid</td><td>Stripe</td><td>Seguridad del pago y prevención del fraude</td><td>30 minutos</td></tr>
                    <tr><td>cmplz_*, wp_consent_*</td><td>Esta web (Complianz)</td><td>Recordar si aceptaste o rechazaste las cookies y qué categorías elegiste</td><td>365 días</td></tr>
                </tbody>
            </table>
        </div>

        <h3>Cookies de estadísticas y de atribución (solo con tu consentimiento)</h3>
        <div class="er-legal__tabla-wrap">
            <table>
                <thead>
                    <tr><th>Cookie</th><th>Titular</th><th>Para qué sirve</th><th>Duración</th></tr>
                </thead>
                <tbody>
                    <tr><td>sbjs_session</td><td>Esta web (WooCommerce)</td><td>Registrar de dónde llegaste en la visita actual para saber qué canales generan ventas</td><td>30 minutos</td></tr>
                    <tr><td>sbjs_first, sbjs_current, sbjs_first_add, sbjs_current_add, sbjs_udata, sbjs_migrations</td><td>Esta web (WooCommerce)</td><td>Registrar el origen de tu primera visita y de la última (por ejemplo, Instagram o una búsqueda) para saber qué canales generan ventas</td><td>6 meses</td></tr>
                    <tr><td>Jetpack Estadísticas (scripts de stats.wp.com y pixel.wp.com)</td><td>Automattic</td><td>Contar las visitas a las páginas de forma agregada</td><td>Según la política de Automattic; solo se carga si aceptas las estadísticas</td></tr>
                </tbody>
            </table>
        </div>
        <p>Automattic puede tratar datos fuera del Espacio Económico Europeo con las garantías previstas en el RGPD (ver <a href="<?php echo esc_url(home_url('/legal/privacidad/')); ?>">Política de privacidad</a>).</p>

        <h3>Cómo aceptar, rechazar o cambiar tu elección</h3>
        <p>La primera vez que entras te mostramos un aviso para que aceptes, rechaces o configures las cookies que no son técnicas. Puedes cambiar de opinión cuando quieras desde la pestaña «Gestionar consentimiento» que aparece abajo a la derecha, o borrarlas desde la configuración de tu navegador.</p>

        <h3>Cambios</h3>
        <p>Si añadimos nuevas cookies, actualizaremos esta política y te volveremos a pedir el consentimiento cuando haga falta.</p>
    </article>
</section>
</main>

<?php get_footer(); ?>
