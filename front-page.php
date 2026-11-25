<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<section id="hero" class="er-hero">
    <img class="er-hero__retrato" src="<?php echo esc_url(get_theme_file_uri('assets/img/hero-retrato.jpg')); ?>" alt="Estefanía Ruiz">
    <div class="er-hero__contenido">
        <div class="lbl er-hero__etiqueta">Mostradora de Historias</div>
        <h1 class="serif er-hero__titulo">Estefanía <em>Ruiz</em></h1>
        <p class="er-hero__texto">Autora del bestseller <em>Los secretos de la cortesana</em>, cuya adaptación estará disponible muy pronto en Netflix, y de sus secuelas <em>Los secretos de las nereidas</em> y <em>Los secretos de los Monteros</em>, disponible próximamente.</p>
        <a class="btn" href="#libros">Mis libros</a>
    </div>
</section>

<section class="er-netflix">
    <div class="er-netflix__media">
        <div class="er-netflix__marco">
            <div class="er-netflix__hueco">
                <img src="<?php echo esc_url(get_theme_file_uri('assets/img/netflix-fotograma.png')); ?>" alt="Fotograma de la serie">
            </div>
            <img class="er-netflix__relieve" src="<?php echo esc_url(get_theme_file_uri('assets/img/relieve.png')); ?>" alt="" aria-hidden="true">
        </div>
    </div>
    <div class="er-netflix__texto">
        <div class="lbl">Próximamente en Netflix</div>
        <div class="serif er-netflix__fecha">La serie de <em>Los secretos de la cortesana</em> llega el <em>22 de enero de 2027</em></div>
        <a class="btn" href="#">Ver tráiler</a>
    </div>
</section>

<section id="libros">
    <div class="er-libros__cabecera">
        <h2 class="serif">Consigue mis libros con dedicatoria personalizada</h2>
        <a href="#" class="lbl">Ver todos</a>
    </div>
    <div class="er-libros__grid">
        <?php
        /* Catálogo temporal: pasará a WC_Product_Query en cuanto existan los productos de WooCommerce. */
        $er_libros = [
            [
                'portada' => 'portada-cortesana.jpg',
                'titulo'  => 'Los secretos de la cortesana',
                'precio'  => '21,90 €',
                'boton'   => 'Añadir al carrito',
            ],
            [
                'portada' => 'portada-nereidas.jpg',
                'titulo'  => 'Los secretos de las nereidas',
                'precio'  => '21,90 €',
                'boton'   => 'Añadir al carrito',
            ],
            [
                'portada' => 'portada-mangata.jpg',
                'titulo'  => 'Mangata',
                'precio'  => '19,90 €',
                'boton'   => 'Añadir al carrito',
            ],
            [
                'portada' => null,
                'titulo'  => 'Los secretos de los Monteros',
                'precio'  => 'Próximamente',
                'boton'   => 'Próximamente',
            ],
        ];
        foreach ($er_libros as $libro) :
        ?>
        <article class="er-libro">
            <?php if ($libro['portada']) : ?>
                <img class="er-libro__portada" src="<?php echo esc_url(get_theme_file_uri('assets/img/' . $libro['portada'])); ?>" alt="Portada de <?php echo esc_attr($libro['titulo']); ?>">
            <?php else : ?>
                <div class="er-libro__placeholder">[Portada · pendiente]</div>
            <?php endif; ?>
            <h3 class="serif"><?php echo esc_html($libro['titulo']); ?></h3>
            <div class="er-libro__precio">
                <span><?php echo esc_html($libro['precio']); ?></span>
                <span>[Formato]</span>
            </div>
            <div class="er-libro__gancho">
                <div>[Gancho · una línea]</div>
                <div>[Dedicatoria]</div>
            </div>
            <a class="btn<?php echo $libro['portada'] ? '' : ' btn-verde'; ?>" href="#"><?php echo esc_html($libro['boton']); ?></a>
        </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="er-testimonios" aria-roledescription="carrusel" aria-label="Testimonios">
    <?php
    $er_testimonios = [
        ['cita' => 'Es un placer para mí invitaros a entrar a otra época con los mismos secretos y cuartos rojos.', 'autor' => 'Rayden'],
        ['cita' => 'Magnética. Mágica. Cautivadora. Sensual. Culta. Intensa. Divertida. Arrolladora. Romántica. Poderosa. Soñadora. Adictiva. Valiente. Apasionante. Parecería que estoy describiendo esta obra, que también, pero me estoy refiriendo a su autora. Estefanía es brillante y en este libro podemos encontrar toda su luz.', 'autor' => 'Cristina Pedroche'],
        ['cita' => 'Estefanía logra con éxito en este libro abrirnos las puertas a sus fantasías y a su mundo interior. Y nos ayuda a viajar a través del tiempo a una época donde la sexualidad de la mujer estaba completamente oprimida.', 'autor' => 'Lucía Rivera'],
    ];
    ?>
    <div class="er-testimonios__carrusel" data-er-carrusel>
        <?php foreach ($er_testimonios as $i => $t) : ?>
        <figure class="er-testimonios__slide<?php echo $i === 0 ? ' is-active' : ''; ?>">
            <blockquote class="serif"><?php echo esc_html($t['cita']); ?></blockquote>
            <figcaption class="lbl"><?php echo esc_html($t['autor']); ?></figcaption>
        </figure>
        <?php endforeach; ?>
    </div>
    <div class="er-testimonios__dots" role="tablist" aria-label="Elegir testimonio">
        <?php foreach ($er_testimonios as $i => $t) : ?>
        <button type="button" class="<?php echo $i === 0 ? 'is-active' : ''; ?>" aria-label="Testimonio de <?php echo esc_attr($t['autor']); ?>"></button>
        <?php endforeach; ?>
    </div>
