(function () {
    function iniciar() {
        var contenedor = document.querySelector('.wc-block-cart__submit-container');
        if (!contenedor || document.getElementById('er-cart-legal')) return;
        var boton = contenedor.querySelector('a, button');
        if (!boton) return;

        var caja = document.createElement('div');
        caja.id = 'er-cart-legal';
        caja.className = 'er-cart-legal';
        caja.innerHTML = '<label class="er-cart-legal__check"><input type="checkbox" id="er-cart-legal-check"> He leído y acepto las <a href="/legal/condiciones-de-venta/" target="_blank">condiciones de venta</a>.</label>';
        contenedor.appendChild(caja);

        var checkbox = caja.querySelector('input');

        function actualizar() {
            boton.classList.toggle('er-cart-legal__boton--bloqueado', !checkbox.checked);
            if (checkbox.checked) {
                caja.classList.remove('er-cart-legal--aviso');
            }
        }
        checkbox.addEventListener('change', actualizar);
        actualizar();

        boton.addEventListener('click', function (e) {
            if (!checkbox.checked) {
                e.preventDefault();
                e.stopPropagation();
                caja.classList.add('er-cart-legal--aviso');
                checkbox.focus();
            }
        }, true);
    }

    var intentos = 0;
    var intervalo = setInterval(function () {
        intentos++;
        iniciar();
        if (document.getElementById('er-cart-legal') || intentos > 40) {
            clearInterval(intervalo);
        }
    }, 250);

    document.addEventListener('DOMContentLoaded', function () {
        var objetivo = document.querySelector('.wp-block-woocommerce-cart');
        if (!objetivo) return;
        var observer = new MutationObserver(iniciar);
        observer.observe(objetivo, { childList: true, subtree: true });
    });
})();
