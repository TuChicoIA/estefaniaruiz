<?php if (!defined('ABSPATH')) { exit; } ?>
<footer class="er-footer">
    <div class="er-footer__columnas">
        <div class="er-footer__col">
            <div class="lbl">Contacto</div>
            <div style="font-size:15px;line-height:1.6;font-weight:300">
                <a href="mailto:hola@estefaniaruiz.com">hola@estefaniaruiz.com</a><br>
                Email prensa<br>
                <a href="#conectamos">Newsletter</a><br>
                <a href="<?php echo esc_url(home_url('/mis-libros/')); ?>">Tienda</a>
            </div>
        </div>
        <div class="er-footer__col er-footer__col--logo">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/img/ovalo-estef.png')); ?>" alt="Estefanía Ruiz">
        </div>
        <div class="er-footer__col">
            <div class="lbl">Sígueme</div>
            <div style="font-size:15px;line-height:1.6;font-weight:300;display:flex;flex-direction:column;gap:4px">
                <a href="#" style="text-decoration:none;letter-spacing:.1em;text-transform:uppercase;font-size:13px">Instagram</a>
                <a href="#" style="text-decoration:none;letter-spacing:.1em;text-transform:uppercase;font-size:13px">YouTube</a>
                <a href="#" style="text-decoration:none;letter-spacing:.1em;text-transform:uppercase;font-size:13px">TikTok</a>
                <a href="#" style="text-decoration:none;letter-spacing:.1em;text-transform:uppercase;font-size:13px">Facebook</a>
                <a href="#" style="text-decoration:none;letter-spacing:.1em;text-transform:uppercase;font-size:13px">Goodreads</a>
                <a href="#" style="text-decoration:none;letter-spacing:.1em;text-transform:uppercase;font-size:13px">Pinterest</a>
            </div>
        </div>
    </div>
    <div class="er-footer__barra">
        <span><?php echo esc_html(date('Y')); ?> © Estefanía Ruiz</span>
        <a href="<?php echo esc_url(home_url('/legal/#aviso-legal')); ?>">Aviso legal</a><a href="<?php echo esc_url(home_url('/legal/#privacidad')); ?>">Privacidad</a><a href="<?php echo esc_url(home_url('/legal/#cookies')); ?>">Cookies</a><a href="<?php echo esc_url(home_url('/legal/#condiciones-de-venta')); ?>">Condiciones de venta</a>
    </div>
</footer>

<?php get_template_part('template-parts/colibri-cursor'); ?>

<?php wp_footer(); ?>
</body>
</html>
