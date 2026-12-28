<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<main id="main">
<h1 class="er-oculto">Estefanía Ruiz</h1>
<?php get_template_part('template-parts/hero-v2'); ?>

<section class="er-netflix" id="netflix">
    <div class="er-netflix__media er-reveal">
        <div class="er-netflix__marco">
            <div class="er-netflix__hueco">
                <div class="er-netflix__video" data-youtube-id="-SwLA7zjSyw">
                    <div class="er-netflix__player"></div>
                    <button class="er-netflix__play" type="button" aria-label="Reproducir vídeo">
                        <img class="er-netflix__poster" src="<?php echo esc_url(get_theme_file_uri('assets/img/secretos-cortesana.webp')); ?>" alt="Fotograma de la serie" loading="lazy" width="1024" height="576">
                        <span class="er-netflix__playicon-bg" aria-hidden="true"></span>
                        <span class="er-netflix__playicon" aria-hidden="true"></span>
                    </button>
                </div>
            </div>
            <img class="er-netflix__relieve" src="<?php echo esc_url(get_theme_file_uri('assets/img/abertura2.png')); ?>" alt="" aria-hidden="true" loading="lazy" width="2736" height="1556">
            <img class="er-netflix__relieve" src="<?php echo esc_url(get_theme_file_uri('assets/img/relieve2.png')); ?>" alt="" aria-hidden="true" loading="lazy" width="2736" height="1556">
        </div>
    </div>
    <div class="er-netflix__texto er-reveal er-reveal--d1">
        <div class="lbl">Próximamente en Netflix</div>
        <div class="serif er-netflix__fecha">La serie de <em>Los secretos de la cortesana</em> llega el <em>22 de enero de 2027</em></div>
        <p class="er-netflix__parrafo">Menos de tres meses después de su publicación, Netflix compró los derechos para dar vida a la historia de Julia y Gonzalo en palacio, de la mano de Zeta Studios, responsables también de series como <em>Élite</em>, <em>A tres metros sobre el cielo</em> y <em>La vida breve</em>.</p>
        <div class="er-netflix__botones">
            <a class="btn" href="#">Ver tráiler</a>
            <a class="btn btn-verde" href="<?php echo esc_url(home_url('/product/los-secretos-de-la-cortesana/')); ?>">Léela antes del estreno</a>
        </div>
    </div>
</section>

<section id="libros">
    <div class="er-libros__cabecera er-marquee er-reveal">
        <div class="er-marquee__track" aria-hidden="true">
            <?php for ($i = 0; $i < 6; $i++) : ?>
            <span class="er-marquee__item">
                <span class="serif">Tu ejemplar, dedicado a mano por mí</span>
                <a href="<?php echo esc_url(home_url('/mis-libros/')); ?>" class="lbl" tabindex="-1">Ir a tienda</a>
            </span>
            <?php endfor; ?>
        </div>
    </div>
    <?php
    get_template_part('template-parts/tienda-carrusel', null, [
        'er_carrusel' => er_carrusel_productos(),
        'er_carrusel_mod' => 'er-tienda-carrusel--home',
    ]);
    ?>
</section>

