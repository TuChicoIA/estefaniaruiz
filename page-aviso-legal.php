<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<main id="main">
<section class="er-legal">
    <header class="er-legal__cabecera">
        <div class="lbl"><a href="<?php echo esc_url(home_url('/legal/')); ?>">← Legal</a></div>
        <h1 class="serif">Aviso legal</h1>
    </header>

    <article class="er-legal__bloque">
        <p class="lbl">Última actualización: 13 de diciembre de 2026.</p>

        <h3>1. Datos identificativos</h3>
        <p>En cumplimiento del artículo 10 de la Ley 34/2002, de Servicios de la Sociedad de la Información y de Comercio Electrónico (LSSI-CE), se informa de que el sitio web estefaniaruiz.com es titularidad de:</p>
        <ul>
            <li>Titular: Estefanía Ruiz Sánchez, profesional autónoma</li>
            <li>Nombre comercial: Estefanía Ruiz</li>
            <li>NIF: 75717934W</li>
            <li>Domicilio a efectos de notificaciones: Avenida de la Estación 12, 04005 Almería</li>
            <li>Correo electrónico: hola@estefaniaruiz.com</li>
        </ul>

        <h3>2. Objeto y condiciones de uso</h3>
        <p>Este sitio web da a conocer la obra literaria de Estefanía Ruiz y permite comprar sus libros. El acceso es gratuito y atribuye la condición de usuario, que se compromete a hacer un uso lícito del sitio y de sus contenidos. Las compras se rigen además por las <a href="<?php echo esc_url(home_url('/legal/condiciones-de-venta/')); ?>">Condiciones de venta</a>.</p>

        <h3>3. Propiedad intelectual e industrial</h3>
        <p>Los textos, fotografías, portadas, logotipos y demás contenidos de este sitio pertenecen a su titular o se usan con autorización de sus propietarios. Queda prohibida su reproducción, distribución o transformación sin permiso expreso, salvo para uso personal y privado.</p>

        <h3>4. Responsabilidad</h3>
        <p>La titular no se hace responsable de los daños derivados de interrupciones o fallos técnicos ajenos a su control, ni del uso indebido de la información publicada. Los enlaces a redes sociales se ofrecen como referencia; la titular no controla ni responde de su contenido.</p>

        <h3>5. Protección de datos y cookies</h3>
        <p>El tratamiento de datos personales se explica en la <a href="<?php echo esc_url(home_url('/legal/privacidad/')); ?>">Política de privacidad</a> y el uso de cookies, en la <a href="<?php echo esc_url(home_url('/legal/cookies/')); ?>">Política de cookies</a>.</p>

        <h3>6. Legislación aplicable</h3>
        <p>Este aviso se rige por la legislación española. En las relaciones con consumidores serán competentes los juzgados y tribunales que correspondan conforme a la normativa de consumo vigente.</p>
    </article>
</section>
</main>

<?php get_footer(); ?>
