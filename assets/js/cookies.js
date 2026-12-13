(function () {
    var banner = document.getElementById('er-cookies');
    if (!banner) return;

    var form = document.getElementById('er-cookies-form');
    var checkbox = form.querySelector('input[name="analitica"]');

    function guardar(analitica) {
        var valor = JSON.stringify({ analitica: analitica });
        var expira = new Date();
        expira.setFullYear(expira.getFullYear() + 1);
        document.cookie = 'er_consent=' + encodeURIComponent(valor) + '; expires=' + expira.toUTCString() + '; path=/; SameSite=Lax';
        if (analitica) {
            window.location.reload();
        } else {
            banner.remove();
        }
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        guardar(checkbox.checked);
    });

    banner.querySelector('[data-accion="aceptar"]').addEventListener('click', function () {
        guardar(true);
    });

    banner.querySelector('[data-accion="rechazar"]').addEventListener('click', function () {
        guardar(false);
    });
})();