<section class="er-testimonios" aria-roledescription="carrusel" aria-label="Testimonios">
    <?php
    $er_testimonios = [
        ['cita' => 'No os perdáis la versión castiza de Los Bridgerton.', 'autor' => 'Cecilia Múzquiz', 'lugar' => 'Directora revista Cosmopolitan'],
        ['cita' => 'Es un placer para mí invitaros a entrar a otra época con los mismos secretos y cuartos rojos.', 'autor' => 'Rayden', 'lugar' => ''],
        ['cita' => 'Magnética. Mágica. Cautivadora. Sensual. Culta. Intensa. Divertida. Arrolladora. Romántica. Poderosa. Soñadora. Adictiva. Valiente. Apasionante. Parecería que estoy describiendo esta obra, que también, pero me estoy refiriendo a su autora. Estefanía es brillante y en este libro podemos encontrar toda su luz.', 'autor' => 'Cristina Pedroche', 'lugar' => ''],
        ['cita' => 'Estefanía logra con éxito en este libro abrirnos las puertas a sus fantasías y a su mundo interior. Y nos ayuda a viajar a través del tiempo a una época donde la sexualidad de la mujer estaba completamente oprimida.', 'autor' => 'Lucía Rivera', 'lugar' => ''],
        ['cita' => 'La trama más apasionante que leerás este año. Con un toque de picantón, aroma de liberación y esencia de amor.', 'autor' => 'Xuso Jones', 'lugar' => ''],
        ['cita' => 'El feminismo implícito en Los secretos de las nereidas no es una declaración beligerante, sino una celebración de la sororidad. Estefanía retrata una sociedad secreta donde las mujeres encuentran fuerza en la unidad, un mensaje que, tres siglos después, sigue siendo profundamente relevante.', 'autor' => 'Rodrigo Díaz Peco', 'lugar' => 'El Generacional'],
        ['cita' => 'Una historia donde la sexualidad y la sangre dan paso a los sueños y a las pesadillas.', 'autor' => 'Myriam Renedo Estévez', 'autor_url' => 'https://elgeneracionalpost.com/author/myriamrenedo', 'lugar' => 'El Generacional'],
        ['cita' => 'La novela erótica de la almeriense Estefanía Ruiz da el salto a Netflix: ya tiene fecha de estreno y primeras imágenes.', 'autor' => 'La Voz de Almería', 'lugar' => ''],
    ];
    ?>
    <div class="er-testimonios__fondo" aria-hidden="true">
        <img class="er-arbol er-arbol--testimonios" src="<?php echo esc_url(get_theme_file_uri('assets/img/testimonios-arbol.svg')); ?>" alt="" loading="lazy" width="1492" height="1368">
    </div>
    <div class="er-testimonios__viewport er-reveal">
        <div class="er-testimonios__track" data-er-carrusel>
            <?php foreach (array_merge($er_testimonios, $er_testimonios) as $i => $t) :
                /* Cuanto más corta la cita, más grande la letra, para que ocupe el espacio en vez de dejar hueco. */
                $er_len = mb_strlen($t['cita']);
                $er_tam = max(15, min(28, 28 - ($er_len - 55) * (13 / 225)));
            ?>
            <article class="er-testimonios__card"<?php echo $i >= count($er_testimonios) ? ' aria-hidden="true"' : ''; ?>>
                <blockquote style="font-size: <?php echo esc_attr(round($er_tam)); ?>px;"><?php echo esc_html($t['cita']); ?></blockquote>
                <div class="er-testimonios__quien">
                    <span class="er-testimonios__avatar" aria-hidden="true"><?php echo esc_html(mb_strtoupper(mb_substr($t['autor'], 0, 1))); ?></span>
                    <span>
                        <span class="er-testimonios__nombre">
                            <?php if (!empty($t['autor_url'])) : ?>
                            <a href="<?php echo esc_url($t['autor_url']); ?>" target="_blank" rel="noopener"<?php echo $i >= count($er_testimonios) ? ' tabindex="-1"' : ''; ?>><?php echo esc_html($t['autor']); ?></a>
                            <?php else : ?>
                            <?php echo esc_html($t['autor']); ?>
                            <?php endif; ?>
                        </span>
                        <span class="er-testimonios__lugar"><?php echo esc_html($t['lugar']); ?></span>
                    </span>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="er-testimonios__dots" role="group" aria-label="Recorrer los testimonios">
        <button class="er-testimonios__flecha er-testimonios__flecha--izq" type="button" aria-label="Testimonios anteriores">‹</button>
        <button class="er-testimonios__flecha er-testimonios__flecha--der" type="button" aria-label="Testimonios siguientes">›</button>
    </div>
</section>