</section>

<section class="er-historia">
    <img class="er-historia__foto" src="<?php echo esc_url(get_theme_file_uri('assets/img/mi-historia.jpg')); ?>" alt="Foto de Estefanía">
    <div class="er-historia__texto">
        <div class="lbl">Sobre mí</div>
        <h2 class="serif">Mi <em>historia</em></h2>
        <div class="er-historia__cuerpo">
            <p>Me llamo Estefanía Ruiz, nací en Almería y me considero una persona rara en una sociedad donde todos se creen especiales. Amo la historia, la fotografía analógica, las piedras naturales y creo en el poder de las energías y la luna llena. Me fascinan las conexiones instantáneas, el erotismo, las mentes brillantes y las pelis basadas en hechos reales de Antena 3. Escribo cartas que nunca envío, aunque ahora tengo un Club de Cartas y mando una cada viernes.</p>
            <p>Estudié Derecho y Administración de Empresas, e hice un máster en Marketing, pero mi verdadera pasión siempre fue escribir de madrugada. Gracias a Penguin Random House y Suma de Letras, mi primera novela, <em>Los secretos de la cortesana</em>, se convirtió en un bestseller, cumpliendo el sueño de infancia que tuve paseando por la librería Picasso. Y ahora Netflix ha comprado los derechos para convertirla en serie: Julia y Gonzalo cobrarán vida en pantalla.</p>
        </div>
    </div>
</section>

<section id="conectamos" class="er-conectamos">
    <div class="er-conectamos__cabecera">
        <h2 class="serif">¿Conectamos?</h2>
    </div>
    <div class="er-conectamos__cuerpo">
        <form class="er-conectamos__form" onsubmit="return false">
            <div class="er-conectamos__form-fila">
                <label><span class="fl">Nombre</span><input class="ul" type="text"></label>
                <label><span class="fl">Email</span><input class="ul" type="email"></label>
            </div>
            <label><span class="fl">Asunto</span><input class="ul" type="text"></label>
            <label><span class="fl">Mensaje</span><textarea class="ul"></textarea></label>
            <label class="er-conectamos__consentimiento"><input type="checkbox" style="width:20px;min-height:20px;margin-top:2px">He leído y acepto la política de privacidad</label>
            <label><span class="fl">Captcha: [operación aritmética]</span><input class="ul" type="text"></label>
            <button class="btn" type="submit" style="align-self:flex-start">Enviar</button>
        </form>
        <div class="er-conectamos__club">
            <div class="er-stamp">
                <div class="lbl">Club de cartas</div>
                <h3 class="serif">¿Te atreves a unirte?</h3>
                <p>Mi amor por lo que ya fue me hace añorar cuando todo podía escribirse en una carta. Desde pequeña escribía cartas que nunca enviaba, hasta ahora. Por eso creé el Club de Cartas: un lugar para recuperar ese hábito olvidado. Cada domingo recibirás en tu email una carta que nunca me atreví a enviar, o la de algún invitado especial.</p>
                <label><span class="fl">Email</span><input class="ul" type="email"></label>
                <button class="btn" type="button" style="align-self:flex-start">Apuntarme</button>
                <div class="er-stamp__legal">Al suscribirte, aceptas los <a href="https://estefanaruiz.substack.com/tos?utm_source=embed_publication" target="_blank" rel="noopener">Términos de uso de Substack</a>, <a href="https://estefanaruiz.substack.com/privacy?utm_source=embed_publication" target="_blank" rel="noopener">nuestra Política de privacidad</a> y <a href="https://substack.com/ccpa?utm_source=embed_publication#personal-data-collected" target="_blank" rel="noopener">nuestro aviso de recopilación de información</a>.</div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
