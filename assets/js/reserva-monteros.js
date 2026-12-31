(function () {
    var popup = document.getElementById('er-popup-monteros');
    if (!popup) return;

    function abrir() {
        popup.hidden = false;
    }

    function cerrar() {
        popup.hidden = true;
    }

    document.querySelectorAll('[data-abre-reserva-monteros]').forEach(function (btn) {
        btn.addEventListener('click', abrir);
    });

    popup.querySelectorAll('[data-accion-monteros="cerrar"]').forEach(function (el) {
        el.addEventListener('click', cerrar);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !popup.hidden) cerrar();
    });

    var form = popup.querySelector('form');
    form.addEventListener('er:formulario-ok', function () {
        window.setTimeout(cerrar, 1800);
    });
})();
