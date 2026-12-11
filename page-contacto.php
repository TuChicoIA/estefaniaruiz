<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<section class="er-contacto-hero">
    <div class="er-contacto-hero__foto">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/img/hero-retrato.jpg')); ?>" alt="Estefanía Ruiz">
    </div>
    <div class="er-contacto-hero__info">
        <div class="lbl">Hablemos</div>
        <h1 class="er-contacto-hero__titulo serif">
            <span>Estefanía</span>
            <span>Ruiz</span>
        </h1>
        <p class="er-contacto-hero__desc">Autora del best seller <em>Los secretos de la cortesana</em>, <em>Los secretos de las nereidas</em> y del trepidante thriller <em>Mangata</em>. Los derechos audiovisuales de su primera novela <em>Los secretos de la cortesana</em> fueron adquiridos por Netflix tan sólo a los tres meses de ser publicada. En la actualidad se encuentran rodando la serie de mano de la productora Zeta Studios, creadores de otros proyectos de éxito como Élite, A tres metros sobre el cielo o La vida breve.</p>
        <a class="btn" href="<?php echo esc_url(home_url('/mis-libros/')); ?>">Mis libros</a>
    </div>
</section>

<section class="er-contacto-filas">
    <form class="er-conectamos__form" onsubmit="return false">
        <div class="lbl">Contacto</div>
        <h2 class="serif">Escríbeme</h2>
        <div class="er-conectamos__form-fila">
            <label><span class="fl">Nombre</span><input class="ul" type="text"></label>
            <label><span class="fl">Email</span><input class="ul" type="email"></label>
        </div>
        <label><span class="fl">Asunto</span><input class="ul" type="text"></label>
        <label><span class="fl">Mensaje</span><textarea class="ul"></textarea></label>
        <label class="er-conectamos__consentimiento"><input type="checkbox" style="width:20px;min-height:20px;margin-top:2px">He leído y acepto la política de privacidad</label>
        <label><span class="fl">Captcha: ¿cuánto es 3 + 4?</span><input class="ul" type="text"></label>
        <button class="btn" type="submit" style="align-self:flex-start">Enviar</button>
    </form>
    <form class="er-newsletter" onsubmit="return false">
        <div class="lbl">Newsletter</div>
        <h2 class="serif">¿Quieres leer lo próximo antes que nadie?</h2>
        <p class="er-newsletter__intro">Suscríbete para recibir novedades sobre mis libros, adelantos exclusivos y cosas especiales que solo comparto con quienes están dentro.</p>
        <label><span class="fl">Email</span><input class="ul" type="email" placeholder="Pon tu email..."></label>
        <label><span class="fl">Nombre</span><input class="ul" type="text" placeholder="Pon tu nombre..."></label>
        <label><span class="fl">Provincia</span>
            <select class="ul">
                <option value="">Selecciona una opción...</option>
                <option>Almería</option>
                <option>Madrid</option>
                <option>Barcelona</option>
                <option>Valencia</option>
                <option>Sevilla</option>
                <option>Otra</option>
            </select>
        </label>
        <div class="er-newsletter__legal">Al suscribirte, aceptas recibir comunicaciones comerciales por email. Puedes darte de baja en cualquier momento mediante el enlace incluido en nuestros emails. Consulta nuestra <a href="#">Política de Privacidad</a> para obtener más información.</div>
        <button class="btn" type="submit" style="align-self:flex-start">Subscribirme</button>
    </form>
</section>

<?php get_footer(); ?>
