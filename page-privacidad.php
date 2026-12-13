<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<main id="main">
<section class="er-legal">
    <header class="er-legal__cabecera">
        <div class="lbl"><a href="<?php echo esc_url(home_url('/legal/')); ?>">← Legal</a></div>
        <h1 class="serif">Política de Privacidad</h1>
    </header>

    <article class="er-legal__bloque">
        <p class="lbl">Última actualización: 13 de diciembre de 2026.</p>

        <h3>1. Responsable del tratamiento</h3>
        <p>Estefanía Ruiz Sánchez, NIF 75717934W, domicilio a efectos de notificaciones en Avenida de la Estación 12, 04005 Almería. Email: hola@estefaniaruiz.com.</p>

        <h3>2. Qué datos tratamos, para qué y con qué base legal</h3>
        <div class="er-legal__tabla-wrap">
            <table>
                <thead>
                    <tr><th>Cuándo</th><th>Datos</th><th>Finalidad</th><th>Base legal</th><th>Conservación</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Compras en la tienda</td>
                        <td>Nombre, apellidos, dirección, email, teléfono, nombre para la dedicatoria, datos del pedido</td>
                        <td>Gestionar el pedido, el envío, la facturación y las devoluciones</td>
                        <td>Ejecución del contrato (art. 6.1.b RGPD) y obligaciones fiscales (art. 6.1.c)</td>
                        <td>Mientras dure la relación y después durante los plazos que exige la normativa fiscal y mercantil</td>
                    </tr>
                    <tr>
                        <td>Formulario de contacto o email</td>
                        <td>Nombre, email y mensaje</td>
                        <td>Responder a tu consulta</td>
                        <td>Consentimiento (art. 6.1.a)</td>
                        <td>El tiempo necesario para atenderla y, después, durante los plazos legales aplicables</td>
                    </tr>
                    <tr>
                        <td>Newsletter «Club de cartas»</td>
                        <td>Email</td>
                        <td>Enviarte las cartas por correo</td>
                        <td>Consentimiento (art. 6.1.a), que puedes retirar en cualquier momento desde el enlace de baja de cada envío</td>
                        <td>Hasta que te des de baja</td>
                    </tr>
                    <tr>
                        <td>Navegación por la web (solo si lo aceptas en el aviso de cookies)</td>
                        <td>Datos de navegación e identificadores de cookies</td>
                        <td>Estadísticas de visitas y saber de dónde vienen las ventas</td>
                        <td>Consentimiento (art. 6.1.a)</td>
                        <td>Según la duración de cada cookie (ver <a href="<?php echo esc_url(home_url('/legal/cookies/')); ?>">Política de cookies</a>)</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p>No tomamos decisiones automatizadas ni elaboramos perfiles con tus datos.</p>

        <h3>3. Destinatarios y encargados del tratamiento</h3>
        <p>No cedemos tus datos a terceros salvo obligación legal. Para prestar el servicio, acceden a ellos estos proveedores:</p>
        <ul>
            <li>Alojamiento web y correo electrónico: IONOS Cloud S.L.U. (C/ Madre de Dios 21, 26004 Logroño).</li>
            <li>Pagos: WooPayments (Automattic) y Stripe, que procesan el pago, y Klarna si eliges el pago aplazado. Los datos de la tarjeta los recibe directamente la pasarela.</li>
            <li>Envíos: la empresa de transporte que lleve cada pedido, que recibe tu nombre, dirección y teléfono para entregarlo.</li>
            <li>Estadísticas: Automattic (Jetpack Estadísticas) y WooCommerce (atribución de pedidos), solo si lo aceptas en el aviso de cookies.</li>
        </ul>
        <p>La newsletter «Club de cartas» la gestionamos nosotros mismos, con nuestro propio alojamiento (IONOS): no cedemos tu email a ningún proveedor externo de newsletter.</p>

        <h3>4. Transferencias internacionales</h3>
        <p>Algunos proveedores (Automattic, Stripe) pertenecen a grupos con sede en Estados Unidos y pueden tratar datos fuera del Espacio Económico Europeo. Lo hacen con las garantías previstas en el RGPD, como el Marco de Privacidad de Datos UE-EE. UU. o las cláusulas contractuales tipo de la Comisión Europea.</p>

        <h3>5. Tus derechos</h3>
        <p>Puedes ejercer los derechos de acceso, rectificación, supresión, oposición, limitación del tratamiento y portabilidad escribiendo a hola@estefaniaruiz.com. Si has dado tu consentimiento, puedes retirarlo en cualquier momento. Si consideras que no hemos tratado bien tus datos, puedes reclamar ante la Agencia Española de Protección de Datos (www.aepd.es).</p>

        <h3>6. Menores</h3>
        <p>La tienda y la newsletter no están dirigidas a menores de 14 años.</p>
    </article>
</section>
</main>

<?php get_footer(); ?>
