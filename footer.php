<?php if (!defined('ABSPATH')) { exit; } ?>
<footer class="er-footer">
    <div class="er-footer__logo">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/img/logo.png')); ?>" alt="Estefanía Ruiz">
    </div>
    <div class="er-footer__columnas">
        <div class="er-footer__col">
            <div class="lbl">Contacto</div>
            <div style="font-size:15px;line-height:1.6;font-weight:300">[email de contacto]<br>[email de prensa / colaboraciones]</div>
        </div>
        <div class="er-footer__col">
            <div class="lbl">Newsletter</div>
            <div style="font-size:15px;line-height:1.6;font-weight:300">Recibe cada domingo una carta del Club de cartas.</div>
            <label style="display:flex;flex-direction:column;gap:2px;width:220px">
                <span class="fl" style="text-align:center">Tu email</span>
                <input class="ul" type="email" style="text-align:center">
            </label>
        </div>
        <div class="er-footer__col">
            <div class="lbl">Sígueme</div>
            <div style="font-size:15px;line-height:1.6;font-weight:300">
                <a href="#" style="text-decoration:none;letter-spacing:.1em;text-transform:uppercase;font-size:13px">Instagram</a> | <a href="#" style="text-decoration:none;letter-spacing:.1em;text-transform:uppercase;font-size:13px">[Otras redes]</a>
            </div>
        </div>
    </div>
    <div class="er-footer__barra">
        <span><?php echo esc_html(date('Y')); ?> © Estefanía Ruiz</span>
        <a href="#">Aviso legal</a><a href="#">Privacidad</a><a href="#">Cookies</a><a href="#">Condiciones de venta</a>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
