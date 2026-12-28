<?php if (!defined('ABSPATH')) { exit; } ?>
<footer class="er-footer">
    <div class="er-footer__columnas">
        <div class="er-footer__col er-footer__col--logo er-footer__col--divisor">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/img/ovalo-estef.webp')); ?>" alt="Estefanía Ruiz" loading="lazy" width="1418" height="2479">
        </div>
        <div class="er-footer__col er-footer__col--contacto">
            <div class="lbl">Contacto</div>
            <div class="er-footer__enlaces">
                <a href="mailto:hola@estefaniaruiz.com">hola@estefaniaruiz.com</a>
                <span>Email prensa</span>
                <a href="#conectamos">Newsletter</a>
                <a href="<?php echo esc_url(home_url('/mis-libros/')); ?>">Tienda</a>
            </div>
        </div>
        <div class="er-footer__col er-footer__col--sigueme er-footer__col--divisor">
            <div class="lbl">Sígueme</div>
            <div class="er-footer__enlaces er-footer__enlaces--social">
                <a href="https://estefanaruiz.substack.com" target="_blank" rel="noopener">Substack</a>
                <a href="https://www.instagram.com/estefaniaruiz/" target="_blank" rel="noopener">Instagram</a>
                <a href="https://www.youtube.com/@soyestefaniaruiz" target="_blank" rel="noopener">YouTube</a>
                <a href="https://www.tiktok.com/@soyestefaniaruiz" target="_blank" rel="noopener">TikTok</a>
                <a href="https://www.facebook.com/profile.php?id=100027199347301" target="_blank" rel="noopener">Facebook</a>
                <a href="https://www.goodreads.com/author/show/22904887.Estefan_a_Ruiz" target="_blank" rel="noopener">Goodreads</a>
                <a href="https://pin.it/4Vzupr37M" target="_blank" rel="noopener">Pinterest</a>
            </div>
        </div>
    </div>
    <div class="er-footer__barra">
        <span><?php echo esc_html(date('Y')); ?> © Estefanía Ruiz</span>
        <a href="<?php echo esc_url(home_url('/legal/aviso-legal/')); ?>">Aviso legal</a><a href="<?php echo esc_url(home_url('/legal/privacidad/')); ?>">Privacidad</a><a href="<?php echo esc_url(home_url('/legal/cookies/')); ?>">Cookies</a><a href="<?php echo esc_url(home_url('/legal/condiciones-de-venta/')); ?>">Condiciones de venta</a><button type="button" id="er-cookies-reabrir" class="er-footer__enlace-boton">Gestionar cookies</button>
    </div>

    <nav class="er-footer-m" aria-label="Pie de página">
        <div class="er-footer-m__fila er-footer-m__fila--logo">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/img/ovalo-estef.webp')); ?>" alt="Estefanía Ruiz" loading="lazy" width="1418" height="2479">
        </div>
        <div class="er-footer-m__fila er-footer-m__fila--enlaces">
            <a href="<?php echo esc_url(home_url('/#conectamos')); ?>">Newsletter</a>
            <a href="<?php echo esc_url(home_url('/#club')); ?>">Club</a>
            <a href="<?php echo esc_url(home_url('/contacto/')); ?>">Contacto</a>
        </div>
        <div class="er-footer-m__fila er-footer-m__fila--social">
            <a href="https://estefanaruiz.substack.com" target="_blank" rel="noopener">Substack</a>
            <a href="https://www.instagram.com/estefaniaruiz/" target="_blank" rel="noopener">Instagram</a>
            <a href="https://www.youtube.com/@soyestefaniaruiz" target="_blank" rel="noopener">YouTube</a>
            <a href="https://www.tiktok.com/@soyestefaniaruiz" target="_blank" rel="noopener">TikTok</a>
            <a href="https://www.facebook.com/profile.php?id=100027199347301" target="_blank" rel="noopener">Facebook</a>
            <a href="https://www.goodreads.com/author/show/22904887.Estefan_a_Ruiz" target="_blank" rel="noopener">Goodreads</a>
            <a href="https://pin.it/4Vzupr37M" target="_blank" rel="noopener">Pinterest</a>
        </div>
        <div class="er-footer-m__fila er-footer-m__fila--mail">
            <a href="mailto:hola@estefaniaruiz.com">hola@estefaniaruiz.com</a>
        </div>
        <div class="er-footer-m__fila er-footer-m__fila--legal">
            <a href="<?php echo esc_url(home_url('/legal/aviso-legal/')); ?>">Aviso legal</a>
            <a href="<?php echo esc_url(home_url('/legal/privacidad/')); ?>">Privacidad</a>
            <a href="<?php echo esc_url(home_url('/legal/cookies/')); ?>">Cookies</a>
            <a href="<?php echo esc_url(home_url('/legal/condiciones-de-venta/')); ?>">Condiciones de venta</a>
            <button type="button" id="er-cookies-reabrir-m" class="er-footer-m__enlace-boton">Gestionar cookies</button>
        </div>
        <div class="er-footer-m__fila er-footer-m__fila--copy">
            <?php echo esc_html(date('Y')); ?> © Estefanía Ruiz
        </div>
    </nav>
</footer>

<?php get_template_part('template-parts/colibri-cursor'); ?>

<?php wp_footer(); ?>
</body>
</html>