<section id="conectamos" class="er-conectamos">
    <div class="er-conectamos__cabecera">
        <h2 class="serif">Más allá de la corte...</h2>
    </div>
    <div class="er-conectamos__cuerpo" data-er-reveal>
        <div class="er-historia__flotantes" aria-hidden="true">
            <img class="er-flot er-flot--foto" src="<?php echo esc_url(get_theme_file_uri('assets/img/historia-foto.webp')); ?>" alt="" loading="lazy" width="400" height="582">
            <img class="er-flot er-flot--piedra-verde" src="<?php echo esc_url(get_theme_file_uri('assets/img/piedra-verde.webp')); ?>" alt="" loading="lazy" width="494" height="482">
            <img class="er-flot er-flot--piedra-morada" src="<?php echo esc_url(get_theme_file_uri('assets/img/piedra-morada.webp')); ?>" alt="" loading="lazy" width="447" height="483">
            <img class="er-flot er-flot--piedra-amarilla" src="<?php echo esc_url(get_theme_file_uri('assets/img/piedra-amarilla.webp')); ?>" alt="" loading="lazy" width="494" height="482">
            <img class="er-flot er-flot--carta" src="<?php echo esc_url(get_theme_file_uri('assets/img/historia-carta.webp')); ?>" alt="" loading="lazy" width="1333" height="2000">
            <img class="er-flot er-flot--sobre" src="<?php echo esc_url(get_theme_file_uri('assets/img/historia-sobre.webp')); ?>" alt="" loading="lazy" width="1112" height="1178">
        </div>
        <div class="er-conectamos__bio">
            <div class="lbl">Sobre mí</div>
            <h2 class="er-conectamos__bio-titulo">Mi historia</h2>
            <div class="er-historia__luna" aria-hidden="true"><span></span></div>
            <div class="er-historia__cuerpo">
                <p>Me llamo Estefanía Ruiz, nací en Almería y siempre he sentido que llegué tarde a mi época. Amo la historia, la fotografía analógica, las piedras naturales y creo en el poder de las energías y la luna llena. Me fascinan las conexiones instantáneas, el erotismo, las mentes brillantes y las pelis basadas en hechos reales de Antena 3. Escribo cartas que nunca envío, aunque ahora tengo un Club de Cartas y te sorprendo con alguna de vez en cuando.</p>
                <p>Estudié Derecho y Administración de Empresas, e hice un máster en Marketing, pero mi verdadera pasión siempre fue escribir de madrugada. Gracias a Penguin Random House y Suma de Letras, mi primera novela, <em>Los secretos de la cortesana</em>, se convirtió en un bestseller. De niña cruzaba la calle desde Ocio, la tienda de mis padres, y me perdía en la librería de enfrente, imaginando mi nombre en una portada sin saber que aquello era un sueño. Ahora lo sé. Y Netflix ha comprado los derechos para convertirla en serie: Julia y Gonzalo cobrarán vida en pantalla.</p>
            </div>
        </div>
        <div id="club" class="er-conectamos__club">
            <div class="er-stamp">
                <div class="lbl">Club de cartas</div>
                <h3 class="serif">¿Te atreves a unirte?</h3>
                <p>Mi amor por lo que ya fue me hace añorar cuando todo podía escribirse en una carta. Desde pequeña escribía cartas que nunca enviaba, hasta ahora. Por eso creé el Club de Cartas: un lugar para recuperar ese hábito olvidado. Recibirás en tu email una carta que nunca me atreví a enviar, o la de algún invitado especial.</p>
                <form class="er-ajax-form" data-accion="suscribir" data-origen="club_cartas">
                    <input type="text" name="web" class="er-hp" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <label><span class="fl">Email</span><input class="ul" type="email" name="email" required></label>
                    <label class="er-conectamos__consentimiento"><input type="checkbox" name="acepta" required><span>Acepto la <a href="<?php echo esc_url(home_url('/legal/privacidad/')); ?>" target="_blank">Política de privacidad</a> para recibir el Club de Cartas por email.</span></label>
                    <button class="btn" type="submit" style="align-self:flex-start">Quiero mis cartas</button>
                    <div class="er-form-msg" role="status" aria-live="polite"></div>
                </form>
            </div>
        </div>
    </div>
</section>
</main>

<?php get_footer(); ?>
