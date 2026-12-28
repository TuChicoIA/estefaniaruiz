(function () {
    ['er-cookies-reabrir', 'er-cookies-reabrir-m'].forEach(function (id) {
        var boton = document.getElementById(id);
        if (!boton) return;
        boton.addEventListener('click', function () {
            document.cookie = 'er_consent=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/';
            window.location.reload();
        });
    });

    var banner = document.getElementById('er-cookies');
    if (!banner) return;

    var form = document.getElementById('er-cookies-form');
    var checkbox = form.querySelector('input[name="analitica"]');
    var vistaSimple = banner.querySelector('[data-vista="simple"]');
    var vistaAjustes = banner.querySelector('[data-vista="ajustes"]');

    function mostrarAjustes() {
        vistaSimple.hidden = true;
        vistaAjustes.hidden = false;
    }

    function mostrarSimple() {
        vistaAjustes.hidden = true;
        vistaSimple.hidden = false;
    }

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

    banner.querySelector('[data-accion="ajustes"]').addEventListener('click', mostrarAjustes);
    banner.querySelector('[data-accion="volver"]').addEventListener('click', mostrarSimple);
})();
