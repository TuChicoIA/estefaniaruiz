<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<main id="main">
<section class="er-contacto-hero">
    <div class="er-contacto-hero__acordeon">
        <button type="button" class="er-contacto-hero__panel" aria-label="Ver foto de paisaje">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/img/hero-paisaje.jpg')); ?>" alt="Atardecer en la costa">
        </button>
        <button type="button" class="er-contacto-hero__panel" aria-label="Ver foto de Estefanía de bebé">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/img/hero-bebe.jpg')); ?>" alt="Estefanía de bebé">
        </button>
        <button type="button" class="er-contacto-hero__panel er-contacto-hero__panel--retrato" aria-label="Retrato de Estefanía" tabindex="-1">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/img/hero-retrato.jpg')); ?>" alt="Estefanía Ruiz">
        </button>
    </div>
    <div class="er-contacto-hero__info">
        <div class="lbl">Hablemos</div>
        <h1 class="er-contacto-hero__titulo serif">
            <span>Estefanía</span>
            <span>Ruiz</span>
        </h1>
        <p class="er-contacto-hero__desc">Autora del bestseller <em>Los secretos de la cortesana</em>, de <em>Los secretos de las nereidas</em> y del thriller <em>Mangata</em>. Netflix compró los derechos audiovisuales de <em>Los secretos de la cortesana</em> tan solo tres meses después de su publicación. La serie, de la mano de Zeta Studios, creadores de <em>Élite</em>, <em>A tres metros sobre el cielo</em> o <em>La vida breve</em>, se estrena el 22 de enero de 2027 en 190 países.</p>
        <div class="er-contacto-hero__botones">
            <a class="btn" href="#contacto-form">Contacto</a>
            <a class="btn btn-verde" href="#newsletter">Newsletter</a>
        </div>
    </div>
</section>

<section class="er-contacto-cita">
    <img class="er-cita-flot--maquina" src="<?php echo esc_url(get_theme_file_uri('assets/img/contacto-maquina.svg')); ?>" alt="" aria-hidden="true" loading="lazy">
    <img class="er-cita-flot--flor" src="<?php echo esc_url(get_theme_file_uri('assets/img/contacto-flor.webp')); ?>" alt="" aria-hidden="true" loading="lazy">
    <div class="er-contacto-cita__texto">
        <blockquote>«Lo único que sé a estas alturas de la vida es que no quiero vivir como esperan los demás, porque yo quiero vivir mi historia. Y cada vez que tropiece, volveré a escribir una página más.»</blockquote>
        <div class="lbl">Basado en hechos reales</div>
    </div>
</section>

<section class="er-contacto-filas">
    <form class="er-conectamos__form er-ajax-form" id="contacto-form" data-accion="contacto">
        <div class="lbl">Contacto</div>
        <h2 class="serif">Escríbeme</h2>
        <input type="text" name="web" class="er-hp" tabindex="-1" autocomplete="off" aria-hidden="true">
        <div class="er-conectamos__form-fila">
            <label><span class="fl">Nombre</span><input class="ul" type="text" name="nombre" required></label>
            <label><span class="fl">Email</span><input class="ul" type="email" name="email" required></label>
        </div>
        <label><span class="fl">Asunto</span><input class="ul" type="text" name="asunto"></label>
        <label><span class="fl">Mensaje</span><textarea class="ul" name="mensaje" required></textarea></label>
        <label class="er-conectamos__consentimiento"><input type="checkbox" name="acepta" required><span>Acepto que uséis mis datos para responder a mi mensaje según la <a href="<?php echo esc_url(home_url('/legal/privacidad/')); ?>">Política de Privacidad</a>.</span></label>
        <button class="btn er-conectamos__enviar" type="submit">Enviar</button>
        <div class="er-form-msg" role="status" aria-live="polite"></div>
    </form>
    <form class="er-newsletter er-ajax-form" id="newsletter" data-accion="suscribir" data-origen="contacto">
        <div class="lbl">Newsletter</div>
        <h2 class="serif">¿Quieres leer lo próximo antes que nadie?</h2>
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
        <button class="btn er-conectamos__enviar" type="submit">Subscribirme</button>
        <div class="er-form-msg" role="status" aria-live="polite"></div>
    </form>
</section>
</main>

<?php get_footer(); ?>
