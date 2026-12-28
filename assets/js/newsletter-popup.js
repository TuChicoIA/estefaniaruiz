(function () {
    var popup = document.getElementById('er-popup-newsletter');
    if (!popup) return;

    var CLAVE_VISTO = 'er_newsletter_popup_visto';
    var CLAVE_SUSCRITO = 'er_newsletter_suscrito';
    var UMBRAL_SCROLL = 700; // aprox. 1-2 scrolls de rueda/táctil

    function yaDecidido() {
        try {
            return !!localStorage.getItem(CLAVE_VISTO) || !!localStorage.getItem(CLAVE_SUSCRITO);
        } catch (e) {
            return false;
        }
    }

    function consentimientoDecidido() {
        return document.cookie.indexOf('er_consent=') !== -1;
    }

    function cerrar() {
        popup.hidden = true;
        try { localStorage.setItem(CLAVE_VISTO, '1'); } catch (e) {}
    }

    popup.querySelectorAll('[data-accion="cerrar"]').forEach(function (el) {
        el.addEventListener('click', cerrar);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !popup.hidden) cerrar();
    });

    var form = popup.querySelector('form');
    form.addEventListener('er:formulario-ok', function () {
        try { localStorage.setItem(CLAVE_SUSCRITO, '1'); } catch (e) {}
        window.setTimeout(cerrar, 1800);
    });

    if (yaDecidido()) return;

    function comprobar() {
        if (yaDecidido() || !popup.hidden) return;
        if (!consentimientoDecidido()) return;
        if (window.scrollY >= UMBRAL_SCROLL) {
            popup.hidden = false;
            window.removeEventListener('scroll', comprobar);
        }
    }
    window.addEventListener('scroll', comprobar, { passive: true });
    comprobar();
})();
